<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */

namespace app\plugins\integral_mall\forms\api;


use app\forms\api\order\OrderGoodsAttr;
use app\plugins\integral_mall\models\IntegralMallGoodsAttr;

class IntegralMallOrderGoodsAttr extends OrderGoodsAttr
{
    public function getAttrExtra()
    {
        $iAttr = IntegralMallGoodsAttr::findOne(['goods_attr_id' => $this->id, 'is_delete' => 0]);
        return ['integral_num' => $iAttr->integral_num];
    }
}
