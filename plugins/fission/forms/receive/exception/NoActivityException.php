<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2020 云南蘑菇云科技有限公司
 * author: xay
 */

namespace app\plugins\fission\forms\receive\exception;


class NoActivityException extends \Exception
{
    public $activity;
    public function __construct($message, $activity)
    {
        $this->activity = $activity;
        parent::__construct($message);
    }

    public function getActivity()
    {
        return $this->activity;
    }
}