<?php
/**
 * Created By PhpStorm
 * User: 风哀伤
 * Date: 2021/5/28
 * Time: 9:29 上午
 * @copyright: ©2021 云南蘑菇云科技
 * @link: http://www.mgy.cn
 */

namespace app\plugins\weekly_buy\events;

class OrderSendEvent extends \app\events\OrderSendEvent
{
    public $week_number;
}
