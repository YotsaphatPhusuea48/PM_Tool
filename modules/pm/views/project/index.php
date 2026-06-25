<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $q */
/** @var string $status */

use app\modules\pm\helpers\PmHelper;
use app\modules\pm\models\Project;
use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Projects';
echo $this->renderFile(Yii::getAlias('@app/modules/pm/views/shared/_pageHeader.php'), [
    'title' => 'Projects',
    'subtitle' => 'Create, prioritize, and track delivery across every active initiative.',
    'actions' => Html::a('New project', ['/pm/project/create'], ['class' => 'btn btn-primary']),
]);
?>

<div class="card pm-card mb-3">
    <div class="card-body">
        <?= Html::beginForm(['/pm/project/index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-md-6">
            <label class="form-label" for="project-search">Search</label>
            <?= Html::textInput('q', $q, ['id' => 'project-search', 'class' => 'form-control', 'placeholder' => 'Project, client, or description']) ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="project-status">Status</label>
            <?= Html::dropDownList('status', $status, ['' => 'All statuses'] + Project::statuses(), ['id' => 'project-status', 'class' => 'form-select']) ?>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <?= Html::submitButton('Filter', ['class' => 'btn btn-outline-primary flex-fill']) ?>
            <?= Html::a('Reset', ['/pm/project/index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php $projects = $dataProvider->getModels(); ?>
<?php if (empty($projects)): ?>
    <div class="pm-empty pm-empty-panel">No projects match your filters.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($projects as $project): ?>
            <?php $progress = $project->getTaskProgress(); ?>
            <div class="col-md-6 col-xl-4">
                <div class="card pm-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-3 mb-2">
                            <div>
                                <h2 class="h5 mb-1"><?= Html::a(Html::encode($project->name), ['/pm/project/view', 'id' => $project->id], ['class' => 'text-decoration-none']) ?></h2>
                                <div class="small text-body-secondary"><?= Html::encode($project->client ?: 'Internal') ?></div>
                            </div>
                            <div class="text-end">
                                <?= PmHelper::projectStatusBadge($project->status) ?>
                            </div>
                        </div>
                        <p class="pm-clamp text-body-secondary"><?= Html::encode($project->description ?: 'No description provided.') ?></p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <?= PmHelper::priorityBadge($project->priority) ?>
                            <span class="badge text-bg-light border"><?= $project->getOpenTaskCount() ?> open tasks</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-body-secondary">Progress</span>
                            <strong><?= $progress ?>%</strong>
                        </div>
                        <div class="progress pm-progress mb-3">
                            <div class="progress-bar <?= PmHelper::progressClass($progress) ?>" style="width: <?= $progress ?>%"></div>
                        </div>
                        <div class="pm-meta-grid">
                            <div>
                                <span>Start</span>
                                <strong><?= PmHelper::date($project->start_date) ?></strong>
                            </div>
                            <div>
                                <span>Due</span>
                                <strong><?= PmHelper::date($project->due_date) ?></strong>
                            </div>
                            <div>
                                <span>Budget</span>
                                <strong><?= PmHelper::money($project->budget) ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-end gap-2">
                        <?= Html::a('Tasks', ['/pm/task/index', 'project_id' => $project->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                        <?= Html::a('Open', ['/pm/project/view', 'id' => $project->id], ['class' => 'btn btn-sm btn-primary']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-3">
        <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
    </div>
<?php endif; ?>
