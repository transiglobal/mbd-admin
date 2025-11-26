<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\plugins\scan_code_pay\handlers;

use app\handlers\orderHandler\BaseOrderCanceledHandler;

class OrderCancelEventHandler extends BaseOrderCanceledHandler
{
    protected function action()
    {
        $this->integralResume()->couponResume()->refund()->cardResume()->shareResume()->updateGoodsInfo();
    }
}
