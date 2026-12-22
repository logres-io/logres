<?php

namespace Logres\Generated\Model;

class SyncPushRuleRequest
{
    /**
     * {application}:{segment}(:{segment})*, the first segment the application's own code; a segment may be a {placeholder}
     *
     * @var string|null
     */
    public ?string $pattern;
    /**
     * A deliberately open topic: anyone may subscribe, with or without credentials. Required for a rule with neither {principal} nor requires.
     *
     * @var bool|null
     */
    public ?bool $public;
    /**
     * Permissions the subscriber must all hold
     *
     * @var list<string>|null
     */
    public ?array $requires;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getPattern(): ?string
    {
        return $this->pattern ?? null;
    }
    /**
     * @param string|null $pattern
     */
    public function setPattern(?string $pattern): self
    {
        $this->pattern = $pattern;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPublic(): ?bool
    {
        return $this->public ?? null;
    }
    /**
     * @param bool|null $public
     */
    public function setPublic(?bool $public): self
    {
        $this->public = $public;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getRequires(): ?array
    {
        return $this->requires ?? null;
    }
    /**
     * @param list<string>|null $requires
     */
    public function setRequires(?array $requires): self
    {
        $this->requires = $requires;

        return $this;
    }
}