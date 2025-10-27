<?php

/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2020 云南蘑菇云科技有限公司
 * author: xay
 */

namespace app\events;

use yii\base\Event;

class GoodsStatusEvent extends Event
{
    public $id;
    public $status_after;
}
