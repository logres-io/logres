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
class ItemResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ItemResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ItemResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ItemResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ItemResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('attempts', $data) && $data['attempts'] !== null) {
            $object->attempts = $data['attempts'];
        }
        elseif (\array_key_exists('attempts', $data)) {
            $object->attempts = null;
        }
        if (\array_key_exists('credential', $data) && $data['credential'] !== null) {
            $object->credential = $data['credential'];
        }
        elseif (\array_key_exists('credential', $data)) {
            $object->credential = null;
        }
        if (\array_key_exists('lastError', $data) && $data['lastError'] !== null) {
            $object->lastError = $data['lastError'];
        }
        elseif (\array_key_exists('lastError', $data)) {
            $object->lastError = null;
        }
        if (\array_key_exists('nextAttemptAt', $data) && $data['nextAttemptAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['nextAttemptAt']);
            if (false === $date) {
                if (is_string($data['nextAttemptAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['nextAttemptAt'])) {
                    try {
                        $date = new \DateTime($data['nextAttemptAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['nextAttemptAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['nextAttemptAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->nextAttemptAt = $date;
        }
        elseif (\array_key_exists('nextAttemptAt', $data)) {
            $object->nextAttemptAt = null;
        }
        if (\array_key_exists('path', $data) && $data['path'] !== null) {
            $object->path = $data['path'];
        }
        elseif (\array_key_exists('path', $data)) {
            $object->path = null;
        }
        if (\array_key_exists('publishedAt', $data) && $data['publishedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['publishedAt']);
            if (false === $date_1) {
                if (is_string($data['publishedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['publishedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['publishedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['publishedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['publishedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->publishedAt = $date_1;
        }
        elseif (\array_key_exists('publishedAt', $data)) {
            $object->publishedAt = null;
        }
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->reference = $data['reference'];
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
        }
        if (\array_key_exists('state', $data) && $data['state'] !== null) {
            $object->state = $data['state'];
        }
        elseif (\array_key_exists('state', $data)) {
            $object->state = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->attempts ?? null)) {
            $dataArray['attempts'] = $data->attempts;
        }
        if (null !== ($data->credential ?? null)) {
            $dataArray['credential'] = $data->credential;
        }
        if (array_key_exists('lastError', get_object_vars($data)) && null !== ($data->lastError ?? null)) {
            $dataArray['lastError'] = $data->lastError;
        }
        if (array_key_exists('nextAttemptAt', get_object_vars($data)) && null !== ($data->nextAttemptAt ?? null)) {
            $dataArray['nextAttemptAt'] = $data->nextAttemptAt->format('000000' === $data->nextAttemptAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->path ?? null)) {
            $dataArray['path'] = $data->path;
        }
        if (array_key_exists('publishedAt', get_object_vars($data)) && null !== ($data->publishedAt ?? null)) {
            $dataArray['publishedAt'] = $data->publishedAt->format('000000' === $data->publishedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->reference ?? null)) {
            $dataArray['reference'] = $data->reference;
        }
        if (null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ItemResponse::class => false];
    }
}