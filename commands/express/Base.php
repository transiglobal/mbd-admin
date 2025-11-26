<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2020 云南传米科技有限公司
 * author: xay
 */

namespace app\commands\express;

abstract class Base
{
    use ECommon;

    abstract function create();

    public function select($name)
    {
        $arrList = $this->decrypt(static::FILE);
        $map = static::MAP;
        $rname = $map[$name] ?? $name;

        if ($rname === '') {
            $this->err(static::class . " 不存在 " . $name);
            return $rname;
        }
        if (!isset($arrList[$rname])) {
            $this->err(static::class . " 映射出错 " . $name);
            exit;
        }
        return $arrList[$rname];
    }
}
