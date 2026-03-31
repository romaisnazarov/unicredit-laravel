<?php

declare(strict_types=1);

use Tests\TestCase;

class SecureHeadersTest extends TestCase
{
    /**
     * @test
     */
    public function responses_contain_permissions_and_feature_policy_headers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('Permissions-Policy');
        $response->assertHeader('Feature-Policy');
    }
}
