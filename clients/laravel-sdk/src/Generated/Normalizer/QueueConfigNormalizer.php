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
class QueueConfigNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\QueueConfig::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\QueueConfig::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\QueueConfig();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\QueueConfig::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('connections', $data) && $data['connections'] !== null) {
            $object->connections = $data['connections'];
        }
        elseif (\array_key_exists('connections', $data)) {
            $object->connections = null;
        }
        if (\array_key_exists('queueName', $data) && $data['queueName'] !== null) {
            $object->queueName = $data['queueName'];
        }
        elseif (\array_key_exists('queueName', $data)) {
            $object->queueName = null;
        }
        if (\array_key_exists('queueUri', $data) && $data['queueUri'] !== null) {
            $object->queueUri = $data['queueUri'];
        }
        elseif (\array_key_exists('queueUri', $data)) {
            $object->queueUri = null;
        }
        if (\array_key_exists('visibilityTimeout', $data) && $data['visibilityTimeout'] !== null) {
            $object->visibilityTimeout = $data['visibilityTimeout'];
        }
        elseif (\array_key_exists('visibilityTimeout', $data)) {
            $object->visibilityTimeout = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->connections ?? null)) {
            $dataArray['connections'] = $data->connections;
        }
        if (null !== ($data->queueName ?? null)) {
            $dataArray['queueName'] = $data->queueName;
        }
        if (null !== ($data->queueUri ?? null)) {
            $dataArray['queueUri'] = $data->queueUri;
        }
        if (null !== ($data->visibilityTimeout ?? null)) {
            $dataArray['visibilityTimeout'] = $data->visibilityTimeout;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\QueueConfig::class => false];
    }
}