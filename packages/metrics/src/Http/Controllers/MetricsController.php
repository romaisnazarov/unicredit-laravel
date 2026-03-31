<?php

declare(strict_types=1);

namespace Tech\Metrics\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Tech\Metrics\Services\MetricsCollectorInterface;
use Throwable;

/**
 * Controller for exposing internal metrics for Prometheus.
 */
class MetricsController extends Controller
{
    protected MetricsCollectorInterface $collector;

    /**
     * MetricsController constructor.
     */
    public function __construct(MetricsCollectorInterface $collector)
    {
        $this->collector = $collector;
    }

    /**
     * Return all collected metrics in Prometheus text exposition format.
     *
     * @throws Throwable
     */
    public function index(): Response
    {
        $registry = $this->collector->getRegistry();

        $renderer = new \Prometheus\RenderTextFormat();
        $metrics = $renderer->render($registry->getMetricFamilySamples());

        return response($metrics, 200)
            ->header('Content-Type', \Prometheus\RenderTextFormat::MIME_TYPE);
    }
}
