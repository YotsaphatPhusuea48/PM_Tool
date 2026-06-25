<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var app\modules\pm\models\Activity[] $activities */

use app\modules\pm\helpers\PmHelper;
use yii\helpers\Html;

?>
<?php if (empty($activities)): ?>
    <div class="pm-empty">No activity yet.</div>
<?php else: ?>
    <div class="pm-activity-list">
        <?php foreach ($activities as $activity): ?>
            <div class="pm-activity-item">
                <div class="pm-activity-dot"></div>
                <div>
                    <div class="fw-semibold"><?= Html::encode($activity->message) ?></div>
                    <div class="small text-body-secondary"><?= Html::encode(ucfirst((string) $activity->action)) ?> · <?= PmHelper::datetime($activity->created_at) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
