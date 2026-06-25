<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int $projectCount */
/** @var int $activeProjectCount */
/** @var int $openTaskCount */
/** @var int $memberCount */
/** @var array $taskCounts */
/** @var app\modules\pm\models\Project[] $projects */
/** @var app\modules\pm\models\Task[] $upcomingTasks */
/** @var app\modules\pm\models\Task[] $overdueTasks */
/** @var app\modules\pm\models\Activity[] $activities */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Task;
use yii\helpers\Html;

$this->title = 'Project Management';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Project Management',
    'subtitle' => 'Plan projects, track delivery, manage teams, and review progress in one workspace.',
    'actions' => Html::a('New project', ['/pm/project/create'], ['class' => 'btn btn-primary']) . ' ' .
        Html::a('New task', ['/pm/task/create'], ['class' => 'btn btn-outline-primary']),
]);
?>

<div class="row g-3 pm-stats">
    <div class="col-sm-6 col-xl-3">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Total projects</div>
                <div class="pm-stat-value"><?= $projectCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Active projects</div>
                <div class="pm-stat-value"><?= $activeProjectCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Open tasks</div>
                <div class="pm-stat-value"><?= $openTaskCount ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Active team members</div>
                <div class="pm-stat-value"><?= $memberCount ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-8">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                <h2 class="h5 mb-0">Recent projects</h2>
                <?= Html::a('View all', ['/pm/project/index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($projects)): ?>
                    <div class="pm-empty">No projects yet.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Project</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Due</th>
                                    <th class="text-end">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                    <?php $progress = $project->getTaskProgress(); ?>
                                    <tr>
                                        <td>
                                            <?= Html::a(Html::encode($project->name), ['/pm/project/view', 'id' => $project->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                                            <div class="small text-body-secondary"><?= Html::encode($project->client ?: 'Internal') ?></div>
                                        </td>
                                        <td><?= PmHelper::projectStatusBadge($project->status) ?></td>
                                        <td><?= PmHelper::priorityBadge($project->priority) ?></td>
                                        <td><?= PmHelper::date($project->due_date) ?></td>
                                        <td class="text-end">
                                            <div class="pm-progress-label"><?= $progress ?>%</div>
                                            <div class="progress pm-progress">
                                                <div class="progress-bar <?= PmHelper::progressClass($progress) ?>" style="width: <?= $progress ?>%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Task pipeline</h2>
            </div>
            <div class="card-body">
                <?php foreach (Task::statuses() as $status => $label): ?>
                    <?php $count = $taskCounts[$status] ?? 0; ?>
                    <div class="pm-status-line">
                        <span><?= Html::encode($label) ?></span>
                        <strong><?= $count ?></strong>
                    </div>
                <?php endforeach; ?>
                <div class="mt-3">
                    <?= Html::a('Open Kanban board', ['/pm/task/kanban'], ['class' => 'btn btn-outline-primary w-100']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Upcoming due tasks</h2>
            </div>
            <div class="card-body p-0">
                <?php if (empty($upcomingTasks)): ?>
                    <div class="pm-empty">No upcoming due tasks.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($upcomingTasks as $task): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <?= Html::a(Html::encode($task->title), ['/pm/task/view', 'id' => $task->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                                        <div class="small text-body-secondary"><?= Html::encode($task->project?->name) ?></div>
                                    </div>
                                    <div class="text-end">
                                        <?= PmHelper::taskStatusBadge($task->status) ?>
                                        <div class="<?= PmHelper::dueTone($task->due_date, $task->status) ?> small mt-1"><?= PmHelper::date($task->due_date) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Overdue tasks</h2>
            </div>
            <div class="card-body p-0">
                <?php if (empty($overdueTasks)): ?>
                    <div class="pm-empty">No overdue tasks.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($overdueTasks as $task): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <?= Html::a(Html::encode($task->title), ['/pm/task/view', 'id' => $task->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                                        <div class="small text-body-secondary"><?= Html::encode($task->project?->name) ?></div>
                                    </div>
                                    <div class="text-end">
                                        <?= PmHelper::priorityBadge($task->priority) ?>
                                        <div class="text-danger small mt-1"><?= PmHelper::date($task->due_date) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card pm-card mt-3">
    <div class="card-header bg-transparent">
        <h2 class="h5 mb-0">Recent activity</h2>
    </div>
    <div class="card-body">
        <?= $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_activityList.php'), ['activities' => $activities]) ?>
    </div>
</div>
