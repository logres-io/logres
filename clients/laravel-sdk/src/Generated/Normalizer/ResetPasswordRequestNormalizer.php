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
class ResetPasswordRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ResetPasswordRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ResetPasswordRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ResetPasswordRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ResetPasswordRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enforcePasswordComplexity', $data) && \is_int($data['enforcePasswordComplexity'])) {
            $data['enforcePasswordComplexity'] = (bool) $data['enforcePasswordComplexity'];
        }
        if (\array_key_exists('generatePassword', $data) && \is_int($data['generatePassword'])) {
            $data['generatePassword'] = (bool) $data['generatePassword'];
        }
        if (\array_key_exists('requirePasswordChange', $data) && \is_int($data['requirePasswordChange'])) {
            $data['requirePasswordChange'] = (bool) $data['requirePasswordChange'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('enforcePasswordComplexity', $data) && $data['enforcePasswordComplexity'] !== null) {
            $object->enforcePasswordComplexity = $data['enforcePasswordComplexity'];
            unset($data['enforcePasswordComplexity']);
        }
        elseif (\array_key_exists('enforcePasswordComplexity', $data)) {
            $object->enforcePasswordComplexity = null;
            unset($data['enforcePasswordComplexity']);
        }
        if (\array_key_exists('generatePassword', $data) && $data['generatePassword'] !== null) {
            $object->generatePassword = $data['generatePassword'];
            unset($data['generatePassword']);
        }
        elseif (\array_key_exists('generatePassword', $data)) {
            $object->generatePassword = null;
            unset($data['generatePassword']);
        }
        if (\array_key_exists('newPassword', $data) && $data['newPassword'] !== null) {
            $object->newPassword = $data['newPassword'];
            unset($data['newPassword']);
        }
        elseif (\array_key_exists('newPassword', $data)) {
            $object->newPassword = null;
            unset($data['newPassword']);
        }
        if (\array_key_exists('requirePasswordChange', $data) && $data['requirePasswordChange'] !== null) {
            $object->requirePasswordChange = $data['requirePasswordChange'];
            unset($data['requirePasswordChange']);
        }
        elseif (\array_key_exists('requirePasswordChange', $data)) {
            $object->requirePasswordChange = null;
            unset($data['requirePasswordChange']);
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
        if (array_key_exists('enforcePasswordComplexity', get_object_vars($data)) && null !== ($data->enforcePasswordComplexity ?? null)) {
            $dataArray['enforcePasswordComplexity'] = $data->enforcePasswordComplexity;
        }
        if (array_key_exists('generatePassword', get_object_vars($data)) && null !== ($data->generatePassword ?? null)) {
            $dataArray['generatePassword'] = $data->generatePassword;
        }
        if (array_key_exists('newPassword', get_object_vars($data)) && null !== ($data->newPassword ?? null)) {
            $dataArray['newPassword'] = $data->newPassword;
        }
        if (array_key_exists('requirePasswordChange', get_object_vars($data)) && null !== ($data->requirePasswordChange ?? null)) {
            $dataArray['requirePasswordChange'] = $data->requirePasswordChange;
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
        return [\Logres\Generated\Model\ResetPasswordRequest::class => false];
    }
}