<?php

declare(strict_types=1);

namespace app\modules\pm\models;

use Yii;
use yii\db\ActiveRecord;
use yii\db\Connection;

abstract class BaseRecord extends ActiveRecord
{
    public static function getDb(): Connection
    {
        return Yii::$app->get('pmDb');
    }
}
