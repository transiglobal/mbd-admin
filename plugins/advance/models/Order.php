<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: zbj
 */

namespace app\plugins\advance\models;


class Order extends \app\models\Order
{
    public function getAdvanceOrder()
    {
        return $this->hasOne(AdvanceOrder::className(), ['order_id' => 'id']);
    }
}
