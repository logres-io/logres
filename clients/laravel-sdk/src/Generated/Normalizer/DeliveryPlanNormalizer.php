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
class DeliveryPlanNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\DeliveryPlan::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\DeliveryPlan::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\DeliveryPlan();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\DeliveryPlan::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('body', $data) && $data['body'] !== null) {
            $object->body = $data['body'];
        }
        elseif (\array_key_exists('body', $data)) {
            $object->body = null;
        }
        if (\array_key_exists('headers', $data) && $data['headers'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['headers'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->headers = $values;
        }
        elseif (\array_key_exists('headers', $data)) {
            $object->headers = null;
        }
        if (\array_key_exists('request', $data) && $data['request'] !== null) {
            $object->request = $this->denormalizer->denormalize($data['request'], \Logres\Generated\Model\RequestSummary::class, 'json', $context);
        }
        elseif (\array_key_exists('request', $data)) {
            $object->request = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->body ?? null)) {
            $dataArray['body'] = $data->body;
        }
        if (null !== ($data->headers ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->headers as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['headers'] = $values;
        }
        if (null !== ($data->request ?? null)) {
            $normalized = $this->normalizer->normalize($data->request, 'json', $context);
            $dataArray['request'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\DeliveryPlan::class => false];
    }
}