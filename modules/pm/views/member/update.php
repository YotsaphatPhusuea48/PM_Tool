<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\TeamMember $model */

use yii\helpers\Html;

$this->title = 'Update team member';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Update team member',
    'subtitle' => $model->name,
    'actions' => Html::a('View member', ['/pm/member/view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']),
]);
echo $this->render('_form', ['model' => $model]);
