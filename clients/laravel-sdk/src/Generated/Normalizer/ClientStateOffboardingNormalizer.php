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
class ClientStateOffboardingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ClientStateOffboarding::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ClientStateOffboarding::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ClientStateOffboarding();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ClientStateOffboarding::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('announcedAt', $data) && $data['announcedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['announcedAt']);
            if (false === $date) {
                if (is_string($data['announcedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['announcedAt'])) {
                    try {
                        $date = new \DateTime($data['announcedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['announcedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['announcedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->announcedAt = $date;
        }
        elseif (\array_key_exists('announcedAt', $data)) {
            $object->announcedAt = null;
        }
        if (\array_key_exists('claimedAt', $data) && $data['claimedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['claimedAt']);
            if (false === $date_1) {
                if (is_string($data['claimedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['claimedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['claimedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['claimedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['claimedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->claimedAt = $date_1;
        }
        elseif (\array_key_exists('claimedAt', $data)) {
            $object->claimedAt = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('offboardDate', $data) && $data['offboardDate'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['offboardDate']);
            if (false === $date_2) {
                if (is_string($data['offboardDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['offboardDate'])) {
                    try {
                        $date_2 = new \DateTime($data['offboardDate']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['offboardDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['offboardDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->offboardDate = $date_2;
        }
        elseif (\array_key_exists('offboardDate', $data)) {
            $object->offboardDate = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->announcedAt ?? null)) {
            $dataArray['announcedAt'] = $data->announcedAt->format('000000' === $data->announcedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('claimedAt', get_object_vars($data)) && null !== ($data->claimedAt ?? null)) {
            $dataArray['claimedAt'] = $data->claimedAt->format('000000' === $data->claimedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->offboardDate ?? null)) {
            $dataArray['offboardDate'] = $data->offboardDate->format('000000' === $data->offboardDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ClientStateOffboarding::class => false];
    }
}