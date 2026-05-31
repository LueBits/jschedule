<?php

declare(strict_types=1);

namespace Lenne\Component\JSchedule\Site\Service;

use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;

final class FrontendAccessService
{
    private const SESSION_KEY = 'jschedule.authenticated';

    public function isAuthenticated(): bool
    {
        return (bool) $this->getSession()->get(self::SESSION_KEY, false);
    }

    public function authenticate(string $password): bool
    {
        $configPassword = (string) ComponentHelper::getParams('com_jschedule')->get('frontend_password', '');

        if ($configPassword === '') {
            return false;
        }

        if (!hash_equals($configPassword, $password)) {
            return false;
        }

        Factory::getSession()->set(self::SESSION_KEY, true);

        return true;
    }

    public function logout(): void
    {
        $this->getSession()->remove(self::SESSION_KEY);
    }

    private function getSession()
    {
        return Factory::getApplication()->getSession();
    }
}
