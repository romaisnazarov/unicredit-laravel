<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Illuminate\Support\ServiceProvider;
use OpenSearch\Client;
use OpenSearch\ClientBuilder;

final class OpenSearchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Client::class, static function () {
            $hosts = config('database.connections.opensearch.hosts', []);

            if (is_string($hosts)) {
                $hosts = array_map('trim', explode(',', $hosts));
            }

            if (!is_array($hosts) || empty($hosts)) {
                $hosts = ['http://localhost:9200'];
            }

            $builder = ClientBuilder::create()->setHosts($hosts);

            $username = config('database.connections.opensearch.basic_auth.username');
            $password = config('database.connections.opensearch.basic_auth.password');

            if (!empty($username) && !empty($password)) {
                $builder->setBasicAuthentication($username, $password);
            }

            $sslConfig = config('database.connections.opensearch.ssl', []);

            if (!empty($sslConfig['cert']) && file_exists($sslConfig['cert'])) {
                $builder->setSSLCert($sslConfig['cert'], $sslConfig['cert_password'] ?? '');
            }

            if (!empty($sslConfig['key']) && file_exists($sslConfig['key'])) {
                $builder->setSSLKey($sslConfig['key'], $sslConfig['key_password'] ?? '');
            }

            $caBundle = $sslConfig['ca_bundle'] ?? null;

            if (!empty($caBundle) && file_exists($caBundle)) {
                $builder->setSSLVerification($caBundle);
            } else {
                $sslVerification = config('database.connections.opensearch.options.ssl_verification', true);
                if ($sslVerification === false || $sslVerification === 'false') {
                    $builder->setSSLVerification(false);
                } else {
                    $builder->setSSLVerification(true);
                }
            }

            return $builder->build();
        });
    }

    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/search.php', 'search');
    }
}
