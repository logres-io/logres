//go:build linux

package local

import (
	"os"

	"golang.org/x/sys/unix"
)

func syncData(f *os.File, _ SyncMode) error {
	return unix.Fdatasync(int(f.Fd()))
}
