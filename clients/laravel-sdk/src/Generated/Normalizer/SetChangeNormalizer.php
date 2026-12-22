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
class SetChangeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SetChange::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SetChange::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SetChange();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SetChange::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('action', $data) && $data['action'] !== null) {
            $object->action = $data['action'];
        }
        elseif (\array_key_exists('action', $data)) {
            $object->action = null;
        }
        if (\array_key_exists('application', $data) && $data['application'] !== null) {
            $object->application = $data['application'];
        }
        elseif (\array_key_exists('application', $data)) {
            $object->application = null;
        }
        if (\array_key_exists('changed', $data) && $data['changed'] !== null) {
            $values = [];
            foreach ($data['changed'] as $value) {
                $values[] = $value;
            }
            $object->changed = $values;
        }
        elseif (\array_key_exists('changed', $data)) {
            $object->changed = null;
        }
        if (\array_key_exists('client', $data) && $data['client'] !== null) {
            $object->client = $data['client'];
        }
        elseif (\array_key_exists('client', $data)) {
            $object->client = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('ingestionId', $data) && $data['ingestionId'] !== null) {
            $object->ingestionId = $data['ingestionId'];
        }
        elseif (\array_key_exists('ingestionId', $data)) {
            $object->ingestionId = null;
        }
        if (\array_key_exists('warnings', $data) && $data['warnings'] !== null) {
            $values_1 = [];
            foreach ($data['warnings'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->warnings = $values_1;
        }
        elseif (\array_key_exists('warnings', $data)) {
            $object->warnings = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->action ?? null)) {
            $dataArray['action'] = $data->action;
        }
        if (null !== ($data->application ?? null)) {
            $dataArray['application'] = $data->application;
        }
        if (null !== ($data->changed ?? null)) {
            $values = [];
            foreach ($data->changed as $value) {
                $values[] = $value;
            }
            $dataArray['changed'] = $values;
        }
        if (null !== ($data->client ?? null)) {
            $dataArray['client'] = $data->client;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('ingestionId', get_object_vars($data)) && null !== ($data->ingestionId ?? null)) {
            $dataArray['ingestionId'] = $data->ingestionId;
        }
        if (array_key_exists('warnings', get_object_vars($data)) && null !== ($data->warnings ?? null)) {
            $values_1 = [];
            foreach ($data->warnings as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['warnings'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SetChange::class => false];
    }
}