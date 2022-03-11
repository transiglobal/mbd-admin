<?php
/**
 * Created by PhpStorm
 * User: 风哀伤
 * Date: 2021/3/26
 * Time: 4:21 下午
 * @copyright: ©2020 云南蘑菇云科技
 * @link: http://www.mgy.cn
 */

namespace app\forms\common\diy;


use app\models\Model;

class DiyForm extends Model
{
    public static function getInstance()
    {
        return new self();
    }
}
