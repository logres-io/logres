package operations

import (
	"encoding/json"
	"time"

	"github.com/logres-io/go-sdk/usecase"
)

const (
	ProcessManagerRegisteredType = "platform:admin:process-manager:registered"
	ProcessScenarioSavedType     = "platform:admin:process-scenario:saved"
	ProcessScenarioBoundType     = "platform:admin:process-scenario:bound"
	ProcessScenarioUnboundType   = "platform:admin:process-scenario:unbound"
	Source                       = "platform:admin"
)

// ProcessManagerRegistered is emitted when a Process Manager is created or
// its definition replaced through the API.
type ProcessManagerRegistered struct {
	Metadata        usecase.EventMetadata
	ManagerID       string
	Code            string
	ApplicationCode string
	Version         int
}

func (e ProcessManagerRegistered) EventID() string       { return e.Metadata.EventID }
func (e ProcessManagerRegistered) EventType() string     { return ProcessManagerRegisteredType }
func (e ProcessManagerRegistered) SpecVersion() string   { return "1.0" }
func (e ProcessManagerRegistered) Source() string        { return Source }
func (e ProcessManagerRegistered) Subject() string       { return managerSubject(e.ManagerID) }
func (e ProcessManagerRegistered) Time() time.Time       { return e.Metadata.OccurredAt }
func (e ProcessManagerRegistered) PrincipalID() string   { return e.Metadata.PrincipalID }
func (e ProcessManagerRegistered) CorrelationID() string { return e.Metadata.CorrelationID }
func (e ProcessManagerRegistered) CausationID() string   { return e.Metadata.CausationID }
func (e ProcessManagerRegistered) ExecutionID() string   { return e.Metadata.ExecutionID }
func (e ProcessManagerRegistered) MessageGroup() string {
	return "platform:processmanager:" + e.ManagerID
}

func (e ProcessManagerRegistered) ToDataJSON() ([]byte, error) {
	return json.Marshal(struct {
		ManagerID       string `json:"managerId"`
		Code            string `json:"code"`
		ApplicationCode string `json:"applicationCode"`
		Version         int    `json:"version"`
	}{e.ManagerID, e.Code, e.ApplicationCode, e.Version})
}

func managerSubject(id string) string  { return "platform.processmanager." + id }
func scenarioSubject(id string) string { return "platform.processscenario." + id }

// ProcessScenarioSaved is emitted when a scenario is created or replaced.
type ProcessScenarioSaved struct {
	Metadata             usecase.EventMetadata
	ScenarioID           string
	Code                 string
	ApplicationCode      string
	AllowedDispatchCodes []string
}

func (e ProcessScenarioSaved) EventID() string       { return e.Metadata.EventID }
func (e ProcessScenarioSaved) EventType() string     { return ProcessScenarioSavedType }
func (e ProcessScenarioSaved) SpecVersion() string   { return "1.0" }
func (e ProcessScenarioSaved) Source() string        { return Source }
func (e ProcessScenarioSaved) Subject() string       { return scenarioSubject(e.ScenarioID) }
func (e ProcessScenarioSaved) Time() time.Time       { return e.Metadata.OccurredAt }
func (e ProcessScenarioSaved) PrincipalID() string   { return e.Metadata.PrincipalID }
func (e ProcessScenarioSaved) CorrelationID() string { return e.Metadata.CorrelationID }
func (e ProcessScenarioSaved) CausationID() string   { return e.Metadata.CausationID }
func (e ProcessScenarioSaved) ExecutionID() string   { return e.Metadata.ExecutionID }
func (e ProcessScenarioSaved) MessageGroup() string {
	return "platform:processscenario:" + e.ScenarioID
}

func (e ProcessScenarioSaved) ToDataJSON() ([]byte, error) {
	return json.Marshal(struct {
		ScenarioID           string   `json:"scenarioId"`
		Code                 string   `json:"code"`
		ApplicationCode      string   `json:"applicationCode"`
		AllowedDispatchCodes []string `json:"allowedDispatchCodes"`
	}{e.ScenarioID, e.Code, e.ApplicationCode, e.AllowedDispatchCodes})
}

// ProcessScenarioBound is emitted when a client's flow for a scenario is chosen.
type ProcessScenarioBound struct {
	Metadata     usecase.EventMetadata
	ScenarioID   string
	ScenarioCode string
	ClientID     string
	ManagerCode  string
}

func (e ProcessScenarioBound) EventID() string       { return e.Metadata.EventID }
func (e ProcessScenarioBound) EventType() string     { return ProcessScenarioBoundType }
func (e ProcessScenarioBound) SpecVersion() string   { return "1.0" }
func (e ProcessScenarioBound) Source() string        { return Source }
func (e ProcessScenarioBound) Subject() string       { return scenarioSubject(e.ScenarioID) }
func (e ProcessScenarioBound) Time() time.Time       { return e.Metadata.OccurredAt }
func (e ProcessScenarioBound) PrincipalID() string   { return e.Metadata.PrincipalID }
func (e ProcessScenarioBound) CorrelationID() string { return e.Metadata.CorrelationID }
func (e ProcessScenarioBound) CausationID() string   { return e.Metadata.CausationID }
func (e ProcessScenarioBound) ExecutionID() string   { return e.Metadata.ExecutionID }
func (e ProcessScenarioBound) MessageGroup() string {
	return "platform:processscenario:" + e.ScenarioID
}

func (e ProcessScenarioBound) ToDataJSON() ([]byte, error) {
	return json.Marshal(struct {
		ScenarioID   string `json:"scenarioId"`
		ScenarioCode string `json:"scenarioCode"`
		ClientID     string `json:"clientId"`
		ManagerCode  string `json:"managerCode"`
	}{e.ScenarioID, e.ScenarioCode, e.ClientID, e.ManagerCode})
}

// ProcessScenarioUnbound is emitted when a client returns to a
// scenario's default flow.
type ProcessScenarioUnbound struct {
	Metadata     usecase.EventMetadata
	ScenarioID   string
	ScenarioCode string
	ClientID     string
}

func (e ProcessScenarioUnbound) EventID() string       { return e.Metadata.EventID }
func (e ProcessScenarioUnbound) EventType() string     { return ProcessScenarioUnboundType }
func (e ProcessScenarioUnbound) SpecVersion() string   { return "1.0" }
func (e ProcessScenarioUnbound) Source() string        { return Source }
func (e ProcessScenarioUnbound) Subject() string       { return scenarioSubject(e.ScenarioID) }
func (e ProcessScenarioUnbound) Time() time.Time       { return e.Metadata.OccurredAt }
func (e ProcessScenarioUnbound) PrincipalID() string   { return e.Metadata.PrincipalID }
func (e ProcessScenarioUnbound) CorrelationID() string { return e.Metadata.CorrelationID }
func (e ProcessScenarioUnbound) CausationID() string   { return e.Metadata.CausationID }
func (e ProcessScenarioUnbound) ExecutionID() string   { return e.Metadata.ExecutionID }
func (e ProcessScenarioUnbound) MessageGroup() string {
	return "platform:processscenario:" + e.ScenarioID
}

func (e ProcessScenarioUnbound) ToDataJSON() ([]byte, error) {
	return json.Marshal(struct {
		ScenarioID   string `json:"scenarioId"`
		ScenarioCode string `json:"scenarioCode"`
		ClientID     string `json:"clientId"`
	}{e.ScenarioID, e.ScenarioCode, e.ClientID})
}
