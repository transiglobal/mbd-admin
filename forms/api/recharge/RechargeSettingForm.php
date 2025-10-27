<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */

namespace app\forms\api\recharge;

use app\core\response\ApiCode;
use app\forms\common\CommonAppConfig;
use app\models\Model;

class RechargeSettingForm extends Model
{
    public function rules()
    {
        return [];
    }

    public function getIndex()
    {
        $setting = CommonAppConfig::getRechargeSetting();
        return [
            'code' => ApiCode::CODE_SUCCESS,
            'msg' => '请求成功',
            'data' => [
                'setting' => $setting
            ]
        ];
    }
}
