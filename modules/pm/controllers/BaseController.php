<?php

declare(strict_types=1);

namespace app\modules\pm\controllers;

use app\modules\pm\assets\PmAsset;
use app\modules\pm\components\Installer;
use app\modules\pm\models\Project;
use app\modules\pm\models\Task;
use app\modules\pm\models\TeamMember;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

abstract class BaseController extends Controller
{
    public function beforeAction($action): bool
    {
        Installer::ensureInstalled();
        PmAsset::register($this->view);
        $this->view->params['containerClass'] = 'container-fluid pm-container px-3 px-lg-4';

        return parent::beforeAction($action);
    }

    protected function findProject(int $id): Project
    {
        $model = Project::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Project not found.');
        }

        return $model;
    }

    protected function findTask(int $id): Task
    {
        $model = Task::find()->with(['project', 'assignee'])->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('Task not found.');
        }

        return $model;
    }

    protected function findMember(int $id): TeamMember
    {
        $model = TeamMember::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Team member not found.');
        }

        return $model;
    }
}
