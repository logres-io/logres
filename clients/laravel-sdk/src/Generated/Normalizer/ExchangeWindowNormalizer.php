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
class ExchangeWindowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ExchangeWindow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ExchangeWindow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ExchangeWindow();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ExchangeWindow::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('completed', $data) && $data['completed'] !== null) {
            $object->completed = $data['completed'];
            unset($data['completed']);
        }
        elseif (\array_key_exists('completed', $data)) {
            $object->completed = null;
            unset($data['completed']);
        }
        if (\array_key_exists('dispatchJobs', $data) && $data['dispatchJobs'] !== null) {
            $object->dispatchJobs = $data['dispatchJobs'];
            unset($data['dispatchJobs']);
        }
        elseif (\array_key_exists('dispatchJobs', $data)) {
            $object->dispatchJobs = null;
            unset($data['dispatchJobs']);
        }
        if (\array_key_exists('failed', $data) && $data['failed'] !== null) {
            $object->failed = $data['failed'];
            unset($data['failed']);
        }
        elseif (\array_key_exists('failed', $data)) {
            $object->failed = null;
            unset($data['failed']);
        }
        if (\array_key_exists('from', $data) && $data['from'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['from']);
            if (false === $date) {
                if (is_string($data['from']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['from'])) {
                    try {
                        $date = new \DateTime($data['from']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['from'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['from'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->from = $date;
            unset($data['from']);
        }
        elseif (\array_key_exists('from', $data)) {
            $object->from = null;
            unset($data['from']);
        }
        if (\array_key_exists('ingestionId', $data) && $data['ingestionId'] !== null) {
            $object->ingestionId = $data['ingestionId'];
            unset($data['ingestionId']);
        }
        elseif (\array_key_exists('ingestionId', $data)) {
            $object->ingestionId = null;
            unset($data['ingestionId']);
        }
        if (\array_key_exists('lastPollAt', $data) && $data['lastPollAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastPollAt']);
            if (false === $date_1) {
                if (is_string($data['lastPollAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastPollAt'])) {
                    try {
                        $date_1 = new \DateTime($data['lastPollAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastPollAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastPollAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastPollAt = $date_1;
            unset($data['lastPollAt']);
        }
        elseif (\array_key_exists('lastPollAt', $data)) {
            $object->lastPollAt = null;
            unset($data['lastPollAt']);
        }
        if (\array_key_exists('polls', $data) && $data['polls'] !== null) {
            $object->polls = $data['polls'];
            unset($data['polls']);
        }
        elseif (\array_key_exists('polls', $data)) {
            $object->polls = null;
            unset($data['polls']);
        }
        if (\array_key_exists('records', $data) && $data['records'] !== null) {
            $object->records = $data['records'];
            unset($data['records']);
        }
        elseif (\array_key_exists('records', $data)) {
            $object->records = null;
            unset($data['records']);
        }
        if (\array_key_exists('to', $data) && $data['to'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['to']);
            if (false === $date_2) {
                if (is_string($data['to']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['to'])) {
                    try {
                        $date_2 = new \DateTime($data['to']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['to'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['to'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->to = $date_2;
            unset($data['to']);
        }
        elseif (\array_key_exists('to', $data)) {
            $object->to = null;
            unset($data['to']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->completed ?? null)) {
            $dataArray['completed'] = $data->completed;
        }
        if (null !== ($data->dispatchJobs ?? null)) {
            $dataArray['dispatchJobs'] = $data->dispatchJobs;
        }
        if (null !== ($data->failed ?? null)) {
            $dataArray['failed'] = $data->failed;
        }
        if (null !== ($data->from ?? null)) {
            $dataArray['from'] = $data->from->format('000000' === $data->from->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->ingestionId ?? null)) {
            $dataArray['ingestionId'] = $data->ingestionId;
        }
        if (array_key_exists('lastPollAt', get_object_vars($data)) && null !== ($data->lastPollAt ?? null)) {
            $dataArray['lastPollAt'] = $data->lastPollAt->format('000000' === $data->lastPollAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('polls', get_object_vars($data)) && null !== ($data->polls ?? null)) {
            $dataArray['polls'] = $data->polls;
        }
        if (null !== ($data->records ?? null)) {
            $dataArray['records'] = $data->records;
        }
        if (null !== ($data->to ?? null)) {
            $dataArray['to'] = $data->to->format('000000' === $data->to->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ExchangeWindow::class => false];
    }
}