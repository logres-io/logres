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
class SyncScheduledJobInputRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncScheduledJobInputRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncScheduledJobInputRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncScheduledJobInputRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncScheduledJobInputRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('concurrent', $data) && \is_int($data['concurrent'])) {
            $data['concurrent'] = (bool) $data['concurrent'];
        }
        if (\array_key_exists('tracksCompletion', $data) && \is_int($data['tracksCompletion'])) {
            $data['tracksCompletion'] = (bool) $data['tracksCompletion'];
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('concurrent', $data) && $data['concurrent'] !== null) {
            $object->concurrent = $data['concurrent'];
        }
        elseif (\array_key_exists('concurrent', $data)) {
            $object->concurrent = null;
        }
        if (\array_key_exists('crons', $data) && $data['crons'] !== null) {
            $values = [];
            foreach ($data['crons'] as $value) {
                $values[] = $value;
            }
            $object->crons = $values;
        }
        elseif (\array_key_exists('crons', $data)) {
            $object->crons = null;
        }
        if (\array_key_exists('deliveryMaxAttempts', $data) && $data['deliveryMaxAttempts'] !== null) {
            $object->deliveryMaxAttempts = $data['deliveryMaxAttempts'];
        }
        elseif (\array_key_exists('deliveryMaxAttempts', $data)) {
            $object->deliveryMaxAttempts = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('payload', $data) && $data['payload'] !== null) {
            $object->payload = $data['payload'];
        }
        elseif (\array_key_exists('payload', $data)) {
            $object->payload = null;
        }
        if (\array_key_exists('targetUrl', $data) && $data['targetUrl'] !== null) {
            $object->targetUrl = $data['targetUrl'];
        }
        elseif (\array_key_exists('targetUrl', $data)) {
            $object->targetUrl = null;
        }
        if (\array_key_exists('timeoutSeconds', $data) && $data['timeoutSeconds'] !== null) {
            $object->timeoutSeconds = $data['timeoutSeconds'];
        }
        elseif (\array_key_exists('timeoutSeconds', $data)) {
            $object->timeoutSeconds = null;
        }
        if (\array_key_exists('timezone', $data) && $data['timezone'] !== null) {
            $object->timezone = $data['timezone'];
        }
        elseif (\array_key_exists('timezone', $data)) {
            $object->timezone = null;
        }
        if (\array_key_exists('tracksCompletion', $data) && $data['tracksCompletion'] !== null) {
            $object->tracksCompletion = $data['tracksCompletion'];
        }
        elseif (\array_key_exists('tracksCompletion', $data)) {
            $object->tracksCompletion = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('concurrent', get_object_vars($data)) && null !== ($data->concurrent ?? null)) {
            $dataArray['concurrent'] = $data->concurrent;
        }
        if (null !== ($data->crons ?? null)) {
            $values = [];
            foreach ($data->crons as $value) {
                $values[] = $value;
            }
            $dataArray['crons'] = $values;
        }
        if (array_key_exists('deliveryMaxAttempts', get_object_vars($data)) && null !== ($data->deliveryMaxAttempts ?? null)) {
            $dataArray['deliveryMaxAttempts'] = $data->deliveryMaxAttempts;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('payload', get_object_vars($data)) && null !== ($data->payload ?? null)) {
            $dataArray['payload'] = $data->payload;
        }
        if (array_key_exists('targetUrl', get_object_vars($data)) && null !== ($data->targetUrl ?? null)) {
            $dataArray['targetUrl'] = $data->targetUrl;
        }
        if (array_key_exists('timeoutSeconds', get_object_vars($data)) && null !== ($data->timeoutSeconds ?? null)) {
            $dataArray['timeoutSeconds'] = $data->timeoutSeconds;
        }
        if (array_key_exists('timezone', get_object_vars($data)) && null !== ($data->timezone ?? null)) {
            $dataArray['timezone'] = $data->timezone;
        }
        if (array_key_exists('tracksCompletion', get_object_vars($data)) && null !== ($data->tracksCompletion ?? null)) {
            $dataArray['tracksCompletion'] = $data->tracksCompletion;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncScheduledJobInputRequest::class => false];
    }
}