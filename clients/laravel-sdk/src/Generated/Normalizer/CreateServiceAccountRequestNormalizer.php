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
class CreateServiceAccountRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateServiceAccountRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateServiceAccountRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateServiceAccountRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateServiceAccountRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('allApplications', $data) && \is_int($data['allApplications'])) {
            $data['allApplications'] = (bool) $data['allApplications'];
        }
        if (\array_key_exists('publishCredentials', $data) && \is_int($data['publishCredentials'])) {
            $data['publishCredentials'] = (bool) $data['publishCredentials'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('allApplications', $data) && $data['allApplications'] !== null) {
            $object->allApplications = $data['allApplications'];
            unset($data['allApplications']);
        }
        elseif (\array_key_exists('allApplications', $data)) {
            $object->allApplications = null;
            unset($data['allApplications']);
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
            unset($data['applicationId']);
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
            unset($data['applicationId']);
        }
        if (\array_key_exists('clientIds', $data) && $data['clientIds'] !== null) {
            $values = [];
            foreach ($data['clientIds'] as $value) {
                $values[] = $value;
            }
            $object->clientIds = $values;
            unset($data['clientIds']);
        }
        elseif (\array_key_exists('clientIds', $data)) {
            $object->clientIds = null;
            unset($data['clientIds']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('publishBasePath', $data) && $data['publishBasePath'] !== null) {
            $object->publishBasePath = $data['publishBasePath'];
            unset($data['publishBasePath']);
        }
        elseif (\array_key_exists('publishBasePath', $data)) {
            $object->publishBasePath = null;
            unset($data['publishBasePath']);
        }
        if (\array_key_exists('publishCredentials', $data) && $data['publishCredentials'] !== null) {
            $object->publishCredentials = $data['publishCredentials'];
            unset($data['publishCredentials']);
        }
        elseif (\array_key_exists('publishCredentials', $data)) {
            $object->publishCredentials = null;
            unset($data['publishCredentials']);
        }
        if (\array_key_exists('scope', $data) && $data['scope'] !== null) {
            $object->scope = $data['scope'];
            unset($data['scope']);
        }
        elseif (\array_key_exists('scope', $data)) {
            $object->scope = null;
            unset($data['scope']);
        }
        if (\array_key_exists('webhookCredentials', $data) && $data['webhookCredentials'] !== null) {
            $object->webhookCredentials = $this->denormalizer->denormalize($data['webhookCredentials'], \Logres\Generated\Model\WebhookCredentialsDTO::class, 'json', $context);
            unset($data['webhookCredentials']);
        }
        elseif (\array_key_exists('webhookCredentials', $data)) {
            $object->webhookCredentials = null;
            unset($data['webhookCredentials']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('allApplications', get_object_vars($data)) && null !== ($data->allApplications ?? null)) {
            $dataArray['allApplications'] = $data->allApplications;
        }
        if (array_key_exists('applicationId', get_object_vars($data)) && null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('clientIds', get_object_vars($data)) && null !== ($data->clientIds ?? null)) {
            $values = [];
            foreach ($data->clientIds as $value) {
                $values[] = $value;
            }
            $dataArray['clientIds'] = $values;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('publishBasePath', get_object_vars($data)) && null !== ($data->publishBasePath ?? null)) {
            $dataArray['publishBasePath'] = $data->publishBasePath;
        }
        if (array_key_exists('publishCredentials', get_object_vars($data)) && null !== ($data->publishCredentials ?? null)) {
            $dataArray['publishCredentials'] = $data->publishCredentials;
        }
        if (array_key_exists('scope', get_object_vars($data)) && null !== ($data->scope ?? null)) {
            $dataArray['scope'] = $data->scope;
        }
        if (array_key_exists('webhookCredentials', get_object_vars($data)) && null !== ($data->webhookCredentials ?? null)) {
            $normalized = $this->normalizer->normalize($data->webhookCredentials, 'json', $context);
            $dataArray['webhookCredentials'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateServiceAccountRequest::class => false];
    }
}