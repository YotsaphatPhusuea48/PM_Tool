<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\models\Project;
use app\modules\pm\models\Task;

class CalendarController extends BaseController
{
    public function actionIndex(): string
    {
        $from = date('Y-m-d', strtotime('-14 days'));
        $to = date('Y-m-d', strtotime('+60 days'));
        $items = [];

        foreach (Task::find()->with(['project', 'assignee'])->where(['between', 'due_date', $from, $to])->all() as $task) {
            $items[] = [
                'date' => $task->due_date,
                'type' => 'Task',
                'title' => $task->title,
                'status' => $task->status,
                'priority' => $task->priority,
                'route' => ['task/view', 'id' => $task->id],
                'context' => $task->project?->name,
                'assignee' => $task->assignee?->name,
            ];
        }

        foreach (Project::find()->where(['between', 'due_date', $from, $to])->all() as $project) {
            $items[] = [
                'date' => $project->due_date,
                'type' => 'Project',
                'title' => $project->name,
                'status' => $project->status,
                'priority' => $project->priority,
                'route' => ['project/view', 'id' => $project->id],
                'context' => $project->client,
                'assignee' => null,
            ];
        }

        usort($items, static fn (array $a, array $b): int => strcmp((string) $a['date'], (string) $b['date']));

        return $this->render('index', [
            'items' => $items,
            'from' => $from,
            'to' => $to,
        ]);
    }
}
