<?php

declare(strict_types=1);

namespace app\modules\pm\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;

class Task extends BaseRecord
{
    public const STATUS_BACKLOG = 'backlog';
    public const STATUS_TODO = 'todo';
    public const STATUS_DOING = 'doing';
    public const STATUS_REVIEW = 'review';
    public const STATUS_DONE = 'done';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';

    public static function tableName(): string
    {
        return '{{%pm_task}}';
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
            [['project_id', 'title', 'status', 'priority'], 'required'],
            [['project_id', 'assigned_to', 'sort_order', 'completed_at'], 'integer'],
            [['description'], 'string'],
            [['estimate_hours', 'spent_hours'], 'number'],
            [['start_date', 'due_date'], 'date', 'format' => 'php:Y-m-d'],
            [['title', 'labels'], 'string', 'max' => 180],
            [['status'], 'in', 'range' => array_keys(self::statuses())],
            [['priority'], 'in', 'range' => array_keys(self::priorities())],
            [['project_id'], 'exist', 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
            [['assigned_to'], 'exist', 'targetClass' => TeamMember::class, 'targetAttribute' => ['assigned_to' => 'id'], 'skipOnEmpty' => true],
            [['assigned_to', 'description', 'start_date', 'due_date', 'labels', 'completed_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => self::STATUS_TODO],
            [['priority'], 'default', 'value' => self::PRIORITY_MEDIUM],
            [['estimate_hours', 'spent_hours'], 'default', 'value' => 0],
            [['sort_order'], 'default', 'value' => 0],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'project_id' => 'Project',
            'assigned_to' => 'Assignee',
            'title' => 'Task title',
            'description' => 'Description',
            'status' => 'Status',
            'priority' => 'Priority',
            'start_date' => 'Start date',
            'due_date' => 'Due date',
            'estimate_hours' => 'Estimate hours',
            'spent_hours' => 'Spent hours',
            'labels' => 'Labels',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_BACKLOG => 'Backlog',
            self::STATUS_TODO => 'To do',
            self::STATUS_DOING => 'Doing',
            self::STATUS_REVIEW => 'Review',
            self::STATUS_DONE => 'Done',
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

    public function getProject(): ActiveQuery
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    public function getAssignee(): ActiveQuery
    {
        return $this->hasOne(TeamMember::class, ['id' => 'assigned_to']);
    }

    public function getComments(): ActiveQuery
    {
        return $this->hasMany(Comment::class, ['entity_id' => 'id'])
            ->andWhere(['entity_type' => Comment::ENTITY_TASK])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function getActivities(): ActiveQuery
    {
        return $this->hasMany(Activity::class, ['entity_id' => 'id'])
            ->andWhere(['entity_type' => Activity::ENTITY_TASK])
            ->orderBy(['created_at' => SORT_DESC]);
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->status === self::STATUS_DONE && empty($this->completed_at)) {
            $this->completed_at = time();
        }

        if ($this->status !== self::STATUS_DONE) {
            $this->completed_at = null;
        }

        return true;
    }

    public function afterDelete(): void
    {
        parent::afterDelete();
        Comment::deleteAll(['entity_type' => Comment::ENTITY_TASK, 'entity_id' => $this->id]);
        Activity::deleteAll(['entity_type' => Activity::ENTITY_TASK, 'entity_id' => $this->id]);
    }
}
