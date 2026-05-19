<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;

/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = $this->getDocument()->getWebAssetManager();
$wa->useScript('keepalive')
    ->useScript('table.columns')
    ->useScript('multiselect')
    ->useScript('core')
    ->useScript('searchtools');

?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <form action="index.php?option=com_jcoursechoice&view=courses"
                method="post"
                name="adminForm"
                id="adminForm">

                <?= LayoutHelper::render('joomla.searchtools.default', [
                    'view' => $this,
                    'options' => [
                        'activeOrder' => $this->listOrder,
                        'activeDirection' => $this->listDirn
                    ]
                ]); ?>

                <?php
                // Load mappings for linked records so we show short/long names instead of ids
                $db = Factory::getDbo();

                // Classes: class_id stores short_name in the form; map short_name => long_name
                $query = $db->getQuery(true)
                    ->select('short_name, long_name')
                    ->from($db->quoteName('#__jschedule_classes'))
                    ->order('short_name');
                $db->setQuery($query);
                $classRows = $db->loadAssocList('short_name') ?: [];

                // Teachers: id => last_name
                $query = $db->getQuery(true)
                    ->select('id, last_name')
                    ->from($db->quoteName('#__jschedule_teachers'))
                    ->order('last_name');
                $db->setQuery($query);
                $teacherRows = $db->loadAssocList('id') ?: [];

                // Rooms: id => long_name
                $query = $db->getQuery(true)
                    ->select('id, long_name')
                    ->from($db->quoteName('#__jschedule_rooms'))
                    ->order('long_name');
                $db->setQuery($query);
                $roomRows = $db->loadAssocList('id') ?: [];

                // Subjects: id => long_name
                $query = $db->getQuery(true)
                    ->select('id, long_name')
                    ->from($db->quoteName('#__jschedule_subjects'))
                    ->order('long_name');
                $db->setQuery($query);
                $subjectRows = $db->loadAssocList('id') ?: [];
                ?>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="w-1 text-center d-none d-md-table-cell">#</th>
                                <th class="w-1 text-center d-none d-md-table-cell"><?php echo HTMLHelper::_('grid.checkall'); ?></th>

                                <th><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_LESSON_DATE'), 'date', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-md-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_LESSON_PERIOD'), 'period', $this->listDirn, $this->listOrder); ?></th>
                                <th><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_CLASS'), 'class_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-lg-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_TEACHER'), 'teacher_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-lg-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_SUB_TEACHER'), 'sub_teacher_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-lg-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_ROOM'), 'room_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-lg-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_SUB_ROOM'), 'sub_room_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-xl-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_SUBJECT'), 'subject_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-xl-table-cell"><?= HTMLHelper::_('searchtools.sort', Text::_('COM_JSCHEDULE_SUB_SUBJECT'), 'sub_subject_id', $this->listDirn, $this->listOrder); ?></th>
                                <th class="text-center"><?= HTMLHelper::_('searchtools.sort', Text::_('JSTATUS'), 'published', $this->listDirn, $this->listOrder); ?></th>
                                <th class="d-none d-md-table-cell"><?= Text::_('COM_JSCHEDULE_HINT'); ?></th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($this->items as $i => $item) :
                                $link = Route::_('index.php?option=com_jschedule&task=lesson.edit&id=' . (int) $item->id);
                            ?>
                                <tr>
                                    <td class="text-center d-none d-md-table-cell"><?php echo $this->pagination->getRowOffset($i); ?></td>
                                    <td class="text-center d-none d-md-table-cell"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>

                                    <td>
                                        <div class="fw-bold"><?php echo HTMLHelper::_('link', $link, $this->escape($item->date)); ?></div>
                                    </td>

                                    <td class="d-none d-md-table-cell"><?php echo $this->escape($item->period); ?></td>

                                    <td>
                                        <?php
                                        // class_id may store short_name
                                        $classLabel = $item->class_id;
                                        if ($classLabel !== null && isset($classRows[$classLabel])) {
                                            $classLabel = $classRows[$classLabel]['long_name'];
                                        }
                                        echo $this->escape($classLabel);
                                        ?>
                                    </td>

                                    <td class="d-none d-lg-table-cell">
                                        <?php
                                        $teacherLabel = $item->teacher_id;
                                        if ($teacherLabel !== null && isset($teacherRows[$teacherLabel])) {
                                            $teacherLabel = $teacherRows[$teacherLabel]['last_name'];
                                        }
                                        echo $this->escape($teacherLabel);
                                        ?>
                                    </td>

                                    <td class="d-none d-lg-table-cell">
                                        <?php
                                        $subTeacherLabel = $item->sub_teacher_id;
                                        if ($subTeacherLabel !== null && isset($teacherRows[$subTeacherLabel])) {
                                            $subTeacherLabel = $teacherRows[$subTeacherLabel]['last_name'];
                                        }
                                        echo $this->escape($subTeacherLabel);
                                        ?>
                                    </td>

                                    <td class="d-none d-lg-table-cell">
                                        <?php
                                        $roomLabel = $item->room_id;
                                        if ($roomLabel !== null && isset($roomRows[$roomLabel])) {
                                            $roomLabel = $roomRows[$roomLabel]['long_name'];
                                        }
                                        echo $this->escape($roomLabel);
                                        ?>
                                    </td>

                                    <td class="d-none d-lg-table-cell">
                                        <?php
                                        $subRoomLabel = $item->sub_room_id;
                                        if ($subRoomLabel !== null && isset($roomRows[$subRoomLabel])) {
                                            $subRoomLabel = $roomRows[$subRoomLabel]['long_name'];
                                        }
                                        echo $this->escape($subRoomLabel);
                                        ?>
                                    </td>

                                    <td class="d-none d-xl-table-cell">
                                        <?php
                                        $subjectLabel = $item->subject_id;
                                        if ($subjectLabel !== null && isset($subjectRows[$subjectLabel])) {
                                            $subjectLabel = $subjectRows[$subjectLabel]['long_name'];
                                        }
                                        echo $this->escape($subjectLabel);
                                        ?>
                                    </td>

                                    <td class="d-none d-xl-table-cell">
                                        <?php
                                        $subSubjectLabel = $item->sub_subject_id;
                                        if ($subSubjectLabel !== null && isset($subjectRows[$subSubjectLabel])) {
                                            $subSubjectLabel = $subjectRows[$subSubjectLabel]['long_name'];
                                        }
                                        echo $this->escape($subSubjectLabel);
                                        ?>
                                    </td>

                                    <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->published, $i, 'lessons.', true, 'cb'); ?></td>

                                    <td class="d-none d-md-table-cell small text-muted"><?php echo $this->escape($item->hint); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

                <?= $this->pagination->getListFooter(); ?>

                <input type="hidden" name="task" value="">
                <input type="hidden" name="boxchecked" value="0">
                <?= HTMLHelper::_('form.token'); ?>

            </form>

        </div>
    </div>
</div>