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
class AppBinaryResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AppBinaryResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AppBinaryResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AppBinaryResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AppBinaryResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('newest', $data) && \is_int($data['newest'])) {
            $data['newest'] = (bool) $data['newest'];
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
        if (\array_key_exists('facts', $data) && $data['facts'] !== null) {
            $object->facts = $this->denormalizer->denormalize($data['facts'], \Logres\Generated\Model\AppBinaryFactsResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('facts', $data)) {
            $object->facts = null;
        }
        if (\array_key_exists('fileName', $data) && $data['fileName'] !== null) {
            $object->fileName = $data['fileName'];
        }
        elseif (\array_key_exists('fileName', $data)) {
            $object->fileName = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('message', $data) && $data['message'] !== null) {
            $object->message = $data['message'];
        }
        elseif (\array_key_exists('message', $data)) {
            $object->message = null;
        }
        if (\array_key_exists('newest', $data) && $data['newest'] !== null) {
            $object->newest = $data['newest'];
        }
        elseif (\array_key_exists('newest', $data)) {
            $object->newest = null;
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
        if (\array_key_exists('sha256', $data) && $data['sha256'] !== null) {
            $object->sha256 = $data['sha256'];
        }
        elseif (\array_key_exists('sha256', $data)) {
            $object->sha256 = null;
        }
        if (\array_key_exists('sizeBytes', $data) && $data['sizeBytes'] !== null) {
            $object->sizeBytes = $data['sizeBytes'];
        }
        elseif (\array_key_exists('sizeBytes', $data)) {
            $object->sizeBytes = null;
        }
        if (\array_key_exists('sourceCommit', $data) && $data['sourceCommit'] !== null) {
            $object->sourceCommit = $data['sourceCommit'];
        }
        elseif (\array_key_exists('sourceCommit', $data)) {
            $object->sourceCommit = null;
        }
        if (\array_key_exists('variant', $data) && $data['variant'] !== null) {
            $object->variant = $data['variant'];
        }
        elseif (\array_key_exists('variant', $data)) {
            $object->variant = null;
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
        if (null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->facts ?? null)) {
            $normalized = $this->normalizer->normalize($data->facts, 'json', $context);
            $dataArray['facts'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->fileName ?? null)) {
            $dataArray['fileName'] = $data->fileName;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $dataArray['message'] = $data->message;
        }
        if (null !== ($data->newest ?? null)) {
            $dataArray['newest'] = $data->newest;
        }
        if (null !== ($data->publishedBy ?? null)) {
            $dataArray['publishedBy'] = $data->publishedBy;
        }
        if (array_key_exists('publishedByName', get_object_vars($data)) && null !== ($data->publishedByName ?? null)) {
            $dataArray['publishedByName'] = $data->publishedByName;
        }
        if (null !== ($data->sha256 ?? null)) {
            $dataArray['sha256'] = $data->sha256;
        }
        if (null !== ($data->sizeBytes ?? null)) {
            $dataArray['sizeBytes'] = $data->sizeBytes;
        }
        if (array_key_exists('sourceCommit', get_object_vars($data)) && null !== ($data->sourceCommit ?? null)) {
            $dataArray['sourceCommit'] = $data->sourceCommit;
        }
        if (null !== ($data->variant ?? null)) {
            $dataArray['variant'] = $data->variant;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AppBinaryResponse::class => false];
    }
}