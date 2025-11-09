<?php

namespace Yamous\EventDebugBundle\Debug;

use Yamous\EventDebugBundle\Services\EventLog;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class LoggingEventDispatcher implements EventDispatcherInterface
{
    public function __construct(
        private EventDispatcherInterface $inner,
        private EventLog $log
    ) {}

    public function dispatch(object $event, ?string $eventName = null): object
    {
        $name = $eventName ?? get_class($event);

        $start = microtime(true);
        $result = $this->inner->dispatch($event, $eventName);
        $duration = microtime(true) - $start;

        $this->log->add($name, $event, $duration);

        return $result;
    }

    public function addListener(string $eventName, $listener, int $priority = 0): void
    {
        $this->inner->addListener($eventName, $listener, $priority);
    }
    public function addSubscriber(EventSubscriberInterface $subscriber): void
    {
        $this->inner->addSubscriber($subscriber);
    }
    public function removeListener(string $eventName, $listener): void
    {
        $this->inner->removeListener($eventName, $listener);
    }
    public function removeSubscriber(EventSubscriberInterface $subscriber): void
    {
        $this->inner->removeSubscriber($subscriber);
    }
    public function getListeners(string $eventName = null): array
    {
        return $this->inner->getListeners($eventName);
    }
    public function hasListeners(string $eventName = null): bool
    {
        return $this->inner->hasListeners($eventName);
    }

    public function getListenerPriority(string $eventName, callable $listener): ?int
    {
        return $this->inner->getListenerPriority($eventName, $listener);
    }
}
