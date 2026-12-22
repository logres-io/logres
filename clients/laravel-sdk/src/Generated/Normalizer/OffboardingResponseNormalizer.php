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
class OffboardingResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\OffboardingResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\OffboardingResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\OffboardingResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\OffboardingResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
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
        if (\array_key_exists('announcedBy', $data) && $data['announcedBy'] !== null) {
            $object->announcedBy = $data['announcedBy'];
        }
        elseif (\array_key_exists('announcedBy', $data)) {
            $object->announcedBy = null;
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
        if (\array_key_exists('cancelledAt', $data) && $data['cancelledAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['cancelledAt']);
            if (false === $date_1) {
                if (is_string($data['cancelledAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['cancelledAt'])) {
                    try {
                        $date_1 = new \DateTime($data['cancelledAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['cancelledAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['cancelledAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->cancelledAt = $date_1;
        }
        elseif (\array_key_exists('cancelledAt', $data)) {
            $object->cancelledAt = null;
        }
        if (\array_key_exists('cancelledBy', $data) && $data['cancelledBy'] !== null) {
            $object->cancelledBy = $data['cancelledBy'];
        }
        elseif (\array_key_exists('cancelledBy', $data)) {
            $object->cancelledBy = null;
        }
        if (\array_key_exists('claimedAt', $data) && $data['claimedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['claimedAt']);
            if (false === $date_2) {
                if (is_string($data['claimedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['claimedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['claimedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['claimedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['claimedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->claimedAt = $date_2;
        }
        elseif (\array_key_exists('claimedAt', $data)) {
            $object->claimedAt = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('entitlementRemovedAt', $data) && $data['entitlementRemovedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['entitlementRemovedAt']);
            if (false === $date_3) {
                if (is_string($data['entitlementRemovedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['entitlementRemovedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['entitlementRemovedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['entitlementRemovedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['entitlementRemovedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->entitlementRemovedAt = $date_3;
        }
        elseif (\array_key_exists('entitlementRemovedAt', $data)) {
            $object->entitlementRemovedAt = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('keyDestroyedAt', $data) && $data['keyDestroyedAt'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['keyDestroyedAt']);
            if (false === $date_4) {
                if (is_string($data['keyDestroyedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['keyDestroyedAt'])) {
                    try {
                        $date_4 = new \DateTime($data['keyDestroyedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['keyDestroyedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['keyDestroyedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->keyDestroyedAt = $date_4;
        }
        elseif (\array_key_exists('keyDestroyedAt', $data)) {
            $object->keyDestroyedAt = null;
        }
        if (\array_key_exists('noCopyAfter', $data) && $data['noCopyAfter'] !== null) {
            $date_5 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['noCopyAfter']);
            if (false === $date_5) {
                if (is_string($data['noCopyAfter']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['noCopyAfter'])) {
                    try {
                        $date_5 = new \DateTime($data['noCopyAfter']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['noCopyAfter'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['noCopyAfter'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->noCopyAfter = $date_5;
        }
        elseif (\array_key_exists('noCopyAfter', $data)) {
            $object->noCopyAfter = null;
        }
        if (\array_key_exists('offboardDate', $data) && $data['offboardDate'] !== null) {
            $date_6 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['offboardDate']);
            if (false === $date_6) {
                if (is_string($data['offboardDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['offboardDate'])) {
                    try {
                        $date_6 = new \DateTime($data['offboardDate']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['offboardDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['offboardDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->offboardDate = $date_6;
        }
        elseif (\array_key_exists('offboardDate', $data)) {
            $object->offboardDate = null;
        }
        if (\array_key_exists('purgeStartedAt', $data) && $data['purgeStartedAt'] !== null) {
            $date_7 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['purgeStartedAt']);
            if (false === $date_7) {
                if (is_string($data['purgeStartedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['purgeStartedAt'])) {
                    try {
                        $date_7 = new \DateTime($data['purgeStartedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['purgeStartedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['purgeStartedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->purgeStartedAt = $date_7;
        }
        elseif (\array_key_exists('purgeStartedAt', $data)) {
            $object->purgeStartedAt = null;
        }
        if (\array_key_exists('purgedAt', $data) && $data['purgedAt'] !== null) {
            $date_8 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['purgedAt']);
            if (false === $date_8) {
                if (is_string($data['purgedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['purgedAt'])) {
                    try {
                        $date_8 = new \DateTime($data['purgedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['purgedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['purgedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->purgedAt = $date_8;
        }
        elseif (\array_key_exists('purgedAt', $data)) {
            $object->purgedAt = null;
        }
        if (\array_key_exists('reportedAt', $data) && $data['reportedAt'] !== null) {
            $date_9 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['reportedAt']);
            if (false === $date_9) {
                if (is_string($data['reportedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['reportedAt'])) {
                    try {
                        $date_9 = new \DateTime($data['reportedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['reportedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['reportedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->reportedAt = $date_9;
        }
        elseif (\array_key_exists('reportedAt', $data)) {
            $object->reportedAt = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->announcedAt ?? null)) {
            $dataArray['announcedAt'] = $data->announcedAt->format('000000' === $data->announcedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('announcedBy', get_object_vars($data)) && null !== ($data->announcedBy ?? null)) {
            $dataArray['announcedBy'] = $data->announcedBy;
        }
        if (array_key_exists('applicationCode', get_object_vars($data)) && null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('cancelledAt', get_object_vars($data)) && null !== ($data->cancelledAt ?? null)) {
            $dataArray['cancelledAt'] = $data->cancelledAt->format('000000' === $data->cancelledAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('cancelledBy', get_object_vars($data)) && null !== ($data->cancelledBy ?? null)) {
            $dataArray['cancelledBy'] = $data->cancelledBy;
        }
        if (array_key_exists('claimedAt', get_object_vars($data)) && null !== ($data->claimedAt ?? null)) {
            $dataArray['claimedAt'] = $data->claimedAt->format('000000' === $data->claimedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('entitlementRemovedAt', get_object_vars($data)) && null !== ($data->entitlementRemovedAt ?? null)) {
            $dataArray['entitlementRemovedAt'] = $data->entitlementRemovedAt->format('000000' === $data->entitlementRemovedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('keyDestroyedAt', get_object_vars($data)) && null !== ($data->keyDestroyedAt ?? null)) {
            $dataArray['keyDestroyedAt'] = $data->keyDestroyedAt->format('000000' === $data->keyDestroyedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('noCopyAfter', get_object_vars($data)) && null !== ($data->noCopyAfter ?? null)) {
            $dataArray['noCopyAfter'] = $data->noCopyAfter->format('000000' === $data->noCopyAfter->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->offboardDate ?? null)) {
            $dataArray['offboardDate'] = $data->offboardDate->format('000000' === $data->offboardDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('purgeStartedAt', get_object_vars($data)) && null !== ($data->purgeStartedAt ?? null)) {
            $dataArray['purgeStartedAt'] = $data->purgeStartedAt->format('000000' === $data->purgeStartedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('purgedAt', get_object_vars($data)) && null !== ($data->purgedAt ?? null)) {
            $dataArray['purgedAt'] = $data->purgedAt->format('000000' === $data->purgedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('reportedAt', get_object_vars($data)) && null !== ($data->reportedAt ?? null)) {
            $dataArray['reportedAt'] = $data->reportedAt->format('000000' === $data->reportedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\OffboardingResponse::class => false];
    }
}