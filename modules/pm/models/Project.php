<?php

declare(strict_types=1);

namespace app\modules\pm\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;

class Project extends BaseRecord
{
    public const STATUS_PLANNING = 'planning';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_ON_HOLD = 'on_hold';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELED = 'canceled';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';

    public static function tableName(): string
    {
        return '{{%pm_project}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['name', 'status', 'priority'], 'required'],
            [['description'], 'string'],
            [['budget'], 'number'],
            [['progress'], 'integer', 'min' => 0, 'max' => 100],
            [['start_date', 'due_date'], 'date', 'format' => 'php:Y-m-d'],
            [['name', 'client'], 'string', 'max' => 160],
            [['status'], 'in', 'range' => array_keys(self::statuses())],
            [['priority'], 'in', 'range' => array_keys(self::priorities())],
            [['client', 'description', 'start_date', 'due_date'], 'default', 'value' => null],
            [['budget'], 'default', 'value' => 0],
            [['progress'], 'default', 'value' => 0],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Project name',
            'client' => 'Client',
            'description' => 'Description',
            'status' => 'Status',
            'priority' => 'Priority',
            'start_date' => 'Start date',
            'due_date' => 'Due date',
            'budget' => 'Budget',
            'progress' => 'Progress',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PLANNING => 'Planning',
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_ON_HOLD => 'On hold',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELED => 'Canceled',
        ];
    }

    public static function priorities(): array
    {
        return [
            self::PRIORITY_LOW => 'Low',
            self::PRIORITY_MEDIUM => 'Medium',
            self::PRIORITY_HIGH => 'High',
            self::PRIORITY_URGENT => 'Urgent',
        ];
    }

    public function getTasks(): ActiveQuery
    {
        return $this->hasMany(Task::class, ['project_id' => 'id'])->orderBy(['sort_order' => SORT_ASC, 'due_date' => SORT_ASC]);
    }

    public function getComments(): ActiveQuery
    {
        return $this->hasMany(Comment::class, ['entity_id' => 'id'])
            ->andWhere(['entity_type' => Comment::ENTITY_PROJECT])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getActivities(): ActiveQuery
    {
        return $this->hasMany(Activity::class, ['entity_id' => 'id'])
            ->andWhere(['entity_type' => Activity::ENTITY_PROJECT])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getTaskProgress(): int
    {
        $total = (int) Task::find()->where(['project_id' => $this->id])->count();

        if ($total === 0) {
            return (int) $this->progress;
        }

        $done = (int) Task::find()
            ->where(['project_id' => $this->id, 'status' => Task::STATUS_DONE])
            ->count();

        return (int) round(($done / $total) * 100);
    }

    public function getOpenTaskCount(): int
    {
        return (int) Task::find()
            ->where(['project_id' => $this->id])
            ->andWhere(['<>', 'status', Task::STATUS_DONE])
            ->count();
    }
}
