<?php

declare(strict_types=1);

namespace Lenne\UntisImport\Untis\Enum;

enum LessonChangeType: string
{
    case Cancelled = 'cancelled';

    case TeacherChanged = 'teacher_changed';

    case RoomChanged = 'room_changed';

    case SubjectChanged = 'subject_changed';

    case Added = 'added';
}
