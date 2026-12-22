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
class PutRouteRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PutRouteRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PutRouteRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PutRouteRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PutRouteRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('alias', $data) && $data['alias'] !== null) {
            $object->alias = $data['alias'];
            unset($data['alias']);
        }
        elseif (\array_key_exists('alias', $data)) {
            $object->alias = null;
            unset($data['alias']);
        }
        if (\array_key_exists('aliasPrefixes', $data) && $data['aliasPrefixes'] !== null) {
            $values = [];
            foreach ($data['aliasPrefixes'] as $value) {
                $values[] = $value;
            }
            $object->aliasPrefixes = $values;
            unset($data['aliasPrefixes']);
        }
        elseif (\array_key_exists('aliasPrefixes', $data)) {
            $object->aliasPrefixes = null;
            unset($data['aliasPrefixes']);
        }
        if (\array_key_exists('hostname', $data) && $data['hostname'] !== null) {
            $object->hostname = $data['hostname'];
            unset($data['hostname']);
        }
        elseif (\array_key_exists('hostname', $data)) {
            $object->hostname = null;
            unset($data['hostname']);
        }
        if (\array_key_exists('pathPrefix', $data) && $data['pathPrefix'] !== null) {
            $object->pathPrefix = $data['pathPrefix'];
            unset($data['pathPrefix']);
        }
        elseif (\array_key_exists('pathPrefix', $data)) {
            $object->pathPrefix = null;
            unset($data['pathPrefix']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('alias', get_object_vars($data)) && null !== ($data->alias ?? null)) {
            $dataArray['alias'] = $data->alias;
        }
        if (array_key_exists('aliasPrefixes', get_object_vars($data)) && null !== ($data->aliasPrefixes ?? null)) {
            $values = [];
            foreach ($data->aliasPrefixes as $value) {
                $values[] = $value;
            }
            $dataArray['aliasPrefixes'] = $values;
        }
        if (null !== ($data->hostname ?? null)) {
            $dataArray['hostname'] = $data->hostname;
        }
        if (null !== ($data->pathPrefix ?? null)) {
            $dataArray['pathPrefix'] = $data->pathPrefix;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PutRouteRequest::class => false];
    }
}