<?php
/**
 * link: http://www.mgy.cn/
 * copyright: Copyright (c) 2018 云南蘑菇云科技有限公司
 * author: wxf
 */


namespace app\plugins\teller\controllers\mall;


use app\plugins\Controller;
use app\plugins\teller\forms\mall\PushOrderForm;

class PushController extends Controller
{
    public function actionIndex()
    {
        if (\Yii::$app->request->isAjax) {
            $form = new PushOrderForm();
	        $form->attributes = \Yii::$app->request->post();
	        return $this->asJson($form->getList());
        } else {
            return $this->render('index');
        }
    }
}
