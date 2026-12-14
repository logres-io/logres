//go:build !unix

package local

import "os"

func lockFile(_ *os.File) error { return nil }
func unlockFile(_ *os.File)     {}
func syncDir(_ string) error    { return nil }
