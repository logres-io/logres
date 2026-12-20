//go:build darwin

package local

import (
	"errors"
	"os"

	"golang.org/x/sys/unix"
)

func syncData(f *os.File, mode SyncMode) error {
	if mode == SyncFsync {
		// Matches PostgreSQL's default wal_sync_method = fsync on macOS
		// (os.File.Sync() on Darwin calls F_FULLFSYNC). Retry on EINTR.
		for {
			err := unix.Fsync(int(f.Fd()))
			if !errors.Is(err, unix.EINTR) {
				return err
			}
		}
	}
	return f.Sync()
}
