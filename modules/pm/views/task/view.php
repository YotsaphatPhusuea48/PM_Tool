<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Task $task */
/** @var app\modules\pm\models\Comment $comment */
/** @var app\modules\pm\models\Activity[] $activities */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Task;
use yii\helpers\Html;

$this->title = $task->title;
$delete = Html::a('Delete', ['/pm/task/delete', 'id' => $task->id], [
    'class' => 'btn btn-outline-danger',
    'data' => [
        'method' => 'post',
        'confirm' => 'Delete this task?',
    ],
]);

echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => $task->title,
    'subtitle' => $task->project?->name ?? 'No project',
    'actions' => Html::a('Edit', ['/pm/task/update', 'id' => $task->id], ['class' => 'btn btn-primary']) . ' ' .
        Html::a('Project', ['/pm/project/view', 'id' => $task->project_id], ['class' => 'btn btn-outline-primary']) . ' ' .
        $delete,
]);
?>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?= PmHelper::taskStatusBadge($task->status) ?>
                    <?= PmHelper::priorityBadge($task->priority) ?>
                    <?php if ($task->labels): ?>
                        <span class="badge text-bg-light border"><?= Html::encode($task->labels) ?></span>
                    <?php endif; ?>
                </div>
                <p class="text-body-secondary"><?= nl2br(Html::encode($task->description ?: 'No description provided.')) ?></p>
                <div class="pm-meta-grid pm-meta-grid-wide">
                    <div>
                        <span>Project</span>
                        <strong><?= Html::a(Html::encode($task->project?->name ?? '-'), ['/pm/project/view', 'id' => $task->project_id], ['class' => 'text-decoration-none']) ?></strong>
                    </div>
                    <div>
                        <span>Assignee</span>
                        <strong><?= Html::encode($task->assignee?->name ?? 'Unassigned') ?></strong>
                    </div>
                    <div>
                        <span>Start</span>
                        <strong><?= PmHelper::date($task->start_date) ?></strong>
                    </div>
                    <div>
                        <span>Due</span>
                        <strong class="<?= PmHelper::dueTone($task->due_date, $task->status) ?>"><?= PmHelper::date($task->due_date) ?></strong>
                    </div>
                    <div>
                        <span>Estimate</span>
                        <strong><?= (float) $task->estimate_hours ?> h</strong>
                    </div>
                    <div>
                        <span>Spent</span>
                        <strong><?= (float) $task->spent_hours ?> h</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Move status</h2>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php foreach (Task::statuses() as $status => $label): ?>
                        <?php $active = $status === $task->status; ?>
                        <?= Html::beginForm(['/pm/task/update-status', 'id' => $task->id], 'post') ?>
                        <?= Html::hiddenInput('status', $status) ?>
                        <?= Html::submitButton($label, ['class' => 'btn ' . ($active ? 'btn-primary' : 'btn-outline-secondary') . ' w-100', 'disabled' => $active]) ?>
                        <?= Html::endForm() ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1" id="comments">
    <div class="col-lg-7">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Comments</h2>
            </div>
            <div class="card-body">
                <?= $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_commentForm.php'), ['comment' => $comment]) ?>
                <?php if (empty($task->comments)): ?>
                    <div class="pm-empty">No comments yet.</div>
                <?php else: ?>
                    <div class="pm-comment-list">
                        <?php foreach ($task->comments as $item): ?>
                            <div class="pm-comment">
                                <div class="d-flex justify-content-between gap-3">
                                    <strong><?= Html::encode($item->author_name) ?></strong>
                                    <span class="small text-body-secondary"><?= PmHelper::datetime($item->created_at) ?></span>
                                </div>
                                <div><?= nl2br(Html::encode($item->body)) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Activity</h2>
            </div>
            <div class="card-body">
                <?= $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_activityList.php'), ['activities' => $activities]) ?>
            </div>
        </div>
    </div>
</div>
