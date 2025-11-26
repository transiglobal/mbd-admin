<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\plugins\uu\forms\mall;

use app\core\response\ApiCode;
use app\models\CityService;
use app\models\Model;
use app\plugins\uu\forms\common\UuSetting;
use yii\helpers\ArrayHelper;

class UuSettingForm extends Model
{
    public function getSetting()
    {
        $cityService = CityService::find()->andWhere([
            'plugin' => 'uu',
            'mall_id' => \Yii::$app->mall->id,
        ])->one();

        $default = UuSetting::getInstance()->getDefault();
        if ($cityService) {
            $array = ArrayHelper::toArray($cityService);
            $array['data'] = json_decode($array['data'], true);

            $cityService = $cityService->checkData($array, $default);
        } else {
            $cityService = $default;
        }

        return [
            'code' => ApiCode::CODE_SUCCESS,
            'msg' => '请求成功',
            'data' => [
                'setting' => $cityService
            ]
        ];
    }
}
