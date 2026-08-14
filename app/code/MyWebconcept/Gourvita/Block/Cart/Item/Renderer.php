<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MyWebconcept\Gourvita\Block\Cart\Item;

use Magento\Catalog\Pricing\Price\ConfiguredPriceInterface;
use Magento\Checkout\Block\Cart\Item\Renderer\Actions;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Message\InterpretationStrategyInterface;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Model\Product\Configuration\Item\ItemResolverInterface;

/**
 * Shopping cart item render block
 *
 * @api
 * @author      Magento Core Team <core@magentocommerce.com>
 *
 * @method \Magento\Checkout\Block\Cart\Item\Renderer setProductName(string)
 * @method \Magento\Checkout\Block\Cart\Item\Renderer setDeleteUrl(string)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.ExcessiveClassComplexity)
 * @since 100.0.2
 */
class Renderer extends \Magento\Checkout\Block\Cart\Item\Renderer
{
    public function drawTable(string $text)
    {
        $char2css = [
            "A" => "A",
            "B" => "B",
            "C" => "C",
            "D" => "D",
            "E" => "E",
            "F" => "F",
            "G" => "G",
            "H" => "H",
            "I" => "I",
            "J" => "J",
            "K" => "K",
            "L" => "L",
            "M" => "M",
            "N" => "N",
            "O" => "O",
            "P" => "P",
            "Q" => "Q",
            "R" => "R",
            "S" => "S",
            "T" => "T",
            "U" => "U",
            "V" => "V",
            "W" => "W",
            "X" => "X",
            "Y" => "Y",
            "Z" => "Z",
            "Ä" => "021M",
            "Ö" => "022M",
            "Ü" => "023M",
            "0" => "0",
            "1" => "1",
            "2" => "2",
            "3" => "3",
            "4" => "4",
            "5" => "5",
            "6" => "6",
            "7" => "7",
            "8" => "8",
            "9" => "9",
            "*" => "01W",
            "." => "01M",
            ',' => '02M',
            "'" => "03M",
            "?" => "04M",
            "!" => "05M",
            "+" => "06M",
            "-" => "07M",
            "=" => "08M",
            "&" => "09M",
            "%" => "010M",
            "@" => "011M",
            "€" => "012M",
            "/" => "013M",
            "~" => "014M",
            "^" => "015M",
            "#" => "016M",
            "<" => "017M",
            "}" => "018M",
            "$" => "019M",
            "]" => "020M"
        ];

        $text = html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $chars = mb_split(';', $text);
        $count = count($chars); // 14
        $this->_logger->debug("TEXT: $text ($count)");

        if ($count == 30)
        {
            $columns = 10;
            $rows = 3;
        }
        elseif ($count >= 36)
        {
            $columns = 12;
            $rows = $count / $columns;
        }
        else
        {
            $columns = 7;
            $rows = $count / $columns; // 2
        }

        $html = '<div class="chockeyboard"><div class="chockeyboard-table-container"><table class="chockeyboard-table chockeyboard-table-full"><tbody>';
        for ($row = 0; $row < $rows; $row++) // 0->1
        {
            $html .= '<tr>';
            for ($column = 0; $column < $columns; $column++) // 0->6
            {
                $char = $chars[$column + ($row * $columns)]; // 6+(1*7)
                $code = isset($char2css[$char]) ? $char2css[$char] : 'ERR';
                $html .= '<td class="letter letter-' . $code . '"></td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table></div></div>';

        return $html;
    }



    public function drawText($value)
    {
        $value = str_replace(';', '', $value);
        $length = mb_strlen($value);
        $start = ($length >= 36) ? 12 : 7;

        for ($i = $start; $i <= $length; $i = $i + $start + 1) { // 7,14,21,28
            if ($i < $length)
            {
                $v1 = mb_substr($value, 0, $i);
                $v2 = mb_substr($value, $i);

                $value =  "$v1 $v2";
            }
        }

        return $value;
    }
}
