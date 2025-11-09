<?php

namespace Yamous\EventDebugBundle\Controller;

use Yamous\EventDebugBundle\Service\EventLog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EventDebugController extends AbstractController
{
    #[Route('/_event_debug', name: 'event_debug_index')]
    public function index(EventLog $log): Response
    {
        return $this->render('@EventDebug/event_debug/index.html.twig', [
            'events' => $log->all(),
        ]);
    }

    #[Route('/_event_debug/{id}', name: 'event_debug_show')]
    public function show(int $id, EventLog $log): Response
    {
        $event = $log->get($id);

        if (!$event) {
            throw $this->createNotFoundException();
        }

        return $this->render('@EventDebug/event_debug/show.html.twig', [
            'event' => $event,
        ]);
    }
}
