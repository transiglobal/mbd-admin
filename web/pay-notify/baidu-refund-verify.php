<?php
/**
 * @copyright ©2019 云南蘑菇云科技
 * Created by PhpStorm.
 * User: Andy - Wangjie
 * Date: 2019/9/9
 * Time: 11:06
 */

$_GET['r'] = 'system/pay-notify/baidu-refund-verify';

error_reporting(E_ALL);

// 注册 Composer 自动加载器
require(__DIR__ . '/../../vendor/autoload.php');

// 创建、运行一个应用
$application = new \app\core\WebApplication();
$application->run();
