<?php

namespace Lenne\Component\JSchedule\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ScheduleRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\ScheduleRepository;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Importer\UntisZipExtractor;

use Lenne\Component\JSchedule\Administrator\Infrastructure\Service\AclService;

class JScheduleComponent extends MVCComponent implements ServiceProviderInterface
{
    public function register(Container $container): void
    {
        $container->set(
            ScheduleRepositoryInterface::class,
            function (Container $container) {
                return new ScheduleRepository(
                    $container->get(DatabaseInterface::class)
                );
            }
        );



        $container->share(
            AclService::class,
            function (Container $container) {
                return new AclService(Factory::getApplication());
            }
        );

        $container->share(
            UntisZipExtractor::class,
            function (Container $container) {
                return new UntisZipExtractor();
            }
        );
    }
}
