<?php

defined('_JEXEC') or die;

use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Lenne\Component\JSchedule\Administrator\Extension\JScheduleComponent;
use Lenne\Component\JSchedule\Administrator\Infrastructure\MVC\MVCFactory as CustomMVCFactory;

return new class implements ServiceProviderInterface {

    public function register(Container $container)
    {
        $container->registerServiceProvider(new ComponentDispatcherFactory('\\Lenne\\Component\\JSchedule'));

        $container->set(MVCFactoryInterface::class, function (Container $container) {
            $namespace = '\\Lenne\\Component\\JSchedule';
            return new CustomMVCFactory($namespace, $container);
        });
        $container->set(
            ComponentInterface::class,
            function (Container $container) {
                $component = new JScheduleComponent(
                    $container->get(ComponentDispatcherFactoryInterface::class)
                );
                $component->setMVCFactory($container->get(MVCFactoryInterface::class));
                $component->register($container);

                return $component;
            }
        );
    }
};
