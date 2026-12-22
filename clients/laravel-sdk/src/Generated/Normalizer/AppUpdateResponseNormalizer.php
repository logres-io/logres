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
class AppUpdateResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AppUpdateResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AppUpdateResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AppUpdateResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AppUpdateResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('live', $data) && \is_int($data['live'])) {
            $data['live'] = (bool) $data['live'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('appKey', $data) && $data['appKey'] !== null) {
            $object->appKey = $data['appKey'];
        }
        elseif (\array_key_exists('appKey', $data)) {
            $object->appKey = null;
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('binariesOnBranch', $data) && $data['binariesOnBranch'] !== null) {
            $object->binariesOnBranch = $data['binariesOnBranch'];
        }
        elseif (\array_key_exists('binariesOnBranch', $data)) {
            $object->binariesOnBranch = null;
        }
        if (\array_key_exists('channel', $data) && $data['channel'] !== null) {
            $object->channel = $data['channel'];
        }
        elseif (\array_key_exists('channel', $data)) {
            $object->channel = null;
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
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
        }
        if (\array_key_exists('live', $data) && $data['live'] !== null) {
            $object->live = $data['live'];
        }
        elseif (\array_key_exists('live', $data)) {
            $object->live = null;
        }
        if (\array_key_exists('manifestId', $data) && $data['manifestId'] !== null) {
            $object->manifestId = $data['manifestId'];
        }
        elseif (\array_key_exists('manifestId', $data)) {
            $object->manifestId = null;
        }
        if (\array_key_exists('message', $data) && $data['message'] !== null) {
            $object->message = $data['message'];
        }
        elseif (\array_key_exists('message', $data)) {
            $object->message = null;
        }
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->platform = $data['platform'];
        }
        elseif (\array_key_exists('platform', $data)) {
            $object->platform = null;
        }
        if (\array_key_exists('publishedBy', $data) && $data['publishedBy'] !== null) {
            $object->publishedBy = $data['publishedBy'];
        }
        elseif (\array_key_exists('publishedBy', $data)) {
            $object->publishedBy = null;
        }
        if (\array_key_exists('publishedByName', $data) && $data['publishedByName'] !== null) {
            $object->publishedByName = $data['publishedByName'];
        }
        elseif (\array_key_exists('publishedByName', $data)) {
            $object->publishedByName = null;
        }
        if (\array_key_exists('republishedFrom', $data) && $data['republishedFrom'] !== null) {
            $object->republishedFrom = $data['republishedFrom'];
        }
        elseif (\array_key_exists('republishedFrom', $data)) {
            $object->republishedFrom = null;
        }
        if (\array_key_exists('rolloutPercent', $data) && $data['rolloutPercent'] !== null) {
            $object->rolloutPercent = $data['rolloutPercent'];
        }
        elseif (\array_key_exists('rolloutPercent', $data)) {
            $object->rolloutPercent = null;
        }
        if (\array_key_exists('runtimeVersion', $data) && $data['runtimeVersion'] !== null) {
            $object->runtimeVersion = $data['runtimeVersion'];
        }
        elseif (\array_key_exists('runtimeVersion', $data)) {
            $object->runtimeVersion = null;
        }
        if (\array_key_exists('servedPercent', $data) && $data['servedPercent'] !== null) {
            $object->servedPercent = $data['servedPercent'];
        }
        elseif (\array_key_exists('servedPercent', $data)) {
            $object->servedPercent = null;
        }
        if (\array_key_exists('sourceCommit', $data) && $data['sourceCommit'] !== null) {
            $object->sourceCommit = $data['sourceCommit'];
        }
        elseif (\array_key_exists('sourceCommit', $data)) {
            $object->sourceCommit = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_1) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->appKey ?? null)) {
            $dataArray['appKey'] = $data->appKey;
        }
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('binariesOnBranch', get_object_vars($data)) && null !== ($data->binariesOnBranch ?? null)) {
            $dataArray['binariesOnBranch'] = $data->binariesOnBranch;
        }
        if (null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->kind ?? null)) {
            $dataArray['kind'] = $data->kind;
        }
        if (null !== ($data->live ?? null)) {
            $dataArray['live'] = $data->live;
        }
        if (array_key_exists('manifestId', get_object_vars($data)) && null !== ($data->manifestId ?? null)) {
            $dataArray['manifestId'] = $data->manifestId;
        }
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $dataArray['message'] = $data->message;
        }
        if (null !== ($data->platform ?? null)) {
            $dataArray['platform'] = $data->platform;
        }
        if (null !== ($data->publishedBy ?? null)) {
            $dataArray['publishedBy'] = $data->publishedBy;
        }
        if (array_key_exists('publishedByName', get_object_vars($data)) && null !== ($data->publishedByName ?? null)) {
            $dataArray['publishedByName'] = $data->publishedByName;
        }
        if (array_key_exists('republishedFrom', get_object_vars($data)) && null !== ($data->republishedFrom ?? null)) {
            $dataArray['republishedFrom'] = $data->republishedFrom;
        }
        if (null !== ($data->rolloutPercent ?? null)) {
            $dataArray['rolloutPercent'] = $data->rolloutPercent;
        }
        if (null !== ($data->runtimeVersion ?? null)) {
            $dataArray['runtimeVersion'] = $data->runtimeVersion;
        }
        if (null !== ($data->servedPercent ?? null)) {
            $dataArray['servedPercent'] = $data->servedPercent;
        }
        if (array_key_exists('sourceCommit', get_object_vars($data)) && null !== ($data->sourceCommit ?? null)) {
            $dataArray['sourceCommit'] = $data->sourceCommit;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AppUpdateResponse::class => false];
    }
}