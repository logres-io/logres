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
class CreateEnrolmentCodeRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateEnrolmentCodeRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateEnrolmentCodeRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateEnrolmentCodeRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateEnrolmentCodeRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('appCodes', $data) && $data['appCodes'] !== null) {
            $values = [];
            foreach ($data['appCodes'] as $value) {
                $values[] = $value;
            }
            $object->appCodes = $values;
            unset($data['appCodes']);
        }
        elseif (\array_key_exists('appCodes', $data)) {
            $object->appCodes = null;
            unset($data['appCodes']);
        }
        if (\array_key_exists('assignedWorkerId', $data) && $data['assignedWorkerId'] !== null) {
            $object->assignedWorkerId = $data['assignedWorkerId'];
            unset($data['assignedWorkerId']);
        }
        elseif (\array_key_exists('assignedWorkerId', $data)) {
            $object->assignedWorkerId = null;
            unset($data['assignedWorkerId']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('label', $data) && $data['label'] !== null) {
            $object->label = $data['label'];
            unset($data['label']);
        }
        elseif (\array_key_exists('label', $data)) {
            $object->label = null;
            unset($data['label']);
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
            unset($data['mode']);
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
            unset($data['mode']);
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
        if (null !== ($data->appCodes ?? null)) {
            $values = [];
            foreach ($data->appCodes as $value) {
                $values[] = $value;
            }
            $dataArray['appCodes'] = $values;
        }
        if (array_key_exists('assignedWorkerId', get_object_vars($data)) && null !== ($data->assignedWorkerId ?? null)) {
            $dataArray['assignedWorkerId'] = $data->assignedWorkerId;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('label', get_object_vars($data)) && null !== ($data->label ?? null)) {
            $dataArray['label'] = $data->label;
        }
        if (null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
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
        return [\Logres\Generated\Model\CreateEnrolmentCodeRequest::class => false];
    }
}