// Package analyzer implements the idconv analyzer.
//
// internal/ids gives each entity identifier its own string type, so a
// ClientID cannot be passed where a PrincipalID is expected. But in Go
// ids.ClientID(anyString) always compiles, and a conversion checks nothing:
// it is the one place a wrong id can still be made to look right. idconv
// reviews every such conversion for the two mistakes that actually happen:
//
//  1. Converting between two id kinds: ids.PrincipalID(clientID). The types
//     exist to stop exactly this.
//  2. Converting another entity's ID field: ids.PrincipalID(ident.ID) where
//     ident is a portal identity. An entity's ID field is the id of that
//     entity, so it may only become the id kind that entity owns
//     (principal.Principal -> PrincipalID, and so on).
//
// It also keeps entity ids out of infrastructure: outside internal/platform,
// internal/server, internal/ui/pages and cmd (the layers that read and write
// entities; the /ui pages are handlers like internal/server's), any
// conversion is reported, since the router, queues and stream code have no
// business minting them.
//
// A conversion that is genuinely right but trips a rule is marked
// "//idconv:ok <reason>" on its line or the line above; the reason is
// required. Test files are not checked.
package analyzer

import (
	"go/ast"
	"go/token"
	"go/types"
	"strings"

	"golang.org/x/tools/go/analysis"
	"golang.org/x/tools/go/analysis/passes/inspect"
	"golang.org/x/tools/go/ast/inspector"
)

const modulePath = "github.com/logres-io/logres/"

const idsPkgPath = modulePath + "internal/ids"

// conversionKinds are the id types whose conversions are reviewed.
var conversionKinds = map[string]bool{
	"ClientID": true, "PrincipalID": true, "ApplicationID": true, "OAuthClientID": true,
	"FeatureFlagID": true, "FeatureFlagOverrideID": true, "SubscriptionReplayID": true,
}

// owners maps an id kind to the one entity whose ID field it may be built from
// ("import path.Type"). Kinds not listed have no ID-field rule.
var owners = map[string]string{
	"PrincipalID":           modulePath + "internal/platform/principal.Principal",
	"ClientID":              modulePath + "internal/platform/client.Client",
	"ApplicationID":         modulePath + "internal/platform/application.Application",
	"FeatureFlagID":         modulePath + "internal/platform/featureflag.Flag",
	"FeatureFlagOverrideID": modulePath + "internal/platform/featureflag.ClientOverride",
	"SubscriptionReplayID":  modulePath + "internal/platform/subscription.Replay",
	"OAuthClientID":         modulePath + "internal/platform/auth.OAuthClient",
}

// allowedLayers may convert to id types at all.
var allowedLayers = []string{
	modulePath + "internal/ids",
	modulePath + "internal/platform",
	modulePath + "internal/server",
	// The server-rendered UI's pages read and write entities through the
	// repositories and use cases, turning a URL's id into the typed one as an
	// API handler does. The kind-to-kind and ID-field rules still apply.
	modulePath + "internal/ui/pages",
	modulePath + "cmd/",
}

var Analyzer = &analysis.Analyzer{
	Name:     "idconv",
	Doc:      "reviews conversions to internal/ids types: no id-kind to id-kind, no other entity's ID field, none outside the platform layers",
	Requires: []*analysis.Analyzer{inspect.Analyzer},
	Run:      run,
}

func run(pass *analysis.Pass) (any, error) {
	insp := pass.ResultOf[inspect.Analyzer].(*inspector.Inspector)
	layerOK := inAllowedLayer(pass.Pkg.Path())

	insp.Preorder([]ast.Node{(*ast.CallExpr)(nil)}, func(n ast.Node) {
		call := n.(*ast.CallExpr)
		kind, ok := conversionTarget(pass, call)
		if !ok {
			return
		}
		pos := pass.Fset.Position(call.Pos())
		if strings.HasSuffix(pos.Filename, "_test.go") || waived(pass, call) {
			return
		}
		if !layerOK {
			pass.Reportf(call.Pos(), "ids.%s conversion outside the platform layers: parse or receive the typed id instead (or //idconv:ok <reason>)", kind)
			return
		}
		checkArg(pass, call.Pos(), kind, call.Args[0])
	})
	return nil, nil
}

func checkArg(pass *analysis.Pass, reportPos token.Pos, kind string, rawArg ast.Expr) {
	arg := unwrapArg(pass, rawArg)
	if lit, ok := arg.(*ast.CompositeLit); ok {
		for _, elt := range lit.Elts {
			if kv, ok := elt.(*ast.KeyValueExpr); ok {
				elt = kv.Value
			}
			checkArg(pass, reportPos, kind, elt)
		}
		return
	}
	if from := argIDKindOf(pass.TypesInfo.TypeOf(arg)); from != "" && from != kind {
		pass.Reportf(reportPos, "converting ids.%s to ids.%s: the types exist to stop this", from, kind)
		return
	}
	if owner, ok := owners[kind]; ok {
		if sel, ok := arg.(*ast.SelectorExpr); ok && sel.Sel.Name == "ID" {
			if src := namedStruct(pass.TypesInfo.TypeOf(sel.X)); src != "" && src != owner && !isRequestShape(src) {
				pass.Reportf(reportPos, "ids.%s built from %s.ID: that is not a %s (or //idconv:ok <reason>)", kind, shortName(src), shortName(owner))
			}
		}
	}
}

func inAllowedLayer(pkgPath string) bool {
	for _, p := range allowedLayers {
		if pkgPath == strings.TrimSuffix(p, "/") || strings.HasPrefix(pkgPath, p) || strings.HasPrefix(pkgPath, strings.TrimSuffix(p, "/")+"/") {
			return true
		}
	}
	return false
}

// conversionTarget reports the id kind when call is a conversion to one of
// the reviewed ids types (either a direct T(x) conversion or a generic
// ids.PtrOf[T](x) / ids.Typed[T](x) call).
func conversionTarget(pass *analysis.Pass, call *ast.CallExpr) (string, bool) {
	if len(call.Args) != 1 {
		return "", false
	}
	if tv, ok := pass.TypesInfo.Types[call.Fun]; ok && tv.IsType() {
		if k := idKindOf(tv.Type); k != "" {
			return k, true
		}
	}
	return genericIDTarget(pass, call.Fun)
}

func genericIDTarget(pass *analysis.Pass, fun ast.Expr) (string, bool) {
	idx, ok := ast.Unparen(fun).(*ast.IndexExpr)
	if !ok {
		return "", false
	}
	ident := funcIdent(idx.X)
	if ident == nil {
		return "", false
	}
	fn, ok := pass.TypesInfo.Uses[ident].(*types.Func)
	if !ok || fn.Pkg() == nil || fn.Pkg().Path() != idsPkgPath {
		return "", false
	}
	if fn.Name() != "PtrOf" && fn.Name() != "Typed" {
		return "", false
	}
	inst, ok := pass.TypesInfo.Instances[ident]
	if !ok || inst.TypeArgs.Len() != 1 {
		return "", false
	}
	k := idKindOf(inst.TypeArgs.At(0))
	return k, k != ""
}

func funcIdent(expr ast.Expr) *ast.Ident {
	switch x := ast.Unparen(expr).(type) {
	case *ast.SelectorExpr:
		return x.Sel
	case *ast.Ident:
		return x
	default:
		return nil
	}
}

// unwrapArg strips parentheses, address-of (&x), and redundant string(x),
// (*string)(x), x.String(), ids.StringPtr(x), and ids.Strings(x) wrappers so
// the underlying value's id type or entity ID selector is still visible.
func unwrapArg(pass *analysis.Pass, expr ast.Expr) ast.Expr {
	for {
		switch e := expr.(type) {
		case *ast.ParenExpr:
			expr = e.X
			continue
		case *ast.UnaryExpr:
			if e.Op == token.AND {
				expr = e.X
				continue
			}
		case *ast.CallExpr:
			if inner, ok := unwrapStringCall(pass, e); ok {
				expr = inner
				continue
			}
		}
		return expr
	}
}

func unwrapStringCall(pass *analysis.Pass, call *ast.CallExpr) (ast.Expr, bool) {
	if len(call.Args) == 1 {
		if tv, ok := pass.TypesInfo.Types[call.Fun]; ok && tv.IsType() {
			argType := pass.TypesInfo.TypeOf(call.Args[0])
			if isBasicString(tv.Type) && isUnderlyingString(argType) {
				return call.Args[0], true
			}
			if isPtrToBasicString(tv.Type) && isPtrToUnderlyingString(argType) {
				return call.Args[0], true
			}
		}
		fun := ast.Unparen(call.Fun)
		if idx, ok := fun.(*ast.IndexExpr); ok {
			fun = idx.X
		}
		if ident := funcIdent(fun); ident != nil {
			if fn, ok := pass.TypesInfo.Uses[ident].(*types.Func); ok && fn.Pkg() != nil && fn.Pkg().Path() == idsPkgPath {
				if fn.Name() == "StringPtr" || fn.Name() == "Strings" {
					return call.Args[0], true
				}
			}
		}
	}
	if len(call.Args) == 0 {
		if sel, ok := ast.Unparen(call.Fun).(*ast.SelectorExpr); ok && sel.Sel.Name == "String" {
			if _, isMethod := pass.TypesInfo.Selections[sel]; isMethod && isBasicString(pass.TypesInfo.TypeOf(call)) {
				return sel.X, true
			}
		}
	}
	return nil, false
}

func isBasicString(t types.Type) bool {
	if t == nil {
		return false
	}
	b, ok := types.Unalias(t).(*types.Basic)
	return ok && b.Kind() == types.String
}

func isUnderlyingString(t types.Type) bool {
	if t == nil {
		return false
	}
	b, ok := t.Underlying().(*types.Basic)
	return ok && b.Kind() == types.String
}

func isPtrToBasicString(t types.Type) bool {
	if t == nil {
		return false
	}
	p, ok := types.Unalias(t).(*types.Pointer)
	return ok && isBasicString(p.Elem())
}

func isPtrToUnderlyingString(t types.Type) bool {
	if t == nil {
		return false
	}
	p, ok := types.Unalias(t).(*types.Pointer)
	return ok && isUnderlyingString(p.Elem())
}

// idKindOf returns the ids type name of t, or "".
func idKindOf(t types.Type) string {
	if t == nil {
		return ""
	}
	named, ok := types.Unalias(t).(*types.Named)
	if !ok || named.Obj().Pkg() == nil || named.Obj().Pkg().Path() != idsPkgPath {
		return ""
	}
	if conversionKinds[named.Obj().Name()] {
		return named.Obj().Name()
	}
	return ""
}

func argIDKindOf(t types.Type) string {
	if t == nil {
		return ""
	}
	t = types.Unalias(t)
	switch u := t.(type) {
	case *types.Pointer:
		return idKindOf(u.Elem())
	case *types.Slice:
		return idKindOf(u.Elem())
	default:
		return idKindOf(t)
	}
}

// namedStruct returns "pkgpath.Type" for a (pointer to a) named struct type.
func namedStruct(t types.Type) string {
	if t == nil {
		return ""
	}
	t = types.Unalias(t)
	if p, ok := t.(*types.Pointer); ok {
		t = types.Unalias(p.Elem())
	}
	named, ok := t.(*types.Named)
	if !ok || named.Obj().Pkg() == nil {
		return ""
	}
	if _, ok := named.Underlying().(*types.Struct); !ok {
		return ""
	}
	return named.Obj().Pkg().Path() + "." + named.Obj().Name()
}

// requestSuffixes name the shapes that carry an id in from the wire — a path
// or body field, a command, a DTO. Their ID is whatever the caller sent, and
// converting it is the point where a string becomes a typed id, so rule 2
// (which protects entity ID fields) does not apply to them.
var requestSuffixes = []string{"Input", "Request", "Command", "Body", "DTO", "Response", "Params", "Cmd"}

func isRequestShape(qualified string) bool {
	name := qualified[strings.LastIndex(qualified, ".")+1:]
	for _, s := range requestSuffixes {
		if strings.HasSuffix(name, s) {
			return true
		}
	}
	return false
}

func shortName(q string) string {
	if _, after, ok := strings.CutLast(q, "/"); ok {
		return after
	}
	return q
}

// waived reports whether the conversion carries "//idconv:ok <reason>" on its
// own line or the line above.
func waived(pass *analysis.Pass, call *ast.CallExpr) bool {
	line := pass.Fset.Position(call.Pos()).Line
	file := pass.Fset.File(call.Pos())
	for _, f := range pass.Files {
		if pass.Fset.File(f.Pos()) != file {
			continue
		}
		for _, cg := range f.Comments {
			for _, c := range cg.List {
				text, ok := strings.CutPrefix(c.Text, "//idconv:ok")
				if !ok || strings.TrimSpace(text) == "" {
					continue
				}
				if l := pass.Fset.Position(c.Pos()).Line; l == line || l == line-1 {
					return true
				}
			}
		}
	}
	return false
}
