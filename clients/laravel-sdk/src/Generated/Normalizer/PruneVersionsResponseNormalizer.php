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
class PruneVersionsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PruneVersionsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PruneVersionsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PruneVersionsResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PruneVersionsResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dryRun', $data) && \is_int($data['dryRun'])) {
            $data['dryRun'] = (bool) $data['dryRun'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('artifactsDeleted', $data) && $data['artifactsDeleted'] !== null) {
            $object->artifactsDeleted = $data['artifactsDeleted'];
        }
        elseif (\array_key_exists('artifactsDeleted', $data)) {
            $object->artifactsDeleted = null;
        }
        if (\array_key_exists('dryRun', $data) && $data['dryRun'] !== null) {
            $object->dryRun = $data['dryRun'];
        }
        elseif (\array_key_exists('dryRun', $data)) {
            $object->dryRun = null;
        }
        if (\array_key_exists('keep', $data) && $data['keep'] !== null) {
            $object->keep = $data['keep'];
        }
        elseif (\array_key_exists('keep', $data)) {
            $object->keep = null;
        }
        if (\array_key_exists('pruned', $data) && $data['pruned'] !== null) {
            $values = [];
            foreach ($data['pruned'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\PrunedVersionResponse::class, 'json', $context);
            }
            $object->pruned = $values;
        }
        elseif (\array_key_exists('pruned', $data)) {
            $object->pruned = null;
        }
        if (\array_key_exists('untagged', $data) && $data['untagged'] !== null) {
            $object->untagged = $data['untagged'];
        }
        elseif (\array_key_exists('untagged', $data)) {
            $object->untagged = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->artifactsDeleted ?? null)) {
            $dataArray['artifactsDeleted'] = $data->artifactsDeleted;
        }
        if (null !== ($data->dryRun ?? null)) {
            $dataArray['dryRun'] = $data->dryRun;
        }
        if (null !== ($data->keep ?? null)) {
            $dataArray['keep'] = $data->keep;
        }
        if (null !== ($data->pruned ?? null)) {
            $values = [];
            foreach ($data->pruned as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['pruned'] = $values;
        }
        if (null !== ($data->untagged ?? null)) {
            $dataArray['untagged'] = $data->untagged;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PruneVersionsResponse::class => false];
    }
}