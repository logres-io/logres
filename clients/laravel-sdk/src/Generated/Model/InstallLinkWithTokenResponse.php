<?php

namespace Logres\Generated\Model;

class InstallLinkWithTokenResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var AppInstallLinkResponse|null
     */
    public ?AppInstallLinkResponse $link;
    /**
     * The token in the address. Shown once.
     *
     * @var string|null
     */
    public ?string $token;
    /**
     * The address to send: anyone holding it can download the channel's binaries. Shown once.
     *
     * @var string|null
     */
    public ?string $url;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema ?? null;
    }
    /**
     * @param string|null $dollarSchema
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->dollarSchema = $dollarSchema;

        return $this;
    }
    /**
     * @return AppInstallLinkResponse|null
     */
    public function getLink(): ?\Logres\Generated\Model\AppInstallLinkResponse
    {
        return $this->link ?? null;
    }
    /**
     * @param AppInstallLinkResponse|null $link
     */
    public function setLink(?\Logres\Generated\Model\AppInstallLinkResponse $link): self
    {
        $this->link = $link;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->token ?? null;
    }
    /**
     * @param string|null $token
     */
    public function setToken(?string $token): self
    {
        $this->token = $token;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url ?? null;
    }
    /**
     * @param string|null $url
     */
    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }
}