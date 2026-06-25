<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $workload */
/** @var array $projectStatuses */
/** @var array $taskStatuses */
/** @var app\modules\pm\models\Task[] $overdueTasks */
/** @var float $totalBudget */
/** @var float $totalEstimate */
/** @var float $totalSpent */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use yii\helpers\Html;

$this->title = 'Reports';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Reports',
    'subtitle' => 'Review delivery health, workload, overdue work, budget, and effort.',
    'actions' => Html::a('Export tasks CSV', ['/pm/report/export-tasks'], ['class' => 'btn btn-outline-primary']),
]);
?>

<div class="row g-3 pm-stats">
    <div class="col-md-4">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Total budget</div>
                <div class="pm-stat-value pm-stat-money"><?= PmHelper::money($totalBudget) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Estimated hours</div>
                <div class="pm-stat-value"><?= $totalEstimate ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card pm-card h-100">
            <div class="card-body">
                <div class="text-body-secondary small">Spent hours</div>
                <div class="pm-stat-value"><?= $totalSpent ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Projects by status</h2>
            </div>
            <div class="card-body">
                <?php foreach (Project::statuses() as $status => $label): ?>
                    <div class="pm-status-line">
                        <span><?= Html::encode($label) ?></span>
                        <strong><?= $projectStatuses[$status] ?? 0 ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Tasks by status</h2>
            </div>
            <div class="card-body">
                <?php foreach (Task::statuses() as $status => $label): ?>
                    <div class="pm-status-line">
                        <span><?= Html::encode($label) ?></span>
                        <strong><?= $taskStatuses[$status] ?? 0 ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-xl-7">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Team workload</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th class="text-end">Open</th>
                                <th class="text-end">Done</th>
                                <th class="text-end">Estimated hours</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($workload as $row): ?>
                                <tr>
                                    <td>
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <?= PmHelper::assigneeAvatar($row['member']->name, $row['member']->avatar_color) ?>
                                            <span><?= Html::encode($row['member']->name) ?></span>
                                        </span>
                                    </td>
                                    <td class="text-end"><?= $row['open'] ?></td>
                                    <td class="text-end"><?= $row['done'] ?></td>
                                    <td class="text-end"><?= $row['hours'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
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
