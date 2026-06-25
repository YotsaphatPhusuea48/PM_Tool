<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $items */
/** @var string $from */
/** @var string $to */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use yii\helpers\Html;

$this->title = 'Calendar';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Calendar',
    'subtitle' => 'Upcoming project and task due dates from ' . PmHelper::date($from) . ' to ' . PmHelper::date($to) . '.',
]);
?>

<div class="card pm-card">
    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <div class="pm-empty">No due dates in this window.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Item</th>
                            <th>Context</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Assignee</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="<?= ($item['date'] < date('Y-m-d')) ? 'text-danger fw-semibold' : '' ?>"><?= PmHelper::date($item['date']) ?></td>
                                <td><span class="badge text-bg-light border"><?= Html::encode($item['type']) ?></span></td>
                                <td><?= Html::a(Html::encode($item['title']), $item['route'], ['class' => 'fw-semibold text-decoration-none']) ?></td>
                                <td><?= Html::encode($item['context'] ?: '-') ?></td>
                                <td>
                                    <?= $item['type'] === 'Task'
                                        ? PmHelper::taskStatusBadge($item['status'])
                                        : PmHelper::projectStatusBadge($item['status']) ?>
                                </td>
                                <td>
                                    <?= PmHelper::priorityBadge($item['priority']) ?>
                                </td>
                                <td><?= Html::encode($item['assignee'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
