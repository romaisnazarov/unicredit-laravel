<?php

declare(strict_types=1);

namespace Tech\Metrics\Services;

use Prometheus\CollectorRegistry;
use Prometheus\Exception\MetricsRegistrationException;
use Prometheus\Storage\Adapter;

/**
 * Class MetricsCollector
 *
 * Implements MetricsCollectorInterface using the PromPHP client library.
 * Provides methods to increment counters, observe histograms, and manipulate gauges.
 */
class MetricsCollector implements MetricsCollectorInterface
{
    /** Collector registry for Prometheus metrics. */
    protected CollectorRegistry $registry;

    /** Default labels. */
    protected array $defaultLabels = [];

    /**
     * MetricsCollector constructor.
     *
     * Initializes the collector registry with the given storage adapter.
     */
    public function __construct(Adapter $adapter)
    {
        $this->registry = new CollectorRegistry($adapter);
        $this->defaultLabels = [
            'dc' => config('app.dc_name'),
            'container' => gethostname()
        ];
    }

    /**
     * Increment a counter metric by 1.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param array<string, string> $labels Optional labels for the metric.
     *
     * @throws MetricsRegistrationException
     */
    public function increment(string $namespace, string $metric, array $labels = []): void
    {
        $labels = $this->withDefaultLabels($labels);
        $counter = $this->registry->getOrRegisterCounter(
            $namespace,
            $metric,
            "{$metric} counter",
            array_keys($labels)
        );

        $counter->inc($labels);
    }

    /**
     * Observe a value for a histogram metric.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param float $value Observed value.
     * @param array<string, string> $labels Optional labels for the metric.
     *
     * @throws MetricsRegistrationException
     */
    public function observe(string $namespace, string $metric, float $value, array $labels = []): void
    {
        $labels = $this->withDefaultLabels($labels);
        $histogram = $this->registry->getOrRegisterHistogram(
            $namespace,
            $metric,
            "{$metric} histogram",
            array_keys($labels)
        );

        $histogram->observe($value, $labels);
    }

    /**
     * Increment a gauge metric by 1.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param array<string, string> $labels Optional labels for the metric.
     *
     * @throws MetricsRegistrationException
     */
    public function incrementGauge(string $namespace, string $metric, array $labels = []): void
    {
        $labels = $this->withDefaultLabels($labels);
        $gauge = $this->registry->getOrRegisterGauge(
            $namespace,
            $metric,
            "{$metric} gauge",
            array_keys($labels)
        );

        $gauge->inc($labels);
    }

    /**
     * Decrement a gauge metric by 1.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param array<string, string> $labels Optional labels for the metric.
     *
     * @throws MetricsRegistrationException
     */
    public function decrementGauge(string $namespace, string $metric, array $labels = []): void
    {
        $labels = $this->withDefaultLabels($labels);
        $gauge = $this->registry->getOrRegisterGauge(
            $namespace,
            $metric,
            "{$metric} gauge",
            array_keys($labels)
        );

        $gauge->dec($labels);
    }

    /**
     * Set a gauge metric to a specific value.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param float $value Value to set.
     * @param array<string, string> $labels Optional labels for the metric.
     *
     * @throws MetricsRegistrationException
     */
    public function setGauge(string $namespace, string $metric, float $value, array $labels = []): void
    {
        $labels = $this->withDefaultLabels($labels);
        $gauge = $this->registry->getOrRegisterGauge(
            $namespace,
            $metric,
            "{$metric} gauge",
            array_keys($labels)
        );

        $gauge->set($value, $labels);
    }

    /**
     * Get the underlying Prometheus collector registry.
     */
    public function getRegistry(): CollectorRegistry
    {
        return $this->registry;
    }

    private function withDefaultLabels(array $labels): array
    {
        return array_merge($this->defaultLabels, $labels);
    }
}
