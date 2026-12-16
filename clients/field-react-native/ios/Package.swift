// swift-tools-version:5.9
// Check-only package; apps consume the pod (../LogresFieldReactNative.podspec), which has no test target.
//
//   LogresFieldBridge    every Swift file of the pod as ONE module, the way the pod compiles them (the bridge, the
//                        vendored field-ios copy in FieldIos/, Ordering/). Building it catches what a sync of FieldIos can
//                        break: a name defined twice, an import of a module that does not exist in the pod. The
//                        Objective-C++ module class (LogresField.mm) needs React Native and is not part of it.
//                        Its tests cover the pure-Swift helpers (the ordering helper).
//
//   swift build --package-path ios      swift test --package-path ios
import PackageDescription

let package = Package(
    name: "LogresFieldBridge",
    platforms: [.iOS(.v15), .macOS(.v12)],
    products: [.library(name: "LogresFieldBridge", targets: ["LogresFieldBridge"])],  // gives xcodebuild a scheme
    targets: [
        .target(
            name: "LogresFieldBridge",
            path: ".",
            exclude: ["LogresField.mm", "Tests", "FieldIos/VERSION"],
            sources: ["LogresFieldHost.swift", "LogresFieldJson.swift", "FieldBridgeConfig.swift", "SecureStoreKeychain.swift", "FieldIos/Core", "FieldIos/Apple", "Ordering"]
        ),
        .testTarget(name: "LogresFieldOrderingTests", dependencies: ["LogresFieldBridge"], path: "Tests/LogresFieldOrderingTests"),
    ]
)
