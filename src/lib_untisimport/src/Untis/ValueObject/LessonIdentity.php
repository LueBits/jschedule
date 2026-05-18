<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\ValueObject;

use Lenne\UntisImport\Untis\Enum\Weekday;

final readonly class LessonIdentity
{
    public function __construct(
        public Weekday $weekday,
        public int $period,
        public string $classShortName,
    ) {}

    /*  TODO: Ein Unterricht kann durch einen anderen Unterricht vertreten werden. Deshalb ist die untisLessonId hier fehl am Platze
        Um eine Vertretung für einen Unterricht zu ermitteln sollten wir uns nur Klasse+Tag+Stunde nehmen.
        Wenn du Kurse bzw. gekoppelte Unterrichte identifizieren willst, bei denen der gleiche Lehrer im gleichen Raum
        unterschiedliche Klassen unterrichtet, musst du auf Folgendes achten:
        Sie haben die gleiche Unterrichtsnummer (Feld 6).  Sie haben den gleichen Lehrer (Feld 1)
        und den gleichen Raum (Feld 5).
        Sie tauchen in mehreren Zeilen auf, weil Feld 8 jeweils eine andere Klasse listet.
        Die Kopplungsnummer (Feld 10) sorgt im Hintergrund dafür, dass Untis weiß, dass diese Zeilen systemisch
        zusammengehören und zwingend zum selben Zeitpunkt stattfinden müssen.
    */
    public function equals(self $other): bool
    {
        return $this->weekday === $other->weekday
            && $this->period === $other->period
            && $this->classShortName === $other->classShortName;
    }

    public function toHash(): string
    {
        return implode(':', [
            $this->weekday->value,
            $this->period,
            $this->classShortName,
        ]);
    }
}
