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
class CreateScheduledJobRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateScheduledJobRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateScheduledJobRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateScheduledJobRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateScheduledJobRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
            unset($data['applicationId']);
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
            unset($data['applicationId']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('concurrent', $data) && $data['concurrent'] !== null) {
            $object->concurrent = $data['concurrent'];
            unset($data['concurrent']);
        }
        elseif (\array_key_exists('concurrent', $data)) {
            $object->concurrent = null;
            unset($data['concurrent']);
        }
        if (\array_key_exists('crons', $data) && $data['crons'] !== null) {
            $values = [];
            foreach ($data['crons'] as $value) {
                $values[] = $value;
            }
            $object->crons = $values;
            unset($data['crons']);
        }
        elseif (\array_key_exists('crons', $data)) {
            $object->crons = null;
            unset($data['crons']);
        }
        if (\array_key_exists('deliveryMaxAttempts', $data) && $data['deliveryMaxAttempts'] !== null) {
            $object->deliveryMaxAttempts = $data['deliveryMaxAttempts'];
            unset($data['deliveryMaxAttempts']);
        }
        elseif (\array_key_exists('deliveryMaxAttempts', $data)) {
            $object->deliveryMaxAttempts = null;
            unset($data['deliveryMaxAttempts']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('payload', $data) && $data['payload'] !== null) {
            $object->payload = $data['payload'];
            unset($data['payload']);
        }
        elseif (\array_key_exists('payload', $data)) {
            $object->payload = null;
            unset($data['payload']);
        }
        if (\array_key_exists('targetUrl', $data) && $data['targetUrl'] !== null) {
            $object->targetUrl = $data['targetUrl'];
            unset($data['targetUrl']);
        }
        elseif (\array_key_exists('targetUrl', $data)) {
            $object->targetUrl = null;
            unset($data['targetUrl']);
        }
        if (\array_key_exists('timeoutSeconds', $data) && $data['timeoutSeconds'] !== null) {
            $object->timeoutSeconds = $data['timeoutSeconds'];
            unset($data['timeoutSeconds']);
        }
        elseif (\array_key_exists('timeoutSeconds', $data)) {
            $object->timeoutSeconds = null;
            unset($data['timeoutSeconds']);
        }
        if (\array_key_exists('timezone', $data) && $data['timezone'] !== null) {
            $object->timezone = $data['timezone'];
            unset($data['timezone']);
        }
        elseif (\array_key_exists('timezone', $data)) {
            $object->timezone = null;
            unset($data['timezone']);
        }
        if (\array_key_exists('tracksCompletion', $data) && $data['tracksCompletion'] !== null) {
            $object->tracksCompletion = $data['tracksCompletion'];
            unset($data['tracksCompletion']);
        }
        elseif (\array_key_exists('tracksCompletion', $data)) {
            $object->tracksCompletion = null;
            unset($data['tracksCompletion']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('applicationId', get_object_vars($data)) && null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (null !== ($data->concurrent ?? null)) {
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
        if (null !== ($data->tracksCompletion ?? null)) {
            $dataArray['tracksCompletion'] = $data->tracksCompletion;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateScheduledJobRequest::class => false];
    }
}