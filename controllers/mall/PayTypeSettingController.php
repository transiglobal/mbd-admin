<?php
/**
 * @copyright ©2020 云南蘑菇云科技
 * @link: http://www.mgy.cn
 * Created by PhpStorm.
 * User: Andy - Wangjie
 * Date: 2020/11/4
 * Time: 16:14
 */

namespace app\controllers\mall;

use app\forms\mall\pay_type_setting\PayTypeSettingForm;

class PayTypeSettingController extends MallController
{
    public function actionEdit()
    {
        if (\Yii::$app->request->isAjax) {
            if (\Yii::$app->request->isPost) {
                $form = new PayTypeSettingForm();
                $form->attributes = \Yii::$app->request->post();
                $res = $form->save();
                return $this->asJson($res);
            } else {
                $form = new PayTypeSettingForm();
                $form->attributes = \Yii::$app->request->get();
                $detail = $form->getDetail();
                return $this->asJson($detail);
            }
        } else {
            return $this->render('edit');
        }
    }
}
