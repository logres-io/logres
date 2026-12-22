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
class VersionResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\VersionResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\VersionResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\VersionResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\VersionResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('abi', $data) && $data['abi'] !== null) {
            $object->abi = $data['abi'];
        }
        elseif (\array_key_exists('abi', $data)) {
            $object->abi = null;
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
        }
        if (\array_key_exists('describe', $data) && $data['describe'] !== null) {
            $object->describe = $data['describe'];
        }
        elseif (\array_key_exists('describe', $data)) {
            $object->describe = null;
        }
        if (\array_key_exists('digest', $data) && $data['digest'] !== null) {
            $object->digest = $data['digest'];
        }
        elseif (\array_key_exists('digest', $data)) {
            $object->digest = null;
        }
        if (\array_key_exists('failure', $data) && $data['failure'] !== null) {
            $object->failure = $data['failure'];
        }
        elseif (\array_key_exists('failure', $data)) {
            $object->failure = null;
        }
        if (\array_key_exists('functionId', $data) && $data['functionId'] !== null) {
            $object->functionId = $data['functionId'];
        }
        elseif (\array_key_exists('functionId', $data)) {
            $object->functionId = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('number', $data) && $data['number'] !== null) {
            $object->number = $data['number'];
        }
        elseif (\array_key_exists('number', $data)) {
            $object->number = null;
        }
        if (\array_key_exists('publishedBy', $data) && $data['publishedBy'] !== null) {
            $object->publishedBy = $data['publishedBy'];
        }
        elseif (\array_key_exists('publishedBy', $data)) {
            $object->publishedBy = null;
        }
        if (\array_key_exists('readyAt', $data) && $data['readyAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['readyAt']);
            if (false === $date_1) {
                if (is_string($data['readyAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['readyAt'])) {
                    try {
                        $date_1 = new \DateTime($data['readyAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['readyAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['readyAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->readyAt = $date_1;
        }
        elseif (\array_key_exists('readyAt', $data)) {
            $object->readyAt = null;
        }
        if (\array_key_exists('runtime', $data) && $data['runtime'] !== null) {
            $object->runtime = $data['runtime'];
        }
        elseif (\array_key_exists('runtime', $data)) {
            $object->runtime = null;
        }
        if (\array_key_exists('sizeBytes', $data) && $data['sizeBytes'] !== null) {
            $object->sizeBytes = $data['sizeBytes'];
        }
        elseif (\array_key_exists('sizeBytes', $data)) {
            $object->sizeBytes = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->abi ?? null)) {
            $dataArray['abi'] = $data->abi;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->describe ?? null)) {
            $dataArray['describe'] = $data->describe;
        }
        if (null !== ($data->digest ?? null)) {
            $dataArray['digest'] = $data->digest;
        }
        if (array_key_exists('failure', get_object_vars($data)) && null !== ($data->failure ?? null)) {
            $dataArray['failure'] = $data->failure;
        }
        if (null !== ($data->functionId ?? null)) {
            $dataArray['functionId'] = $data->functionId;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->number ?? null)) {
            $dataArray['number'] = $data->number;
        }
        if (array_key_exists('publishedBy', get_object_vars($data)) && null !== ($data->publishedBy ?? null)) {
            $dataArray['publishedBy'] = $data->publishedBy;
        }
        if (array_key_exists('readyAt', get_object_vars($data)) && null !== ($data->readyAt ?? null)) {
            $dataArray['readyAt'] = $data->readyAt->format('000000' === $data->readyAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->runtime ?? null)) {
            $dataArray['runtime'] = $data->runtime;
        }
        if (null !== ($data->sizeBytes ?? null)) {
            $dataArray['sizeBytes'] = $data->sizeBytes;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\VersionResponse::class => false];
    }
}