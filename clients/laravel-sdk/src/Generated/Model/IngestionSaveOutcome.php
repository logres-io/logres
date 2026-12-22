<?php

namespace Logres\Generated\Model;

class IngestionSaveOutcome
{
    /**
     * The definition is in a version that is not live; someone who holds platform:ingestion:ingestion:promote makes it live
     *
     * @var bool|null
     */
    public ?bool $awaitingPromote;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * UNCHANGED: the live version already says it, nothing written. SAVED: saved as a new version and made live. MADE_LIVE: a saved version that was not live already says it and was made live, nothing new saved. DRAFT: saved as a new version that is not live. DRAFT_EXISTS: a saved version that is not live already says it, nothing saved
     *
     * @var string|null
     */
    public ?string $outcome;
    /**
     * The live version (UNCHANGED, SAVED, MADE_LIVE) or the draft (DRAFT, DRAFT_EXISTS)
     *
     * @var int|null
     */
    public ?int $version;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getAwaitingPromote(): ?bool
    {
        return $this->awaitingPromote ?? null;
    }
    /**
     * @param bool|null $awaitingPromote
     */
    public function setAwaitingPromote(?bool $awaitingPromote): self
    {
        $this->awaitingPromote = $awaitingPromote;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message ?? null;
    }
    /**
     * @param string|null $message
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOutcome(): ?string
    {
        return $this->outcome ?? null;
    }
    /**
     * @param string|null $outcome
     */
    public function setOutcome(?string $outcome): self
    {
        $this->outcome = $outcome;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}