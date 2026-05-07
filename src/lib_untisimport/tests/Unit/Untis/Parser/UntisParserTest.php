<?php

declare(strict_types=1);

namespace Lenne\Untis\Tests\Unit\Untis\Parser;

use PHPUnit\Framework\TestCase;
use Lenne\UntisImport\Untis\Parser\UntisParser;

final class UntisParserTest extends TestCase
{
    public function testCanParseEmptyInput(): void
    {
        $parser = new UntisParser();

        $result = $parser->parse('');

        $this->assertSame([], $result);
    }
}
