<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\TeamMember $member */
/** @var app\modules\pm\models\Task[] $tasks */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\TeamMember;
use yii\helpers\Html;

$this->title = $member->name;
$delete = Html::a('Delete', ['/pm/member/delete', 'id' => $member->id], [
    'class' => 'btn btn-outline-danger',
    'data' => [
        'method' => 'post',
        'confirm' => 'Delete this team member? Assigned tasks will become unassigned.',
    ],
]);

echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => $member->name,
    'subtitle' => $member->role,
    'actions' => Html::a('Edit', ['/pm/member/update', 'id' => $member->id], ['class' => 'btn btn-primary']) . ' ' . $delete,
]);
?>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card pm-card h-100">
            <div class="card-body text-center">
                <div class="pm-avatar pm-avatar-xl mx-auto mb-3" style="background-color: <?= Html::encode($member->avatar_color) ?>">
                    <?= Html::encode(strtoupper(substr($member->name, 0, 1))) ?>
                </div>
                <h2 class="h4 mb-1"><?= Html::encode($member->name) ?></h2>
                <div class="text-body-secondary mb-3"><?= Html::encode($member->role) ?></div>
                <div class="d-flex flex-column gap-2 text-start">
                    <div><strong>Email:</strong> <?= Html::encode($member->email) ?></div>
                    <div><strong>Phone:</strong> <?= Html::encode($member->phone ?: '-') ?></div>
                    <div><strong>Status:</strong> <?= Html::encode(TeamMember::statuses()[$member->status] ?? $member->status) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card pm-card h-100">
            <div class="card-header bg-transparent">
                <h2 class="h5 mb-0">Assigned tasks</h2>
            </div>
            <div class="card-body p-0">
                <?php if (empty($tasks)): ?>
                    <div class="pm-empty">No assigned tasks.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Project</th>
                                    <th>Status</th>
                                    <th>Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task): ?>
                                    <tr>
                                        <td><?= Html::a(Html::encode($task->title), ['/pm/task/view', 'id' => $task->id], ['class' => 'fw-semibold text-decoration-none']) ?></td>
                                        <td><?= Html::encode($task->project?->name ?? '-') ?></td>
                                        <td><?= PmHelper::taskStatusBadge($task->status) ?></td>
                                        <td class="<?= PmHelper::dueTone($task->due_date, $task->status) ?>"><?= PmHelper::date($task->due_date) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
