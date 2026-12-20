package analyzer_test

import (
	"testing"

	"golang.org/x/tools/go/analysis/analysistest"

	"github.com/logres-io/logres/tools/analyzer/uowseal/analyzer"
)

func TestUoWSeal(t *testing.T) {
	analysistest.Run(t, analysistest.TestData(), analyzer.Analyzer, "example")
}
