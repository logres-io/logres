//go:build !linux && !darwin

package local

import "os"

func syncData(f *os.File, _ SyncMode) error {
	return f.Sync()
}
