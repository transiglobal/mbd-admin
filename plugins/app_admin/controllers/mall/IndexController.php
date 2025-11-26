<?php

/**
 * @copyright ©2018 云南蘑菇云科技
 * @author Lu Wei
 * @link https://www.transiglobal.com
 * Created by IntelliJ IDEA
 * Date Time: 2018/10/30 14:44
 */


namespace app\plugins\app_admin\controllers\mall;


use app\plugins\app_admin\controllers\Controller;

class IndexController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}
