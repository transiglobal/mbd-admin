<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2020 云南蘑菇云科技有限公司
 * author: xay
 */

namespace app\plugins\fission\forms\receive\basic;


interface Base
{
    public function exchange(&$message, &$log);
}