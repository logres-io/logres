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
class TargetNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Target::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Target::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Target();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Target::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dataOnly', $data) && \is_int($data['dataOnly'])) {
            $data['dataOnly'] = (bool) $data['dataOnly'];
        }
        if (\array_key_exists('wrapNonJson', $data) && \is_int($data['wrapNonJson'])) {
            $data['wrapNonJson'] = (bool) $data['wrapNonJson'];
        }
        if (\array_key_exists('batchSize', $data) && $data['batchSize'] !== null) {
            $object->batchSize = $data['batchSize'];
        }
        elseif (\array_key_exists('batchSize', $data)) {
            $object->batchSize = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('connection', $data) && $data['connection'] !== null) {
            $object->connection = $data['connection'];
        }
        elseif (\array_key_exists('connection', $data)) {
            $object->connection = null;
        }
        if (\array_key_exists('dataOnly', $data) && $data['dataOnly'] !== null) {
            $object->dataOnly = $data['dataOnly'];
        }
        elseif (\array_key_exists('dataOnly', $data)) {
            $object->dataOnly = null;
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
        }
        if (\array_key_exists('pool', $data) && $data['pool'] !== null) {
            $object->pool = $data['pool'];
        }
        elseif (\array_key_exists('pool', $data)) {
            $object->pool = null;
        }
        if (\array_key_exists('serviceAccount', $data) && $data['serviceAccount'] !== null) {
            $object->serviceAccount = $data['serviceAccount'];
        }
        elseif (\array_key_exists('serviceAccount', $data)) {
            $object->serviceAccount = null;
        }
        if (\array_key_exists('targetUrl', $data) && $data['targetUrl'] !== null) {
            $object->targetUrl = $data['targetUrl'];
        }
        elseif (\array_key_exists('targetUrl', $data)) {
            $object->targetUrl = null;
        }
        if (\array_key_exists('wrapNonJson', $data) && $data['wrapNonJson'] !== null) {
            $object->wrapNonJson = $data['wrapNonJson'];
        }
        elseif (\array_key_exists('wrapNonJson', $data)) {
            $object->wrapNonJson = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->batchSize ?? null)) {
            $dataArray['batchSize'] = $data->batchSize;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('connection', get_object_vars($data)) && null !== ($data->connection ?? null)) {
            $dataArray['connection'] = $data->connection;
        }
        if (array_key_exists('dataOnly', get_object_vars($data)) && null !== ($data->dataOnly ?? null)) {
            $dataArray['dataOnly'] = $data->dataOnly;
        }
        if (array_key_exists('kind', get_object_vars($data)) && null !== ($data->kind ?? null)) {
            $dataArray['kind'] = $data->kind;
        }
        if (array_key_exists('mode', get_object_vars($data)) && null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (array_key_exists('pool', get_object_vars($data)) && null !== ($data->pool ?? null)) {
            $dataArray['pool'] = $data->pool;
        }
        if (array_key_exists('serviceAccount', get_object_vars($data)) && null !== ($data->serviceAccount ?? null)) {
            $dataArray['serviceAccount'] = $data->serviceAccount;
        }
        if (array_key_exists('targetUrl', get_object_vars($data)) && null !== ($data->targetUrl ?? null)) {
            $dataArray['targetUrl'] = $data->targetUrl;
        }
        if (array_key_exists('wrapNonJson', get_object_vars($data)) && null !== ($data->wrapNonJson ?? null)) {
            $dataArray['wrapNonJson'] = $data->wrapNonJson;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\Target::class => false];
    }
}