<?php

/**
 * Created By PhpStorm
 * User: 风哀伤
 * Date: 2021/5/13
 * Time: 10:18 上午
 * @copyright: ©2021 云南传米科技
 * @link: http://www.transiglobal.com
 */

namespace app\helpers;

class Json extends \yii\helpers\Json
{
    public static function decode($json, $asArray = true, $default = null)
    {
        if (!$json) {
            $res = $default;
        } else {
            $res = parent::decode($json, $asArray);
        }
        if (!$res) {
            $res = $default;
        }
        return $res;
    }
}
