<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\components\ActivityLogger;
use app\modules\pm\models\Activity;
use app\modules\pm\models\Comment;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use app\modules\pm\models\TeamMember;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\Response;

class TaskController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'update-status' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $query = Task::find()->with(['project', 'assignee']);
        $q = trim((string) Yii::$app->request->get('q', ''));
        $status = (string) Yii::$app->request->get('status', '');
        $projectId = (int) Yii::$app->request->get('project_id', 0);
        $assignedTo = (int) Yii::$app->request->get('assigned_to', 0);

        if ($q !== '') {
            $query->andWhere([
                'or',
                ['like', 'title', $q],
                ['like', 'description', $q],
                ['like', 'labels', $q],
            ]);
        }

        if ($status !== '' && array_key_exists($status, Task::statuses())) {
            $query->andWhere(['status' => $status]);
        }

        if ($projectId > 0) {
            $query->andWhere(['project_id' => $projectId]);
        }

        if ($assignedTo > 0) {
            $query->andWhere(['assigned_to' => $assignedTo]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query->orderBy(['due_date' => SORT_ASC, 'updated_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 15,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'q' => $q,
            'status' => $status,
            'projectId' => $projectId,
            'assignedTo' => $assignedTo,
            'projects' => ArrayHelper::map(Project::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
            'members' => ArrayHelper::map(TeamMember::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
        ]);
    }

    public function actionKanban(?int $project_id = null): string
    {
        $query = Task::find()->with(['project', 'assignee'])->orderBy(['sort_order' => SORT_ASC, 'due_date' => SORT_ASC]);

        if ($project_id) {
            $query->andWhere(['project_id' => $project_id]);
        }

        $columns = array_fill_keys(array_keys(Task::statuses()), []);

        foreach ($query->all() as $task) {
            $columns[$task->status][] = $task;
        }

        return $this->render('kanban', [
            'columns' => $columns,
            'projectId' => $project_id,
            'projects' => ArrayHelper::map(Project::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
        ]);
    }

    public function actionView(int $id): string
    {
        $task = $this->findTask($id);

        return $this->render('view', [
            'task' => $task,
            'comment' => new Comment([
                'entity_type' => Comment::ENTITY_TASK,
                'entity_id' => $task->id,
                'author_name' => Yii::$app->user->identity?->username ?? 'Project team',
            ]),
            'activities' => Activity::find()
                ->where(['entity_type' => Activity::ENTITY_TASK, 'entity_id' => $task->id])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit(12)
                ->all(),
        ]);
    }

    public function actionCreate(?int $project_id = null): Response|string
    {
        $model = new Task([
            'project_id' => $project_id,
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_MEDIUM,
            'start_date' => date('Y-m-d'),
        ]);

        if ($model->load($this->request->post()) && $model->save()) {
            ActivityLogger::log(Activity::ENTITY_TASK, (int) $model->id, 'created', 'Task created.');
            ActivityLogger::log(Activity::ENTITY_PROJECT, (int) $model->project_id, 'updated', 'Task added: ' . $model->title);
            Yii::$app->session->setFlash('success', 'Task created successfully.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'projects' => ArrayHelper::map(Project::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
            'members' => ArrayHelper::map(TeamMember::find()->where(['status' => TeamMember::STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
        ]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findTask($id);

        if ($model->load($this->request->post()) && $model->save()) {
            ActivityLogger::log(Activity::ENTITY_TASK, (int) $model->id, 'updated', 'Task details updated.');
            ActivityLogger::log(Activity::ENTITY_PROJECT, (int) $model->project_id, 'updated', 'Task updated: ' . $model->title);
            Yii::$app->session->setFlash('success', 'Task updated successfully.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'projects' => ArrayHelper::map(Project::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
            'members' => ArrayHelper::map(TeamMember::find()->where(['status' => TeamMember::STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $task = $this->findTask($id);
        $projectId = (int) $task->project_id;
        $task->delete();
        ActivityLogger::log(Activity::ENTITY_PROJECT, $projectId, 'updated', 'Task deleted.');
        Yii::$app->session->setFlash('success', 'Task deleted successfully.');

        return $this->redirect(['project/view', 'id' => $projectId]);
    }

    public function actionUpdateStatus(int $id): Response|array
    {
        $task = $this->findTask($id);
        $status = (string) $this->request->post('status', '');

        if (!array_key_exists($status, Task::statuses())) {
            throw new BadRequestHttpException('Invalid task status.');
        }

        $oldStatus = $task->status;
        $task->status = $status;
        $task->sort_order = (int) $this->request->post('sort_order', $task->sort_order);
        $task->save(false);

        ActivityLogger::log(
            Activity::ENTITY_TASK,
            (int) $task->id,
            'status_changed',
            'Status changed from ' . (Task::statuses()[$oldStatus] ?? $oldStatus) . ' to ' . (Task::statuses()[$status] ?? $status) . '.',
        );
        ActivityLogger::log(Activity::ENTITY_PROJECT, (int) $task->project_id, 'updated', 'Task status changed: ' . $task->title);

        if ($this->request->isAjax || str_contains((string) $this->request->headers->get('Accept'), 'application/json')) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return [
                'success' => true,
                'status' => $status,
                'label' => Task::statuses()[$status],
            ];
        }

        Yii::$app->session->setFlash('success', 'Task status updated.');

        return $this->redirect($this->request->referrer ?: ['kanban']);
    }
}
