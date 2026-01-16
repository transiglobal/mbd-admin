<?php

/**
 * Created by PhpStorm.
 * User: 风哀伤
 * Date: 2019/9/23
 * Time: 11:31
 * @copyright: ©2019 云南传米科技
 * @link: http://www.transiglobal.com
 */

namespace app\forms\common\version;


use yii\base\BaseObject;

class Compatible extends BaseObject
{
    private static $instance;

    public static function getInstance()
    {
        if (self::$instance) {
            return self::$instance;
        }
        self::$instance = new self();
        return self::$instance;
    }

    /**
     * @param integer|array|string $data
     * @return array
     * 兼容4.1.0之前的发货方式
     */
    public function sendType($data = null)
    {
        if (!$data) {
            $data = ['express', 'offline'];
        } elseif (!is_array($data)) {
            $data = json_decode($data, true);
            if (!is_array($data)) {
                if (is_numeric($data)) {
                    if ($data == 2) {
                        $data = ['offline'];
                    } elseif ($data == 1) {
                        $data = ['express'];
                    } else {
                        $data = ['express', 'offline'];
                    }
                } else {
                    $data = ['express', 'offline'];
                }
            }
        }
        return $data;
    }

    /**
     * @param array|string $data
     * @return array
     * 兼容发货方式描述配置，确保新增的发货方式选项能够显示
     */
    public function sendTypeDesc($data = null)
    {
        // 默认的发货方式描述
        $defaultDesc = [
            [
                'key' => 'express',
                'origin' => '快递配送',
                'modify' => '',
            ],
            [
                'key' => 'offline',
                'origin' => '到店自提',
                'modify' => '',
            ],
            [
                'key' => 'city',
                'origin' => '同城配送',
                'modify' => '',
            ],
            [
                'key' => 'dine_in',
                'origin' => '堂食/现货',
                'modify' => '',
            ],
        ];

        if (!$data) {
            return $defaultDesc;
        }

        if (!is_array($data)) {
            $data = json_decode($data, true);
        }

        if (!is_array($data)) {
            return $defaultDesc;
        }

        // 获取现有配置的key列表
        $existingKeys = array_column($data, 'key');

        // 添加缺失的发货方式选项
        foreach ($defaultDesc as $item) {
            if (!in_array($item['key'], $existingKeys)) {
                $data[] = $item;
            }
        }

        return $data;
    }
}
