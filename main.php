<?php declare(strict_types=1);
namespace Lenne;

use Lenne\Schedule\HtmlRenderer;

require_once 'Untis/LessonReader.php';
require_once 'Schedule/HtmlRenderer.php';

$reader = new Untis\LessonReader('data');
$lessons = $reader->readLessons();

$renderer = new HtmlRenderer();
$renderer->renderLessons($lessons);


?>