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
class FlagDetailResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FlagDetailResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FlagDetailResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FlagDetailResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FlagDetailResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('exposeToClient', $data) && \is_int($data['exposeToClient'])) {
            $data['exposeToClient'] = (bool) $data['exposeToClient'];
        }
        if (\array_key_exists('inCode', $data) && \is_int($data['inCode'])) {
            $data['inCode'] = (bool) $data['inCode'];
        }
        if (\array_key_exists('killed', $data) && \is_int($data['killed'])) {
            $data['killed'] = (bool) $data['killed'];
        }
        if (\array_key_exists('pastReview', $data) && \is_int($data['pastReview'])) {
            $data['pastReview'] = (bool) $data['pastReview'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('allowedValues', $data) && $data['allowedValues'] !== null) {
            $values = [];
            foreach ($data['allowedValues'] as $value) {
                $values[] = $value;
            }
            $object->allowedValues = $values;
        }
        elseif (\array_key_exists('allowedValues', $data)) {
            $object->allowedValues = null;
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
        if (\array_key_exists('clientOverrides', $data) && $data['clientOverrides'] !== null) {
            $values_1 = [];
            foreach ($data['clientOverrides'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\ClientOverrideResponse::class, 'json', $context);
            }
            $object->clientOverrides = $values_1;
        }
        elseif (\array_key_exists('clientOverrides', $data)) {
            $object->clientOverrides = null;
        }
        if (\array_key_exists('codeDefault', $data) && $data['codeDefault'] !== null) {
            $object->codeDefault = $data['codeDefault'];
        }
        elseif (\array_key_exists('codeDefault', $data)) {
            $object->codeDefault = null;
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
        if (\array_key_exists('defaultOverride', $data) && $data['defaultOverride'] !== null) {
            $object->defaultOverride = $data['defaultOverride'];
        }
        elseif (\array_key_exists('defaultOverride', $data)) {
            $object->defaultOverride = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('exposeToClient', $data) && $data['exposeToClient'] !== null) {
            $object->exposeToClient = $data['exposeToClient'];
        }
        elseif (\array_key_exists('exposeToClient', $data)) {
            $object->exposeToClient = null;
        }
        if (\array_key_exists('governance', $data) && $data['governance'] !== null) {
            $object->governance = $data['governance'];
        }
        elseif (\array_key_exists('governance', $data)) {
            $object->governance = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('inCode', $data) && $data['inCode'] !== null) {
            $object->inCode = $data['inCode'];
        }
        elseif (\array_key_exists('inCode', $data)) {
            $object->inCode = null;
        }
        if (\array_key_exists('key', $data) && $data['key'] !== null) {
            $object->key = $data['key'];
        }
        elseif (\array_key_exists('key', $data)) {
            $object->key = null;
        }
        if (\array_key_exists('killed', $data) && $data['killed'] !== null) {
            $object->killed = $data['killed'];
        }
        elseif (\array_key_exists('killed', $data)) {
            $object->killed = null;
        }
        if (\array_key_exists('lifecycle', $data) && $data['lifecycle'] !== null) {
            $object->lifecycle = $data['lifecycle'];
        }
        elseif (\array_key_exists('lifecycle', $data)) {
            $object->lifecycle = null;
        }
        if (\array_key_exists('pastReview', $data) && $data['pastReview'] !== null) {
            $object->pastReview = $data['pastReview'];
        }
        elseif (\array_key_exists('pastReview', $data)) {
            $object->pastReview = null;
        }
        if (\array_key_exists('reviewAfter', $data) && $data['reviewAfter'] !== null) {
            $object->reviewAfter = $data['reviewAfter'];
        }
        elseif (\array_key_exists('reviewAfter', $data)) {
            $object->reviewAfter = null;
        }
        if (\array_key_exists('rules', $data) && $data['rules'] !== null) {
            $values_2 = [];
            foreach ($data['rules'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\RuleDTO::class, 'json', $context);
            }
            $object->rules = $values_2;
        }
        elseif (\array_key_exists('rules', $data)) {
            $object->rules = null;
        }
        if (\array_key_exists('salt', $data) && $data['salt'] !== null) {
            $object->salt = $data['salt'];
        }
        elseif (\array_key_exists('salt', $data)) {
            $object->salt = null;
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
        if (\array_key_exists('valueType', $data) && $data['valueType'] !== null) {
            $object->valueType = $data['valueType'];
        }
        elseif (\array_key_exists('valueType', $data)) {
            $object->valueType = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->allowedValues ?? null)) {
            $values = [];
            foreach ($data->allowedValues as $value) {
                $values[] = $value;
            }
            $dataArray['allowedValues'] = $values;
        }
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (null !== ($data->clientOverrides ?? null)) {
            $values_1 = [];
            foreach ($data->clientOverrides as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['clientOverrides'] = $values_1;
        }
        if (null !== ($data->codeDefault ?? null)) {
            $dataArray['codeDefault'] = $data->codeDefault;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->defaultOverride ?? null)) {
            $dataArray['defaultOverride'] = $data->defaultOverride;
        }
        if (null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->exposeToClient ?? null)) {
            $dataArray['exposeToClient'] = $data->exposeToClient;
        }
        if (null !== ($data->governance ?? null)) {
            $dataArray['governance'] = $data->governance;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->inCode ?? null)) {
            $dataArray['inCode'] = $data->inCode;
        }
        if (null !== ($data->key ?? null)) {
            $dataArray['key'] = $data->key;
        }
        if (null !== ($data->killed ?? null)) {
            $dataArray['killed'] = $data->killed;
        }
        if (null !== ($data->lifecycle ?? null)) {
            $dataArray['lifecycle'] = $data->lifecycle;
        }
        if (null !== ($data->pastReview ?? null)) {
            $dataArray['pastReview'] = $data->pastReview;
        }
        if (array_key_exists('reviewAfter', get_object_vars($data)) && null !== ($data->reviewAfter ?? null)) {
            $dataArray['reviewAfter'] = $data->reviewAfter;
        }
        if (null !== ($data->rules ?? null)) {
            $values_2 = [];
            foreach ($data->rules as $value_2) {
                $normalized_1 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['rules'] = $values_2;
        }
        if (null !== ($data->salt ?? null)) {
            $dataArray['salt'] = $data->salt;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->valueType ?? null)) {
            $dataArray['valueType'] = $data->valueType;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FlagDetailResponse::class => false];
    }
}