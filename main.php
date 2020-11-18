<?php declare(strict_types=1);
namespace Lenne;

use Lenne\Schedule\HtmlRenderer;

require_once 'Untis/LessonReader.php';
require_once 'Schedule/HtmlRenderer.php';

$reader = new Untis\LessonReader('data');
$lessons = $reader->readLessons();

$renderer = new HtmlRenderer($lessons);
$renderer->renderCourseView('8/3', \DateTime::createFromFormat('d.m.Y', '29.9.2020'));

$renderer->renderTeacherView('BecKer', \DateTime::createFromFormat('d.m.Y', '28.9.2020'));
$renderer->renderTeacherView('FecJen', \DateTime::createFromFormat('d.m.Y', '28.9.2020'));

?>