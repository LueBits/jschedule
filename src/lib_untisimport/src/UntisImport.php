<?php

declare(strict_types=1);

namespace Lenne\UntisImport;

use Lenne\UntisImport\Untis\DTO\ResolvedLesson;
use Lenne\UntisImport\Untis\DTO\ResolvedSupervision;
use Lenne\UntisImport\Untis\Reader\UntisReader;
use Lenne\UntisImport\Untis\Resolver\UntisResolver;

final readonly class UntisImport
{
    private UntisReader $reader;
    private UntisResolver $resolver;

    private function __construct(
        UntisReader $reader,
        UntisResolver $resolver,
    ) {
        $this->reader = $reader;
        $this->resolver = $resolver;
    }

    public static function fromDirectory(
        string $directory
    ): self {
        $reader = ReaderFactory::createFromDirectory($directory);

        return new self(
            reader: $reader,
            resolver: ResolverFactory::create($reader),
        );
    }

    /**
     * @return ResolvedLesson[]
     */
    public function getResolvedLessons(): array
    {
        return $this->resolver->resolveLessons(
            iterator_to_array($this->reader->readLessons())
        );
    }

    /**
     * @return ResolvedSupervision[]
     */
    public function getResolvedSupervisions(): array
    {
        return $this->resolver->resolveSupervisions(
            iterator_to_array($this->reader->readSupervisions())
        );
    }
}
