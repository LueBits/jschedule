<?php

namespace Lenne\Untis\Import\Untis;

enum SubstitutionType: int
{
    case Regular = 0;
    case Substitution = 1;
    case Cancel = 2;
}
