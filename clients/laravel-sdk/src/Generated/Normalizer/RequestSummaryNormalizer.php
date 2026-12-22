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
class RequestSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RequestSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RequestSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RequestSummary();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RequestSummary::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('bearer', $data) && \is_int($data['bearer'])) {
            $data['bearer'] = (bool) $data['bearer'];
        }
        if (\array_key_exists('signature', $data) && \is_int($data['signature'])) {
            $data['signature'] = (bool) $data['signature'];
        }
        if (\array_key_exists('bearer', $data) && $data['bearer'] !== null) {
            $object->bearer = $data['bearer'];
        }
        elseif (\array_key_exists('bearer', $data)) {
            $object->bearer = null;
        }
        if (\array_key_exists('headers', $data) && $data['headers'] !== null) {
            $values = [];
            foreach ($data['headers'] as $value) {
                $values[] = $value;
            }
            $object->headers = $values;
        }
        elseif (\array_key_exists('headers', $data)) {
            $object->headers = null;
        }
        if (\array_key_exists('signature', $data) && $data['signature'] !== null) {
            $object->signature = $data['signature'];
        }
        elseif (\array_key_exists('signature', $data)) {
            $object->signature = null;
        }
        if (\array_key_exists('signedBy', $data) && $data['signedBy'] !== null) {
            $object->signedBy = $data['signedBy'];
        }
        elseif (\array_key_exists('signedBy', $data)) {
            $object->signedBy = null;
        }
        if (\array_key_exists('target', $data) && $data['target'] !== null) {
            $object->target = $data['target'];
        }
        elseif (\array_key_exists('target', $data)) {
            $object->target = null;
        }
        if (\array_key_exists('timestamp', $data) && $data['timestamp'] !== null) {
            $object->timestamp = $data['timestamp'];
        }
        elseif (\array_key_exists('timestamp', $data)) {
            $object->timestamp = null;
        }
        if (\array_key_exists('unsignedReason', $data) && $data['unsignedReason'] !== null) {
            $object->unsignedReason = $data['unsignedReason'];
        }
        elseif (\array_key_exists('unsignedReason', $data)) {
            $object->unsignedReason = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->bearer ?? null)) {
            $dataArray['bearer'] = $data->bearer;
        }
        if (array_key_exists('headers', get_object_vars($data)) && null !== ($data->headers ?? null)) {
            $values = [];
            foreach ($data->headers as $value) {
                $values[] = $value;
            }
            $dataArray['headers'] = $values;
        }
        if (null !== ($data->signature ?? null)) {
            $dataArray['signature'] = $data->signature;
        }
        if (array_key_exists('signedBy', get_object_vars($data)) && null !== ($data->signedBy ?? null)) {
            $dataArray['signedBy'] = $data->signedBy;
        }
        if (array_key_exists('target', get_object_vars($data)) && null !== ($data->target ?? null)) {
            $dataArray['target'] = $data->target;
        }
        if (array_key_exists('timestamp', get_object_vars($data)) && null !== ($data->timestamp ?? null)) {
            $dataArray['timestamp'] = $data->timestamp;
        }
        if (array_key_exists('unsignedReason', get_object_vars($data)) && null !== ($data->unsignedReason ?? null)) {
            $dataArray['unsignedReason'] = $data->unsignedReason;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RequestSummary::class => false];
    }
}