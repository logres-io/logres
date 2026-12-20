//go:build linux

package local

import (
	"errors"
	"os"

	"golang.org/x/sys/unix"
)

func syncData(f *os.File, _ SyncMode) error {
	for {
		err := unix.Fdatasync(int(f.Fd()))
		if !errors.Is(err, unix.EINTR) {
			return err
		}
	}
}
