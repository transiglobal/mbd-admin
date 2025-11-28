<?php

/**
 * Created by PhpStorm
 * User: 风哀伤
 * Date: 2021/3/17
 * Time: 5:32 下午
 * @copyright: ©2020 云南传米科技
 * @link: http://www.transiglobal.com
 */

namespace app\plugins\minishop\handlers;

use yii\base\BaseObject;

class HandlerRegister extends BaseObject
{

    public function getHandlers()
    {
        return [
            OrderCanceledHandler::class,
            OrderPayedHandler::class,
            OrderSentHandler::class,
            OrderConfirmedHandler::class,
            OrderCreateRefundHandler::class,
            OrderUpdateRefundHandler::class,
        ];
    }
}
