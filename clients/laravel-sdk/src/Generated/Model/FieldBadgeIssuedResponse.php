<?php

namespace Logres\Generated\Model;

class FieldBadgeIssuedResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var FieldBadgeResponse|null
     */
    public ?FieldBadgeResponse $badge;
    /**
     * @var string|null
     */
    public ?string $token;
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
     * @return FieldBadgeResponse|null
     */
    public function getBadge(): ?\Logres\Generated\Model\FieldBadgeResponse
    {
        return $this->badge ?? null;
    }
    /**
     * @param FieldBadgeResponse|null $badge
     */
    public function setBadge(?\Logres\Generated\Model\FieldBadgeResponse $badge): self
    {
        $this->badge = $badge;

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
}