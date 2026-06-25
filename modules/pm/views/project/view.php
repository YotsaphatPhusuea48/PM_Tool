<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Project $project */
/** @var app\modules\pm\models\Task[] $tasks */
/** @var app\modules\pm\models\Comment $comment */
/** @var app\modules\pm\models\Activity[] $activities */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Task;
use yii\helpers\Html;

$this->title = $project->name;
$progress = $project->getTaskProgress();
$delete = Html::a('Delete', ['/pm/project/delete', 'id' => $project->id], [
    'class' => 'btn btn-outline-danger',
    'data' => [
        'method' => 'post',
        'confirm' => 'Delete this project and all related tasks?',
    ],
]);

echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => $project->name,
    'subtitle' => $project->client ?: 'Internal project',
    'actions' => Html::a('New task', ['/pm/task/create', 'project_id' => $project->id], ['class' => 'btn btn-primary']) . ' ' .
        Html::a('Edit', ['/pm/project/update', 'id' => $project->id], ['class' => 'btn btn-outline-primary']) . ' ' .
        $delete,
]);
?>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?= PmHelper::projectStatusBadge($project->status) ?>
                    <?= PmHelper::priorityBadge($project->priority) ?>
                    <span class="badge text-bg-light border"><?= count($tasks) ?> tasks</span>
                </div>
                <p class="text-body-secondary"><?= nl2br(Html::encode($project->description ?: 'No description provided.')) ?></p>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-body-secondary">Task completion</span>
                    <strong><?= $progress ?>%</strong>
                </div>
                <div class="progress pm-progress mb-3">
                    <div class="progress-bar <?= PmHelper::progressClass($progress) ?>" style="width: <?= $progress ?>%"></div>
                </div>
                <div class="pm-meta-grid pm-meta-grid-wide">
                    <div>
                        <span>Start date</span>
                        <strong><?= PmHelper::date($project->start_date) ?></strong>
                    </div>
                    <div>
                        <span>Due date</span>
                        <strong><?= PmHelper::date($project->due_date) ?></strong>
                    </div>
                    <div>
                        <span>Budget</span>
                        <strong><?= PmHelper::money($project->budget) ?></strong>
                    </div>
                    <div>
                        <span>Created</span>
                        <strong><?= PmHelper::datetime($project->created_at) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Status summary</h2>
            </div>
            <div class="card-body">
                <?php foreach (Task::statuses() as $status => $label): ?>
                    <?php $count = count(array_filter($tasks, static fn (Task $task): bool => $task->status === $status)); ?>
                    <div class="pm-status-line">
                        <span><?= Html::encode($label) ?></span>
                        <strong><?= $count ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="card pm-card mt-3">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0">Tasks</h2>
        <?= Html::a('Open board', ['/pm/task/kanban', 'project_id' => $project->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tasks)): ?>
            <div class="pm-empty">No tasks in this project yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Task</th>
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

<div class="row g-3 mt-1" id="comments">
    <div class="col-lg-7">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Comments</h2>
            </div>
            <div class="card-body">
                <?= $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_commentForm.php'), ['comment' => $comment]) ?>
                <?php if (empty($project->comments)): ?>
                    <div class="pm-empty">No comments yet.</div>
                <?php else: ?>
                    <div class="pm-comment-list">
                        <?php foreach ($project->comments as $item): ?>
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
