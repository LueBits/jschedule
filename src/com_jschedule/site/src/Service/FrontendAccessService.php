<?php

/**
 * @package     JSchedule
 * @subpackage  com_jschedule
 *
 * @copyright   Copyright (C) 2026 LueBit Labs
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

declare(strict_types=1);

namespace LueBits\Component\JSchedule\Site\Service;

use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;

final class FrontendAccessService
{
    private const SESSION_KEY = 'jschedule.authenticated';

    public function isAuthenticated(): bool
    {
        $auth = $this->getSession()->get(self::SESSION_KEY);

        if (!is_array($auth)) {
            return false;
        }

        if (
            ($auth['password_hash'] ?? '') !== $this->getPasswordFingerprint()
        ) {
            $this->logout();

            return false;
        }

        $maxAge = $this->getMaxAgeSeconds();

        if (
            time() - (int) ($auth['authenticated_at'] ?? 0) > $maxAge
        ) {
            $this->logout();

            return false;
        }

        return true;
    }

    public function authenticate(string $password): bool
    {
        $configPassword = (string) ComponentHelper::getParams('com_jschedule')
            ->get('frontend_password', '');

        if ($configPassword === '') {
            return false;
        }

        if (!hash_equals($configPassword, $password)) {
            return false;
        }

        $this->getSession()->set(
            self::SESSION_KEY,
            [
                'password_hash' => $this->getPasswordFingerprint(),
                'authenticated_at' => time(),
            ]
        );

        return true;
    }

    private function getMaxAgeSeconds(): int
    {
        $days = (int) ComponentHelper::getParams('com_jschedule')
            ->get('frontend_session_lifetime_days', 7);

        return max(1, $days) * 86400;
    }

    private function getPasswordFingerprint(): string
    {
        $password = (string) ComponentHelper::getParams('com_jschedule')
            ->get('frontend_password', '');

        return hash('sha256', $password);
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
