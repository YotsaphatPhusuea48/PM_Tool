<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Task $model */
/** @var array $projects */
/** @var array $members */

use yii\helpers\Html;

$this->title = 'Create task';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Create task',
    'subtitle' => 'Add a deliverable, assign ownership, and set the planned effort.',
    'actions' => Html::a('Back to tasks', ['/pm/task/index'], ['class' => 'btn btn-outline-secondary']),
]);
echo $this->render('_form', [
    'model' => $model,
    'projects' => $projects,
    'members' => $members,
]);
