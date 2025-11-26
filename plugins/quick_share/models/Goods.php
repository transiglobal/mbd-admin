<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: xay
 */

namespace app\plugins\quick_share\models;


class Goods extends \app\models\Goods
{
    public function getQuickShareGoods()
    {
        return $this->hasOne(QuickShareGoods::className(), ['goods_id' => 'id'])
            ->andWhere(['is_delete' => 0]);
    }
}
