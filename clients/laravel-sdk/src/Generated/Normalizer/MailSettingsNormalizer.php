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
class MailSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MailSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MailSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MailSettings();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MailSettings::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ingestPaused', $data) && \is_int($data['ingestPaused'])) {
            $data['ingestPaused'] = (bool) $data['ingestPaused'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('ingestBurst', $data) && $data['ingestBurst'] !== null) {
            $object->ingestBurst = $data['ingestBurst'];
            unset($data['ingestBurst']);
        }
        elseif (\array_key_exists('ingestBurst', $data)) {
            $object->ingestBurst = null;
            unset($data['ingestBurst']);
        }
        if (\array_key_exists('ingestPaused', $data) && $data['ingestPaused'] !== null) {
            $object->ingestPaused = $data['ingestPaused'];
            unset($data['ingestPaused']);
        }
        elseif (\array_key_exists('ingestPaused', $data)) {
            $object->ingestPaused = null;
            unset($data['ingestPaused']);
        }
        if (\array_key_exists('ingestRate', $data) && $data['ingestRate'] !== null) {
            $object->ingestRate = $data['ingestRate'];
            unset($data['ingestRate']);
        }
        elseif (\array_key_exists('ingestRate', $data)) {
            $object->ingestRate = null;
            unset($data['ingestRate']);
        }
        if (\array_key_exists('recipientPerDay', $data) && $data['recipientPerDay'] !== null) {
            $object->recipientPerDay = $data['recipientPerDay'];
            unset($data['recipientPerDay']);
        }
        elseif (\array_key_exists('recipientPerDay', $data)) {
            $object->recipientPerDay = null;
            unset($data['recipientPerDay']);
        }
        if (\array_key_exists('recipientPerHour', $data) && $data['recipientPerHour'] !== null) {
            $object->recipientPerHour = $data['recipientPerHour'];
            unset($data['recipientPerHour']);
        }
        elseif (\array_key_exists('recipientPerHour', $data)) {
            $object->recipientPerHour = null;
            unset($data['recipientPerHour']);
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
        if (array_key_exists('ingestBurst', get_object_vars($data))) {
            if (null !== $data->ingestBurst) {
                $dataArray['ingestBurst'] = $data->ingestBurst;
            } else {
                $dataArray['ingestBurst'] = null;
            }
        }
        if (null !== ($data->ingestPaused ?? null)) {
            $dataArray['ingestPaused'] = $data->ingestPaused;
        }
        if (array_key_exists('ingestRate', get_object_vars($data))) {
            if (null !== $data->ingestRate) {
                $dataArray['ingestRate'] = $data->ingestRate;
            } else {
                $dataArray['ingestRate'] = null;
            }
        }
        if (array_key_exists('recipientPerDay', get_object_vars($data))) {
            if (null !== $data->recipientPerDay) {
                $dataArray['recipientPerDay'] = $data->recipientPerDay;
            } else {
                $dataArray['recipientPerDay'] = null;
            }
        }
        if (array_key_exists('recipientPerHour', get_object_vars($data))) {
            if (null !== $data->recipientPerHour) {
                $dataArray['recipientPerHour'] = $data->recipientPerHour;
            } else {
                $dataArray['recipientPerHour'] = null;
            }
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
        return [\Logres\Generated\Model\MailSettings::class => false];
    }
}