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
class EventReadNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\EventRead::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\EventRead::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\EventRead();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\EventRead::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dataOffloaded', $data) && \is_int($data['dataOffloaded'])) {
            $data['dataOffloaded'] = (bool) $data['dataOffloaded'];
        }
        if (\array_key_exists('aggregate', $data) && $data['aggregate'] !== null) {
            $object->aggregate = $data['aggregate'];
        }
        elseif (\array_key_exists('aggregate', $data)) {
            $object->aggregate = null;
        }
        if (\array_key_exists('application', $data) && $data['application'] !== null) {
            $object->application = $data['application'];
        }
        elseif (\array_key_exists('application', $data)) {
            $object->application = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
        }
        if (\array_key_exists('dataOffloaded', $data) && $data['dataOffloaded'] !== null) {
            $object->dataOffloaded = $data['dataOffloaded'];
        }
        elseif (\array_key_exists('dataOffloaded', $data)) {
            $object->dataOffloaded = null;
        }
        if (\array_key_exists('dataSize', $data) && $data['dataSize'] !== null) {
            $object->dataSize = $data['dataSize'];
        }
        elseif (\array_key_exists('dataSize', $data)) {
            $object->dataSize = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
        }
        if (\array_key_exists('projectedAt', $data) && $data['projectedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['projectedAt']);
            if (false === $date) {
                if (is_string($data['projectedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['projectedAt'])) {
                    try {
                        $date = new \DateTime($data['projectedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['projectedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['projectedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->projectedAt = $date;
        }
        elseif (\array_key_exists('projectedAt', $data)) {
            $object->projectedAt = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
        }
        if (\array_key_exists('subdomain', $data) && $data['subdomain'] !== null) {
            $object->subdomain = $data['subdomain'];
        }
        elseif (\array_key_exists('subdomain', $data)) {
            $object->subdomain = null;
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->subject = $data['subject'];
        }
        elseif (\array_key_exists('subject', $data)) {
            $object->subject = null;
        }
        if (\array_key_exists('time', $data) && $data['time'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['time']);
            if (false === $date_1) {
                if (is_string($data['time']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['time'])) {
                    try {
                        $date_1 = new \DateTime($data['time']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['time'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['time'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->time = $date_1;
        }
        elseif (\array_key_exists('time', $data)) {
            $object->time = null;
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('aggregate', get_object_vars($data)) && null !== ($data->aggregate ?? null)) {
            $dataArray['aggregate'] = $data->aggregate;
        }
        if (array_key_exists('application', get_object_vars($data)) && null !== ($data->application ?? null)) {
            $dataArray['application'] = $data->application;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (array_key_exists('dataOffloaded', get_object_vars($data)) && null !== ($data->dataOffloaded ?? null)) {
            $dataArray['dataOffloaded'] = $data->dataOffloaded;
        }
        if (array_key_exists('dataSize', get_object_vars($data)) && null !== ($data->dataSize ?? null)) {
            $dataArray['dataSize'] = $data->dataSize;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (null !== ($data->projectedAt ?? null)) {
            $dataArray['projectedAt'] = $data->projectedAt->format('000000' === $data->projectedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (array_key_exists('subdomain', get_object_vars($data)) && null !== ($data->subdomain ?? null)) {
            $dataArray['subdomain'] = $data->subdomain;
        }
        if (array_key_exists('subject', get_object_vars($data)) && null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
        }
        if (null !== ($data->time ?? null)) {
            $dataArray['time'] = $data->time->format('000000' === $data->time->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\EventRead::class => false];
    }
}