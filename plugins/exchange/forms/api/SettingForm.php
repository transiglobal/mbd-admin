<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2020 云南蘑菇云科技有限公司
 * author: xay
 */

namespace app\plugins\exchange\forms\api;


use app\core\response\ApiCode;
use app\models\Model;
use app\plugins\exchange\forms\common\CommonSetting;

class SettingForm extends Model
{
    public function get()
    {
        $commonSetting = new CommonSetting();
        $setting = $commonSetting->get();
        return [
            'code' => ApiCode::CODE_SUCCESS,
            'data' => $setting,
        ];
    }
}