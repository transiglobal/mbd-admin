<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: xay
 */

namespace app\plugins\pond\forms\mall;


class OrderExport extends \app\forms\mall\export\OrderExport
{
    public $send_type;

    public function getFileName()
    {
        $name = $this->send_type == 1 ? '九宫格-自提订单' : '九宫格-订单列表';
        $fileName = $name;

        return $fileName;
    }
}
