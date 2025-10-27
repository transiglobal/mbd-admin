<?php
/**
 * Created by PhpStorm.
 * User: 风哀伤
 * Date: 2019/3/18
 * Time: 16:03
 * @copyright: ©2019 云南蘑菇云科技
 * @link: http://www.mgy.cn
 */

namespace app\plugins\bargain\forms\api;


use app\core\response\ApiCode;
use app\plugins\bargain\forms\common\CommonSetting;

class IndexForm extends ApiModel
{
    public function search()
    {
        return [
            'code' => ApiCode::CODE_SUCCESS,
            'data' => CommonSetting::getCommon()->getList()
        ];
    }
}
