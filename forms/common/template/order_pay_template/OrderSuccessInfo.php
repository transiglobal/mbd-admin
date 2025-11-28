<?php

/**
 * Created by PhpStorm
 * User: 风哀伤
 * Date: 2020/10/27
 * Time: 4:53 下午
 * @copyright: ©2020 云南传米科技
 * @link: http://www.transiglobal.com
 */

namespace app\forms\common\template\order_pay_template;

use app\forms\common\template\tplmsg\OrderSuccess;

class OrderSuccessInfo extends BaseInfo
{
    public const TPL_NAME = 'order_success_tpl';
    protected $key = 'store';
    protected $chineseName = '消费成功通知';

    public function getSendClass()
    {
        return new OrderSuccess();
    }

    public function configAll()
    {
        $iconUrlPrefix = './statics/img/mall/tplmsg/';
        return [
            'wxapp' => [
                'config' => [
                    'id' => '17109',
                    'keyword_id_list' => [1, 8, 6],
                    'title' => '消费成功通知',
                    'categoryId' => '307',
                    'type' => 2,
                    'data' => [
                        'character_string1' => '',
                        'amount8' => '',
                        'thing6' => '',
                    ],
                ],
                'local' => [
                    'name' => '消费成功通知(类目: 服装/鞋/箱包 )',
                    'img_url' => $iconUrlPrefix . 'wxapp/order_success_tpl.png',
                ]
            ],
        ];
    }
}
