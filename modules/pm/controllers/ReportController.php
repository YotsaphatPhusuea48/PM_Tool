<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use app\modules\pm\models\TeamMember;
use Yii;
use yii\web\Response;

class ReportController extends BaseController
{
    public function actionIndex(): string
    {
        $workload = [];
        foreach (TeamMember::find()->orderBy(['name' => SORT_ASC])->all() as $member) {
            $workload[] = [
                'member' => $member,
                'open' => (int) Task::find()->where(['assigned_to' => $member->id])->andWhere(['<>', 'status', Task::STATUS_DONE])->count(),
                'done' => (int) Task::find()->where(['assigned_to' => $member->id, 'status' => Task::STATUS_DONE])->count(),
                'hours' => (float) Task::find()->where(['assigned_to' => $member->id])->sum('estimate_hours'),
            ];
        }

        $projectStatuses = [];
        foreach (Project::find()->select(['status', 'COUNT(*) AS total'])->groupBy('status')->asArray()->all() as $row) {
            $projectStatuses[$row['status']] = (int) $row['total'];
        }

        $taskStatuses = [];
        foreach (Task::find()->select(['status', 'COUNT(*) AS total'])->groupBy('status')->asArray()->all() as $row) {
            $taskStatuses[$row['status']] = (int) $row['total'];
        }

        return $this->render('index', [
            'workload' => $workload,
            'projectStatuses' => $projectStatuses,
            'taskStatuses' => $taskStatuses,
            'overdueTasks' => Task::find()
                ->with(['project', 'assignee'])
                ->where(['<>', 'status', Task::STATUS_DONE])
                ->andWhere(['<', 'due_date', date('Y-m-d')])
                ->orderBy(['due_date' => SORT_ASC])
                ->all(),
            'totalBudget' => (float) Project::find()->sum('budget'),
            'totalEstimate' => (float) Task::find()->sum('estimate_hours'),
            'totalSpent' => (float) Task::find()->sum('spent_hours'),
        ]);
    }

    public function actionExportTasks(): Response
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['ID', 'Project', 'Task', 'Status', 'Priority', 'Assignee', 'Due date', 'Estimate hours', 'Spent hours']);

        foreach (Task::find()->with(['project', 'assignee'])->orderBy(['project_id' => SORT_ASC, 'due_date' => SORT_ASC])->each() as $task) {
            fputcsv($handle, [
                $task->id,
                $task->project?->name,
                $task->title,
                Task::statuses()[$task->status] ?? $task->status,
                Task::priorities()[$task->priority] ?? $task->priority,
                $task->assignee?->name,
                $task->due_date,
                $task->estimate_hours,
                $task->spent_hours,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return Yii::$app->response->sendContentAsFile($csv ?: '', 'project-management-tasks.csv', [
            'mimeType' => 'text/csv',
        ]);
    }
}
