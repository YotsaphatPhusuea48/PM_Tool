<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\models\Activity;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use app\modules\pm\models\TeamMember;

class DefaultController extends BaseController
{
    public function actionIndex(): string
    {
        $today = date('Y-m-d');
        $soon = date('Y-m-d', strtotime('+14 days'));

        $taskCounts = [];
        foreach (Task::find()->select(['status', 'COUNT(*) AS total'])->groupBy('status')->asArray()->all() as $row) {
            $taskCounts[$row['status']] = (int) $row['total'];
        }

        return $this->render('index', [
            'projectCount' => (int) Project::find()->count(),
            'activeProjectCount' => (int) Project::find()->where(['status' => Project::STATUS_ACTIVE])->count(),
            'openTaskCount' => (int) Task::find()->andWhere(['<>', 'status', Task::STATUS_DONE])->count(),
            'memberCount' => (int) TeamMember::find()->where(['status' => TeamMember::STATUS_ACTIVE])->count(),
            'taskCounts' => $taskCounts,
            'projects' => Project::find()->orderBy(['updated_at' => SORT_DESC])->limit(6)->all(),
            'upcomingTasks' => Task::find()
                ->with(['project', 'assignee'])
                ->where(['<>', 'status', Task::STATUS_DONE])
                ->andWhere(['between', 'due_date', $today, $soon])
                ->orderBy(['due_date' => SORT_ASC])
                ->limit(8)
                ->all(),
            'overdueTasks' => Task::find()
                ->with(['project', 'assignee'])
                ->where(['<>', 'status', Task::STATUS_DONE])
                ->andWhere(['<', 'due_date', $today])
                ->orderBy(['due_date' => SORT_ASC])
                ->limit(8)
                ->all(),
            'activities' => Activity::find()->orderBy(['created_at' => SORT_DESC])->limit(8)->all(),
        ]);
    }
}
