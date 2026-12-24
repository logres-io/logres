#!/usr/bin/env python3
"""Runs a cluster of real processes on this machine, writes to it from many clients while nodes are killed
(kill -9) and frozen, and then checks that every node has the same log, with every write that was confirmed.

  kill.py NODE [NODE ...] [--seconds 40] [--clients 24]     NODE is the path of a node's program

Give the paths of both programs to have a mixed cluster. The processes it stops are the ones it started."""
import argparse, base64, http.client, json, os, random, shutil, signal, subprocess, tempfile, threading, time

p = argparse.ArgumentParser()
p.add_argument("nodes", nargs="+")
p.add_argument("--seconds", type=float, default=40)
p.add_argument("--clients", type=int, default=24)
p.add_argument("--calm", action="store_true", help="kill nothing")
p.add_argument("--port", type=int, default=7500)
p.add_argument("--seed", type=int, default=1)
a = p.parse_args()
rng = random.Random(a.seed)
n = len(a.nodes)
home = tempfile.mkdtemp(prefix="raft-kill-")
peers = ",".join(f"n{i}=127.0.0.1:{a.port + i}" for i in range(n))
procs = [None] * n


def start(i):
    env = dict(os.environ, LOGRES_MSG_STORE=f"raft://{home}/n{i}?id=n{i}&peers={peers}", LOGRES_RAFT_API_PORT=str(a.port + 100 + i), LOGRES_MSG_STORE_RAFT_SECRET="")
    procs[i] = subprocess.Popen([a.nodes[i]], env=env, stderr=open(f"{home}/n{i}.err", "ab"), stdout=subprocess.DEVNULL)


def call(i, method, path, body=None, timeout=12):
    c = http.client.HTTPConnection("127.0.0.1", a.port + 100 + i, timeout=timeout)
    try:
        c.request(method, path, body)
        r = c.getresponse()
        return r.status, json.loads(r.read() or b"null")
    finally:
        c.close()


stop = threading.Event()
lock = threading.Lock()
kept, unknown, times = {}, set(), []


def client(k):
    at, i, open_to = k % n, 0, {}

    def post(to, value):  # over one connection to each node: a machine has only so many local ports
        c = open_to.pop(to, None) or http.client.HTTPConnection("127.0.0.1", a.port + 100 + to, timeout=12)
        c.request("POST", "/log", value)
        r = c.getresponse()
        answer = r.status, json.loads(r.read() or b"null")
        if not r.will_close:
            open_to[to] = c
        return answer

    while not stop.is_set():
        value = f"c{k}-{i}"
        t = time.time()
        try:
            status, r = post(at, value)
        except ConnectionRefusedError:  # it was never sent
            at = random.randrange(n)
            time.sleep(0.02)
            continue
        except (OSError, http.client.HTTPException, ValueError):
            status, r = 0, None
        if status == 200:
            with lock:
                kept[value] = r["lsn"]
                times.append(time.time() - t)
            i += 1
        elif status == 421:
            leader = r.get("leader") or ""
            at = int(leader[1:]) if leader and leader != f"n{at}" else random.randrange(n)
            time.sleep(0.01)
        else:  # it may be there or not; it is not sent again
            with lock:
                unknown.add(value)
            i, at = i + 1, random.randrange(n)
            time.sleep(0.02)


def read_all(i):
    out, after = [], 0
    while True:
        frames = call(i, "GET", f"/log?after={after}")[1]["frames"]
        if not frames:
            return out
        out += [(f["lsn"], base64.b64decode(f["body"] or "").decode()) for f in frames]
        after = out[-1][0]


kills = freezes = died = 0
try:
    for i in range(n):
        start(i)
    time.sleep(1.5)
    threads = [threading.Thread(target=client, args=(k,)) for k in range(a.clients)]
    began = time.time()
    for t in threads:
        t.start()
    while time.time() - began < a.seconds:
        time.sleep(rng.uniform(0.3, 1.5))
        if a.calm:
            continue
        # Half of the time the leader, else any node; now and then a majority at once.
        i = rng.randrange(n)
        if rng.random() < 0.5:
            for j in range(n):
                try:
                    if call(j, "GET", "/status", timeout=1)[1]["role"] == "leader":
                        i = j
                except (OSError, http.client.HTTPException, ValueError):
                    pass
        if rng.random() < 0.3:
            procs[i].send_signal(signal.SIGSTOP)
            time.sleep(rng.uniform(0.2, 1.2))
            procs[i].send_signal(signal.SIGCONT)
            freezes += 1
            continue
        for j in {i} | ({rng.randrange(n)} if rng.random() < 0.25 else set()):
            if procs[j].poll() is not None:
                died += 1
            procs[j].kill()
            procs[j].wait()
            kills += 1
            start(j) if rng.random() < 0.5 else threading.Timer(rng.uniform(0.2, 1.5), start, (j,)).start() or time.sleep(1.6)
    spent = time.time() - began
    stop.set()
    for t in threads:
        t.join()
    time.sleep(1)
    status, last = 0, ""
    until = time.time() + 20
    while status != 200 and time.time() < until:
        for i in range(n):
            last = f"last-{i}-{time.time()}"
            try:
                status, r = call(i, "POST", "/log", last)
            except (OSError, http.client.HTTPException, ValueError):
                continue
            if status == 200:
                kept[last] = r["lsn"]
                break
            unknown.add(last)
        time.sleep(0.2)
    assert status == 200, "the cluster takes no writes any more"
    until = time.time() + 60  # a node that was down has much to fetch
    while True:
        time.sleep(1)
        logs = [read_all(i) for i in range(n)]
        if all(len(x) == len(logs[0]) for x in logs) or time.time() > until:
            break
    for i in range(n):
        assert procs[i].poll() is None, f"n{i} ended by itself: {open(f'{home}/n{i}.err').read()[-600:]}"
        assert logs[i] == logs[0], f"n{i} has another log than n0 ({len(logs[i])} and {len(logs[0])} frames)"
    have = dict((v, l) for l, v in logs[0])
    assert [l for l, _ in logs[0]] == list(range(1, len(logs[0]) + 1)), "the numbers have gaps"
    assert len(have) == len(logs[0]), "a write is there twice"
    lost = [v for v, l in kept.items() if have.get(v) != l]
    assert not lost, f"{len(lost)} confirmed writes are gone or have another number: {lost[:5]}"
    assert not set(have) - set(kept) - unknown, "something is there that nobody wrote"
    assert not died, f"{died} times a node had ended by itself"
    times.sort()
    print(f"good: {len(kept)} confirmed writes on all {n} nodes; {len(unknown)} of unknown outcome, {len(set(have) & unknown)} of them kept; "
          f"{kills} kills, {freezes} freezes; {len(times) / spent:.0f} writes/s, median {1000 * times[len(times) // 2]:.1f} ms, p99 {1000 * times[int(len(times) * .99)]:.1f} ms")
    shutil.rmtree(home)
except BaseException:
    print(f"the files are in {home}")
    raise
finally:
    stop.set()
    for q in procs:
        if q and q.poll() is None:
            q.send_signal(signal.SIGCONT)
            q.kill()
