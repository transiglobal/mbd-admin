<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\forms\common\diy;


use app\forms\mall\live\LiveForm;
use app\models\Model;

class DiyLiveForm extends Model
{
    public function getLiveList()
    {
        $form = new LiveForm();
        $list = $form->getList();

        return $list;
    }

    public function getNewList($data, $res)
    {
        $liveList = $res['data']['list'] ?? [];
        $data['live_list'] = [];
        if ($data['number'] >= count($liveList)) {
            $data['live_list'] = $liveList;
        } else {
            $data['live_list'] = array_slice($liveList, 0, $data['number']);
        }
        return $data;
    }
}
