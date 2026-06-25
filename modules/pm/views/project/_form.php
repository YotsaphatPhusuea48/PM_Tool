<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Project $model */

use app\modules\pm\models\Project;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin(['options' => ['class' => 'pm-form']]);
?>
<div class="card pm-card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-lg-8">
                <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
            </div>
            <div class="col-lg-4">
                <?= $form->field($model, 'client')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList(Project::statuses()) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'priority')->dropDownList(Project::priorities()) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'budget')->input('number', ['min' => 0, 'step' => '0.01']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'start_date')->input('date') ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'due_date')->input('date') ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'progress')->input('number', ['min' => 0, 'max' => 100]) ?>
            </div>
            <div class="col-12">
                <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex justify-content-end gap-2">
        <?= Html::a('Cancel', $model->isNewRecord ? ['/pm/project/index'] : ['/pm/project/view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create project' : 'Save changes', ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
