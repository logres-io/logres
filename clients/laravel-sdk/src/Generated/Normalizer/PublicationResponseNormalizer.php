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
class PublicationResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PublicationResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PublicationResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PublicationResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PublicationResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('available', $data) && \is_int($data['available'])) {
            $data['available'] = (bool) $data['available'];
        }
        if (\array_key_exists('enabled', $data) && \is_int($data['enabled'])) {
            $data['enabled'] = (bool) $data['enabled'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('available', $data) && $data['available'] !== null) {
            $object->available = $data['available'];
        }
        elseif (\array_key_exists('available', $data)) {
            $object->available = null;
        }
        if (\array_key_exists('basePath', $data) && $data['basePath'] !== null) {
            $object->basePath = $data['basePath'];
        }
        elseif (\array_key_exists('basePath', $data)) {
            $object->basePath = null;
        }
        if (\array_key_exists('enabled', $data) && $data['enabled'] !== null) {
            $object->enabled = $data['enabled'];
        }
        elseif (\array_key_exists('enabled', $data)) {
            $object->enabled = null;
        }
        if (\array_key_exists('enabledAt', $data) && $data['enabledAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['enabledAt']);
            if (false === $date) {
                if (is_string($data['enabledAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['enabledAt'])) {
                    try {
                        $date = new \DateTime($data['enabledAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enabledAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enabledAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->enabledAt = $date;
        }
        elseif (\array_key_exists('enabledAt', $data)) {
            $object->enabledAt = null;
        }
        if (\array_key_exists('enabledBy', $data) && $data['enabledBy'] !== null) {
            $object->enabledBy = $data['enabledBy'];
        }
        elseif (\array_key_exists('enabledBy', $data)) {
            $object->enabledBy = null;
        }
        if (\array_key_exists('items', $data) && $data['items'] !== null) {
            $values = [];
            foreach ($data['items'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ItemResponse::class, 'json', $context);
            }
            $object->items = $values;
        }
        elseif (\array_key_exists('items', $data)) {
            $object->items = null;
        }
        if (\array_key_exists('linkedServiceAccountId', $data) && $data['linkedServiceAccountId'] !== null) {
            $object->linkedServiceAccountId = $data['linkedServiceAccountId'];
        }
        elseif (\array_key_exists('linkedServiceAccountId', $data)) {
            $object->linkedServiceAccountId = null;
        }
        if (\array_key_exists('store', $data) && $data['store'] !== null) {
            $object->store = $data['store'];
        }
        elseif (\array_key_exists('store', $data)) {
            $object->store = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->available ?? null)) {
            $dataArray['available'] = $data->available;
        }
        if (array_key_exists('basePath', get_object_vars($data)) && null !== ($data->basePath ?? null)) {
            $dataArray['basePath'] = $data->basePath;
        }
        if (null !== ($data->enabled ?? null)) {
            $dataArray['enabled'] = $data->enabled;
        }
        if (array_key_exists('enabledAt', get_object_vars($data)) && null !== ($data->enabledAt ?? null)) {
            $dataArray['enabledAt'] = $data->enabledAt->format('000000' === $data->enabledAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('enabledBy', get_object_vars($data)) && null !== ($data->enabledBy ?? null)) {
            $dataArray['enabledBy'] = $data->enabledBy;
        }
        if (null !== ($data->items ?? null)) {
            $values = [];
            foreach ($data->items as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['items'] = $values;
        }
        if (array_key_exists('linkedServiceAccountId', get_object_vars($data)) && null !== ($data->linkedServiceAccountId ?? null)) {
            $dataArray['linkedServiceAccountId'] = $data->linkedServiceAccountId;
        }
        if (array_key_exists('store', get_object_vars($data)) && null !== ($data->store ?? null)) {
            $dataArray['store'] = $data->store;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PublicationResponse::class => false];
    }
}