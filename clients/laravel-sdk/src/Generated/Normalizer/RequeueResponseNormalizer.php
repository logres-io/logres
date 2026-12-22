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
class RequeueResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RequeueResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RequeueResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RequeueResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RequeueResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('redriven', $data) && $data['redriven'] !== null) {
            $object->redriven = $data['redriven'];
        }
        elseif (\array_key_exists('redriven', $data)) {
            $object->redriven = null;
        }
        if (\array_key_exists('requeued', $data) && $data['requeued'] !== null) {
            $object->requeued = $data['requeued'];
        }
        elseif (\array_key_exists('requeued', $data)) {
            $object->requeued = null;
        }
        if (\array_key_exists('skipped', $data) && $data['skipped'] !== null) {
            $values = [];
            foreach ($data['skipped'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\SkippedJobResponse::class, 'json', $context);
            }
            $object->skipped = $values;
        }
        elseif (\array_key_exists('skipped', $data)) {
            $object->skipped = null;
        }
        if (\array_key_exists('skippedCompleted', $data) && $data['skippedCompleted'] !== null) {
            $object->skippedCompleted = $data['skippedCompleted'];
        }
        elseif (\array_key_exists('skippedCompleted', $data)) {
            $object->skippedCompleted = null;
        }
        if (\array_key_exists('skippedInFlight', $data) && $data['skippedInFlight'] !== null) {
            $object->skippedInFlight = $data['skippedInFlight'];
        }
        elseif (\array_key_exists('skippedInFlight', $data)) {
            $object->skippedInFlight = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->redriven ?? null)) {
            $dataArray['redriven'] = $data->redriven;
        }
        if (null !== ($data->requeued ?? null)) {
            $dataArray['requeued'] = $data->requeued;
        }
        if (null !== ($data->skipped ?? null)) {
            $values = [];
            foreach ($data->skipped as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['skipped'] = $values;
        }
        if (null !== ($data->skippedCompleted ?? null)) {
            $dataArray['skippedCompleted'] = $data->skippedCompleted;
        }
        if (null !== ($data->skippedInFlight ?? null)) {
            $dataArray['skippedInFlight'] = $data->skippedInFlight;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RequeueResponse::class => false];
    }
}