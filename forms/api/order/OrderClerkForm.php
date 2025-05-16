<?php

/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */

namespace app\forms\api\order;

use app\core\exceptions\ClassNotFoundException;
use app\core\response\ApiCode;
use app\forms\common\CommonQrCode;
use app\forms\common\order\CommonOrderClerk;
use app\forms\common\mptemplate\MpTplMsgDSend;
use app\forms\common\mptemplate\MpTplMsgSend;
use app\forms\common\template\order_pay_template\OrderSuccessInfo;
use app\forms\common\template\TemplateList;
use app\models\ClerkUser;
use app\models\Model;
use app\models\Order;

class OrderClerkForm extends Model
{
    public $id;
    public $clerk_remark;
    public $action_type; // 1.小程序端确认收款 | 2.后台确认收款
    public $plugin;

    public function rules()
    {
        return [
            [['id', 'action_type'], 'integer'],
            [['id', 'action_type'], 'required'],
            [['clerk_remark', 'plugin'], 'string'],
            [['plugin'], 'default', 'value' => 'mall']
        ];
    }

    /**
     * 确认支付
     */
    public function affirmPay()
    {
        if (!$this->validate()) {
            return $this->getErrorResponse();
        }

        try {
            $commonOrderClerk = new CommonOrderClerk();
            $commonOrderClerk->id = $this->id;
            $commonOrderClerk->action_type = $this->action_type;
            $commonOrderClerk->clerk_id = \Yii::$app->user->id;
            $commonOrderClerk->clerk_type = 1;
            $commonOrderClerk->affirmPay();

            return [
                'code' => ApiCode::CODE_SUCCESS,
                'msg' => '收款成功',
            ];
        } catch (\Exception $e) {
            return [
                'code' => ApiCode::CODE_ERROR,
                'msg' => $e->getMessage(),
                'data' => [
                    'line' => $e->getLine()
                ]
            ];
        }
    }

    public function orderClerk()
    {
        if (!$this->validate()) {
            return $this->getErrorResponse();
        }

        try {
            $commonOrderClerk = $this->getClerkClass();
            $commonOrderClerk->id = $this->id;
            $commonOrderClerk->action_type = $this->action_type;
            $commonOrderClerk->clerk_remark = $this->clerk_remark;
            $commonOrderClerk->clerk_id = \Yii::$app->user->id;
            $commonOrderClerk->clerk_type = 1;
            $commonOrderClerk->plugin = $this->plugin;
            $commonOrderClerk->orderClerk();
            //权限判断，用以核销后返回的页面判断
            $is_clerk = 1;
            $permission = \Yii::$app->branch->childPermission(\Yii::$app->mall->user->adminInfo);
            if (empty(\Yii::$app->plugin->getInstalledPlugin('clerk')) || !in_array('clerk', $permission) || empty(ClerkUser::findOne(['user_id' => \Yii::$app->user->id, 'mall_id' => \Yii::$app->mall->id, 'is_delete' => 0]))) {
                $is_clerk = 0;
            }
            // 发送核销成功公众号模板消息
            $this->sendOrderClerkTplMsg();
            // 发送核销成功订阅模板消息
            $this->sendOrderClerkTemplate($commonOrderClerk->order);
            return [
                'code' => ApiCode::CODE_SUCCESS,
                'msg' => '核销成功',
                'data' => [
                    'is_clerk' => $is_clerk
                ]
            ];
        } catch (\Exception $e) {
            return [
                'code' => ApiCode::CODE_ERROR,
                'msg' => $e->getMessage(),
                'data' => [
                    'line' => $e->getLine()
                ]
            ];
        }
    }

    /**
     * 发给管理员订单核销成功公众号消息
     */
    private function sendOrderClerkTplMsg()
    {
        try {
            $order = Order::find()->where([
                'is_delete' => 0,
                'send_type' => 1,
                'id' => $this->id,
                'mall_id' => \Yii::$app->mall->id,
            ])->one();
            $details = $order->getDetail()->andWhere(['is_delete' => 0])->with('goods')->all();
            $orderNo = $order->order_no;
            $price = $order->total_price;
            $goods = $details[0]->goods->name;
            $time = date('Y-m-d H:i');
            $tplMsg = new MpTplMsgSend();
            $tplMsg->method = 'clerkOrderTpl';
            $tplMsg->params = [
                'order_no' => $orderNo,
                'price' => $price,
                'time' => $time,
                'goods' => $goods,
            ];
            $tplMsg->sendTemplate(new MpTplMsgDSend());
        } catch (\Exception $exception) {
            \Yii::error('公众号模板消息发送异常: ' . $exception->getMessage());
        }
    }

    /**
     * 给用户发送核销成功订阅模板消息
     * @param Order $order
     */
    public function sendOrderClerkTemplate($order)
    {
        try {
            $remark = $order->cancel_status == 1 ? '商家同意取消' : '商家拒绝取消';

            $goodsName = '';
            foreach ($order->detail as $orderDetail) {
                $goodsName .= $orderDetail->goods->name;
            }
            if ($order->words) {
                $remark .= ',' . $order->words;
            }

            TemplateList::getInstance()->getTemplateClass(OrderSuccessInfo::TPL_NAME)->send([
                'orderno' => $order->order_no,
                'amount' => $order->total_pay_price,
                'user_name' => $order->user->nickname,
                'user' => $order->user,
                'page' => 'pages/order/index/index?status=4'
            ]);
        } catch (\Exception $exception) {
            \Yii::error('模板消息发送: ' . $exception->getMessage());
        }
    }

    public function qrClerkCode()
    {
        try {
            /** @var Order $order */
            $order = Order::find()->where([
                'id' => $this->id,
                'is_delete' => 0,
                'mall_id' => \Yii::$app->mall->id,
                'send_type' => 1,
            ])->one();

            if (!$order) {
                throw new \Exception('订单不存在');
            }

            if ($order->status == 0) {
                throw new \Exception('订单进行中,不能进行操作');
            }

            if ($order->is_pay == 0 && $order->pay_type != 2) {
                throw new \Exception('订单未支付');
            }

            $qrCode = new CommonQrCode();
            $res = $qrCode->getQrCode(['id' => $this->id], 100, 'pages/order/clerk/clerk');

            return [
                'code' => ApiCode::CODE_SUCCESS,
                'msg' => '请求成功',
                'data' => $res
            ];
        } catch (\Exception $e) {
            return [
                'code' => ApiCode::CODE_ERROR,
                'msg' => $e->getMessage(),
                'error' => [
                    'line' => $e->getLine()
                ]
            ];
        }
    }

    public function getClerkClass()
    {
        try {
            $commonOrderClerk = \Yii::$app->plugin->getPlugin($this->plugin)->getClerkClass();
        } catch (ClassNotFoundException $exception) {
            $commonOrderClerk = new CommonOrderClerk();
        }
        return $commonOrderClerk;
    }
}
