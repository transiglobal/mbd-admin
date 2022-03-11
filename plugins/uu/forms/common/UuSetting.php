<?php
/**
 * link: http://www.zjhejiang.com/
 * copyright: Copyright (c) 2018 浙江禾匠信息科技有限公司
 * author: wxf
 */

namespace app\plugins\uu\forms\common;


use app\forms\common\city_service\BaseCityService;
use app\models\CityService;
use app\models\Mall;
use app\models\Model;
use app\models\Option;
use app\plugins\uu\forms\common\UuSetting;
use yii\helpers\ArrayHelper;

/**
 * @property Mall $mall
 */
class UuSetting extends BaseCityService
{
    private static $instance;

    protected function __construct() {}

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new UuSetting();
        }

        return self::$instance;
    }

    public function getDefault()
    {
        return [
            'id' => null,
            'name' => 'UU跑腿',
            'plugin' => 'uu',
            'status' => 0,
            'distribution_corporation' => $this->uu,
            'service_type' => '第三方',
            'data' => [
                'appid' => '',
                'appkey' => '',
                'openid' => '',
                'is_debug' => 1,
                'pay_type' => 1, // 1=企业支付 0账户余额支付（企业余额不足自动转账户余额支付）
            ],
        ];
    }
}
