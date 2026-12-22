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
class ResendInvitationRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ResendInvitationRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ResendInvitationRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ResendInvitationRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ResendInvitationRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('returnInviteLink', $data) && \is_int($data['returnInviteLink'])) {
            $data['returnInviteLink'] = (bool) $data['returnInviteLink'];
        }
        if (\array_key_exists('sendInvitation', $data) && \is_int($data['sendInvitation'])) {
            $data['sendInvitation'] = (bool) $data['sendInvitation'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('inviteRedirectUri', $data) && $data['inviteRedirectUri'] !== null) {
            $object->inviteRedirectUri = $data['inviteRedirectUri'];
            unset($data['inviteRedirectUri']);
        }
        elseif (\array_key_exists('inviteRedirectUri', $data)) {
            $object->inviteRedirectUri = null;
            unset($data['inviteRedirectUri']);
        }
        if (\array_key_exists('returnInviteLink', $data) && $data['returnInviteLink'] !== null) {
            $object->returnInviteLink = $data['returnInviteLink'];
            unset($data['returnInviteLink']);
        }
        elseif (\array_key_exists('returnInviteLink', $data)) {
            $object->returnInviteLink = null;
            unset($data['returnInviteLink']);
        }
        if (\array_key_exists('sendInvitation', $data) && $data['sendInvitation'] !== null) {
            $object->sendInvitation = $data['sendInvitation'];
            unset($data['sendInvitation']);
        }
        elseif (\array_key_exists('sendInvitation', $data)) {
            $object->sendInvitation = null;
            unset($data['sendInvitation']);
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
        if (array_key_exists('inviteRedirectUri', get_object_vars($data)) && null !== ($data->inviteRedirectUri ?? null)) {
            $dataArray['inviteRedirectUri'] = $data->inviteRedirectUri;
        }
        if (array_key_exists('returnInviteLink', get_object_vars($data)) && null !== ($data->returnInviteLink ?? null)) {
            $dataArray['returnInviteLink'] = $data->returnInviteLink;
        }
        if (array_key_exists('sendInvitation', get_object_vars($data)) && null !== ($data->sendInvitation ?? null)) {
            $dataArray['sendInvitation'] = $data->sendInvitation;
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
        return [\Logres\Generated\Model\ResendInvitationRequest::class => false];
    }
}