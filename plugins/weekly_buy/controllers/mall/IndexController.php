<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */


namespace app\plugins\weekly_buy\controllers\mall;


use app\plugins\Controller;
use app\plugins\weekly_buy\forms\mall\SettingForm;

class IndexController extends Controller
{
    public function actionIndex()
    {
        if (\Yii::$app->request->isAjax) {
            $form = new SettingForm();
            if (\Yii::$app->request->isPost) {
                $form->attributes = \Yii::$app->request->post();
                return $this->asJson($form->save());
            } else {
                return $this->asJson($form->getSetting());
            }
        } else {
            return $this->render('index');
        }
    }
}
