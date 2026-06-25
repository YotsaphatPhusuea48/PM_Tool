<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $columns */
/** @var int|null $projectId */
/** @var array $projects */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Task;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Kanban board';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Kanban board',
    'subtitle' => 'Drag task cards between columns to update status.',
    'actions' => Html::a('New task', ['/pm/task/create', 'project_id' => $projectId], ['class' => 'btn btn-primary']),
]);
?>

<div class="card pm-card mb-3">
    <div class="card-body">
        <?= Html::beginForm(['/pm/task/kanban'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-md-8 col-lg-5">
            <label class="form-label" for="kanban-project">Project</label>
            <?= Html::dropDownList('project_id', $projectId, ['' => 'All projects'] + $projects, ['id' => 'kanban-project', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-4 col-lg-2">
            <?= Html::submitButton('Apply', ['class' => 'btn btn-outline-primary w-100']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="pm-kanban-board" data-pm-kanban="1">
    <?php foreach (Task::statuses() as $status => $label): ?>
        <section class="pm-kanban-column" data-status="<?= Html::encode($status) ?>">
            <div class="pm-kanban-column-head">
                <h2><?= Html::encode($label) ?></h2>
                <span><?= count($columns[$status] ?? []) ?></span>
            </div>
            <div class="pm-kanban-dropzone">
                <?php foreach (($columns[$status] ?? []) as $task): ?>
                    <article
                        class="pm-kanban-card"
                        draggable="true"
                        data-task-id="<?= (int) $task->id ?>"
                        data-update-url="<?= Html::encode(Url::to(['/pm/task/update-status', 'id' => $task->id])) ?>"
                    >
                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <strong><?= Html::a(Html::encode($task->title), ['/pm/task/view', 'id' => $task->id], ['class' => 'text-decoration-none']) ?></strong>
                            <?= PmHelper::priorityBadge($task->priority) ?>
                        </div>
                        <div class="small text-body-secondary mb-2"><?= Html::encode($task->project?->name ?? '-') ?></div>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="d-inline-flex align-items-center gap-2">
                                <?= PmHelper::assigneeAvatar($task->assignee?->name, $task->assignee?->avatar_color) ?>
                                <span class="small"><?= Html::encode($task->assignee?->name ?? 'Unassigned') ?></span>
                            </span>
                            <span class="small <?= PmHelper::dueTone($task->due_date, $task->status) ?>"><?= PmHelper::date($task->due_date) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
