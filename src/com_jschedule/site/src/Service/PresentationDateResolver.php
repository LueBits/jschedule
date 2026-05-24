<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Service;

defined('_JEXEC') or die;

use DateInterval;
use DateTimeImmutable;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Input\Input;

final readonly class PresentationDateResolver
{
    public function resolve(?Input $input = null): string
    {
        $input ??= Factory::getApplication()->getInput();

        /**
         * Frontend-Override hat immer Vorrang
         */
        $selectedDate = $input->getString('date');

        if (($selectedDate ?? '') !== '') {
            return $selectedDate;
        }

        $params = ComponentHelper::getParams('com_jschedule');

        $switchTime = (string) $params->get(
            'frontend_day_switch_time',
            '17:00'
        );

        $now = new DateTimeImmutable();

        $today = $now->format('Y-m-d');

        $switchDateTime = new DateTimeImmutable(
            $today . ' ' . $switchTime
        );

        /**
         * Vor Umschaltzeit:
         * -> heute
         */
        if ($now < $switchDateTime) {
            return $today;
        }

        /**
         * Nach Umschaltzeit:
         * -> morgen
         */
        return $now
            ->add(new DateInterval('P1D'))
            ->format('Y-m-d');
    }
}
