<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: xay
 */

namespace app\events;

use yii\base\Event;

class OrderConfirmedEvent extends Event
{
    public $order;
}
