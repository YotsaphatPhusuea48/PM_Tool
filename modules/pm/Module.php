<?php

declare(strict_types=1);

namespace app\modules\pm;

use yii\base\Module as BaseModule;

class Module extends BaseModule
{
    public $controllerNamespace = 'app\modules\pm\controllers';
    public $defaultRoute = 'default/index';
}
