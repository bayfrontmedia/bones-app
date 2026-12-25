<?php

namespace App\Tests;

use Bayfront\Bones\Bones;

class HttpTest extends AppTestCase
{

    public function testGreeting(): void
    {

        $result = $this->runHttp();

        $this->assertSame(0, $result['code'], $result['output']);
        $this->assertSame('<h1>Bones v' . Bones::VERSION . ' is successfully installed!</h1>', $result['output']);

    }

    public function testResponseHeaders(): void
    {

        $this->writeFile($this->dir . '/resources/bootstrap.php', '<?php
            register_shutdown_function(function () use ($container) {
                echo json_encode($container->get("response")->getHeaders());
            });
        ');

        $output = $this->runHttp()['output'];

        $this->assertStringContainsString('"X-Application":"Bones"', $output);
        $this->assertStringNotContainsString('X-Application-Version', $output);

    }

    public function testNotFoundUsesErrorsController(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->writeFile($this->dir . '/resources/bootstrap.php', '<?php \Bayfront\Bones\Application\Utilities\App::abort(404);');

        $this->assertSame('<h1>&#x26D4; 404: Not Found</h1>', $this->runHttp('/missing')['output']);

    }

    public function testServerErrorMessageIsHidden(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->writeFile($this->dir . '/resources/bootstrap.php', '<?php throw new Exception("Sensitive");');

        $output = $this->runHttp()['output'];

        $this->assertStringContainsString('<strong>Message:</strong> Internal Server Error', $output);
        $this->assertStringNotContainsString('Sensitive', $output);

    }

    public function testMaintenanceMode(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->assertSame(0, $this->runCli(['down', '--message=Back soon'])['code']);

        $output = $this->runHttp()['output'];

        $this->assertStringContainsString('<strong>Status:</strong> 503', $output);
        $this->assertStringContainsString('<strong>Message:</strong> Back soon', $output);

        $this->assertSame(0, $this->runCli(['up'])['code']);
        $this->assertStringNotContainsString('503', $this->runHttp()['output']);

    }

    /**
     * Forwarded headers can be set by any client, so they must only be used when sent by a trusted proxy.
     */
    public function testMaintenanceModeAllowListOnlyTrustsConfiguredProxies(): void
    {

        $this->setEnv('APP_DEBUG', 'false');

        $this->assertSame(0, $this->runCli(['down', '--allow=1.1.1.1'])['code']);

        $forwarded = ['HTTP_X_FORWARDED_FOR' => '1.1.1.1'];

        // No trusted proxies (default)

        $this->assertStringNotContainsString('503', $this->runHttp('/', ['REMOTE_ADDR' => '1.1.1.1'])['output']);
        $this->assertStringContainsString('<strong>Status:</strong> 503', $this->runHttp('/', $forwarded)['output']);

        // Trusted proxy

        $file = $this->dir . '/config/app.php';
        $config = str_replace("'trusted_proxies' => []", "'trusted_proxies' => ['10.0.0.0/8']", $this->readFile($file), $count);

        $this->assertSame(1, $count);

        $this->writeFile($file, $config);

        $this->assertStringNotContainsString('503', $this->runHttp('/', $forwarded)['output']);
        $this->assertStringContainsString('<strong>Status:</strong> 503', $this->runHttp('/', $forwarded + ['REMOTE_ADDR' => '2.2.2.2'])['output']);

    }

}
