<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\plugins\integral_mall\models;


class Order extends \app\models\Order
{
    public function getIntegralOrder()
    {
        return $this->hasOne(IntegralMallOrders::className(), ['order_id' => 'id']);
    }
}
