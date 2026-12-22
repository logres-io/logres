package deliveryhold_test

import (
	"testing"
	"time"

	"github.com/stretchr/testify/assert"

	"github.com/logres-io/logres/internal/platform/deliveryhold"
)

func TestExpiry(t *testing.T) {
	made := time.Date(2026, 1, 2, 0, 0, 0, 0, time.UTC)
	at := func(h int) time.Time { return made.Add(time.Duration(h) * time.Hour) }
	hold := func(from, to int) deliveryhold.Window { return deliveryhold.Window{Start: at(from), End: at(to)} }
	open := func(from int) deliveryhold.Window { return deliveryhold.Window{Start: at(from)} }

	// The job expires at hour 72 when nothing holds it.
	for name, c := range map[string]struct {
		now     int
		windows []deliveryhold.Window
		want    int
	}{
		"never held":                             {100, nil, 72},
		"held once":                              {100, []deliveryhold.Window{hold(10, 70)}, 132},
		"made while held":                        {100, []deliveryhold.Window{hold(-50, 60)}, 132},
		"held until now":                         {100, []deliveryhold.Window{open(10)}, 162},
		"two holds apart":                        {200, []deliveryhold.Window{hold(10, 20), hold(30, 50)}, 102},
		"holds that overlap count once":          {200, []deliveryhold.Window{hold(10, 50), hold(20, 60)}, 122},
		"a hold inside another adds nothing":     {200, []deliveryhold.Window{hold(10, 50), hold(20, 30)}, 112},
		"held after it had expired":              {200, []deliveryhold.Window{hold(80, 150)}, 72},
		"held within what an earlier hold added": {200, []deliveryhold.Window{hold(10, 40), hold(90, 100)}, 112},
		"over before it was made":                {100, []deliveryhold.Window{hold(-50, -10)}, 72},
	} {
		t.Run(name, func(t *testing.T) {
			assert.Equal(t, at(c.want), deliveryhold.Expiry(made, at(72), at(c.now), c.windows))
		})
	}
}
