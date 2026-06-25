<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Project $model */

use yii\helpers\Html;

$this->title = 'Create project';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Create project',
    'subtitle' => 'Set the project brief, timeline, status, and budget.',
    'actions' => Html::a('Back to projects', ['/pm/project/index'], ['class' => 'btn btn-outline-secondary']),
]);
echo $this->render('_form', ['model' => $model]);
