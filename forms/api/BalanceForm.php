<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\forms\api;

use app\core\response\ApiCode;
use app\forms\common\CommonOption;
use app\forms\mall\recharge\RechargePageForm;
use app\forms\mall\recharge\RechargeSettingForm;
use app\forms\common\template\TemplateList;
use app\models\BalanceLog;
use app\models\Model;
use app\models\Option;
use app\models\Order;

class BalanceForm extends Model
{
    public $limit;
    public $type;
    public $date;
    public $id;

    public function rules()
    {
        return [
            [['limit', 'type', 'id'], 'integer',],
            [['limit',], 'default', 'value' => 20],
            [['date'], 'string']
        ];
    }

    public function getIndex()
    {
        $option = (new RechargeSettingForm())->setting();
        if (!$option['bj_pic_url']) {
            $option['bj_pic_url'] = [];
            $option['bj_pic_url']['url'] = \Yii::$app->request->hostInfo . \Yii::$app->request->baseUrl . '/statics/img/mall/icon-balance-bg.png';
        }
        return [
            'code' => ApiCode::CODE_SUCCESS,
            'msg' => '请求成功',
            'data' => [
                'recharge_page_custom' => (new RechargePageForm())->getSetting(),
                'setting' => $option,
                'template_message_list' => $this->getTemplateMessage(),
                'balance' => !\Yii::$app->user->isGuest ? \Yii::$app->user->identity->userInfo->balance : 0
            ]
        ];
    }

    public function getLogs()
    {
        if (!$this->validate()) {
            return $this->getErrorResponse();
        }
        $query = BalanceLog::find();

        if ((int)$this->type === 1 || (int)$this->type === 2) {
            $query->andWhere(['type' => $this->type]);
        }

        if (!$this->date) {
            return [
                'code' => ApiCode::CODE_ERROR,
                'msg' => '请传入date参数'
            ];
        }
        if ($this->date) {
            $dateArr = $this->getTheMonth($this->date);
            $query->andWhere(['>=', 'created_at', $dateArr[0] . ' 00:00:00']);
            $query->andWhere(['<=', 'created_at', $dateArr[1] . ' 23:59:59']);
        }

        if (!\Yii::$app->user->isGuest) {
            $list = $query->andWhere(['user_id' => \Yii::$app->user->id])
                ->page($pagination, $this->limit)
                ->orderBy('created_at DESC')
                ->asArray()->all();
        } else {
            $list = [];
        }

        return [
            'code' => ApiCode::CODE_SUCCESS,
            'msg' => '请求成功',
            'data' => [
                'list' => $list
            ]
        ];
    }

    /**
     * 获取账户变动的订阅模板消息
     */
    protected function getTemplateMessage()
    {
        try {
            $arr = ['account_change_tpl'];
            $list = TemplateList::getInstance()->getTemplate(\Yii::$app->appPlatform, $arr);
            return $list;
        } catch (\Exception $exception) {
            \Yii::error($exception);
        }
    }

    /**
     * 获取月份的第一天和最后一天
     * @param $date
     * @return array
     */
    public function getTheMonth($date)
    {
        $firstDay = date('Y-m-01', strtotime($date));
        $lastDay = date('Y-m-d', strtotime("$firstDay +1 month -1 day"));
        return [$firstDay, $lastDay];
    }

    public function getLogDetail()
    {
        if (!$this->validate()) {
            return $this->getErrorResponse();
        }

        if (!$this->id) {
            return [
                'code' => ApiCode::CODE_ERROR,
                'msg' => '请传入日志ID'
            ];
        }

        $detail = BalanceLog::find()->where([
            'id' => $this->id,
            'mall_id' => \Yii::$app->mall->id,
            'user_id' => \Yii::$app->user->id
        ])->one();
        $order_id = '';
        if ($detail && $detail->order_no) {
            $order = Order::find()->where(['order_no' => $detail->order_no])->select('id')->one();
            if ($order) {
                $order_id = $order->id;
            }
        }

        return [
            'code' => ApiCode::CODE_SUCCESS,
            'msg' => '请求成功',
            'data' => [
                'detail' => $detail,
                'order_id' => $order_id
            ]
        ];
    }
}
