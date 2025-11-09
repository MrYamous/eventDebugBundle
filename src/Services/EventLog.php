<?php

namespace Yamous\EventDebugBundle\Services;

class EventLog
{
    private array $events = [];
    private int $counter = 0;
    public function add(string $name, object $payload, ?float $duration = null): void
    {
        $this->events[++$this->counter] = [
            'id'        => $this->counter,
            'name'      => $name,
            'payload'   => $this->extractEventData($payload),
            'duration'  => $duration,
            'timestamp' => microtime(true),
        ];
    }

    public function all(): array
    {
        return array_reverse($this->events, true);
    }

    public function get(int $id): ?array
    {
        return $this->events[$id] ?? null;
    }

    public function clear(): void
    {
        $this->events = [];
    }

    private function extractEventData(object $event): array
    {
        $data = [];
        
        try {
            $reflection = new \ReflectionClass($event);
            
            foreach ($reflection->getProperties() as $property) {
                if ($property->isPublic() || $property->isProtected()) {
                    $property->setAccessible(true);
                    $value = $property->getValue($event);
                    
                    if (is_scalar($value) || is_array($value) || is_null($value)) {
                        $data[$property->getName()] = $value;
                    } elseif (is_object($value)) {
                        $data[$property->getName()] = get_class($value);
                    }
                }
            }
            
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $methodName = $method->getName();
                if (str_starts_with($methodName, 'get') && $method->getNumberOfRequiredParameters() === 0) {
                    try {
                        $value = $method->invoke($event);
                        $key = lcfirst(substr($methodName, 3));
                        
                        if (is_scalar($value) || is_null($value)) {
                            $data[$key] = $value;
                        } elseif (is_object($value)) {
                            $data[$key] = get_class($value);
                        }
                    } catch (\Throwable) {}
                }
            }
        } catch (\Throwable $e) {
            $data['error'] = 'Could not extract event data: ' . $e->getMessage();
        }
        
        return $data;
    }
}
