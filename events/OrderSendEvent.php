<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: xay
 */

namespace app\events;

use app\models\Order;
use yii\base\Event;

class OrderSendEvent extends Event
{
    /**
     * @var Order $order
     */
    public $order;
}
