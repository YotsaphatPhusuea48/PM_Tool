<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\components\ActivityLogger;
use app\modules\pm\models\Activity;
use app\modules\pm\models\Comment;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use Throwable;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\Response;

class ProjectController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $query = Project::find();
        $q = trim((string) Yii::$app->request->get('q', ''));
        $status = (string) Yii::$app->request->get('status', '');

        if ($q !== '') {
            $query->andWhere([
                'or',
                ['like', 'name', $q],
                ['like', 'client', $q],
                ['like', 'description', $q],
            ]);
        }

        if ($status !== '' && array_key_exists($status, Project::statuses())) {
            $query->andWhere(['status' => $status]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query->orderBy(['updated_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 12,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function actionView(int $id): string
    {
        $project = $this->findProject($id);

        return $this->render('view', [
            'project' => $project,
            'tasks' => Task::find()
                ->with('assignee')
                ->where(['project_id' => $project->id])
                ->orderBy(['status' => SORT_ASC, 'sort_order' => SORT_ASC, 'due_date' => SORT_ASC])
                ->all(),
            'comment' => new Comment([
                'entity_type' => Comment::ENTITY_PROJECT,
                'entity_id' => $project->id,
                'author_name' => Yii::$app->user->identity?->username ?? 'Project team',
            ]),
            'activities' => Activity::find()
                ->where(['entity_type' => Activity::ENTITY_PROJECT, 'entity_id' => $project->id])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit(12)
                ->all(),
        ]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Project([
            'status' => Project::STATUS_PLANNING,
            'priority' => Project::PRIORITY_MEDIUM,
            'start_date' => date('Y-m-d'),
            'progress' => 0,
        ]);

        if ($model->load($this->request->post()) && $model->save()) {
            ActivityLogger::log(Activity::ENTITY_PROJECT, (int) $model->id, 'created', 'Project created.');
            Yii::$app->session->setFlash('success', 'Project created successfully.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findProject($id);

        if ($model->load($this->request->post()) && $model->save()) {
            ActivityLogger::log(Activity::ENTITY_PROJECT, (int) $model->id, 'updated', 'Project details updated.');
            Yii::$app->session->setFlash('success', 'Project updated successfully.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $project = $this->findProject($id);
        $transaction = Project::getDb()->beginTransaction();

        try {
            foreach (Task::find()->where(['project_id' => $project->id])->each() as $task) {
                $task->delete();
            }

            Comment::deleteAll(['entity_type' => Comment::ENTITY_PROJECT, 'entity_id' => $project->id]);
            Activity::deleteAll(['entity_type' => Activity::ENTITY_PROJECT, 'entity_id' => $project->id]);
            $project->delete();
            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Project deleted successfully.');
        } catch (Throwable $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('danger', 'Could not delete project: ' . $e->getMessage());
        }

        return $this->redirect(['index']);
    }
}
