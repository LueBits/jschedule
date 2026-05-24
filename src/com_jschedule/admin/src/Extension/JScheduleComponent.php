<?php

namespace Lenne\Component\JSchedule\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Extension\MVCComponent;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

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
use Lenne\Component\JSchedule\Administrator\Infrastructure\Service\FileUploadService;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Service\ZipExtractor;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\CorridorMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\LessonImportMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\RoomMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\SchoolClassMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\SubjectMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\SupervisionImportMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\Mapper\TeacherMapper;
use Lenne\Component\JSchedule\Administrator\Application\Import\ImportEngine;
use Lenne\Component\JSchedule\Administrator\Domain\Service\MasterDataSynchronizer;
use Lenne\Component\JSchedule\Administrator\Domain\Service\LessonStageImporter;
use Lenne\Component\JSchedule\Administrator\Domain\Service\SupervisionStageImporter;
use Lenne\Component\JSchedule\Administrator\Domain\Service\LessonMergeService;
use Lenne\Component\JSchedule\Administrator\Domain\Service\SupervisionMergeService;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ImportLogRepositoryInterface;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Repository\ImportLogRepository;
use Lenne\Component\JSchedule\Administrator\Application\Policy\PolicyFactory;

use Lenne\Component\JSchedule\Site\Service\DayOverviewService;
use Lenne\Component\JSchedule\Site\Service\LessonPresentationAggregator;
use Lenne\Component\JSchedule\Site\Service\PresentationDateResolver;

class JScheduleComponent extends MVCComponent implements ServiceProviderInterface
{
    public function register(Container $container): void
    {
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
            ZipExtractor::class,
            function (Container $container) {
                return new ZipExtractor();
            }
        );

        $container->share(
            CorridorMapper::class,
            function (Container $container) {
                return new CorridorMapper();
            }
        );

        $container->share(
            LessonImportMapper::class,
            function (Container $container) {
                return new LessonImportMapper();
            }
        );

        $container->share(
            RoomMapper::class,
            function (Container $container) {
                return new RoomMapper();
            }
        );

        $container->share(
            SchoolClassMapper::class,
            function (Container $container) {
                return new SchoolClassMapper();
            }
        );

        $container->share(
            SubjectMapper::class,
            function (Container $container) {
                return new SubjectMapper();
            }
        );

        $container->share(
            SupervisionImportMapper::class,
            function (Container $container) {
                return new SupervisionImportMapper();
            }
        );

        $container->share(
            TeacherMapper::class,
            function (Container $container) {
                return new TeacherMapper();
            }
        );

        $container->set(
            ImportLogRepositoryInterface::class,
            function (Container $container) {
                return new ImportLogRepository(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            FileUploadService::class,
            function (Container $container) {
                return new FileUploadService();
            }
        );

        $container->set(
            MasterDataSynchronizer::class,
            function (Container $container) {
                return new MasterDataSynchronizer(
                    $container->get(TeacherRepositoryInterface::class),
                    $container->get(RoomRepositoryInterface::class),
                    $container->get(SubjectRepositoryInterface::class),
                    $container->get(SchoolClassRepositoryInterface::class),
                    $container->get(CorridorRepositoryInterface::class)
                );
            }
        );

        $container->set(
            LessonStageImporter::class,
            function (Container $container) {
                return new LessonStageImporter(
                    $container->get(DatabaseInterface::class),
                    $container->get(LessonImportMapper::class)
                );
            }
        );

        $container->set(
            SupervisionStageImporter::class,
            function (Container $container) {
                return new SupervisionStageImporter(
                    $container->get(DatabaseInterface::class),
                    $container->get(SupervisionImportMapper::class)
                );
            }
        );

        $container->set(
            LessonMergeService::class,
            function (Container $container) {
                return new LessonMergeService(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            SupervisionMergeService::class,
            function (Container $container) {
                return new SupervisionMergeService(
                    $container->get(DatabaseInterface::class)
                );
            }
        );

        $container->set(
            PolicyFactory::class,
            function (Container $container) {
                return new PolicyFactory();
            }
        );

        $container->set(
            ImportEngine::class,
            function (Container $container) {
                return new ImportEngine(
                    $container->get(ZipExtractor::class),
                    $container->get(MasterDataSynchronizer::class),
                    $container->get(LessonStageImporter::class),
                    $container->get(SupervisionStageImporter::class),
                    $container->get(LessonMergeService::class),
                    $container->get(SupervisionMergeService::class),
                );
            }
        );

        $container->set(
            LessonPresentationAggregator::class,
            function (Container $container) {
                return new LessonPresentationAggregator();
            }
        );

        $container->set(
            DayOverviewService::class,
            function (Container $container) {
                return new DayOverviewService(
                    $container->get(DatabaseInterface::class),
                    $container->get(LessonPresentationAggregator::class),
                );
            }
        );

        $container->set(
            PresentationDateResolver::class,
            function (Container $container) {
                return new PresentationDateResolver();
            }
        );
    }
}
