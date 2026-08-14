<?php
/**
 *
 * @category : FME
 * @Package  : FME_CheckoutOrderAttributesFields
 * @Author   : FME Extensions <support@fmeextensions.com>
 * @copyright Copyright 2018 © fmeextensions.com All right reserved
 * @license https://fmeextensions.com/LICENSE.txt
 */
namespace MyWebconcept\Gourvita\Plugin\Checkout;

class LayoutPlugin extends \FME\CheckoutOrderAttributesFields\Plugin\Checkout\LayoutProcessor
{
    /**
     * @param array $field
     * @param array $jsLayout
     * @return array
     */
    public function addReviewFields($field, &$jsLayout)
    {
        if (!isset(
            $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
            ['payment']['children']['payments-list']['children']['before-place-order']['children']['coaf-form-container']
        )) {
            $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']
            ['children']['payment']['children']['payments-list']['children']['before-place-order']['children']['coaf-form-container'] =
            [
                'component' => 'FME_CheckoutOrderAttributesFields/js/view/coaf-checkout-form',
                'provider' => 'checkoutProvider',
                'config' => [
                    'template'=>'FME_CheckoutOrderAttributesFields/coaf-checkout-form'
                ],
                'children'=> [
                    'coaf-checkout-form-fieldset' => [
                        'component' => 'uiComponent',
                        'displayArea' => 'coaf-checkout-form-fields',
                        'children'=>[

                        ]
                    ]
                ]
            ];
        }
        $elementConfig['sortOrder'] = 0;
        $elementConfig['dataScope'] = 'coaf.'.$field->getAttributeCode();
        $elementConfig['customScope'] = 'coaf';
        $elementConfig['id'] = 'coaf.'.$field->getAttributeCode();
        $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
        ['payment']['children']['payments-list']['children']['before-place-order']['children']['coaf-form-container']['children']
        ['coaf-checkout-form-fieldset']['children']
        [$field->getAttributeCode()] = $this->getAttributeConfig($field, $elementConfig, 1);
        $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']
        ['payment']['children']['additional-payment-validators']['children']['fme-validator']
        ['component']='FME_CheckoutOrderAttributesFields/js/view/fme-validation';
    }
}
