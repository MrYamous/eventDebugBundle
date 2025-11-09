<?php

namespace Yamous\EventDebugBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Yamous\EventDebugBundle\Controller\TestController;

class EventDebugBundle extends AbstractBundle
{
    public function getPath(): string
    {
        $path = __DIR__;
        return $path;
    }

    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('Resources/config/routes.yaml');
    }
    
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('Resources/config/services.yaml');

        $services = $container->services();
        $services->set('yamous_event_debug.test_controller', TestController::class)
            ->tag('controller.service_arguments')
            ->public();
    }
}