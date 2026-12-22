<?php

namespace Logres\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Logres\Generated\Runtime\Normalizer\CheckArray;
use Logres\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class MailItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MailItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MailItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MailItem();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MailItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('bcc', $data) && $data['bcc'] !== null) {
            $values = [];
            foreach ($data['bcc'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\MailAddress::class, 'json', $context);
            }
            $object->bcc = $values;
            unset($data['bcc']);
        }
        elseif (\array_key_exists('bcc', $data)) {
            $object->bcc = null;
            unset($data['bcc']);
        }
        if (\array_key_exists('cc', $data) && $data['cc'] !== null) {
            $values_1 = [];
            foreach ($data['cc'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\MailAddress::class, 'json', $context);
            }
            $object->cc = $values_1;
            unset($data['cc']);
        }
        elseif (\array_key_exists('cc', $data)) {
            $object->cc = null;
            unset($data['cc']);
        }
        if (\array_key_exists('clientCode', $data) && $data['clientCode'] !== null) {
            $object->clientCode = $data['clientCode'];
            unset($data['clientCode']);
        }
        elseif (\array_key_exists('clientCode', $data)) {
            $object->clientCode = null;
            unset($data['clientCode']);
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
            unset($data['correlationId']);
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
            unset($data['correlationId']);
        }
        if (\array_key_exists('expiresAt', $data) && $data['expiresAt'] !== null) {
            $object->expiresAt = $data['expiresAt'];
            unset($data['expiresAt']);
        }
        elseif (\array_key_exists('expiresAt', $data)) {
            $object->expiresAt = null;
            unset($data['expiresAt']);
        }
        if (\array_key_exists('html', $data) && $data['html'] !== null) {
            $object->html = $data['html'];
            unset($data['html']);
        }
        elseif (\array_key_exists('html', $data)) {
            $object->html = null;
            unset($data['html']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('idempotencyKey', $data) && $data['idempotencyKey'] !== null) {
            $object->idempotencyKey = $data['idempotencyKey'];
            unset($data['idempotencyKey']);
        }
        elseif (\array_key_exists('idempotencyKey', $data)) {
            $object->idempotencyKey = null;
            unset($data['idempotencyKey']);
        }
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->reference = $data['reference'];
            unset($data['reference']);
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
            unset($data['reference']);
        }
        if (\array_key_exists('replyTo', $data) && $data['replyTo'] !== null) {
            $object->replyTo = $data['replyTo'];
            unset($data['replyTo']);
        }
        elseif (\array_key_exists('replyTo', $data)) {
            $object->replyTo = null;
            unset($data['replyTo']);
        }
        if (\array_key_exists('sender', $data) && $data['sender'] !== null) {
            $object->sender = $data['sender'];
            unset($data['sender']);
        }
        elseif (\array_key_exists('sender', $data)) {
            $object->sender = null;
            unset($data['sender']);
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->subject = $data['subject'];
            unset($data['subject']);
        }
        elseif (\array_key_exists('subject', $data)) {
            $object->subject = null;
            unset($data['subject']);
        }
        if (\array_key_exists('text', $data) && $data['text'] !== null) {
            $object->text = $data['text'];
            unset($data['text']);
        }
        elseif (\array_key_exists('text', $data)) {
            $object->text = null;
            unset($data['text']);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $values_2 = [];
            foreach ($data['to'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\MailAddress::class, 'json', $context);
            }
            $object->to = $values_2;
            unset($data['to']);
        }
        elseif (\array_key_exists('to', $data)) {
            $object->to = null;
            unset($data['to']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
            unset($data['type']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('bcc', get_object_vars($data)) && null !== ($data->bcc ?? null)) {
            $values = [];
            foreach ($data->bcc as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['bcc'] = $values;
        }
        if (array_key_exists('cc', get_object_vars($data)) && null !== ($data->cc ?? null)) {
            $values_1 = [];
            foreach ($data->cc as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['cc'] = $values_1;
        }
        if (array_key_exists('clientCode', get_object_vars($data)) && null !== ($data->clientCode ?? null)) {
            $dataArray['clientCode'] = $data->clientCode;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (array_key_exists('expiresAt', get_object_vars($data)) && null !== ($data->expiresAt ?? null)) {
            $dataArray['expiresAt'] = $data->expiresAt;
        }
        if (array_key_exists('html', get_object_vars($data)) && null !== ($data->html ?? null)) {
            $dataArray['html'] = $data->html;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('idempotencyKey', get_object_vars($data)) && null !== ($data->idempotencyKey ?? null)) {
            $dataArray['idempotencyKey'] = $data->idempotencyKey;
        }
        if (array_key_exists('reference', get_object_vars($data)) && null !== ($data->reference ?? null)) {
            $dataArray['reference'] = $data->reference;
        }
        if (array_key_exists('replyTo', get_object_vars($data)) && null !== ($data->replyTo ?? null)) {
            $dataArray['replyTo'] = $data->replyTo;
        }
        if (array_key_exists('sender', get_object_vars($data)) && null !== ($data->sender ?? null)) {
            $dataArray['sender'] = $data->sender;
        }
        if (array_key_exists('subject', get_object_vars($data)) && null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
        }
        if (array_key_exists('text', get_object_vars($data)) && null !== ($data->text ?? null)) {
            $dataArray['text'] = $data->text;
        }
        if (array_key_exists('to', get_object_vars($data)) && null !== ($data->to ?? null)) {
            $values_2 = [];
            foreach ($data->to as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['to'] = $values_2;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\MailItem::class => false];
    }
}