<?php

declare(strict_types=1);

namespace app\modules\pm\models;

use yii\behaviors\TimestampBehavior;

class Activity extends BaseRecord
{
    public const ENTITY_PROJECT = 'project';
    public const ENTITY_TASK = 'task';
    public const ENTITY_MEMBER = 'member';

    public static function tableName(): string
    {
        return '{{%pm_activity}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['entity_type', 'entity_id', 'action', 'message'], 'required'],
            [['entity_id'], 'integer'],
            [['message'], 'string'],
            [['entity_type'], 'string', 'max' => 40],
            [['action'], 'string', 'max' => 60],
        ];
    }
}
