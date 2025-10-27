<?php

/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2020 云南蘑菇云科技有限公司
 * author: xay
 */

namespace app\plugins\exchange\models;

class Goods extends \app\models\Goods
{
    public function getEgoods()
    {
        return $this->hasOne(ExchangeGoods::className(), ['goods_id' => 'id']);
    }

    public function getLibrary()
    {
        return $this->hasOne(ExchangeLibrary::className(), ['id' => 'library_id'])
            ->viaTable(ExchangeGoods::tableName(), ['goods_id' => 'id']);
    }
}
