<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $q */
/** @var string $status */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\TeamMember;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Team';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Team',
    'subtitle' => 'Manage people, roles, contact details, and current workload.',
    'actions' => Html::a('New member', ['/pm/member/create'], ['class' => 'btn btn-primary']),
]);
?>

<div class="card pm-card mb-3">
    <div class="card-body">
        <?= Html::beginForm(['/pm/member/index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-md-7">
            <label class="form-label" for="member-search">Search</label>
            <?= Html::textInput('q', $q, ['id' => 'member-search', 'class' => 'form-control', 'placeholder' => 'Name, role, or email']) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="member-status">Status</label>
            <?= Html::dropDownList('status', $status, ['' => 'All statuses'] + TeamMember::statuses(), ['id' => 'member-status', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-2">
            <?= Html::submitButton('Filter', ['class' => 'btn btn-outline-primary w-100']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php $members = $dataProvider->getModels(); ?>
<?php if (empty($members)): ?>
    <div class="pm-empty pm-empty-panel">No team members match your filters.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($members as $member): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card pm-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <?= PmHelper::assigneeAvatar($member->name, $member->avatar_color) ?>
                            <div class="min-w-0">
                                <h2 class="h5 mb-1"><?= Html::a(Html::encode($member->name), ['/pm/member/view', 'id' => $member->id], ['class' => 'text-decoration-none']) ?></h2>
                                <div class="text-body-secondary"><?= Html::encode($member->role) ?></div>
                            </div>
                        </div>
                        <div class="pm-meta-grid mt-3">
                            <div>
                                <span>Email</span>
                                <strong><?= Html::encode($member->email) ?></strong>
                            </div>
                            <div>
                                <span>Status</span>
                                <strong><?= Html::encode(TeamMember::statuses()[$member->status] ?? $member->status) ?></strong>
                            </div>
                            <div>
                                <span>Open tasks</span>
                                <strong><?= $member->getTasks()->andWhere(['<>', 'status', \app\modules\pm\models\Task::STATUS_DONE])->count() ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-end gap-2">
                        <?= Html::a('Open', ['/pm/member/view', 'id' => $member->id], ['class' => 'btn btn-sm btn-primary']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-3">
        <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
    </div>
<?php endif; ?>
