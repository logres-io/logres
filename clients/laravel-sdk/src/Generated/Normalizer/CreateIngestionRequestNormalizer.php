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
class CreateIngestionRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateIngestionRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateIngestionRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateIngestionRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateIngestionRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('live', $data) && \is_int($data['live'])) {
            $data['live'] = (bool) $data['live'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('application', $data) && $data['application'] !== null) {
            $object->application = $data['application'];
            unset($data['application']);
        }
        elseif (\array_key_exists('application', $data)) {
            $object->application = null;
            unset($data['application']);
        }
        if (\array_key_exists('client', $data) && $data['client'] !== null) {
            $object->client = $data['client'];
            unset($data['client']);
        }
        elseif (\array_key_exists('client', $data)) {
            $object->client = null;
            unset($data['client']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('keepFailedPayloads', $data) && $data['keepFailedPayloads'] !== null) {
            $object->keepFailedPayloads = $data['keepFailedPayloads'];
            unset($data['keepFailedPayloads']);
        }
        elseif (\array_key_exists('keepFailedPayloads', $data)) {
            $object->keepFailedPayloads = null;
            unset($data['keepFailedPayloads']);
        }
        if (\array_key_exists('live', $data) && $data['live'] !== null) {
            $object->live = $data['live'];
            unset($data['live']);
        }
        elseif (\array_key_exists('live', $data)) {
            $object->live = null;
            unset($data['live']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('note', $data) && $data['note'] !== null) {
            $object->note = $data['note'];
            unset($data['note']);
        }
        elseif (\array_key_exists('note', $data)) {
            $object->note = null;
            unset($data['note']);
        }
        if (\array_key_exists('signatureVerification', $data) && $data['signatureVerification'] !== null) {
            $object->signatureVerification = $this->denormalizer->denormalize($data['signatureVerification'], \Logres\Generated\Model\SignatureVerification::class, 'json', $context);
            unset($data['signatureVerification']);
        }
        elseif (\array_key_exists('signatureVerification', $data)) {
            $object->signatureVerification = null;
            unset($data['signatureVerification']);
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
            unset($data['source']);
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
            unset($data['source']);
        }
        if (\array_key_exists('split', $data) && $data['split'] !== null) {
            $object->split = $data['split'];
            unset($data['split']);
        }
        elseif (\array_key_exists('split', $data)) {
            $object->split = null;
            unset($data['split']);
        }
        if (\array_key_exists('target', $data) && $data['target'] !== null) {
            $object->target = $this->denormalizer->denormalize($data['target'], \Logres\Generated\Model\Target::class, 'json', $context);
            unset($data['target']);
        }
        elseif (\array_key_exists('target', $data)) {
            $object->target = null;
            unset($data['target']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->application ?? null)) {
            $dataArray['application'] = $data->application;
        }
        if (null !== ($data->client ?? null)) {
            $dataArray['client'] = $data->client;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('keepFailedPayloads', get_object_vars($data)) && null !== ($data->keepFailedPayloads ?? null)) {
            $dataArray['keepFailedPayloads'] = $data->keepFailedPayloads;
        }
        if (array_key_exists('live', get_object_vars($data)) && null !== ($data->live ?? null)) {
            $dataArray['live'] = $data->live;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('note', get_object_vars($data)) && null !== ($data->note ?? null)) {
            $dataArray['note'] = $data->note;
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
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateIngestionRequest::class => false];
    }
}