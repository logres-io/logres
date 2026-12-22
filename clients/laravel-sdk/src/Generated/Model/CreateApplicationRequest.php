<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateApplicationRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Application code (lowercase, alphanumeric, hyphens)
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $defaultBaseUrl;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $iconUrl;
    /**
     * Inline SVG logo content
     *
     * @var string|null
     */
    public ?string $logo;
    /**
     * @var string|null
     */
    public ?string $logoMimeType;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * APPLICATION or INTEGRATION
     *
     * @var string|null
     */
    public ?string $type;
    /**
     * @var string|null
     */
    public ?string $website;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'code' => 'code', 'defaultBaseUrl' => 'defaultBaseUrl', 'description' => 'description', 'iconUrl' => 'iconUrl', 'logo' => 'logo', 'logoMimeType' => 'logoMimeType', 'name' => 'name', 'type' => 'type', 'website' => 'website'];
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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDefaultBaseUrl(): ?string
    {
        return $this->defaultBaseUrl ?? null;
    }
    /**
     * @param string|null $defaultBaseUrl
     */
    public function setDefaultBaseUrl(?string $defaultBaseUrl): self
    {
        $this->defaultBaseUrl = $defaultBaseUrl;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIconUrl(): ?string
    {
        return $this->iconUrl ?? null;
    }
    /**
     * @param string|null $iconUrl
     */
    public function setIconUrl(?string $iconUrl): self
    {
        $this->iconUrl = $iconUrl;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLogo(): ?string
    {
        return $this->logo ?? null;
    }
    /**
     * @param string|null $logo
     */
    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLogoMimeType(): ?string
    {
        return $this->logoMimeType ?? null;
    }
    /**
     * @param string|null $logoMimeType
     */
    public function setLogoMimeType(?string $logoMimeType): self
    {
        $this->logoMimeType = $logoMimeType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type ?? null;
    }
    /**
     * @param string|null $type
     */
    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWebsite(): ?string
    {
        return $this->website ?? null;
    }
    /**
     * @param string|null $website
     */
    public function setWebsite(?string $website): self
    {
        $this->website = $website;

        return $this;
    }
}