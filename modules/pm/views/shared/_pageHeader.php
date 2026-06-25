<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $title */
/** @var string|null $subtitle */
/** @var string|null $actions */

use yii\helpers\Html;

$subtitle ??= null;
$actions ??= null;
$controller = Yii::$app->controller->id;
$items = [
    'default' => ['Dashboard', ['/pm/default/index']],
    'project' => ['Projects', ['/pm/project/index']],
    'task' => ['Tasks', ['/pm/task/index']],
    'kanban' => ['Kanban', ['/pm/task/kanban']],
    'member' => ['Team', ['/pm/member/index']],
    'calendar' => ['Calendar', ['/pm/calendar/index']],
    'report' => ['Reports', ['/pm/report/index']],
];
?>
<div class="pm-module">
    <div class="pm-nav-wrap">
        <nav class="nav nav-pills pm-nav flex-nowrap" aria-label="Project management sections">
            <?php foreach ($items as $key => [$label, $url]): ?>
                <?php
                $active = ($key === $controller) || ($key === 'kanban' && $controller === 'task' && Yii::$app->controller->action->id === 'kanban');
                if ($key === 'task' && Yii::$app->controller->action->id === 'kanban') {
                    $active = false;
                }
                ?>
                <?= Html::a($label, $url, ['class' => 'nav-link' . ($active ? ' active' : '')]) ?>
            <?php endforeach; ?>
        </nav>
    </div>

    <div class="pm-page-heading">
        <div>
            <h1><?= Html::encode($title) ?></h1>
            <?php if ($subtitle): ?>
                <p><?= Html::encode($subtitle) ?></p>
            <?php endif; ?>
        </div>
        <?php if ($actions): ?>
            <div class="pm-page-actions">
                <?= $actions ?>
            </div>
        <?php endif; ?>
    </div>
</div>
