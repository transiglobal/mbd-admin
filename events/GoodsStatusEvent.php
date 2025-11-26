<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2020 云南传米科技有限公司
 * author: xay
 */

namespace app\events;

use yii\base\Event;

class GoodsStatusEvent extends Event
{
    public $id;
    public $status_after;
}
