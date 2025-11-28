<?php

/**
 * Created by PhpStorm.
 * User: 风哀伤
 * Date: 2019/7/9
 * Time: 14:23
 * @copyright: ©2019 云南传米科技
 * @link: http://www.transiglobal.com
 */

namespace app\forms\common\template\tplmsg;

/**
 * Class AccountChange
 * @package app\forms\common\template\tplmsg
 * 消费成功通知
 */
class OrderSuccess extends BaseTemplate
{
    public $orderno; // 订单号
    public $amount; // 金额
    public $username; // 会员名称
    protected $templateTpl = 'order_success_tpl';

    /**
     * TODO 账户余额变动模板消息废弃
     * @return mixed
     * @throws \Exception
     */
    public function msg()
    {
        return [
            'keyword1' => [
                'value' => $this->orderno,
                'color' => '#333333',
            ],
            'keyword2' => [
                'value' => $this->amount,
                'color' => '#333333',
            ],
            'keyword3' => [
                'value' => $this->username,
                'color' => '#333333',
            ],
        ];
    }

    public function test()
    {
        $this->orderno = '123456789';
        $this->amount = '99.9';
        $this->username = '张三';
        return $this->send();
    }
}
