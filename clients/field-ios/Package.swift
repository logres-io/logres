// swift-tools-version:5.9
// Logres field worker library for iOS (Swift). The counterpart of clients/field-android.
//
//   LogresFieldCore  Foundation only (plus CryptoKit / swift-crypto for SHA-256): the session state machine,
//                    DPoP proofs, models, errors, timers. Compiles and tests on Linux.
//   LogresField      Apple implementations (Secure Enclave key, Keychain, LocalAuthentication, URLSession)
//                    and URLRequest helpers. Re-exports the core.
import PackageDescription

let cryptoOffApple: Target.Dependency = .product(
    name: "Crypto",
    package: "swift-crypto",
    condition: .when(platforms: [.linux, .android, .windows, .wasi, .openbsd])
)

let package = Package(
    name: "LogresField",
    platforms: [.iOS(.v15), .macOS(.v12)],
    products: [
        .library(name: "LogresFieldCore", targets: ["LogresFieldCore"]),
        .library(name: "LogresField", targets: ["LogresField"]),
    ],
    dependencies: [
        .package(url: "https://github.com/apple/swift-crypto.git", from: "3.0.0"),
    ],
    targets: [
        .target(name: "LogresFieldCore", dependencies: [cryptoOffApple]),
        .target(name: "LogresField", dependencies: ["LogresFieldCore"]),
        .testTarget(name: "LogresFieldCoreTests", dependencies: ["LogresFieldCore", cryptoOffApple]),
    ]
)
