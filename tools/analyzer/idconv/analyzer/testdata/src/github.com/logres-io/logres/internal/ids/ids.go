package ids

type ClientID string
type PrincipalID string
type ApplicationID string
type OAuthClientID string
type SubscriptionReplayID string

func (id ClientID) String() string             { return string(id) }
func (id PrincipalID) String() string          { return string(id) }
func (id ApplicationID) String() string        { return string(id) }
func (id OAuthClientID) String() string        { return string(id) }
func (id SubscriptionReplayID) String() string { return string(id) }

func PtrOf[T ~string](s *string) *T {
	if s == nil {
		return nil
	}
	v := T(*s)
	return &v
}

func StringPtr[T ~string](id *T) *string {
	if id == nil {
		return nil
	}
	s := string(*id)
	return &s
}

func Typed[T ~string](in []string) []T {
	if in == nil {
		return nil
	}
	out := make([]T, len(in))
	for i, v := range in {
		out[i] = T(v)
	}
	return out
}

func Strings[T ~string](in []T) []string {
	out := make([]string, len(in))
	for i, v := range in {
		out[i] = string(v)
	}
	return out
}
