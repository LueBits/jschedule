<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Reader;

use Lenne\UntisImport\Untis\Parser\UntisParser;

final class UntisLessonReader
{
    public function __construct(
        private readonly UntisParser $parser,
        private readonly string $basePath
    ) {}

    public function read(): UntisLessonDataset
    {
        return new UntisLessonDataset(
            lessons: $this->parser->readLessons($this->path('lesson.txt')),
            teachers: $this->parser->readTeachers($this->path('teacher.txt')),
            rooms: $this->parser->readRooms($this->path('room.txt')),
            subjects: $this->parser->readSubjects($this->path('subject.txt')),
            classes: $this->parser->readClasses($this->path('class.txt')),
            dates: $this->parser->readDates($this->path('date.txt')),
        );
    }

    private function path(string $file): string
    {
        return $this->basePath . DIRECTORY_SEPARATOR . $file;
    }
}
