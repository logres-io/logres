<?php

namespace Logres\Generated\Model;

class AppBinaryFactsResponse
{
    /**
     * Signed with an Android debug keystore (certificate CN "Android Debug")
     *
     * @var bool|null
     */
    public ?bool $debugCertificate;
    /**
     * android:debuggable on the application
     *
     * @var bool|null
     */
    public ?bool $debuggable;
    /**
     * uses-sdk minSdkVersion; 0 when absent
     *
     * @var int|null
     */
    public ?int $minSdk;
    /**
     * The manifest's package (application id)
     *
     * @var string|null
     */
    public ?string $packageName;
    /**
     * @var string|null
     */
    public ?string $platform;
    /**
     * The runtime version the binary sends to the update routes (expo-updates); absent when it does not use expo-updates
     *
     * @var string|null
     */
    public ?string $runtimeVersion;
    /**
     * SHA-256 of the signing certificate (v3's when present, else v2's), lower-case hex
     *
     * @var string|null
     */
    public ?string $signingCertificateSha256;
    /**
     * @var string|null
     */
    public ?string $signingCertificateSubject;
    /**
     * APK signature schemes that verified (2, 3)
     *
     * @var list<int>|null
     */
    public ?array $signingSchemes;
    /**
     * The expo-channel-name request header the binary sends
     *
     * @var string|null
     */
    public ?string $updateChannel;
    /**
     * The code-signing key id the binary expects updates to be signed with
     *
     * @var string|null
     */
    public ?string $updateKeyId;
    /**
     * The binary's expo-updates URL
     *
     * @var string|null
     */
    public ?string $updateUrl;
    /**
     * android:versionCode (with versionCodeMajor in the upper 32 bits)
     *
     * @var int|null
     */
    public ?int $versionCode;
    /**
     * @var string|null
     */
    public ?string $versionName;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getDebugCertificate(): ?bool
    {
        return $this->debugCertificate ?? null;
    }
    /**
     * @param bool|null $debugCertificate
     */
    public function setDebugCertificate(?bool $debugCertificate): self
    {
        $this->debugCertificate = $debugCertificate;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getDebuggable(): ?bool
    {
        return $this->debuggable ?? null;
    }
    /**
     * @param bool|null $debuggable
     */
    public function setDebuggable(?bool $debuggable): self
    {
        $this->debuggable = $debuggable;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMinSdk(): ?int
    {
        return $this->minSdk ?? null;
    }
    /**
     * @param int|null $minSdk
     */
    public function setMinSdk(?int $minSdk): self
    {
        $this->minSdk = $minSdk;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPackageName(): ?string
    {
        return $this->packageName ?? null;
    }
    /**
     * @param string|null $packageName
     */
    public function setPackageName(?string $packageName): self
    {
        $this->packageName = $packageName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform ?? null;
    }
    /**
     * @param string|null $platform
     */
    public function setPlatform(?string $platform): self
    {
        $this->platform = $platform;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeVersion(): ?string
    {
        return $this->runtimeVersion ?? null;
    }
    /**
     * @param string|null $runtimeVersion
     */
    public function setRuntimeVersion(?string $runtimeVersion): self
    {
        $this->runtimeVersion = $runtimeVersion;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSigningCertificateSha256(): ?string
    {
        return $this->signingCertificateSha256 ?? null;
    }
    /**
     * @param string|null $signingCertificateSha256
     */
    public function setSigningCertificateSha256(?string $signingCertificateSha256): self
    {
        $this->signingCertificateSha256 = $signingCertificateSha256;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSigningCertificateSubject(): ?string
    {
        return $this->signingCertificateSubject ?? null;
    }
    /**
     * @param string|null $signingCertificateSubject
     */
    public function setSigningCertificateSubject(?string $signingCertificateSubject): self
    {
        $this->signingCertificateSubject = $signingCertificateSubject;

        return $this;
    }
    /**
     * @return list<int>|null
     */
    public function getSigningSchemes(): ?array
    {
        return $this->signingSchemes ?? null;
    }
    /**
     * @param list<int>|null $signingSchemes
     */
    public function setSigningSchemes(?array $signingSchemes): self
    {
        $this->signingSchemes = $signingSchemes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUpdateChannel(): ?string
    {
        return $this->updateChannel ?? null;
    }
    /**
     * @param string|null $updateChannel
     */
    public function setUpdateChannel(?string $updateChannel): self
    {
        $this->updateChannel = $updateChannel;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUpdateKeyId(): ?string
    {
        return $this->updateKeyId ?? null;
    }
    /**
     * @param string|null $updateKeyId
     */
    public function setUpdateKeyId(?string $updateKeyId): self
    {
        $this->updateKeyId = $updateKeyId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUpdateUrl(): ?string
    {
        return $this->updateUrl ?? null;
    }
    /**
     * @param string|null $updateUrl
     */
    public function setUpdateUrl(?string $updateUrl): self
    {
        $this->updateUrl = $updateUrl;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersionCode(): ?int
    {
        return $this->versionCode ?? null;
    }
    /**
     * @param int|null $versionCode
     */
    public function setVersionCode(?int $versionCode): self
    {
        $this->versionCode = $versionCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getVersionName(): ?string
    {
        return $this->versionName ?? null;
    }
    /**
     * @param string|null $versionName
     */
    public function setVersionName(?string $versionName): self
    {
        $this->versionName = $versionName;

        return $this;
    }
}