<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $q */
/** @var string $status */
/** @var int $projectId */
/** @var int $assignedTo */
/** @var array $projects */
/** @var array $members */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Task;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Tasks';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Tasks',
    'subtitle' => 'Track every deliverable with owners, dates, effort, and status.',
    'actions' => Html::a('New task', ['/pm/task/create'], ['class' => 'btn btn-primary']) . ' ' .
        Html::a('Kanban board', ['/pm/task/kanban'], ['class' => 'btn btn-outline-primary']),
]);
?>

<div class="card pm-card mb-3">
    <div class="card-body">
        <?= Html::beginForm(['/pm/task/index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-lg-4">
            <label class="form-label" for="task-search">Search</label>
            <?= Html::textInput('q', $q, ['id' => 'task-search', 'class' => 'form-control', 'placeholder' => 'Task title, label, or description']) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="task-status">Status</label>
            <?= Html::dropDownList('status', $status, ['' => 'All'] + Task::statuses(), ['id' => 'task-status', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="task-project">Project</label>
            <?= Html::dropDownList('project_id', $projectId, ['' => 'All projects'] + $projects, ['id' => 'task-project', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="task-member">Assignee</label>
            <?= Html::dropDownList('assigned_to', $assignedTo, ['' => 'Anyone'] + $members, ['id' => 'task-member', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-1 d-flex gap-2">
            <?= Html::submitButton('Filter', ['class' => 'btn btn-outline-primary w-100']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php $tasks = $dataProvider->getModels(); ?>
<div class="card pm-card">
    <div class="card-body p-0">
        <?php if (empty($tasks)): ?>
            <div class="pm-empty">No tasks match your filters.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Assignee</th>
                            <th>Due</th>
                            <th class="text-end">Hours</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td>
                                    <?= Html::a(Html::encode($task->title), ['/pm/task/view', 'id' => $task->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                                    <?php if ($task->labels): ?>
                                        <div class="small text-body-secondary"><?= Html::encode($task->labels) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= Html::a(Html::encode($task->project?->name ?? '-'), ['/pm/project/view', 'id' => $task->project_id], ['class' => 'text-decoration-none']) ?></td>
                                <td><?= PmHelper::taskStatusBadge($task->status) ?></td>
                                <td><?= PmHelper::priorityBadge($task->priority) ?></td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <?= PmHelper::assigneeAvatar($task->assignee?->name, $task->assignee?->avatar_color) ?>
                                        <span><?= Html::encode($task->assignee?->name ?? 'Unassigned') ?></span>
                                    </span>
                                </td>
                                <td class="<?= PmHelper::dueTone($task->due_date, $task->status) ?>"><?= PmHelper::date($task->due_date) ?></td>
                                <td class="text-end"><?= (float) $task->spent_hours ?> / <?= (float) $task->estimate_hours ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="mt-3">
    <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
</div>
