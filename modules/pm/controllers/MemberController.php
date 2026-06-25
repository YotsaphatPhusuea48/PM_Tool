<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\components\ActivityLogger;
use app\modules\pm\models\Activity;
use app\modules\pm\models\Task;
use app\modules\pm\models\TeamMember;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\Response;

class MemberController extends BaseController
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
        $query = TeamMember::find();
        $q = trim((string) Yii::$app->request->get('q', ''));
        $status = (string) Yii::$app->request->get('status', '');

        if ($q !== '') {
            $query->andWhere([
                'or',
                ['like', 'name', $q],
                ['like', 'role', $q],
                ['like', 'email', $q],
            ]);
        }

        if ($status !== '' && array_key_exists($status, TeamMember::statuses())) {
            $query->andWhere(['status' => $status]);
        }

        return $this->render('index', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query->orderBy(['name' => SORT_ASC]),
                'pagination' => [
                    'pageSize' => 12,
                ],
            ]),
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function actionView(int $id): string
    {
        $member = $this->findMember($id);

        return $this->render('view', [
            'member' => $member,
            'tasks' => Task::find()
                ->with('project')
                ->where(['assigned_to' => $member->id])
                ->orderBy(['due_date' => SORT_ASC])
                ->all(),
        ]);
    }

    public function actionCreate(): Response|string
    {
        $model = new TeamMember([
            'status' => TeamMember::STATUS_ACTIVE,
            'avatar_color' => '#2563eb',
        ]);

        if ($model->load($this->request->post()) && $model->save()) {
            ActivityLogger::log(Activity::ENTITY_MEMBER, (int) $model->id, 'created', 'Team member created: ' . $model->name);
            Yii::$app->session->setFlash('success', 'Team member created successfully.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findMember($id);

        if ($model->load($this->request->post()) && $model->save()) {
            ActivityLogger::log(Activity::ENTITY_MEMBER, (int) $model->id, 'updated', 'Team member updated: ' . $model->name);
            Yii::$app->session->setFlash('success', 'Team member updated successfully.');

            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findMember($id);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Team member deleted. Existing tasks are now unassigned.');

        return $this->redirect(['index']);
    }
}
