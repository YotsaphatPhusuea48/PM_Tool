<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Task $model */
/** @var array $projects */
/** @var array $members */

use app\modules\pm\models\Task;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin(['options' => ['class' => 'pm-form']]);
?>
<div class="card pm-card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-lg-8">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'autofocus' => true]) ?>
            </div>
            <div class="col-lg-4">
                <?= $form->field($model, 'project_id')->dropDownList($projects, ['prompt' => 'Select project']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'assigned_to')->dropDownList($members, ['prompt' => 'Unassigned']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList(Task::statuses()) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'priority')->dropDownList(Task::priorities()) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'start_date')->input('date') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'due_date')->input('date') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'estimate_hours')->input('number', ['min' => 0, 'step' => '0.25']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'spent_hours')->input('number', ['min' => 0, 'step' => '0.25']) ?>
            </div>
            <div class="col-12">
                <?= $form->field($model, 'labels')->textInput(['maxlength' => true, 'placeholder' => 'Design, Backend, QA']) ?>
            </div>
            <div class="col-12">
                <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>
            </div>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex justify-content-end gap-2">
        <?= Html::a('Cancel', $model->isNewRecord ? ['/pm/task/index'] : ['/pm/task/view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create task' : 'Save changes', ['class' => 'btn btn-primary']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
