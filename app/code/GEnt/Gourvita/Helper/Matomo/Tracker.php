<?php
/**
 * Copyright 2016-2018 Henrik Hedelund
 * Copyright 2020      Falco Nogatz
 *
 * This file is part of Chessio_Matomo.
 *
 * Chessio_Matomo is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Chessio_Matomo is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with Chessio_Matomo.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace GEnt\Gourvita\Helper\Matomo;

use Chessio\Matomo\Model\Tracker as TrackerModel;
use Magento\Sales\Api\Data\OrderInterface;

/**
 * Matomo tracker helper
 *
 * @see http://matomo.org/docs/ecommerce-analytics/
 */
class Tracker extends \Chessio\Matomo\Helper\Tracker
{
    /**
     * Push order contents to given tracker
     *
     * @param \Magento\Sales\Api\Data\OrderInterface[]|\Traversable $orders
     * @param \Chessio\Matomo\Model\Tracker $tracker
     * @return \Chessio\Matomo\Helper\Tracker
     */
    public function addOrders($orders, TrackerModel $tracker)
    {
        $matomoItems = [];
        $matomoOrder = [];

        // nur tracken wenn Matomo erlaubt
        if (isset($_COOKIE['chessio-matomo']))
        {
            // Collect tracking data
            foreach ($orders as $order)
            {
                foreach ($order->getItems() as $item)
                {
                    if (!$item->getParentItemId())
                    {
                        $this->_appendOrderItemData($item, $matomoItems);
                    }
                }
                $this->_appendOrderData($order, $matomoOrder);
            }

            // Push `addEcommerceItem'
            foreach ($matomoItems as $matomoItem)
            {
                list($sku, $name, $rowTotal, $qty) = $matomoItem;

                $tracker->addEcommerceItem(
                    $sku,
                    $name,
                    false,
                    ($qty > 0) // div-by-zero protection
                        ? $rowTotal / $qty // restore to unit price
                        : 0,
                    $qty
                );
            }

            // Push `trackEcommerceOrder'
            if (!empty($matomoOrder))
            {
                list($orderId, $grandTotal, $subTotal, $tax, $shipping, $discount, $coupon, $gender, $postcode, $company)
                    = $matomoOrder;
                if (!empty($coupon))
                {
                    $tracker->setCustomVariable(2, 'Coupon', $coupon, 'visit');
                }
                if (!empty($gender))
                {
                    $tracker->setCustomVariable(3, 'Anrede', $gender, 'visit');
                }
                if (!empty($postcode))
                {
                    $tracker->setCustomVariable(4, 'PLZ', $postcode, 'visit');
                }
                if (!empty($company))
                {
                    $tracker->setCustomVariable(5, 'Firma', $company, 'visit');
                }

                $tracker->trackEcommerceOrder(
                    $orderId,
                    $grandTotal,
                    $subTotal,
                    $tax,
                    $shipping,
                    ($discount > 0)
                        ? $discount
                        : false
                );
            }
        }

        return $this;
    }

    /**
     * @param OrderInterface $order
     * @param array &$data
     * @return void
     */
    protected function _appendOrderData(OrderInterface $order, &$data)
    {
        $orderId    = $order->getIncrementId();
        $grandTotal = (float) $order->getBaseGrandTotal();
        $subTotal   = (float) $order->getBaseSubtotalInclTax();
        $tax        = (float) $order->getBaseTaxAmount();
        $shipping   = (float) $order->getBaseShippingInclTax();
        $discount   = abs((float) $order->getBaseDiscountAmount());
        $coupon     = $order->getCouponCode();
        $gender     = $order->getBillingAddress()->getPrefix();
        $postcode   = $order->getBillingAddress()->getPostcode();
        $company    = !empty(trim($order->getBillingAddress()->getCompany() ?? '')) ? 'ja' : '';

        // Aggregate all placed orders into one since Matomo seems to only
        // register one `trackEcommerceOrder' per request. (For multishipping)
        if (empty($data)) {
            $data = [
                $orderId, $grandTotal, $subTotal, $tax, $shipping, $discount, $coupon, $gender, $postcode, $company
            ];
        } else {
            $data[0] .= ', ' . $orderId;
            $data[1] += $grandTotal;
            $data[2] += $subTotal;
            $data[3] += $tax;
            $data[4] += $shipping;
            $data[5] += $discount;
            $data[6] .= ', '. $coupon;
            $data[7] .= ', '. $gender;
            $data[8] .= ', '. $postcode;
            $data[9] .= ', '. $company;
        }
    }
}
