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

use app\forms\common\template\tplmsg\AccountChange;

class AccountChangeInfo extends BaseInfo
{
    public const TPL_NAME = 'account_change_tpl';
    protected $key = 'store';
    protected $chineseName = '账户变动提醒';

    public function getSendClass()
    {
        return new AccountChange();
    }

    public function configAll()
    {
        $iconUrlPrefix = './statics/img/mall/tplmsg/';
        return [
            'wxapp' => [
                'config' => [
                    'id' => '21068',
                    'keyword_id_list' => [1, 2],
                    'title' => '账户变动提醒',
                    'categoryId' => '307',
                    'type' => 2,
                    'data' => [
                        'thing1' => '',
                        'thing2' => '',
                    ],
                ],
                'local' => [
                    'name' => '账户变动提醒(类目: 服装/鞋/箱包 )',
                    'img_url' => $iconUrlPrefix . 'wxapp/account_change_tpl.png',
                ]
            ],
            'aliapp' => [
                'local' => [
                    'name' => '账户变动提醒',
                    'img_url' => $iconUrlPrefix . 'aliapp/account_change_tpl.png'
                ]
            ]
        ];
    }
}
