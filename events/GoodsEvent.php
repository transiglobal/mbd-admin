<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\events;


use yii\base\Event;

class GoodsEvent extends Event
{
    public $goods;
    public $diffAttrIds;

    public $isVipCardGoods;
}
