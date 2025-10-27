<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */

namespace app\plugins\miaosha\models;


/**
 * @property MiaoshaGoods $miaoshaGoods
 */
class Goods extends \app\models\Goods
{
    public function getMiaoshaGoods()
    {
        return $this->hasOne(MiaoshaGoods::className(), ['goods_id' => 'id'])
            ->andWhere(['is_delete' => 0]);
    }
}
