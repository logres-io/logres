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
class PollRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PollRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PollRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PollRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PollRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('builtinKinds', $data) && $data['builtinKinds'] !== null) {
            $values = [];
            foreach ($data['builtinKinds'] as $value) {
                $values[] = $value;
            }
            $object->builtinKinds = $values;
            unset($data['builtinKinds']);
        }
        elseif (\array_key_exists('builtinKinds', $data)) {
            $object->builtinKinds = null;
            unset($data['builtinKinds']);
        }
        if (\array_key_exists('contractVersion', $data) && $data['contractVersion'] !== null) {
            $object->contractVersion = $data['contractVersion'];
            unset($data['contractVersion']);
        }
        elseif (\array_key_exists('contractVersion', $data)) {
            $object->contractVersion = null;
            unset($data['contractVersion']);
        }
        if (\array_key_exists('instanceId', $data) && $data['instanceId'] !== null) {
            $object->instanceId = $data['instanceId'];
            unset($data['instanceId']);
        }
        elseif (\array_key_exists('instanceId', $data)) {
            $object->instanceId = null;
            unset($data['instanceId']);
        }
        if (\array_key_exists('kinds', $data) && $data['kinds'] !== null) {
            $values_1 = [];
            foreach ($data['kinds'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\RuntimeKind::class, 'json', $context);
            }
            $object->kinds = $values_1;
            unset($data['kinds']);
        }
        elseif (\array_key_exists('kinds', $data)) {
            $object->kinds = null;
            unset($data['kinds']);
        }
        if (\array_key_exists('runtimeId', $data) && $data['runtimeId'] !== null) {
            $object->runtimeId = $data['runtimeId'];
            unset($data['runtimeId']);
        }
        elseif (\array_key_exists('runtimeId', $data)) {
            $object->runtimeId = null;
            unset($data['runtimeId']);
        }
        if (\array_key_exists('url', $data) && $data['url'] !== null) {
            $object->url = $data['url'];
            unset($data['url']);
        }
        elseif (\array_key_exists('url', $data)) {
            $object->url = null;
            unset($data['url']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('builtinKinds', get_object_vars($data)) && null !== ($data->builtinKinds ?? null)) {
            $values = [];
            foreach ($data->builtinKinds as $value) {
                $values[] = $value;
            }
            $dataArray['builtinKinds'] = $values;
        }
        if (null !== ($data->contractVersion ?? null)) {
            $dataArray['contractVersion'] = $data->contractVersion;
        }
        if (array_key_exists('instanceId', get_object_vars($data)) && null !== ($data->instanceId ?? null)) {
            $dataArray['instanceId'] = $data->instanceId;
        }
        if (array_key_exists('kinds', get_object_vars($data)) && null !== ($data->kinds ?? null)) {
            $values_1 = [];
            foreach ($data->kinds as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['kinds'] = $values_1;
        }
        if (null !== ($data->runtimeId ?? null)) {
            $dataArray['runtimeId'] = $data->runtimeId;
        }
        if (array_key_exists('url', get_object_vars($data)) && null !== ($data->url ?? null)) {
            $dataArray['url'] = $data->url;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PollRequest::class => false];
    }
}