<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Task $model */
/** @var array $projects */
/** @var array $members */

use yii\helpers\Html;

$this->title = 'Update task';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Update task',
    'subtitle' => $model->title,
    'actions' => Html::a('View task', ['/pm/task/view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']),
]);
echo $this->render('_form', [
    'model' => $model,
    'projects' => $projects,
    'members' => $members,
]);
