package msgstore

import "github.com/prometheus/client_golang/prometheus"

// MetricsRegistry exposes Prometheus series for the message store
// (docs/message-store-design.md §9.2), gathered alongside the other platform
// registries on the metrics listener.
var MetricsRegistry = prometheus.NewRegistry()

var (
	WALAppendDuration = prometheus.NewHistogram(prometheus.HistogramOpts{
		Name:    "fc_msgstore_wal_append_seconds",
		Help:    "Duration of durable WAL AppendBatch commits.",
		Buckets: []float64{0.00025, 0.0005, 0.001, 0.0025, 0.005, 0.01, 0.025, 0.05, 0.1, 0.25, 1},
	})
	WALBatchSize = prometheus.NewHistogram(prometheus.HistogramOpts{
		Name:    "fc_msgstore_wal_batch_size",
		Help:    "Number of frames committed per WAL group-commit batch.",
		Buckets: []float64{1, 2, 5, 10, 25, 50, 100, 250, 512, 1024},
	})
	WALBytesTotal = prometheus.NewCounter(prometheus.CounterOpts{
		Name: "fc_msgstore_wal_bytes_total",
		Help: "Total framed bytes durably written to the WAL.",
	})
	LiveJobsGauge = prometheus.NewGaugeVec(prometheus.GaugeOpts{
		Name: "fc_msgstore_live_jobs",
		Help: "Number of live and group-holding dispatch jobs held in RAM by status.",
	}, []string{"status"})
	HeldGroupsGauge = prometheus.NewGauge(prometheus.GaugeOpts{
		Name: "fc_msgstore_held_groups",
		Help: "Number of message groups currently held by a FAILED or backed-off PENDING job.",
	})
	DedupEntriesGauge = prometheus.NewGauge(prometheus.GaugeOpts{
		Name: "fc_msgstore_dedup_entries",
		Help: "Number of event deduplication keys currently tracked in the rolling window.",
	})
	SnapshotDuration = prometheus.NewHistogram(prometheus.HistogramOpts{
		Name:    "fc_msgstore_snapshot_seconds",
		Help:    "Duration of atomic checkpoint snapshot writes.",
		Buckets: prometheus.DefBuckets,
	})
	SnapshotBytesGauge = prometheus.NewGauge(prometheus.GaugeOpts{
		Name: "fc_msgstore_snapshot_bytes",
		Help: "Size in bytes of the latest durable snapshot.",
	})
)

func init() {
	MetricsRegistry.MustRegister(
		WALAppendDuration,
		WALBatchSize,
		WALBytesTotal,
		LiveJobsGauge,
		HeldGroupsGauge,
		DedupEntriesGauge,
		SnapshotDuration,
		SnapshotBytesGauge,
	)
}
