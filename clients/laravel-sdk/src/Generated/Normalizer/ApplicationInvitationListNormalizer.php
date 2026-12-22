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
class ApplicationInvitationListNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ApplicationInvitationList::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ApplicationInvitationList::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ApplicationInvitationList();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ApplicationInvitationList::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('invitations', $data) && $data['invitations'] !== null) {
            $values = [];
            foreach ($data['invitations'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ApplicationInvitation::class, 'json', $context);
            }
            $object->invitations = $values;
        }
        elseif (\array_key_exists('invitations', $data)) {
            $object->invitations = null;
        }
        if (\array_key_exists('page', $data) && $data['page'] !== null) {
            $object->page = $data['page'];
        }
        elseif (\array_key_exists('page', $data)) {
            $object->page = null;
        }
        if (\array_key_exists('pageSize', $data) && $data['pageSize'] !== null) {
            $object->pageSize = $data['pageSize'];
        }
        elseif (\array_key_exists('pageSize', $data)) {
            $object->pageSize = null;
        }
        if (\array_key_exists('total', $data) && $data['total'] !== null) {
            $object->total = $data['total'];
        }
        elseif (\array_key_exists('total', $data)) {
            $object->total = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->invitations ?? null)) {
            $values = [];
            foreach ($data->invitations as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['invitations'] = $values;
        }
        if (null !== ($data->page ?? null)) {
            $dataArray['page'] = $data->page;
        }
        if (null !== ($data->pageSize ?? null)) {
            $dataArray['pageSize'] = $data->pageSize;
        }
        if (null !== ($data->total ?? null)) {
            $dataArray['total'] = $data->total;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ApplicationInvitationList::class => false];
    }
}