<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ResendInvitationRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $inviteRedirectUri;
    /**
     * @var bool|null
     */
    public ?bool $returnInviteLink;
    /**
     * @var bool|null
     */
    public ?bool $sendInvitation;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'inviteRedirectUri' => 'inviteRedirectUri', 'returnInviteLink' => 'returnInviteLink', 'sendInvitation' => 'sendInvitation'];
    }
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
     * @return string|null
     */
    public function getInviteRedirectUri(): ?string
    {
        return $this->inviteRedirectUri ?? null;
    }
    /**
     * @param string|null $inviteRedirectUri
     */
    public function setInviteRedirectUri(?string $inviteRedirectUri): self
    {
        $this->inviteRedirectUri = $inviteRedirectUri;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getReturnInviteLink(): ?bool
    {
        return $this->returnInviteLink ?? null;
    }
    /**
     * @param bool|null $returnInviteLink
     */
    public function setReturnInviteLink(?bool $returnInviteLink): self
    {
        $this->returnInviteLink = $returnInviteLink;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSendInvitation(): ?bool
    {
        return $this->sendInvitation ?? null;
    }
    /**
     * @param bool|null $sendInvitation
     */
    public function setSendInvitation(?bool $sendInvitation): self
    {
        $this->sendInvitation = $sendInvitation;

        return $this;
    }
}