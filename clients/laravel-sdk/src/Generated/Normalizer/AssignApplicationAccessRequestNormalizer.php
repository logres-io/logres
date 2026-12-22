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
class AssignApplicationAccessRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AssignApplicationAccessRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AssignApplicationAccessRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AssignApplicationAccessRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AssignApplicationAccessRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('allApplications', $data) && \is_int($data['allApplications'])) {
            $data['allApplications'] = (bool) $data['allApplications'];
        }
        if (\array_key_exists('confirmSelfRestriction', $data) && \is_int($data['confirmSelfRestriction'])) {
            $data['confirmSelfRestriction'] = (bool) $data['confirmSelfRestriction'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('allApplications', $data) && $data['allApplications'] !== null) {
            $object->allApplications = $data['allApplications'];
            unset($data['allApplications']);
        }
        elseif (\array_key_exists('allApplications', $data)) {
            $object->allApplications = null;
            unset($data['allApplications']);
        }
        if (\array_key_exists('applicationIds', $data) && $data['applicationIds'] !== null) {
            $values = [];
            foreach ($data['applicationIds'] as $value) {
                $values[] = $value;
            }
            $object->applicationIds = $values;
            unset($data['applicationIds']);
        }
        elseif (\array_key_exists('applicationIds', $data)) {
            $object->applicationIds = null;
            unset($data['applicationIds']);
        }
        if (\array_key_exists('confirmSelfRestriction', $data) && $data['confirmSelfRestriction'] !== null) {
            $object->confirmSelfRestriction = $data['confirmSelfRestriction'];
            unset($data['confirmSelfRestriction']);
        }
        elseif (\array_key_exists('confirmSelfRestriction', $data)) {
            $object->confirmSelfRestriction = null;
            unset($data['confirmSelfRestriction']);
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
        if (array_key_exists('allApplications', get_object_vars($data)) && null !== ($data->allApplications ?? null)) {
            $dataArray['allApplications'] = $data->allApplications;
        }
        if (null !== ($data->applicationIds ?? null)) {
            $values = [];
            foreach ($data->applicationIds as $value) {
                $values[] = $value;
            }
            $dataArray['applicationIds'] = $values;
        }
        if (array_key_exists('confirmSelfRestriction', get_object_vars($data)) && null !== ($data->confirmSelfRestriction ?? null)) {
            $dataArray['confirmSelfRestriction'] = $data->confirmSelfRestriction;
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
        return [\Logres\Generated\Model\AssignApplicationAccessRequest::class => false];
    }
}