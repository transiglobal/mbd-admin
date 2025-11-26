<?php

/**
 * link: https://www.transiglobal.com
 * copyright: Copyright (c) 2018 云南传米科技有限公司
 * author: wxf
 */

namespace app\forms\mall\export;


use PHPUnit\Framework\Error\Error;

class CsvExport extends \app\core\CsvExport
{
    public function handleRowData($data)
    {
        try {
            $row = $data;
            foreach ($row as $key => $value) {
                if (is_array($value)) {
                    $newValText = '';
                    foreach ($value as $item) {
                        if (isset($item['value']) && is_string($item['value'])) {
                            $valText = ($item['label'] ?? '') . '：' . $item['value'];
                        } else {
                            $valText = ($item['label'] ?? '') . '：';
                        }
                        if ($item['key'] == 'radio') {
                            if (isset($item['value']) && $item['value']) {
                                $valText = ($item['label'] ?? '') . "：" . $item['value'];
                            } else {
                                $valText = ($item['label'] ?? '') . "：";
                            }
                        }
                        if ($item['key'] == 'checkbox') {
                            $valText = '';
                            if (isset($item['value'])) {
                                if (is_array($item['value'])) {
                                    foreach ($item['value'] as $valItem) {
                                        $valText .= $valItem . '|';
                                    }
                                    $valText = substr($valText, 0, strlen($valText) - 1);
                                } else {
                                    $valText = $item['value'];
                                }
                                $valText = ($item['label'] ?? '') . '：' . $valText;
                            } else {
                                $valText = ($item['label'] ?? '') . '：';
                            }
                        }
                        if (isset($item['key']) && $item['key'] == 'img_upload') {
                            $valText = '';
                            if (isset($item['value'])) {
                                if (is_array($item['value'])) {
                                    foreach ($item['value'] as $valItem) {
                                        $valText .= $valItem . '|';
                                    }
                                    $valText = substr($valText, 0, strlen($valText) - 1);
                                } else {
                                    $valText = $item['value'];
                                }
                                $valText = ($item['label'] ?? '') . '：' . $valText;
                            } else {
                                $valText = ($item['label'] ?? '') . '：';
                            }
                        }

                        if ($valText) {
                            $newValText = $newValText . ',' . $valText;
                        }
                        if ($newValText) {
                            $newValText = ltrim($newValText, ',');
                        }
                    }
                } else {
                    $newValText = $value;
                }

                $newValue = $this->check($newValText);
                $row[$key] = $newValue;
            }

            $data = array_values($row);
            return $data;
        } catch (\Exception $e) {
            throw new \Exception($e);
        }
    }
}
