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
class IngestionResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('keepFailedPayloads', $data) && \is_int($data['keepFailedPayloads'])) {
            $data['keepFailedPayloads'] = (bool) $data['keepFailedPayloads'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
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
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('clientIdentifier', $data) && $data['clientIdentifier'] !== null) {
            $object->clientIdentifier = $data['clientIdentifier'];
        }
        elseif (\array_key_exists('clientIdentifier', $data)) {
            $object->clientIdentifier = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('config', $data) && $data['config'] !== null) {
            $object->config = $this->denormalizer->denormalize($data['config'], \Logres\Generated\Model\IngestionConfigStatus::class, 'json', $context);
        }
        elseif (\array_key_exists('config', $data)) {
            $object->config = null;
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
        if (\array_key_exists('keepFailedPayloads', $data) && $data['keepFailedPayloads'] !== null) {
            $object->keepFailedPayloads = $data['keepFailedPayloads'];
        }
        elseif (\array_key_exists('keepFailedPayloads', $data)) {
            $object->keepFailedPayloads = null;
        }
        if (\array_key_exists('latestNotice', $data) && $data['latestNotice'] !== null) {
            $object->latestNotice = $data['latestNotice'];
        }
        elseif (\array_key_exists('latestNotice', $data)) {
            $object->latestNotice = null;
        }
        if (\array_key_exists('latestNoticeAt', $data) && $data['latestNoticeAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['latestNoticeAt']);
            if (false === $date_1) {
                if (is_string($data['latestNoticeAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['latestNoticeAt'])) {
                    try {
                        $date_1 = new \DateTime($data['latestNoticeAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['latestNoticeAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['latestNoticeAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->latestNoticeAt = $date_1;
        }
        elseif (\array_key_exists('latestNoticeAt', $data)) {
            $object->latestNoticeAt = null;
        }
        if (\array_key_exists('latestVersion', $data) && $data['latestVersion'] !== null) {
            $object->latestVersion = $data['latestVersion'];
        }
        elseif (\array_key_exists('latestVersion', $data)) {
            $object->latestVersion = null;
        }
        if (\array_key_exists('managedBy', $data) && $data['managedBy'] !== null) {
            $object->managedBy = $data['managedBy'];
        }
        elseif (\array_key_exists('managedBy', $data)) {
            $object->managedBy = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('notices', $data) && $data['notices'] !== null) {
            $object->notices = $data['notices'];
        }
        elseif (\array_key_exists('notices', $data)) {
            $object->notices = null;
        }
        if (\array_key_exists('runtimeNotice', $data) && $data['runtimeNotice'] !== null) {
            $object->runtimeNotice = $data['runtimeNotice'];
        }
        elseif (\array_key_exists('runtimeNotice', $data)) {
            $object->runtimeNotice = null;
        }
        if (\array_key_exists('save', $data) && $data['save'] !== null) {
            $object->save = $this->denormalizer->denormalize($data['save'], \Logres\Generated\Model\IngestionSaveOutcome::class, 'json', $context);
        }
        elseif (\array_key_exists('save', $data)) {
            $object->save = null;
        }
        if (\array_key_exists('signatureVerification', $data) && $data['signatureVerification'] !== null) {
            $object->signatureVerification = $this->denormalizer->denormalize($data['signatureVerification'], \Logres\Generated\Model\SignatureVerification::class, 'json', $context);
        }
        elseif (\array_key_exists('signatureVerification', $data)) {
            $object->signatureVerification = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
        }
        if (\array_key_exists('split', $data) && $data['split'] !== null) {
            $object->split = $data['split'];
        }
        elseif (\array_key_exists('split', $data)) {
            $object->split = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('target', $data) && $data['target'] !== null) {
            $object->target = $this->denormalizer->denormalize($data['target'], \Logres\Generated\Model\Target::class, 'json', $context);
        }
        elseif (\array_key_exists('target', $data)) {
            $object->target = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_2) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        if (\array_key_exists('warnings', $data) && $data['warnings'] !== null) {
            $values = [];
            foreach ($data['warnings'] as $value) {
                $values[] = $value;
            }
            $object->warnings = $values;
        }
        elseif (\array_key_exists('warnings', $data)) {
            $object->warnings = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->clientIdentifier ?? null)) {
            $dataArray['clientIdentifier'] = $data->clientIdentifier;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (null !== ($data->config ?? null)) {
            $normalized = $this->normalizer->normalize($data->config, 'json', $context);
            $dataArray['config'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('keepFailedPayloads', get_object_vars($data)) && null !== ($data->keepFailedPayloads ?? null)) {
            $dataArray['keepFailedPayloads'] = $data->keepFailedPayloads;
        }
        if (array_key_exists('latestNotice', get_object_vars($data)) && null !== ($data->latestNotice ?? null)) {
            $dataArray['latestNotice'] = $data->latestNotice;
        }
        if (array_key_exists('latestNoticeAt', get_object_vars($data)) && null !== ($data->latestNoticeAt ?? null)) {
            $dataArray['latestNoticeAt'] = $data->latestNoticeAt->format('000000' === $data->latestNoticeAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->latestVersion ?? null)) {
            $dataArray['latestVersion'] = $data->latestVersion;
        }
        if (array_key_exists('managedBy', get_object_vars($data)) && null !== ($data->managedBy ?? null)) {
            $dataArray['managedBy'] = $data->managedBy;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (null !== ($data->notices ?? null)) {
            $dataArray['notices'] = $data->notices;
        }
        if (array_key_exists('runtimeNotice', get_object_vars($data)) && null !== ($data->runtimeNotice ?? null)) {
            $dataArray['runtimeNotice'] = $data->runtimeNotice;
        }
        if (array_key_exists('save', get_object_vars($data)) && null !== ($data->save ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->save, 'json', $context);
            $dataArray['save'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('signatureVerification', get_object_vars($data)) && null !== ($data->signatureVerification ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->signatureVerification, 'json', $context);
            $dataArray['signatureVerification'] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (null !== ($data->split ?? null)) {
            $dataArray['split'] = $data->split;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->target ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->target, 'json', $context);
            $dataArray['target'] = \is_iterable($normalized_3) ? new \Logres\Generated\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        if (array_key_exists('warnings', get_object_vars($data)) && null !== ($data->warnings ?? null)) {
            $values = [];
            foreach ($data->warnings as $value) {
                $values[] = $value;
            }
            $dataArray['warnings'] = $values;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionResponse::class => false];
    }
}