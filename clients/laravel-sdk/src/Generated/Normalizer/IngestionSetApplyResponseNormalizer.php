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
class IngestionSetApplyResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionSetApplyResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionSetApplyResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionSetApplyResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionSetApplyResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('appliedAt', $data) && $data['appliedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['appliedAt']);
            if (false === $date) {
                if (is_string($data['appliedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['appliedAt'])) {
                    try {
                        $date = new \DateTime($data['appliedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['appliedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['appliedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->appliedAt = $date;
        }
        elseif (\array_key_exists('appliedAt', $data)) {
            $object->appliedAt = null;
        }
        if (\array_key_exists('appliedBy', $data) && $data['appliedBy'] !== null) {
            $object->appliedBy = $data['appliedBy'];
        }
        elseif (\array_key_exists('appliedBy', $data)) {
            $object->appliedBy = null;
        }
        if (\array_key_exists('changes', $data) && $data['changes'] !== null) {
            $values = [];
            foreach ($data['changes'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\SetChange::class, 'json', $context);
            }
            $object->changes = $values;
        }
        elseif (\array_key_exists('changes', $data)) {
            $object->changes = null;
        }
        if (\array_key_exists('files', $data) && $data['files'] !== null) {
            $object->files = $data['files'];
        }
        elseif (\array_key_exists('files', $data)) {
            $object->files = null;
        }
        if (\array_key_exists('goingBackTo', $data) && $data['goingBackTo'] !== null) {
            $object->goingBackTo = $data['goingBackTo'];
        }
        elseif (\array_key_exists('goingBackTo', $data)) {
            $object->goingBackTo = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('items', $data) && $data['items'] !== null) {
            $object->items = $data['items'];
        }
        elseif (\array_key_exists('items', $data)) {
            $object->items = null;
        }
        if (\array_key_exists('set', $data) && $data['set'] !== null) {
            $object->set = $data['set'];
        }
        elseif (\array_key_exists('set', $data)) {
            $object->set = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->appliedAt ?? null)) {
            $dataArray['appliedAt'] = $data->appliedAt->format('000000' === $data->appliedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('appliedBy', get_object_vars($data)) && null !== ($data->appliedBy ?? null)) {
            $dataArray['appliedBy'] = $data->appliedBy;
        }
        if (null !== ($data->changes ?? null)) {
            $values = [];
            foreach ($data->changes as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['changes'] = $values;
        }
        if (null !== ($data->files ?? null)) {
            $dataArray['files'] = $data->files;
        }
        if (array_key_exists('goingBackTo', get_object_vars($data)) && null !== ($data->goingBackTo ?? null)) {
            $dataArray['goingBackTo'] = $data->goingBackTo;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->items ?? null)) {
            $dataArray['items'] = $data->items;
        }
        if (null !== ($data->set ?? null)) {
            $dataArray['set'] = $data->set;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionSetApplyResponse::class => false];
    }
}