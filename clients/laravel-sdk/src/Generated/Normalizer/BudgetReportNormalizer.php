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
class BudgetReportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\BudgetReport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\BudgetReport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\BudgetReport();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\BudgetReport::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('budgetBytes', $data) && $data['budgetBytes'] !== null) {
            $object->budgetBytes = $data['budgetBytes'];
        }
        elseif (\array_key_exists('budgetBytes', $data)) {
            $object->budgetBytes = null;
        }
        if (\array_key_exists('compiledBytes', $data) && $data['compiledBytes'] !== null) {
            $object->compiledBytes = $data['compiledBytes'];
        }
        elseif (\array_key_exists('compiledBytes', $data)) {
            $object->compiledBytes = null;
        }
        if (\array_key_exists('evictions', $data) && $data['evictions'] !== null) {
            $object->evictions = $data['evictions'];
        }
        elseif (\array_key_exists('evictions', $data)) {
            $object->evictions = null;
        }
        if (\array_key_exists('limitBytes', $data) && $data['limitBytes'] !== null) {
            $object->limitBytes = $data['limitBytes'];
        }
        elseif (\array_key_exists('limitBytes', $data)) {
            $object->limitBytes = null;
        }
        if (\array_key_exists('linearBytes', $data) && $data['linearBytes'] !== null) {
            $object->linearBytes = $data['linearBytes'];
        }
        elseif (\array_key_exists('linearBytes', $data)) {
            $object->linearBytes = null;
        }
        if (\array_key_exists('loaded', $data) && $data['loaded'] !== null) {
            $object->loaded = $data['loaded'];
        }
        elseif (\array_key_exists('loaded', $data)) {
            $object->loaded = null;
        }
        if (\array_key_exists('refused', $data) && $data['refused'] !== null) {
            $object->refused = $data['refused'];
        }
        elseif (\array_key_exists('refused', $data)) {
            $object->refused = null;
        }
        if (\array_key_exists('reserveBytes', $data) && $data['reserveBytes'] !== null) {
            $object->reserveBytes = $data['reserveBytes'];
        }
        elseif (\array_key_exists('reserveBytes', $data)) {
            $object->reserveBytes = null;
        }
        if (\array_key_exists('rssBytes', $data) && $data['rssBytes'] !== null) {
            $object->rssBytes = $data['rssBytes'];
        }
        elseif (\array_key_exists('rssBytes', $data)) {
            $object->rssBytes = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->budgetBytes ?? null)) {
            $dataArray['budgetBytes'] = $data->budgetBytes;
        }
        if (null !== ($data->compiledBytes ?? null)) {
            $dataArray['compiledBytes'] = $data->compiledBytes;
        }
        if (null !== ($data->evictions ?? null)) {
            $dataArray['evictions'] = $data->evictions;
        }
        if (null !== ($data->limitBytes ?? null)) {
            $dataArray['limitBytes'] = $data->limitBytes;
        }
        if (null !== ($data->linearBytes ?? null)) {
            $dataArray['linearBytes'] = $data->linearBytes;
        }
        if (null !== ($data->loaded ?? null)) {
            $dataArray['loaded'] = $data->loaded;
        }
        if (null !== ($data->refused ?? null)) {
            $dataArray['refused'] = $data->refused;
        }
        if (null !== ($data->reserveBytes ?? null)) {
            $dataArray['reserveBytes'] = $data->reserveBytes;
        }
        if (array_key_exists('rssBytes', get_object_vars($data)) && null !== ($data->rssBytes ?? null)) {
            $dataArray['rssBytes'] = $data->rssBytes;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\BudgetReport::class => false];
    }
}