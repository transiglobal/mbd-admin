<?php

/**
 * @copyright ©2018 云南蘑菇云科技
 * @author Lu Wei
 * @link https://www.transiglobal.com
 * Created by IntelliJ IDEA
 * Date Time: 2018/10/30 14:45
 */


namespace app\plugins\demo\models;


use yii\db\ActiveRecord;

class DemoPost extends ActiveRecord
{
    public $id;
    public $title;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%demo_post}}';
    }
}
