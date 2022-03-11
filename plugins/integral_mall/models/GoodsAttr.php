<?php
/**
 * Created by PhpStorm.
 * User: 风哀伤
 * Date: 2019/5/11
 * Time: 11:30
 * @copyright: ©2019 云南蘑菇云科技
 * @link: http://www.mgy.cn
 */

namespace app\plugins\integral_mall\models;

/**
 * @property IntegralMallGoodsAttr $attr
 */
class GoodsAttr extends \app\models\GoodsAttr
{
    public function getAttr()
    {
        return $this->hasOne(IntegralMallGoodsAttr::className(), ['goods_attr_id' => 'id'])->andWhere(['is_delete' => 0]);
    }
}
