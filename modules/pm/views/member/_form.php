<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\TeamMember $model */

use app\modules\pm\models\TeamMember;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin(['options' => ['class' => 'pm-form']]);
?>
<div class="card pm-card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'role')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'email')->input('email', ['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'avatar_color')->input('color') ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'status')->dropDownList(TeamMember::statuses()) ?>
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex justify-content-end gap-2">
        <?= Html::a('Cancel', $model->isNewRecord ? ['/pm/member/index'] : ['/pm/member/view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create member' : 'Save changes', ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
