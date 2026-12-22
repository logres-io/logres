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
class RuntimeIngestionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RuntimeIngestion::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RuntimeIngestion::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RuntimeIngestion();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RuntimeIngestion::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('keepFailedPayloads', $data) && \is_int($data['keepFailedPayloads'])) {
            $data['keepFailedPayloads'] = (bool) $data['keepFailedPayloads'];
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('clientIdentifier', $data) && $data['clientIdentifier'] !== null) {
            $object->clientIdentifier = $data['clientIdentifier'];
        }
        elseif (\array_key_exists('clientIdentifier', $data)) {
            $object->clientIdentifier = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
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
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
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
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->clientIdentifier ?? null)) {
            $dataArray['clientIdentifier'] = $data->clientIdentifier;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->keepFailedPayloads ?? null)) {
            $dataArray['keepFailedPayloads'] = $data->keepFailedPayloads;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('signatureVerification', get_object_vars($data)) && null !== ($data->signatureVerification ?? null)) {
            $normalized = $this->normalizer->normalize($data->signatureVerification, 'json', $context);
            $dataArray['signatureVerification'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (null !== ($data->split ?? null)) {
            $dataArray['split'] = $data->split;
        }
        if (null !== ($data->target ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->target, 'json', $context);
            $dataArray['target'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RuntimeIngestion::class => false];
    }
}