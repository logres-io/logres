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
class IngestionVersionResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionVersionResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionVersionResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionVersionResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionVersionResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('draft', $data) && \is_int($data['draft'])) {
            $data['draft'] = (bool) $data['draft'];
        }
        if (\array_key_exists('keepFailedPayloads', $data) && \is_int($data['keepFailedPayloads'])) {
            $data['keepFailedPayloads'] = (bool) $data['keepFailedPayloads'];
        }
        if (\array_key_exists('live', $data) && \is_int($data['live'])) {
            $data['live'] = (bool) $data['live'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('appliedFrom', $data) && $data['appliedFrom'] !== null) {
            $object->appliedFrom = $data['appliedFrom'];
        }
        elseif (\array_key_exists('appliedFrom', $data)) {
            $object->appliedFrom = null;
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
        }
        if (\array_key_exists('createdBy', $data) && $data['createdBy'] !== null) {
            $object->createdBy = $data['createdBy'];
        }
        elseif (\array_key_exists('createdBy', $data)) {
            $object->createdBy = null;
        }
        if (\array_key_exists('digest', $data) && $data['digest'] !== null) {
            $object->digest = $data['digest'];
        }
        elseif (\array_key_exists('digest', $data)) {
            $object->digest = null;
        }
        if (\array_key_exists('draft', $data) && $data['draft'] !== null) {
            $object->draft = $data['draft'];
        }
        elseif (\array_key_exists('draft', $data)) {
            $object->draft = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('keepFailedPayloads', $data) && $data['keepFailedPayloads'] !== null) {
            $object->keepFailedPayloads = $data['keepFailedPayloads'];
        }
        elseif (\array_key_exists('keepFailedPayloads', $data)) {
            $object->keepFailedPayloads = null;
        }
        if (\array_key_exists('live', $data) && $data['live'] !== null) {
            $object->live = $data['live'];
        }
        elseif (\array_key_exists('live', $data)) {
            $object->live = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('note', $data) && $data['note'] !== null) {
            $object->note = $data['note'];
        }
        elseif (\array_key_exists('note', $data)) {
            $object->note = null;
        }
        if (\array_key_exists('save', $data) && $data['save'] !== null) {
            $object->save = $this->denormalizer->denormalize($data['save'], \Logres\Generated\Model\IngestionSaveOutcome::class, 'json', $context);
        }
        elseif (\array_key_exists('save', $data)) {
            $object->save = null;
        }
        if (\array_key_exists('signatureVerification', $data) && $data['signatureVerification'] !== null) {
            $object->signatureVerification = $this->denormalizer->denormalize($data['signatureVerification'], \Logres\Generated\Model\SignatureVerification::class, 'json', $context);
        }
        elseif (\array_key_exists('signatureVerification', $data)) {
            $object->signatureVerification = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
        }
        if (\array_key_exists('split', $data) && $data['split'] !== null) {
            $object->split = $data['split'];
        }
        elseif (\array_key_exists('split', $data)) {
            $object->split = null;
        }
        if (\array_key_exists('target', $data) && $data['target'] !== null) {
            $object->target = $this->denormalizer->denormalize($data['target'], \Logres\Generated\Model\Target::class, 'json', $context);
        }
        elseif (\array_key_exists('target', $data)) {
            $object->target = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        if (\array_key_exists('warnings', $data) && $data['warnings'] !== null) {
            $values = [];
            foreach ($data['warnings'] as $value) {
                $values[] = $value;
            }
            $object->warnings = $values;
        }
        elseif (\array_key_exists('warnings', $data)) {
            $object->warnings = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('appliedFrom', get_object_vars($data)) && null !== ($data->appliedFrom ?? null)) {
            $dataArray['appliedFrom'] = $data->appliedFrom;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('createdBy', get_object_vars($data)) && null !== ($data->createdBy ?? null)) {
            $dataArray['createdBy'] = $data->createdBy;
        }
        if (array_key_exists('digest', get_object_vars($data)) && null !== ($data->digest ?? null)) {
            $dataArray['digest'] = $data->digest;
        }
        if (null !== ($data->draft ?? null)) {
            $dataArray['draft'] = $data->draft;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('keepFailedPayloads', get_object_vars($data)) && null !== ($data->keepFailedPayloads ?? null)) {
            $dataArray['keepFailedPayloads'] = $data->keepFailedPayloads;
        }
        if (null !== ($data->live ?? null)) {
            $dataArray['live'] = $data->live;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('note', get_object_vars($data)) && null !== ($data->note ?? null)) {
            $dataArray['note'] = $data->note;
        }
        if (array_key_exists('save', get_object_vars($data)) && null !== ($data->save ?? null)) {
            $normalized = $this->normalizer->normalize($data->save, 'json', $context);
            $dataArray['save'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('signatureVerification', get_object_vars($data)) && null !== ($data->signatureVerification ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->signatureVerification, 'json', $context);
            $dataArray['signatureVerification'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (null !== ($data->split ?? null)) {
            $dataArray['split'] = $data->split;
        }
        if (null !== ($data->target ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->target, 'json', $context);
            $dataArray['target'] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        if (array_key_exists('warnings', get_object_vars($data)) && null !== ($data->warnings ?? null)) {
            $values = [];
            foreach ($data->warnings as $value) {
                $values[] = $value;
            }
            $dataArray['warnings'] = $values;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionVersionResponse::class => false];
    }
}