package analyzer_test

import (
	"testing"

	"golang.org/x/tools/go/analysis/analysistest"

	"github.com/logres-io/logres/tools/analyzer/idconv/analyzer"
)

func TestIDConvPlatformRules(t *testing.T) {
	analysistest.Run(t, analysistest.TestData(), analyzer.Analyzer,
		"github.com/logres-io/logres/internal/platform/portalidentity",
	)
}

func TestIDConvLayerBoundary(t *testing.T) {
	analysistest.Run(t, analysistest.TestData(), analyzer.Analyzer,
		"github.com/logres-io/logres/internal/router",
	)
}
