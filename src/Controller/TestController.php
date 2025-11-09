<?php

namespace Yamous\EventDebugBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class TestController extends AbstractController
{
    #[Route('/event-debug/test', name: 'event_debug_test')]
    public function test(EventDispatcherInterface $dispatcher): Response
    {
        // Dispatch plusieurs événements
        $dispatcher->dispatch(new \stdClass(), 'app.custom.event_1');
        $dispatcher->dispatch(new \stdClass(), 'app.custom.event_2');
        $dispatcher->dispatch(new \stdClass(), 'app.custom.event_3');

        return new Response('Events dispatched! Check the Symfony profiler toolbar.');
    }
}