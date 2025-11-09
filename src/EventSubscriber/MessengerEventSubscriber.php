<?php

namespace Yamous\EventDebugBundle\EventSubscriber;

use Yamous\EventDebugBundle\Services\EventLog;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\Event\WorkerMessageHandledEvent;
use Symfony\Component\Messenger\Event\WorkerMessageFailedEvent;
use Symfony\Component\Messenger\Event\WorkerMessageReceivedEvent;

class MessengerEventSubscriber implements EventSubscriberInterface
{
    public function __construct(private EventLog $log) {}

    public static function getSubscribedEvents(): array
    {
        return [
            WorkerMessageReceivedEvent::class => 'onEvent',
            WorkerMessageHandledEvent::class  => 'onEvent',
            WorkerMessageFailedEvent::class   => 'onEvent',
        ];
    }

    public function onEvent(object $event): void
    {
        $this->log->add(get_class($event), $event);
    }
}
