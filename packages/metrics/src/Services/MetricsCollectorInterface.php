<?php

declare(strict_types=1);

namespace Tech\Metrics\Services;

use Prometheus\CollectorRegistry;

/**
 * Interface MetricsCollectorInterface
 *
 * Provides an abstraction for collecting application metrics.
 * Supports counters, histograms, and gauges.
 */
interface MetricsCollectorInterface
{
    /**
     * Increment a counter metric by 1.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param array<string,string> $labels Optional labels for the metric.
     */
    public function increment(string $namespace, string $metric, array $labels = []): void;

    /**
     * Observe a value for a histogram metric.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param float $value Value to observe.
     * @param array<string,string> $labels Optional labels for the metric.
     */
    public function observe(string $namespace, string $metric, float $value, array $labels = []): void;

    /**
     * Increment a gauge metric by 1.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param array<string,string> $labels Optional labels for the metric.
     */
    public function incrementGauge(string $namespace, string $metric, array $labels = []): void;

    /**
     * Decrement a gauge metric by 1.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param array<string,string> $labels Optional labels for the metric.
     */
    public function decrementGauge(string $namespace, string $metric, array $labels = []): void;

    /**
     * Set a gauge metric to a specific value.
     *
     * @param string $namespace Metric namespace.
     * @param string $metric Metric name.
     * @param float $value Value to set.
     * @param array<string,string> $labels Optional labels for the metric.
     */
    public function setGauge(string $namespace, string $metric, float $value, array $labels = []): void;

    /**
     * Get the underlying Prometheus collector registry.
     *
     * This allows access to the raw Prometheus client for advanced operations.
     */
    public function getRegistry(): CollectorRegistry;
}
