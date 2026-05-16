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
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\TeacherRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\CorridorRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\RoomRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SchoolClassRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\SubjectRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\TeacherRepository;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\CorridorRepository;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\RoomRepository;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\SchoolClassRepository;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\SubjectRepository;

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

        $container->set(
            TeacherRepositoryInterface::class,
            function (Container $container) {
                return new TeacherRepository(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            CorridorRepositoryInterface::class,
            function (Container $container) {
                return new CorridorRepository(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            RoomRepositoryInterface::class,
            function (Container $container) {
                return new RoomRepository(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            SchoolClassRepositoryInterface::class,
            function (Container $container) {
                return new SchoolClassRepository(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            SubjectRepositoryInterface::class,
            function (Container $container) {
                return new SubjectRepository(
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
