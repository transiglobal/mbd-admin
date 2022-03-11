<?php
/**
 * Created by PhpStorm
 * User: 风哀伤
 * Date: 2021/1/15
 * Time: 5:15 下午
 * @copyright: ©2020 云南蘑菇云科技
 * @link: http://www.mgy.cn
 */

namespace app\plugins\fission\forms;


use app\core\response\ApiCode;

class Model extends \app\models\Model
{
    public function success($data)
    {
        $res = $this->handle($data);
        $res['code'] = ApiCode::CODE_SUCCESS;
        return $res;
    }

    public function fail($data)
    {
        $res = $this->handle($data);
        $res['code'] = ApiCode::CODE_ERROR;
        return $res;
    }

    private function handle($data)
    {
        $msg = $data['msg'] ?? '';
        unset($data['msg']);
        return [
            'msg' => $msg,
            'data' => $data
        ];
    }
}
