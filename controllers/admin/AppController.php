<?php

/**
 * @copyright ©2018 云南蘑菇云科技
 * @author Lu Wei
 * @link https://www.transiglobal.com
 * Created by IntelliJ IDEA
 * Date Time: 2019/2/20 17:17
 */


namespace app\controllers\admin;


class AppController extends AdminController
{
    public function actionRecycle()
    {
        return $this->render('recycle');
    }
}
