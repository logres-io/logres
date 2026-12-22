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
class TraceContextResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\TraceContextResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\TraceContextResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\TraceContextResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\TraceContextResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('builtIn', $data) && \is_int($data['builtIn'])) {
            $data['builtIn'] = (bool) $data['builtIn'];
        }
        if (\array_key_exists('indefinite', $data) && \is_int($data['indefinite'])) {
            $data['indefinite'] = (bool) $data['indefinite'];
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
        if (\array_key_exists('builtIn', $data) && $data['builtIn'] !== null) {
            $object->builtIn = $data['builtIn'];
        }
        elseif (\array_key_exists('builtIn', $data)) {
            $object->builtIn = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('enabledUntil', $data) && $data['enabledUntil'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['enabledUntil']);
            if (false === $date) {
                if (is_string($data['enabledUntil']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['enabledUntil'])) {
                    try {
                        $date = new \DateTime($data['enabledUntil']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enabledUntil'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enabledUntil'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->enabledUntil = $date;
        }
        elseif (\array_key_exists('enabledUntil', $data)) {
            $object->enabledUntil = null;
        }
        if (\array_key_exists('indefinite', $data) && $data['indefinite'] !== null) {
            $object->indefinite = $data['indefinite'];
        }
        elseif (\array_key_exists('indefinite', $data)) {
            $object->indefinite = null;
        }
        if (\array_key_exists('indefiniteMaxDays', $data) && $data['indefiniteMaxDays'] !== null) {
            $object->indefiniteMaxDays = $data['indefiniteMaxDays'];
        }
        elseif (\array_key_exists('indefiniteMaxDays', $data)) {
            $object->indefiniteMaxDays = null;
        }
        if (\array_key_exists('live', $data) && $data['live'] !== null) {
            $object->live = $data['live'];
        }
        elseif (\array_key_exists('live', $data)) {
            $object->live = null;
        }
        if (\array_key_exists('maxMinutes', $data) && $data['maxMinutes'] !== null) {
            $object->maxMinutes = $data['maxMinutes'];
        }
        elseif (\array_key_exists('maxMinutes', $data)) {
            $object->maxMinutes = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('sampleRate', $data) && $data['sampleRate'] !== null) {
            $object->sampleRate = $data['sampleRate'];
        }
        elseif (\array_key_exists('sampleRate', $data)) {
            $object->sampleRate = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->builtIn ?? null)) {
            $dataArray['builtIn'] = $data->builtIn;
        }
        if (null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('enabledUntil', get_object_vars($data))) {
            if (null !== $data->enabledUntil) {
                $dataArray['enabledUntil'] = $data->enabledUntil?->format('000000' === $data->enabledUntil?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
            } else {
                $dataArray['enabledUntil'] = null;
            }
        }
        if (null !== ($data->indefinite ?? null)) {
            $dataArray['indefinite'] = $data->indefinite;
        }
        if (null !== ($data->indefiniteMaxDays ?? null)) {
            $dataArray['indefiniteMaxDays'] = $data->indefiniteMaxDays;
        }
        if (null !== ($data->live ?? null)) {
            $dataArray['live'] = $data->live;
        }
        if (null !== ($data->maxMinutes ?? null)) {
            $dataArray['maxMinutes'] = $data->maxMinutes;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (null !== ($data->sampleRate ?? null)) {
            $dataArray['sampleRate'] = $data->sampleRate;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\TraceContextResponse::class => false];
    }
}