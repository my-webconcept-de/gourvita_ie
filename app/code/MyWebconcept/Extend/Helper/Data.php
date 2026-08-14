<?php
/**
 * Magezon
 *
 * This source file is subject to the Magezon Software License, which is available at https://www.magezon.com/license
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to https://www.magezon.com for more information.
 *
 * @category  Magezon
 * @package   Magezon_Blog
 * @copyright Copyright (C) 2019 Magezon (https://www.magezon.com)
 */

namespace MyWebconcept\Extend\Helper;

class Data extends \Magezon\Blog\Helper\Data
{
    public function getArchiveTitle($type, $year, $month = null)
    {
        switch ($type) {
            case 'year':
                $title = __('Yearly Archives: %1', $year);
                break;

            default:
                $startTime = $year . '-' . $month . '-01 00:00:00';
                $_month = __(date('F', strtotime($startTime)));
                $title = __('Monthly Archives: %1',  $_month);
//                $title = $_month;// . ' ' . $year;
//                $title .= " $year";
                break;
        }

        return $title;
    }
}