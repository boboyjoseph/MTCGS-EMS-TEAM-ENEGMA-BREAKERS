<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContentSecurityPolicyTest extends TestCase
{
    public function test_content_security_policy_header_is_added_outside_local_environment(): void
    {
        $response = $this->get('/up');

        $response->assertOk();
        $policy = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringContainsString("connect-src 'self'", $policy);
        $this->assertStringNotContainsString('http://127.0.0.1:18942', $policy);
    }

    public function test_device_registration_policy_allows_only_the_local_discovery_bridge(): void
    {
        $response = $this->get('/admin/devices/create');

        $policy = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("connect-src 'self' http://127.0.0.1:18942", $policy);
        $this->assertStringNotContainsString('http://localhost', $policy);
        $this->assertSame('camera=(), microphone=(), geolocation=(self)', $response->headers->get('Permissions-Policy'));
    }

    public function test_content_security_policy_header_is_added_in_local_environment(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $response = $this->get('/up');

        $response->assertOk();
        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy'));
    }
}