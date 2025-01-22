<?php

// rector.php
// rector.php
declare(strict_types=1);

use Rector\Core\Configuration\Option;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    // 使用 PHP 7.4 的规则集
    $rectorConfig->sets([LevelSetList::UP_TO_PHP_74]);

    // 设置要处理的目录或文件
    $rectorConfig->paths([__DIR__ . '/']);

    // 排除特定的目录或文件
    $rectorConfig->skip([
        __DIR__ . '/vendor', // 排除特定目录
        __DIR__ . '/.git',
        __DIR__ . '/doc',
        __DIR__ . '/runtime',
    ]);
};


/* use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;
use Rector\ValueObject\LevelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/',
    ])->withSkip([
        __DIR__ . '/vender', // 排除特定目录
        __DIR__ . '/.git',
        __DIR__ . '/doc',
        __DIR__ . '/runtime',
    ])->withPhpVersion(PhpVersion::PHP_72)
    ->withSets([
        LevelSetList::UP_TO_PHP_74, // 应用 PHP 7.4 的升级规则
    ]); */