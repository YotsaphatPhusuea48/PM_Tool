<?php

declare(strict_types=1);

namespace app\modules\pm\models;

use yii\behaviors\TimestampBehavior;

class Comment extends BaseRecord
{
    public const ENTITY_PROJECT = 'project';
    public const ENTITY_TASK = 'task';

    public static function tableName(): string
    {
        return '{{%pm_comment}}';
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
            [['entity_type', 'entity_id', 'author_name', 'body'], 'required'],
            [['entity_id'], 'integer'],
            [['body'], 'string'],
            [['entity_type'], 'in', 'range' => [self::ENTITY_PROJECT, self::ENTITY_TASK]],
            [['author_name'], 'string', 'max' => 120],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'author_name' => 'Name',
            'body' => 'Comment',
        ];
    }
}
