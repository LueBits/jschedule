<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Pagination\Pagination;
use Joomla\DI\ContainerAwareInterface;
use Joomla\DI\ContainerAwareTrait;
use Lenne\Component\JSchedule\Administrator\Infrastructure\Contracts\ScheduleRepositoryInterface;

final class LessonsModel extends ListModel implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    protected $context = 'com_jschedule.lessons';

    public function __construct(array $config = [])
    {
        // $config['filter_fields'] = array(
        //     'id',
        //     'title',
        //     'description',
        //     'category_title',
        //     'year_levels',
        //     'default_capacity'
        // );
        parent::__construct($config);
    }
//        private readonly ?ScheduleRepositoryInterface $repository = null

    /**
     * Holt eine Liste von Lessons (mit Filter + Pagination)
     */
    public function getItems(): array
    {
        $filters = $this->getState('filter', []);

        return $this->getRepository()->findAll($filters);
    }

    /**
     * Einzelne Lesson
     */
    public function getItem(int $id): ?object
    {
        return $this->getRepository()->findById($id);
    }

    /**
     * Speichern (Create/Update)
     */
    public function save(array $data): bool
    {
        return $this->getRepository()->save($data);
    }

    /**
     * Löschen
     */
    public function delete(array $ids): bool
    {
        foreach ($ids as $id) {
            $this->getRepository()->delete((int) $id);
        }

        return true;
    }

    /**
     * Repository Access (DI-safe fallback)
     */
    private function getRepository(): ScheduleRepositoryInterface
    {
        if ($this->repository !== null) {
            return $this->repository;
        }

        /** @var ScheduleRepositoryInterface $yearService */
        $service = $this->getContainer()->get(ScheduleRepositoryInterface::class);
        $this->repository = $service;

        return $service;
    }
}
