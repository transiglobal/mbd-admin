<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */

namespace app\plugins\mch\forms\mall;


use app\core\response\ApiCode;
use app\models\Model;
use app\plugins\mch\forms\common\MallSettingForm;

class MchMallSettingForm extends Model
{
    public $mch_id;

    public function rules()
    {
        return [
            [['mch_id'], 'integer']
        ];
    }

    public function getSetting()
    {
        $setting = (new MallSettingForm())->search($this->mch_id);

        return [
            'code' => ApiCode::CODE_SUCCESS,
            'msg' => '请求成功',
            'data' => [
                'setting' => $setting,
            ]
        ];
    }
}
