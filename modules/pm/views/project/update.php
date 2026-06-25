<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Project $model */

use yii\helpers\Html;

$this->title = 'Update project';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Update project',
    'subtitle' => $model->name,
    'actions' => Html::a('View project', ['/pm/project/view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']),
]);
echo $this->render('_form', ['model' => $model]);
