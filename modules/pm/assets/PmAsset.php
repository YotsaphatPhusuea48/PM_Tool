<?php

declare(strict_types=1);

namespace app\modules\pm\assets;

use yii\bootstrap5\BootstrapAsset;
use yii\web\AssetBundle;
use yii\web\YiiAsset;

class PmAsset extends AssetBundle
{
    public $sourcePath = '@app/modules/pm/assets/dist';
    public $css = [
        'css/pm.css',
    ];
    public $js = [
        'js/pm.js',
    ];
    public $depends = [
        YiiAsset::class,
        BootstrapAsset::class,
    ];
}
