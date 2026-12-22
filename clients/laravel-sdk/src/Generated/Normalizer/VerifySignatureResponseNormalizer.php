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
class VerifySignatureResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\VerifySignatureResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\VerifySignatureResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\VerifySignatureResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\VerifySignatureResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hybrid', $data) && \is_int($data['hybrid'])) {
            $data['hybrid'] = (bool) $data['hybrid'];
        }
        if (\array_key_exists('valid', $data) && \is_int($data['valid'])) {
            $data['valid'] = (bool) $data['valid'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('algorithms', $data) && $data['algorithms'] !== null) {
            $values = [];
            foreach ($data['algorithms'] as $value) {
                $values[] = $value;
            }
            $object->algorithms = $values;
        }
        elseif (\array_key_exists('algorithms', $data)) {
            $object->algorithms = null;
        }
        if (\array_key_exists('contentBase64', $data) && $data['contentBase64'] !== null) {
            $object->contentBase64 = $data['contentBase64'];
        }
        elseif (\array_key_exists('contentBase64', $data)) {
            $object->contentBase64 = null;
        }
        if (\array_key_exists('format', $data) && $data['format'] !== null) {
            $object->format = $data['format'];
        }
        elseif (\array_key_exists('format', $data)) {
            $object->format = null;
        }
        if (\array_key_exists('hybrid', $data) && $data['hybrid'] !== null) {
            $object->hybrid = $data['hybrid'];
        }
        elseif (\array_key_exists('hybrid', $data)) {
            $object->hybrid = null;
        }
        if (\array_key_exists('signerIdentity', $data) && $data['signerIdentity'] !== null) {
            $object->signerIdentity = $data['signerIdentity'];
        }
        elseif (\array_key_exists('signerIdentity', $data)) {
            $object->signerIdentity = null;
        }
        if (\array_key_exists('valid', $data) && $data['valid'] !== null) {
            $object->valid = $data['valid'];
        }
        elseif (\array_key_exists('valid', $data)) {
            $object->valid = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('algorithms', get_object_vars($data)) && null !== ($data->algorithms ?? null)) {
            $values = [];
            foreach ($data->algorithms as $value) {
                $values[] = $value;
            }
            $dataArray['algorithms'] = $values;
        }
        if (array_key_exists('contentBase64', get_object_vars($data)) && null !== ($data->contentBase64 ?? null)) {
            $dataArray['contentBase64'] = $data->contentBase64;
        }
        if (null !== ($data->format ?? null)) {
            $dataArray['format'] = $data->format;
        }
        if (array_key_exists('hybrid', get_object_vars($data)) && null !== ($data->hybrid ?? null)) {
            $dataArray['hybrid'] = $data->hybrid;
        }
        if (array_key_exists('signerIdentity', get_object_vars($data)) && null !== ($data->signerIdentity ?? null)) {
            $dataArray['signerIdentity'] = $data->signerIdentity;
        }
        if (null !== ($data->valid ?? null)) {
            $dataArray['valid'] = $data->valid;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\VerifySignatureResponse::class => false];
    }
}