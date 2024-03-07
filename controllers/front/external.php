
<?php

/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */

/**
 * This Controller simulate an external payment gateway
 */
class PositivePaymentExternalModuleFrontController extends ModuleFrontController
{
    /**
     * {@inheritdoc}
     */
    public function postProcess()
    {
        if (false === $this->checkIfContextIsValid() || false === $this->checkIfPaymentOptionIsAvailable()) {
            Tools::redirect($this->context->link->getPageLink(
                'order',
                true,
                (int) $this->context->language->id,
                [
                    'step' => 1,
                ]
            ));
        }

        $customer = new Customer($this->context->cart->id_customer);

        if (false === Validate::isLoadedObject($customer)) {
            Tools::redirect($this->context->link->getPageLink(
                'order',
                true,
                (int) $this->context->language->id,
                [
                    'step' => 1,
                ]
            ));
        }
    }

    /**
     * {@inheritdoc}
     */
    public function initContent()
    {
        parent::initContent();

        $this->context->smarty->assign('saveConfig', [
            'saveConfig' => 'saveConfig',
          ]);

        $this->context->smarty->assign([
            'action' => $this->context->link->getModuleLink($this->module->name, 'validation', ['option' => 'external'], true),
        ]);

        $merchantId = Configuration::get('MERCHANT_ID');
        $payAPIPublicKey = Configuration::get('PAY_API_PUBLIC_KEY');
        $accountKey = Configuration::get('DatacapAccountKey');

        if(empty($accountKey)) {
            $this->logInfo('Generated Key');
             $curl = curl_init();
             curl_setopt_array($curl, array(
             CURLOPT_URL => 'https://pay-cert.dcap.com/v2/Admin/xxxxAcquireInitialApiKey',
             CURLOPT_RETURNTRANSFER => true,
             CURLOPT_ENCODING => '',
             CURLOPT_MAXREDIRS => 10,
             CURLOPT_TIMEOUT => 0,
             CURLOPT_FOLLOWLOCATION => true,
             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
             CURLOPT_CUSTOMREQUEST => 'POST',
             CURLOPT_POSTFIELDS =>'{
                 "PayAPIPublicKey": "'.$payAPIPublicKey.'
             }',
             CURLOPT_HTTPHEADER => array(
                 'Authorization:'.$merchantId,
                 'Content-Type: application/json'
             ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);            

            // work with $response here:
            $jsonData = $response;//"{\"ResponseOrigin\": \"DSILogicEngine\",\"ReturnCode\": \"000000\",\"Status\": \"Success\",\"Message\": \"Success\",\"ApiKey\": \"51hd9YImmF2aXcDN8i9_DmgkNdUYHoaB9AYrP-EG0Ea-VcmFxPvuSMkBLawiW1UHlZy6AXGVzlVr4bu-ZebqDg\"}";//json_decode($response,true);
            $jsonArray = json_decode($jsonData, true);
            $accountKey = $jsonArray['ApiKey'];
            Configuration::updateValue('DatacapAccountKey', $accountKey);
        } 
        
        $base64Value = base64_encode($merchantId.':'.$accountKey);
        $amountTotal = (float) $this->context->cart->getOrderTotal(true, Cart::BOTH);

        $this->context->smarty->assign('base64Value', $base64Value);
        $this->context->smarty->assign('merchantId', $merchantId);
        $this->context->smarty->assign('amount', $amountTotal);

        $this->setTemplate('module:positivepayment/views/templates/front/external.tpl');
    }

    /**
     * Check if the context is valid
     *
     * @return bool
     */
    private function checkIfContextIsValid()
    {
        return true === Validate::isLoadedObject($this->context->cart)
            && true === Validate::isUnsignedInt($this->context->cart->id_customer)
            && true === Validate::isUnsignedInt($this->context->cart->id_address_delivery)
            && true === Validate::isUnsignedInt($this->context->cart->id_address_invoice);
    }

    /**
     * Check that this payment option is still available in case the customer changed
     * his address just before the end of the checkout process
     *
     * @return bool
     */
    private function checkIfPaymentOptionIsAvailable()
    {
        if (!Configuration::get(PositivePayment::CONFIG_PO_EXTERNAL_ENABLED)) {
            return false;
        }

        $modules = Module::getPaymentModules();

        if (empty($modules)) {
            return false;
        }

        foreach ($modules as $module) {
            if (isset($module['name']) && $this->module->name === $module['name']) {
                return true;
            }
        }

        return false;
    }

    // Function to log info messages
    protected function logInfo($message)
    {
        if (class_exists('PrestaShopLogger')) {
            PrestaShopLogger::addLog($message, 1, null, 'PositivePayment', 1);
        }
    }
}