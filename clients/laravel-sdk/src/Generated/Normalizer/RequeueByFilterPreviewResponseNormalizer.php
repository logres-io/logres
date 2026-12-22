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
class RequeueByFilterPreviewResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RequeueByFilterPreviewResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RequeueByFilterPreviewResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RequeueByFilterPreviewResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RequeueByFilterPreviewResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('byStatus', $data) && $data['byStatus'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['byStatus'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->byStatus = $values;
        }
        elseif (\array_key_exists('byStatus', $data)) {
            $object->byStatus = null;
        }
        if (\array_key_exists('completedCount', $data) && $data['completedCount'] !== null) {
            $object->completedCount = $data['completedCount'];
        }
        elseif (\array_key_exists('completedCount', $data)) {
            $object->completedCount = null;
        }
        if (\array_key_exists('count', $data) && $data['count'] !== null) {
            $object->count = $data['count'];
        }
        elseif (\array_key_exists('count', $data)) {
            $object->count = null;
        }
        if (\array_key_exists('eligibleCount', $data) && $data['eligibleCount'] !== null) {
            $object->eligibleCount = $data['eligibleCount'];
        }
        elseif (\array_key_exists('eligibleCount', $data)) {
            $object->eligibleCount = null;
        }
        if (\array_key_exists('inFlightCount', $data) && $data['inFlightCount'] !== null) {
            $object->inFlightCount = $data['inFlightCount'];
        }
        elseif (\array_key_exists('inFlightCount', $data)) {
            $object->inFlightCount = null;
        }
        if (\array_key_exists('redriveEligibleCount', $data) && $data['redriveEligibleCount'] !== null) {
            $object->redriveEligibleCount = $data['redriveEligibleCount'];
        }
        elseif (\array_key_exists('redriveEligibleCount', $data)) {
            $object->redriveEligibleCount = null;
        }
        if (\array_key_exists('window', $data) && $data['window'] !== null) {
            $object->window = $this->denormalizer->denormalize($data['window'], \Logres\Generated\Model\WindowResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('window', $data)) {
            $object->window = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->byStatus ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->byStatus as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['byStatus'] = $values;
        }
        if (null !== ($data->completedCount ?? null)) {
            $dataArray['completedCount'] = $data->completedCount;
        }
        if (null !== ($data->count ?? null)) {
            $dataArray['count'] = $data->count;
        }
        if (null !== ($data->eligibleCount ?? null)) {
            $dataArray['eligibleCount'] = $data->eligibleCount;
        }
        if (null !== ($data->inFlightCount ?? null)) {
            $dataArray['inFlightCount'] = $data->inFlightCount;
        }
        if (null !== ($data->redriveEligibleCount ?? null)) {
            $dataArray['redriveEligibleCount'] = $data->redriveEligibleCount;
        }
        if (null !== ($data->window ?? null)) {
            $normalized = $this->normalizer->normalize($data->window, 'json', $context);
            $dataArray['window'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RequeueByFilterPreviewResponse::class => false];
    }
}