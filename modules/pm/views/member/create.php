<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\TeamMember $model */

use yii\helpers\Html;

$this->title = 'Create team member';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Create team member',
    'subtitle' => 'Add a person who can own and deliver tasks.',
    'actions' => Html::a('Back to team', ['/pm/member/index'], ['class' => 'btn btn-outline-secondary']),
]);
echo $this->render('_form', ['model' => $model]);
