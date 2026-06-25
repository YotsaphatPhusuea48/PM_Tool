<?php

declare(strict_types=1);

namespace app\modules\pm\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;

class TeamMember extends BaseRecord
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function tableName(): string
    {
        return '{{%pm_member}}';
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
            [['name', 'role', 'email', 'status'], 'required'],
            [['name', 'role', 'email', 'phone'], 'string', 'max' => 160],
            [['avatar_color'], 'string', 'max' => 16],
            [['email'], 'email'],
            [['status'], 'in', 'range' => array_keys(self::statuses())],
            [['phone'], 'default', 'value' => null],
            [['avatar_color'], 'default', 'value' => '#2563eb'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Name',
            'role' => 'Role',
            'email' => 'Email',
            'phone' => 'Phone',
            'avatar_color' => 'Profile color',
            'status' => 'Status',
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
        ];
    }

    public function getTasks(): ActiveQuery
    {
        return $this->hasMany(Task::class, ['assigned_to' => 'id'])->orderBy(['due_date' => SORT_ASC]);
    }

    public function afterDelete(): void
    {
        parent::afterDelete();
        Task::updateAll(['assigned_to' => null], ['assigned_to' => $this->id]);
    }
}
