<?php

/**
 * Created by PhpStorm.
 * User: 风哀伤
 * Date: 2020/3/17
 * Time: 11:33
 * @copyright: ©2019 云南传米科技
 * @link: http://www.transiglobal.com
 */

namespace app\plugins\exchange\handlers;

use yii\base\BaseObject;

class HandlerRegister extends BaseObject
{
    public function getHandlers()
    {
        return [
            OrderCanceledHandler::class,
            OrderRefundConfirmedHandler::class,
            OrderCreatedHandler::class,
            OrderPayedHandler::class
        ];
    }
}
