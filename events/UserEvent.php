<?php

/**
 * @copyright ©2018 云南蘑菇云科技
 * @author Lu Wei
 * @link https://www.transiglobal.com
 * Created by IntelliJ IDEA
 * Date Time: 2019/1/24 9:24
 */


namespace app\events;


use app\models\User;
use yii\base\Event;

class UserEvent extends Event
{
    /** @var User $user */
    public $user;
}
