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
class CreateApplicationRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateApplicationRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateApplicationRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateApplicationRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateApplicationRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('defaultBaseUrl', $data) && $data['defaultBaseUrl'] !== null) {
            $object->defaultBaseUrl = $data['defaultBaseUrl'];
            unset($data['defaultBaseUrl']);
        }
        elseif (\array_key_exists('defaultBaseUrl', $data)) {
            $object->defaultBaseUrl = null;
            unset($data['defaultBaseUrl']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('iconUrl', $data) && $data['iconUrl'] !== null) {
            $object->iconUrl = $data['iconUrl'];
            unset($data['iconUrl']);
        }
        elseif (\array_key_exists('iconUrl', $data)) {
            $object->iconUrl = null;
            unset($data['iconUrl']);
        }
        if (\array_key_exists('logo', $data) && $data['logo'] !== null) {
            $object->logo = $data['logo'];
            unset($data['logo']);
        }
        elseif (\array_key_exists('logo', $data)) {
            $object->logo = null;
            unset($data['logo']);
        }
        if (\array_key_exists('logoMimeType', $data) && $data['logoMimeType'] !== null) {
            $object->logoMimeType = $data['logoMimeType'];
            unset($data['logoMimeType']);
        }
        elseif (\array_key_exists('logoMimeType', $data)) {
            $object->logoMimeType = null;
            unset($data['logoMimeType']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
            unset($data['type']);
        }
        if (\array_key_exists('website', $data) && $data['website'] !== null) {
            $object->website = $data['website'];
            unset($data['website']);
        }
        elseif (\array_key_exists('website', $data)) {
            $object->website = null;
            unset($data['website']);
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
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('defaultBaseUrl', get_object_vars($data)) && null !== ($data->defaultBaseUrl ?? null)) {
            $dataArray['defaultBaseUrl'] = $data->defaultBaseUrl;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('iconUrl', get_object_vars($data)) && null !== ($data->iconUrl ?? null)) {
            $dataArray['iconUrl'] = $data->iconUrl;
        }
        if (array_key_exists('logo', get_object_vars($data)) && null !== ($data->logo ?? null)) {
            $dataArray['logo'] = $data->logo;
        }
        if (array_key_exists('logoMimeType', get_object_vars($data)) && null !== ($data->logoMimeType ?? null)) {
            $dataArray['logoMimeType'] = $data->logoMimeType;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        if (array_key_exists('website', get_object_vars($data)) && null !== ($data->website ?? null)) {
            $dataArray['website'] = $data->website;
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
        return [\Logres\Generated\Model\CreateApplicationRequest::class => false];
    }
}