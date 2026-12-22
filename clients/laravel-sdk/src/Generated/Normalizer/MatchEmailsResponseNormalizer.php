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
class MatchEmailsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MatchEmailsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MatchEmailsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MatchEmailsResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MatchEmailsResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('invalid', $data) && $data['invalid'] !== null) {
            $values = [];
            foreach ($data['invalid'] as $value) {
                $values[] = $value;
            }
            $object->invalid = $values;
        }
        elseif (\array_key_exists('invalid', $data)) {
            $object->invalid = null;
        }
        if (\array_key_exists('matches', $data) && $data['matches'] !== null) {
            $values_1 = [];
            foreach ($data['matches'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\PrincipalResponse::class, 'json', $context);
            }
            $object->matches = $values_1;
        }
        elseif (\array_key_exists('matches', $data)) {
            $object->matches = null;
        }
        if (\array_key_exists('unmatched', $data) && $data['unmatched'] !== null) {
            $values_2 = [];
            foreach ($data['unmatched'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->unmatched = $values_2;
        }
        elseif (\array_key_exists('unmatched', $data)) {
            $object->unmatched = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->invalid ?? null)) {
            $values = [];
            foreach ($data->invalid as $value) {
                $values[] = $value;
            }
            $dataArray['invalid'] = $values;
        }
        if (null !== ($data->matches ?? null)) {
            $values_1 = [];
            foreach ($data->matches as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['matches'] = $values_1;
        }
        if (null !== ($data->unmatched ?? null)) {
            $values_2 = [];
            foreach ($data->unmatched as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['unmatched'] = $values_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\MatchEmailsResponse::class => false];
    }
}