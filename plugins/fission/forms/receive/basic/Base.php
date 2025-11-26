<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2020 云南传米科技有限公司
 * author: xay
 */

namespace app\plugins\fission\forms\receive\basic;


interface Base
{
    public function exchange(&$message, &$log);
}
