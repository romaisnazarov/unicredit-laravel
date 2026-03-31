<?php

declare(strict_types=1);

namespace Tech\Monitor\Logging;

use Monolog\Level;
use Monolog\Logger;
use OpenSearch\ClientBuilder;

class OpenSearchLoggerFactory
{
    public function __invoke(array $config): Logger
    {
        $hosts = $config['hosts'] ?? config('database.connections.opensearch.hosts', []);

        if (is_string($hosts)) {
            $hosts = array_map('trim', explode(',', $hosts));
        }

        if (!is_array($hosts) || empty($hosts)) {
            $hosts = ['http://localhost:9200'];
        }

        $builder = ClientBuilder::create()->setHosts($hosts);

        $username = $config['basic_auth']['username'] ?? config('database.connections.opensearch.basic_auth.username');
        $password = $config['basic_auth']['password'] ?? config('database.connections.opensearch.basic_auth.password');

        if (!empty($username) && !empty($password)) {
            $builder->setBasicAuthentication($username, $password);
        }

        $sslConfig = $config['ssl'] ?? config('database.connections.opensearch.ssl', []);
        $sslVerification = $config['options']['ssl_verification'] ??
            config('database.connections.opensearch.options.ssl_verification', true);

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
            if ($sslVerification === false || $sslVerification === 'false') {
                $builder->setSSLVerification(false);
            } else {
                $builder->setSSLVerification(true);
            }
        }

        $client = $builder->build();

        $handler = new OpenSearchLoggerHandler(
            $client,
            $config['index_name'],
            Level::fromName($config['log_level'])
        );

        return new Logger('opensearch', [$handler]);
    }
}
