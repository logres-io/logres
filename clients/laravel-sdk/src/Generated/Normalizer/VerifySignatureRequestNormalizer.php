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
class VerifySignatureRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\VerifySignatureRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\VerifySignatureRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\VerifySignatureRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\VerifySignatureRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('filename', $data) && $data['filename'] !== null) {
            $object->filename = $data['filename'];
            unset($data['filename']);
        }
        elseif (\array_key_exists('filename', $data)) {
            $object->filename = null;
            unset($data['filename']);
        }
        if (\array_key_exists('payloadBase64', $data) && $data['payloadBase64'] !== null) {
            $object->payloadBase64 = $data['payloadBase64'];
            unset($data['payloadBase64']);
        }
        elseif (\array_key_exists('payloadBase64', $data)) {
            $object->payloadBase64 = null;
            unset($data['payloadBase64']);
        }
        if (\array_key_exists('signatureBase64', $data) && $data['signatureBase64'] !== null) {
            $object->signatureBase64 = $data['signatureBase64'];
            unset($data['signatureBase64']);
        }
        elseif (\array_key_exists('signatureBase64', $data)) {
            $object->signatureBase64 = null;
            unset($data['signatureBase64']);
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
        if (array_key_exists('filename', get_object_vars($data)) && null !== ($data->filename ?? null)) {
            $dataArray['filename'] = $data->filename;
        }
        if (null !== ($data->payloadBase64 ?? null)) {
            $dataArray['payloadBase64'] = $data->payloadBase64;
        }
        if (array_key_exists('signatureBase64', get_object_vars($data)) && null !== ($data->signatureBase64 ?? null)) {
            $dataArray['signatureBase64'] = $data->signatureBase64;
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
        return [\Logres\Generated\Model\VerifySignatureRequest::class => false];
    }
}