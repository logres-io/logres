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
class DispatchJobFilterOptionsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\DispatchJobFilterOptionsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\DispatchJobFilterOptionsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\DispatchJobFilterOptionsResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\DispatchJobFilterOptionsResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('clientIds', $data) && $data['clientIds'] !== null) {
            $values = [];
            foreach ($data['clientIds'] as $value) {
                $values[] = $value;
            }
            $object->clientIds = $values;
        }
        elseif (\array_key_exists('clientIds', $data)) {
            $object->clientIds = null;
        }
        if (\array_key_exists('codes', $data) && $data['codes'] !== null) {
            $values_1 = [];
            foreach ($data['codes'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->codes = $values_1;
        }
        elseif (\array_key_exists('codes', $data)) {
            $object->codes = null;
        }
        if (\array_key_exists('dispatchPoolIds', $data) && $data['dispatchPoolIds'] !== null) {
            $values_2 = [];
            foreach ($data['dispatchPoolIds'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->dispatchPoolIds = $values_2;
        }
        elseif (\array_key_exists('dispatchPoolIds', $data)) {
            $object->dispatchPoolIds = null;
        }
        if (\array_key_exists('eventTypes', $data) && $data['eventTypes'] !== null) {
            $values_3 = [];
            foreach ($data['eventTypes'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->eventTypes = $values_3;
        }
        elseif (\array_key_exists('eventTypes', $data)) {
            $object->eventTypes = null;
        }
        if (\array_key_exists('kinds', $data) && $data['kinds'] !== null) {
            $values_4 = [];
            foreach ($data['kinds'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->kinds = $values_4;
        }
        elseif (\array_key_exists('kinds', $data)) {
            $object->kinds = null;
        }
        if (\array_key_exists('statuses', $data) && $data['statuses'] !== null) {
            $values_5 = [];
            foreach ($data['statuses'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->statuses = $values_5;
        }
        elseif (\array_key_exists('statuses', $data)) {
            $object->statuses = null;
        }
        if (\array_key_exists('subscriptionIds', $data) && $data['subscriptionIds'] !== null) {
            $values_6 = [];
            foreach ($data['subscriptionIds'] as $value_6) {
                $values_6[] = $value_6;
            }
            $object->subscriptionIds = $values_6;
        }
        elseif (\array_key_exists('subscriptionIds', $data)) {
            $object->subscriptionIds = null;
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
        if (null !== ($data->clientIds ?? null)) {
            $values = [];
            foreach ($data->clientIds as $value) {
                $values[] = $value;
            }
            $dataArray['clientIds'] = $values;
        }
        if (null !== ($data->codes ?? null)) {
            $values_1 = [];
            foreach ($data->codes as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['codes'] = $values_1;
        }
        if (null !== ($data->dispatchPoolIds ?? null)) {
            $values_2 = [];
            foreach ($data->dispatchPoolIds as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['dispatchPoolIds'] = $values_2;
        }
        if (null !== ($data->eventTypes ?? null)) {
            $values_3 = [];
            foreach ($data->eventTypes as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['eventTypes'] = $values_3;
        }
        if (null !== ($data->kinds ?? null)) {
            $values_4 = [];
            foreach ($data->kinds as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['kinds'] = $values_4;
        }
        if (null !== ($data->statuses ?? null)) {
            $values_5 = [];
            foreach ($data->statuses as $value_5) {
                $values_5[] = $value_5;
            }
            $dataArray['statuses'] = $values_5;
        }
        if (null !== ($data->subscriptionIds ?? null)) {
            $values_6 = [];
            foreach ($data->subscriptionIds as $value_6) {
                $values_6[] = $value_6;
            }
            $dataArray['subscriptionIds'] = $values_6;
        }
        if (null !== ($data->window ?? null)) {
            $normalized = $this->normalizer->normalize($data->window, 'json', $context);
            $dataArray['window'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\DispatchJobFilterOptionsResponse::class => false];
    }
}