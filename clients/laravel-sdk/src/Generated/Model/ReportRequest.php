<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ReportRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<Failure>|null
     */
    public ?array $failures;
    /**
     * @var list<ExchangeWindow>|null
     */
    public ?array $metrics;
    /**
     * @var list<RouteState>|null
     */
    public ?array $routes;
    /**
     * @var string|null
     */
    public ?string $runtimeId;
    /**
     * @var list<TestAnswer>|null
     */
    public ?array $tests;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'failures' => 'failures', 'metrics' => 'metrics', 'routes' => 'routes', 'runtimeId' => 'runtimeId', 'tests' => 'tests'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema ?? null;
    }
    /**
     * @param string|null $dollarSchema
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->dollarSchema = $dollarSchema;

        return $this;
    }
    /**
     * @return list<Failure>|null
     */
    public function getFailures(): ?array
    {
        return $this->failures ?? null;
    }
    /**
     * @param list<Failure>|null $failures
     */
    public function setFailures(?array $failures): self
    {
        $this->failures = $failures;

        return $this;
    }
    /**
     * @return list<ExchangeWindow>|null
     */
    public function getMetrics(): ?array
    {
        return $this->metrics ?? null;
    }
    /**
     * @param list<ExchangeWindow>|null $metrics
     */
    public function setMetrics(?array $metrics): self
    {
        $this->metrics = $metrics;

        return $this;
    }
    /**
     * @return list<RouteState>|null
     */
    public function getRoutes(): ?array
    {
        return $this->routes ?? null;
    }
    /**
     * @param list<RouteState>|null $routes
     */
    public function setRoutes(?array $routes): self
    {
        $this->routes = $routes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

        return $this;
    }
    /**
     * @return list<TestAnswer>|null
     */
    public function getTests(): ?array
    {
        return $this->tests ?? null;
    }
    /**
     * @param list<TestAnswer>|null $tests
     */
    public function setTests(?array $tests): self
    {
        $this->tests = $tests;

        return $this;
    }
}