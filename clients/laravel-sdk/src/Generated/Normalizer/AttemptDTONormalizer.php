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
class AttemptDTONormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AttemptDTO::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AttemptDTO::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AttemptDTO();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AttemptDTO::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('success', $data) && \is_int($data['success'])) {
            $data['success'] = (bool) $data['success'];
        }
        if (\array_key_exists('attemptNumber', $data) && $data['attemptNumber'] !== null) {
            $object->attemptNumber = $data['attemptNumber'];
        }
        elseif (\array_key_exists('attemptNumber', $data)) {
            $object->attemptNumber = null;
        }
        if (\array_key_exists('attemptedAt', $data) && $data['attemptedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['attemptedAt']);
            if (false === $date) {
                if (is_string($data['attemptedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['attemptedAt'])) {
                    try {
                        $date = new \DateTime($data['attemptedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['attemptedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['attemptedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->attemptedAt = $date;
        }
        elseif (\array_key_exists('attemptedAt', $data)) {
            $object->attemptedAt = null;
        }
        if (\array_key_exists('completedAt', $data) && $data['completedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['completedAt']);
            if (false === $date_1) {
                if (is_string($data['completedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['completedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['completedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['completedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['completedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->completedAt = $date_1;
        }
        elseif (\array_key_exists('completedAt', $data)) {
            $object->completedAt = null;
        }
        if (\array_key_exists('durationMillis', $data) && $data['durationMillis'] !== null) {
            $object->durationMillis = $data['durationMillis'];
        }
        elseif (\array_key_exists('durationMillis', $data)) {
            $object->durationMillis = null;
        }
        if (\array_key_exists('errorMessage', $data) && $data['errorMessage'] !== null) {
            $object->errorMessage = $data['errorMessage'];
        }
        elseif (\array_key_exists('errorMessage', $data)) {
            $object->errorMessage = null;
        }
        if (\array_key_exists('errorType', $data) && $data['errorType'] !== null) {
            $object->errorType = $data['errorType'];
        }
        elseif (\array_key_exists('errorType', $data)) {
            $object->errorType = null;
        }
        if (\array_key_exists('request', $data) && $data['request'] !== null) {
            $object->request = $this->denormalizer->denormalize($data['request'], \Logres\Generated\Model\RequestSummary::class, 'json', $context);
        }
        elseif (\array_key_exists('request', $data)) {
            $object->request = null;
        }
        if (\array_key_exists('responseBody', $data) && $data['responseBody'] !== null) {
            $object->responseBody = $data['responseBody'];
        }
        elseif (\array_key_exists('responseBody', $data)) {
            $object->responseBody = null;
        }
        if (\array_key_exists('responseCode', $data) && $data['responseCode'] !== null) {
            $object->responseCode = $data['responseCode'];
        }
        elseif (\array_key_exists('responseCode', $data)) {
            $object->responseCode = null;
        }
        if (\array_key_exists('success', $data) && $data['success'] !== null) {
            $object->success = $data['success'];
        }
        elseif (\array_key_exists('success', $data)) {
            $object->success = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->attemptNumber ?? null)) {
            $dataArray['attemptNumber'] = $data->attemptNumber;
        }
        if (null !== ($data->attemptedAt ?? null)) {
            $dataArray['attemptedAt'] = $data->attemptedAt->format('000000' === $data->attemptedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('completedAt', get_object_vars($data)) && null !== ($data->completedAt ?? null)) {
            $dataArray['completedAt'] = $data->completedAt->format('000000' === $data->completedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('durationMillis', get_object_vars($data)) && null !== ($data->durationMillis ?? null)) {
            $dataArray['durationMillis'] = $data->durationMillis;
        }
        if (array_key_exists('errorMessage', get_object_vars($data)) && null !== ($data->errorMessage ?? null)) {
            $dataArray['errorMessage'] = $data->errorMessage;
        }
        if (array_key_exists('errorType', get_object_vars($data)) && null !== ($data->errorType ?? null)) {
            $dataArray['errorType'] = $data->errorType;
        }
        if (array_key_exists('request', get_object_vars($data)) && null !== ($data->request ?? null)) {
            $normalized = $this->normalizer->normalize($data->request, 'json', $context);
            $dataArray['request'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('responseBody', get_object_vars($data)) && null !== ($data->responseBody ?? null)) {
            $dataArray['responseBody'] = $data->responseBody;
        }
        if (array_key_exists('responseCode', get_object_vars($data)) && null !== ($data->responseCode ?? null)) {
            $dataArray['responseCode'] = $data->responseCode;
        }
        if (null !== ($data->success ?? null)) {
            $dataArray['success'] = $data->success;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AttemptDTO::class => false];
    }
}