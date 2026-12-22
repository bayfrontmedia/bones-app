<?php

namespace App\Events;

use Bayfront\Bones\Abstracts\EventSubscriber;
use Bayfront\Bones\Application\Services\Events\EventSubscription;
use Bayfront\Bones\Application\Utilities\App;
use Bayfront\Bones\Interfaces\EventSubscriberInterface;
use Bayfront\HttpResponse\Response;

/**
 * Actions to perform in order to bootstrap the application.
 */
class BootstrapEvents extends EventSubscriber implements EventSubscriberInterface
{

    protected Response $response;

    /**
     * The container will resolve any dependencies.
     */
    public function __construct(Response $response)
    {
        $this->response = $response;
    }

    /**
     * @inheritDoc
     */
    public function getSubscriptions(): array
    {

        return [
            new EventSubscription('app.bootstrap', [$this, 'modifyResponseHeaders'], 10),
            new EventSubscription('app.http', [$this, 'sampleGreeting'], 10)
        ];

    }

    /**
     * Add the X-Application header to the HTTP response.
     *
     * @return void
     */
    public function modifyResponseHeaders(): void
    {

        $this->response->setHeaders([
            'X-Application' => 'Bones'
        ]);

    }

    /**
     * Return a sample response confirmation that Bones is successfully installed.
     * If handling HTTP requests, this would typically be removed in favor of using a router.
     *
     * No response is sent when Bones is in maintenance mode.
     *
     * @return void
     */
    public function sampleGreeting(): void
    {

        if (App::isDown()) { // This event executes before Bones checks for maintenance mode
            return;
        }

        $this->response->setBody('<h1>Bones v' . App::getBonesVersion() . ' is successfully installed!</h1>')->send();
    }

}