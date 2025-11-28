<?php

/**
 * @copyright ©2018 云南传米科技
 * @author Lu Wei
 * @link https://www.transiglobal.com
 * Created by IntelliJ IDEA
 * Date Time: 2019/1/23 17:01
 */


namespace app\events;


use app\models\Order;
use yii\base\Event;

class CartEvent extends Event
{
    /** @var Order */
    public $cartIds;
}
