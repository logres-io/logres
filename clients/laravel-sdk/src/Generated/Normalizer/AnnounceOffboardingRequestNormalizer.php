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
class AnnounceOffboardingRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AnnounceOffboardingRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AnnounceOffboardingRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AnnounceOffboardingRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AnnounceOffboardingRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('offboardDate', $data) && $data['offboardDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['offboardDate']);
            if (false === $date) {
                if (is_string($data['offboardDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['offboardDate'])) {
                    try {
                        $date = new \DateTime($data['offboardDate']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['offboardDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['offboardDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->offboardDate = $date;
            unset($data['offboardDate']);
        }
        elseif (\array_key_exists('offboardDate', $data)) {
            $object->offboardDate = null;
            unset($data['offboardDate']);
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
        if (array_key_exists('applicationIds', get_object_vars($data)) && null !== ($data->applicationIds ?? null)) {
            $values = [];
            foreach ($data->applicationIds as $value) {
                $values[] = $value;
            }
            $dataArray['applicationIds'] = $values;
        }
        if (null !== ($data->offboardDate ?? null)) {
            $dataArray['offboardDate'] = $data->offboardDate->format('000000' === $data->offboardDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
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
        return [\Logres\Generated\Model\AnnounceOffboardingRequest::class => false];
    }
}