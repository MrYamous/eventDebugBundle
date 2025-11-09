<?php

namespace Yamous\EventDebugBundle\DataCollector;

use Yamous\EventDebugBundle\Services\EventLog;
use Symfony\Component\HttpKernel\DataCollector\DataCollector;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class EventCollector extends DataCollector
{
    public function __construct(private EventLog $log) 
    {
        $this->data = ['events' => []];
    }

    public function collect(Request $request, Response $response, ?\Throwable $exception = null): void
    {
        $this->data['events'] = $this->log->all();
    }

    public function reset(): void
    {
        $this->data = ['events' => []];
        $this->log->clear();
    }

    public function getEvents(): array
    {
        return $this->data['events'] ?? [];
    }

    public static function getTemplate(): ?string
    {
        return 'views/event_debug/panel.html.twig';
    }

    public function getName(): string
    {
        return 'yamous_event_debug';
    }
}