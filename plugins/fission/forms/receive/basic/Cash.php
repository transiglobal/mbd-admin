<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2020 云南传米科技有限公司
 * author: xay
 */

namespace app\plugins\fission\forms\receive\basic;

class Cash extends BaseAbstract implements Base
{
    public function exchange(&$message, &$log)
    {
        try {
            return true;
        } catch (\Exception $e) {
            $message = $e->getMessage();
            return false;
        }
    }
}
