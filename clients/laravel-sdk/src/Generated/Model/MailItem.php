<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class MailItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<MailAddress>|null
     */
    public ?array $bcc;
    /**
     * @var list<MailAddress>|null
     */
    public ?array $cc;
    /**
     * The client's identifier (or its clt_ id); absent: a mail with no client
     *
     * @var string|null
     */
    public ?string $clientCode;
    /**
     * 1 to 100 characters
     *
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * RFC 3339: a delivery not sent by then is dropped EXPIRED
     *
     * @var string|null
     */
    public ?string $expiresAt;
    /**
     * @var string|null
     */
    public ?string $html;
    /**
     * The message's id, 1 to 64 characters [0-9A-Za-z_-]: an item whose id the application already sent is answered DUPLICATE
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * Optional, at most 100 bytes: a second item with the key is DUPLICATE
     *
     * @var string|null
     */
    public ?string $idempotencyKey;
    /**
     * Optional, at most 255 characters, no line break
     *
     * @var string|null
     */
    public ?string $reference;
    /**
     * @var string|null
     */
    public ?string $replyTo;
    /**
     * A sender code of the application ([a-z][a-z0-9-]*); default when absent
     *
     * @var string|null
     */
    public ?string $sender;
    /**
     * 1 to 255 characters, no line break
     *
     * @var string|null
     */
    public ?string $subject;
    /**
     * @var string|null
     */
    public ?string $text;
    /**
     * At least one; to, cc and bcc together at most 50
     *
     * @var list<MailAddress>|null
     */
    public ?array $to;
    /**
     * A synced mail type of an application the caller reaches
     *
     * @var string|null
     */
    public ?string $type;
    public function definedProperties(): array
    {
        return ['bcc' => 'bcc', 'cc' => 'cc', 'clientCode' => 'clientCode', 'correlationId' => 'correlationId', 'expiresAt' => 'expiresAt', 'html' => 'html', 'id' => 'id', 'idempotencyKey' => 'idempotencyKey', 'reference' => 'reference', 'replyTo' => 'replyTo', 'sender' => 'sender', 'subject' => 'subject', 'text' => 'text', 'to' => 'to', 'type' => 'type'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<MailAddress>|null
     */
    public function getBcc(): ?array
    {
        return $this->bcc ?? null;
    }
    /**
     * @param list<MailAddress>|null $bcc
     */
    public function setBcc(?array $bcc): self
    {
        $this->bcc = $bcc;

        return $this;
    }
    /**
     * @return list<MailAddress>|null
     */
    public function getCc(): ?array
    {
        return $this->cc ?? null;
    }
    /**
     * @param list<MailAddress>|null $cc
     */
    public function setCc(?array $cc): self
    {
        $this->cc = $cc;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientCode(): ?string
    {
        return $this->clientCode ?? null;
    }
    /**
     * @param string|null $clientCode
     */
    public function setClientCode(?string $clientCode): self
    {
        $this->clientCode = $clientCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCorrelationId(): ?string
    {
        return $this->correlationId ?? null;
    }
    /**
     * @param string|null $correlationId
     */
    public function setCorrelationId(?string $correlationId): self
    {
        $this->correlationId = $correlationId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getExpiresAt(): ?string
    {
        return $this->expiresAt ?? null;
    }
    /**
     * @param string|null $expiresAt
     */
    public function setExpiresAt(?string $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getHtml(): ?string
    {
        return $this->html ?? null;
    }
    /**
     * @param string|null $html
     */
    public function setHtml(?string $html): self
    {
        $this->html = $html;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdempotencyKey(): ?string
    {
        return $this->idempotencyKey ?? null;
    }
    /**
     * @param string|null $idempotencyKey
     */
    public function setIdempotencyKey(?string $idempotencyKey): self
    {
        $this->idempotencyKey = $idempotencyKey;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference ?? null;
    }
    /**
     * @param string|null $reference
     */
    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReplyTo(): ?string
    {
        return $this->replyTo ?? null;
    }
    /**
     * @param string|null $replyTo
     */
    public function setReplyTo(?string $replyTo): self
    {
        $this->replyTo = $replyTo;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSender(): ?string
    {
        return $this->sender ?? null;
    }
    /**
     * @param string|null $sender
     */
    public function setSender(?string $sender): self
    {
        $this->sender = $sender;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject ?? null;
    }
    /**
     * @param string|null $subject
     */
    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text ?? null;
    }
    /**
     * @param string|null $text
     */
    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }
    /**
     * @return list<MailAddress>|null
     */
    public function getTo(): ?array
    {
        return $this->to ?? null;
    }
    /**
     * @param list<MailAddress>|null $to
     */
    public function setTo(?array $to): self
    {
        $this->to = $to;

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
}