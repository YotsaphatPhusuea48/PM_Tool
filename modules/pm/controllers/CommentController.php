<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\components\ActivityLogger;
use app\modules\pm\models\Activity;
use app\modules\pm\models\Comment;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class CommentController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['post'],
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionCreate(): Response
    {
        $model = new Comment();
        $fallback = $this->request->referrer ?: ['/pm/default/index'];

        if ($model->load($this->request->post()) && $this->entityExists($model->entity_type, (int) $model->entity_id) && $model->save()) {
            ActivityLogger::log($model->entity_type, (int) $model->entity_id, 'commented', 'Comment added by ' . $model->author_name . '.');
            Yii::$app->session->setFlash('success', 'Comment added.');

            return $this->redirect($this->entityRoute($model->entity_type, (int) $model->entity_id));
        } else {
            Yii::$app->session->setFlash('danger', 'Could not add comment.');
        }

        return $this->redirect($fallback);
    }

    public function actionDelete(int $id): Response
    {
        $model = Comment::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Comment not found.');
        }

        $route = $this->entityRoute($model->entity_type, (int) $model->entity_id);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Comment deleted.');

        return $this->redirect($route);
    }

    private function entityExists(string $type, int $id): bool
    {
        return match ($type) {
            Comment::ENTITY_PROJECT => Project::find()->where(['id' => $id])->exists(),
            Comment::ENTITY_TASK => Task::find()->where(['id' => $id])->exists(),
            default => false,
        };
    }

    private function entityRoute(string $type, int $id): array
    {
        return match ($type) {
            Comment::ENTITY_TASK => ['task/view', 'id' => $id, '#' => 'comments'],
            default => ['project/view', 'id' => $id, '#' => 'comments'],
        };
    }
}
