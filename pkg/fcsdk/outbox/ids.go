package outbox

import "github.com/logres-io/go-sdk/tsid"

// newRowID returns a 13-character Crockford Base32 TSID, the id every SDK
// generates for rows that have none of their own.
func newRowID() string { return tsid.GenerateUntyped() }

// errJobIDNotTSID is the error for a dispatch job id that is not a canonical
// TSID; the text is the framework's (conformance/outbox/outbox.json).
const errJobIDNotTSID = "id must be a TSID (13 upper-case Crockford base-32 characters, as the framework's TSID generator makes them): " +
	"the platform reads the job's creation time from it and treats a repeated id as the same job"

// canonicalTSID reports whether s is a TSID as the generators write it: 13
// upper-case Crockford base-32 characters, the first at most 7 (a 64-bit
// value), so it decodes and encodes back to itself.
func canonicalTSID(s string) bool {
	if len(s) != 13 || s[0] < '0' || s[0] > '7' {
		return false
	}
	v, ok := tsid.DecodeCrockford(s)
	return ok && tsid.FromLong(int64(v)) == s
}
