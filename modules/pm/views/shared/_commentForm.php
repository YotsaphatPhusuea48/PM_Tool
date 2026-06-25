<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Comment $comment */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin([
    'action' => ['/pm/comment/create'],
    'options' => ['class' => 'pm-comment-form'],
]);
?>
<?= $form->field($comment, 'entity_type')->hiddenInput()->label(false) ?>
<?= $form->field($comment, 'entity_id')->hiddenInput()->label(false) ?>
<div class="row g-2">
    <div class="col-md-3">
        <?= $form->field($comment, 'author_name')->textInput(['maxlength' => true]) ?>
    </div>
    <div class="col-md-7">
        <?= $form->field($comment, 'body')->textarea(['rows' => 2, 'placeholder' => 'Add a useful note, decision, or blocker.']) ?>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <?= Html::submitButton('Add comment', ['class' => 'btn btn-primary w-100 mb-3']) ?>
    </div>
</div>
<?php ActiveForm::end(); ?>
