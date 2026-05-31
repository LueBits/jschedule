<?php

defined('_JEXEC') or die;

use Joomla\CMS\Component\Router\RouterFactoryInterface;
use Joomla\CMS\Dispatcher\ComponentDispatcherFactoryInterface;
use Joomla\CMS\Extension\ComponentInterface;
use Joomla\CMS\Extension\Service\Provider\ComponentDispatcherFactory;
use Joomla\CMS\Extension\Service\Provider\MVCFactory;
use Joomla\CMS\Extension\Service\Provider\RouterFactory;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

use Lenne\Component\JSchedule\Administrator\Extension\JScheduleComponent;
use Lenne\Component\JSchedule\Administrator\Infrastructure\MVC\MVCFactory as CustomMVCFactory;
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
use Lenne\Component\JSchedule\Site\Service\CoupledLessonAggregator;
use Lenne\Component\JSchedule\Site\Service\DayOverviewService;
use Lenne\Component\JSchedule\Site\Service\Formatter\ClassLabelFormatter;
use Lenne\Component\JSchedule\Site\Service\Formatter\PeriodLabelFormatter;
use Lenne\Component\JSchedule\Site\Service\Formatter\SupervisionPeriodFormatter;
use Lenne\Component\JSchedule\Site\Service\FrontendAccessService;
use Lenne\Component\JSchedule\Site\Service\LessonPresentationAggregator;
use Lenne\Component\JSchedule\Site\Service\Presentation\AutoMergePresentationStrategy;
use Lenne\Component\JSchedule\Site\Service\Presentation\ConfiguredGroupsPresentationStrategy;
use Lenne\Component\JSchedule\Site\Service\Presentation\SingleLessonPresentationStrategy;
use Lenne\Component\JSchedule\Site\Service\PresentationDateResolver;

return new class() implements ServiceProviderInterface {

    public function register(Container $container): void
    {
        // Standard Joomla Service Provider einbinden
        $container->registerServiceProvider(new MVCFactory('\\Lenne\\Component\\JSchedule'));
        $container->registerServiceProvider(new ComponentDispatcherFactory('\\Lenne\\Component\\JSchedule'));
        $container->registerServiceProvider(new RouterFactory('\\Lenne\\Component\\JSchedule'));

        $container->set(
            MVCFactoryInterface::class,
            function (Container $container) {
                return new CustomMVCFactory(
                    '\\Lenne\\Component\\JSchedule',
                    $container
                );
            }
        );

        $this->registerAdmin($container);
        $this->registerSite($container);

        $container->set(
            ComponentInterface::class,
            function (Container $container) {
                $component = new JScheduleComponent(
                    $container->get(ComponentDispatcherFactoryInterface::class)
                );
                $component->setMVCFactory($container->get(MVCFactoryInterface::class));

                return $component;
            }
        );
    }

    private function registerSite(Container $container): void
    {
        $container->set(
            LessonPresentationAggregator::class,
            function (Container $container) {
                $service = new LessonPresentationAggregator();
                $service->setContainer($container);
                return $service;
            }
        );

        $container->set(
            DayOverviewService::class,
            fn(Container $c) => new DayOverviewService(
                $c->get(DatabaseInterface::class),
                $c->get(CoupledLessonAggregator::class),
                $c->get(LessonPresentationAggregator::class),
                $c->get(SupervisionPeriodFormatter::class)
            )
        );

        $container->set(
            PresentationDateResolver::class,
            fn(Container $c) => new PresentationDateResolver($c->get(DatabaseInterface::class))
        );

        $container->set(
            SingleLessonPresentationStrategy::class,
            fn(Container $c) => new SingleLessonPresentationStrategy(
                $c->get(PeriodLabelFormatter::class)
            )
        );

        $container->set(
            ConfiguredGroupsPresentationStrategy::class,
            fn(Container $c) => new ConfiguredGroupsPresentationStrategy(
                $c->get(PeriodLabelFormatter::class)
            )
        );

        $container->set(
            AutoMergePresentationStrategy::class,
            fn(Container $c) => new AutoMergePresentationStrategy(
                $c->get(PeriodLabelFormatter::class)
            )
        );

        $container->set(
            CoupledLessonAggregator::class,
            fn(Container $c) => new CoupledLessonAggregator(
                $c->get(ClassLabelFormatter::class)
            )
        );

        $container->set(
            FrontendAccessService::class,
            fn() => new FrontendAccessService()
        );

        $container->share(
            PeriodLabelFormatter::class,
            fn() => new PeriodLabelFormatter()
        );

        $container->share(
            SupervisionPeriodFormatter::class,
            fn() => new SupervisionPeriodFormatter()
        );
        
        $container->share(
            ClassLabelFormatter::class,
            fn() => new ClassLabelFormatter()
        );
    }

    private function registerAdmin(Container $container): void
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
    }
};
