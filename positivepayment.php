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
use PrestaShop\PrestaShop\Core\Payment\PaymentOption;


//require_once(dirname(__FILE__,5).'/PrestaShopAutoload.php');
//require_once _PS_CLASS_DIR_.'PrestaShopAutoload.php';

if (!defined('_PS_VERSION_')) {
    exit;
}

class PositivePayment extends PaymentModule
{
    const CONFIG_OS_OFFLINE = 'PAYMENTEXAMPLE_OS_OFFLINE';
    const CONFIG_PO_OFFLINE_ENABLED = 'PAYMENTEXAMPLE_PO_OFFLINE_ENABLED';
    const CONFIG_PO_EXTERNAL_ENABLED = 'PAYMENTEXAMPLE_PO_EXTERNAL_ENABLED';
    const CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION = 'POSITIVEPAYLOGO_CONFIG_OPTION';
    const CONFIG_PO_EMBEDDED_ENABLED = 'PAYMENTEXAMPLE_PO_EMBEDDED_ENABLED';
    const CONFIG_PO_BINARY_ENABLED = 'PAYMENTEXAMPLE_PO_BINARY_ENABLED';
    const MODULE_ADMIN_CONTROLLER = 'AdminConfigurePositivePayment';
    const HOOKS = [
        'actionPaymentCCAdd',
        'actionObjectShopAddAfter',
        'paymentOptions',
        'displayAdminOrderLeft',
        'displayAdminOrderMainBottom',
        'displayCustomerAccount',
        'displayOrderConfirmation',
        'displayOrderDetail',
        'displayPaymentByBinaries',
        'displayPaymentReturn',
        'displayPDFInvoice',
    ];

    public function __construct()
    {
        $this->bootstrap = true;
        $this->name = 'positivepayment';
        $this->tab = 'payments_gateways';
        $this->version = '1.0.0';
        $this->author = 'POSitive Technology';
        $this->currencies = true;
        $this->currencies_mode = 'checkbox';
        $this->ps_versions_compliancy = [
            'min' => '1.7',
            'max' => _PS_VERSION_,
        ];
        $this->controllers = [
            'account',
            'cancel',
            'external',
            'validation',
        ];
        
        parent::__construct();
        
        $checked = (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION');
        $checkedLog = (int) Configuration::get('POSITIVEPAY_CONFIG_LOG');
        $hideRotateButton = 1;
        $this->displayName = $this->l('POSitive Payment Module');
        $this->description = $this->l('Sets up module to enable and receive POSitive Payment');
        $tabNames = [];
        foreach (Language::getLanguages(true) as $lang) {
            $tabNames[$lang['locale']] = $this->trans('Positive Payment Report', [], 'Modules.Reportcontrollertabs.Admin', $lang['locale']);
            $tabNames[$lang['locale']] = $this->trans('Positive Payment Settings', [], 'Modules.Settingscontrollertabs.Admin', $lang['locale']);
        }
        $this->tabs = [
            [
                'route_name' => 'ps_controller_tabs_configure',
                'class_name' => 'AdminReportGrid',
                'visible' => true,
                'name' => $tabNames,
                'icon' => 'grid_on',
                'parent_class_name' => 'SELL'
            ],
            [
                'route_name' => 'ps_positivepayment_setting_tab',
                'class_name' => 'AdminReportGrid',
                'visible' => true,
                'name' => $tabNames,
                'icon' => 'tune',
                'parent_class_name' => 'IMPROVE'
            ],
        ];
    }

    /**
     * @return bool
     */
    public function install()
    {
        return (bool) parent::install()
            && (bool) $this->registerHook(static::HOOKS)
            && $this->installOrderState()
            && $this->installConfiguration()
            && $this->registerHook('displayHeader')
            && $this->installTabs();
    }

    /**
     * @return bool
     */
    public function uninstall()
    {
        return (bool) parent::uninstall()
            && $this->deleteOrderState()
            && $this->uninstallConfiguration()
            && $this->registerHook('displayHeader')
            && $this->uninstallTabs();
    }

    /**
     * Module configuration page
     */
    public function getContent()
    {
        // Hide rotate on NEW or empty datacap key
        if(empty(Configuration::get('DatacapAccountKey'))) {
            $this->context->smarty->assign(array(
                'hideRotateButton' =>  1
             ));
        } else {
            $this->context->smarty->assign(array(
                'hideRotateButton' =>  0
             ));
        }

        // Default to true on logging
        if(empty((int) Configuration::get('POSITIVEPAY_CONFIG_LOG'))) {
            $checkedLog = 1;
            Configuration::updateValue('POSITIVEPAY_CONFIG_LOG', 1);
        }
        
        if(Tools::isSubmit('rotateButton'))
        {  
            $this->logInfo('Rotating Key');
            $merchantId = Tools::getValue('merchantId');    
            $payAPIPublicKey = Tools::getValue('payAPIPublicKey');    
            $posPayDisplayTitle = Tools::getValue('posPayDisplayTitle');

            $this->updateConfigValues();

            $checked = (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION');            
            $checkedLog = (int) Configuration::get('POSITIVEPAY_CONFIG_LOG');
            $accountKey = Configuration::get('DatacapAccountKey');

            $password = base64_encode($merchantId.':'.$accountKey);            
            $this->rotateKeyMethod($merchantId, $accountKey, $payAPIPublicKey, $password);            
        }

        if(Tools::isSubmit('saveButton'))
        {   
            $this->logInfo('Saving config..');  // Log the message 
            $rotateKey = false;

            $merchantId = Tools::getValue('merchantId');    
            $payAPIPublicKey = Tools::getValue('payAPIPublicKey');    
            $posPayDisplayTitle = Tools::getValue('posPayDisplayTitle');

            // MerchantId changed process new one
            // PAY_API_PUBLIC_KEY changed process new one
            if (Tools::getValue('merchantId') != Configuration::get('MERCHANT_ID') ||
                Tools::getValue('payAPIPublicKey') != Configuration::get('PAY_API_PUBLIC_KEY')){
                $rotateKey = true;
                $this->logInfo('New Info Rotating Key..');  // Log the message 
            }

            // MerchantId AND Datacap key changed get new keys changed process new one
            if (Tools::getValue('merchantId') != Configuration::get('MERCHANT_ID') && 
                    Tools::getValue('payAPIPublicKey') != Configuration::get('PAY_API_PUBLIC_KEY')) {
                $accountKey = '';
                $rotateKey = false;
                $this->logInfo('Form Reset Grabbing Initial Key..');  // Log the message 
            } else {
                $accountKey = Configuration::get('DatacapAccountKey');
            }

            $this->updateConfigValues();

            $checked = (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION');            
            $checkedLog = (int) Configuration::get('POSITIVEPAY_CONFIG_LOG');
            //$accountKey = Configuration::get('DatacapAccountKey');
            
            if(empty($accountKey)) {
                $this->logInfo('Generating Key');
                $rotateKey = false;
                 $curl = curl_init();
                 curl_setopt_array($curl, array(
                 CURLOPT_URL => 'https://pay-cert.dcap.com/v2/Admin/AcquireInitialApiKey',
                 CURLOPT_RETURNTRANSFER => true,
                 CURLOPT_ENCODING => '',
                 CURLOPT_MAXREDIRS => 10,
                 CURLOPT_TIMEOUT => 0,
                 CURLOPT_FOLLOWLOCATION => true,
                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                 CURLOPT_CUSTOMREQUEST => 'POST',
                 CURLOPT_POSTFIELDS =>'{
                     "PayAPIPublicKey": "'.$payAPIPublicKey.'"
                 }',
                 CURLOPT_HTTPHEADER => array(
                     'Authorization: '.$merchantId.'',
                     'Content-Type: application/json'
                 ),
                ));
    
                $this->logInfo('Hitting Datacap API...');
                $response = curl_exec($curl);
                curl_close($curl);            
    
                // work with $response here:
                $jsonData = $response;
                $jsonArray = json_decode($jsonData, true);
                $this->logInfo($response);  // Log the message 

                if ($jsonArray['Message'] != 'Success') {
                    $this->logInfo($response);  // Log the specific error 
                    echo '<style>#infoPart1{visibility: hidden;}</style>';
                    echo '<style>#infoPart2{visibility: visible !important;}</style>';
                } else {
                    $this->context->smarty->assign(array(
                        'hideRotateButton' =>  0
                     ));
                    $accountKey = $jsonArray['ApiKey'];
                    Configuration::updateValue('DatacapAccountKey', $accountKey);
                }   
            } 

            if ($rotateKey) {
                $this->rotateKeyMethod($merchantId, $accountKey, $payAPIPublicKey, $password);
            }
        }

        $checked = (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION');
        $this->context->smarty->assign(array(
           'MERCHANT_ID' => Configuration::get('MERCHANT_ID'),
           'PAY_API_PUBLIC_KEY' => Configuration::get('PAY_API_PUBLIC_KEY'),
           'POS_DISPLAY_TITLE' => Configuration::get('POS_DISPLAY_TITLE'),
           'POSITIVEPAYLOGO_CONFIG_OPTION' => (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION'),
           'checked' =>  (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION'),
           'checkedLog' =>  (int) Configuration::get('POSITIVEPAY_CONFIG_LOG')
        ));

        // return $this->display(__FILE__, 'views/templates/admin/configure.tpl');
        // Tools::redirectAdmin(
        //     $this->context->link->getAdminLink('AdminReportGrid')
        // );
        return $this->context->link->getAdminLink('AdminReportGrid');
    }
    // Function to log info messages
    protected function logInfo($message)
    {
        if (class_exists('PrestaShopLogger') && (int)Configuration::get('POSITIVEPAY_CONFIG_LOG') == 1) {
            PrestaShopLogger::addLog($message, 1, null, 'PositivePayment', 1);
        }
    }

    public function updateConfigValues()
    {
        Configuration::updateValue('MERCHANT_ID', Tools::getValue('merchantId'));
        Configuration::updateValue('PAY_API_PUBLIC_KEY', Tools::getValue('payAPIPublicKey'));  
        Configuration::updateValue('POS_DISPLAY_TITLE', Tools::getValue('posPayDisplayTitle'));       

        Configuration::updateValue('POSITIVEPAYLOGO_CONFIG_OPTION', (int) Tools::getValue('posDisplayImage'));        
        Configuration::updateValue('POSITIVEPAY_CONFIG_LOG', (int) Tools::getValue('posLogInfo'));

        $this->context->smarty->assign(array(
            'checked' =>  (int) Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION'),
            'checkedLog' =>  (int) Configuration::get('POSITIVEPAY_CONFIG_LOG')
            ));
    }

    public function rotateKeyMethod($merchantId, $accountKey, $payAPIPublicKey, $password)
    {
        $this->logInfo('Rotating Key');
        $password = base64_encode($merchantId.':'.$accountKey);
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://pay-cert.dcap.com/v2/Admin/AcquireApiKey',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "PayAPIPublicKey": "'.$payAPIPublicKey.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Authorization: Basic '.$password.'',
            'Content-Type: application/json'
        ),
        ));

        $this->logInfo('Hitting Datacap API...');
        $response = curl_exec($curl);
        curl_close($curl); 

        //$this->logInfo($response);  // Log the message 
        // work with $response here:
        $jsonData = $response;
        $jsonArray = json_decode($jsonData, true);

        if ($jsonArray['Message'] != 'Success') {
            $this->logInfo($response);  // Log the specific error 
            echo '<style>#infoPart1{visibility: hidden;}</style>';
            echo '<style>#infoPart2{visibility: visible !important;}</style>';
        } else {
            $accountKey = $jsonArray['ApiKey'];
            Configuration::updateValue('DatacapAccountKey', $accountKey);
        } 
}

    /**
     * This hook is used to save additional information will be displayed on BO Order View, Payment block with "Details" button
     *
     * @param array $params
     */
    public function hookDisplayHeader(array $params)
    {
            $this->context->controller->addCSS($this->_path.'views/css/positivepayment.css', 'all');
            $this->context->controller->addJS($this->_path.'views/js/datacap.js');
            Media::addJsDef(array(
                'logData' => $this->_path.'controllers/admin/logData.php'
            ));
            // Changes in way JS files are added in 1.7 vs 8+
            /**if (version_compare(_PS_VERSION_, '>=', '8')) {
                 $this->addJS(
                    'datacap',
                    'modules/positivepayment/views/js/datacap.js',
                    [
                    'priority' => 200,
                    'attributes' => 'async',
                    'version' => 'release-2024-03'
                    ]
                );
            } else {
                $this->context->controller->addJS($this->_path . 'views/js/datacap.js');
            }*/
    }
    /**
     * This hook is used to register our CSS stylesheet and add it to the FO pages
     */
    

    public function hookActionPaymentCCAdd(array $params)
    {
        if (empty($params['paymentCC'])) {
            return;
        }

        /** @var OrderPayment $orderPayment */
        $orderPayment = $params['paymentCC'];

        if (false === Validate::isLoadedObject($orderPayment) || empty($orderPayment->order_reference)) {
            return;
        }

        /** @var Order[] $orderCollection */
        $orderCollection = Order::getByReference($orderPayment->order_reference);

        foreach ($orderCollection as $order) {
            if ($this->name !== $order->module) {
                return;
            }
        }

        if ('embedded' !== Tools::getValue('option') || !Configuration::get(static::CONFIG_PO_EMBEDDED_ENABLED)) {
            return;
        }

        $cardNumber = Tools::getValue('cardNumber');
        $cardBrand = Tools::getValue('cardBrand');
        $cardHolder = Tools::getValue('cardHolder');
        $cardExpiration = Tools::getValue('cardExpiration');

        if (false === empty($cardNumber) && Validate::isGenericName($cardNumber)) {
            $orderPayment->card_number = $cardNumber;
        }

        if (false === empty($cardBrand) && Validate::isGenericName($cardBrand)) {
            $orderPayment->card_brand = $cardBrand;
        }

        if (false === empty($cardHolder) && Validate::isGenericName($cardHolder)) {
            $orderPayment->card_holder = $cardHolder;
        }

        if (false === empty($cardExpiration) && Validate::isGenericName($cardExpiration)) {
            $orderPayment->card_expiration = $cardExpiration;
        }

        $orderPayment->save();
    }

    /**
     * This hook called after a new Shop is created
     *
     * @param array $params
     */
    public function hookActionObjectShopAddAfter(array $params)
    {
        if (empty($params['object'])) {
            return;
        }

        /** @var Shop $shop */
        $shop = $params['object'];

        if (false === Validate::isLoadedObject($shop)) {
            return;
        }

        $this->addCheckboxCarrierRestrictionsForModule([(int) $shop->id]);
        $this->addCheckboxCountryRestrictionsForModule([(int) $shop->id]);

        if ($this->currencies_mode === 'checkbox') {
            $this->addCheckboxCurrencyRestrictionsForModule([(int) $shop->id]);
        } elseif ($this->currencies_mode === 'radio') {
            $this->addRadioCurrencyRestrictionsForModule([(int) $shop->id]);
        }
    }

    /**
     * @param array $params
     *
     * @return array Should always return an array
     */
    public function hookPaymentOptions(array $params)
    {
        /** @var Cart $cart */
        $cart = $params['cart'];

        if (false === Validate::isLoadedObject($cart) || false === $this->checkCurrency($cart)) {
            return [];
        }

        $paymentOptions = [];

        if (Configuration::get(static::CONFIG_PO_OFFLINE_ENABLED)) {
            $paymentOptions[] = $this->getOfflinePaymentOption();
        }

        if (Configuration::get(static::CONFIG_PO_EXTERNAL_ENABLED)) {
            $paymentOptions[] = $this->getExternalPaymentOption();
        }

    /*   if (Configuration::get(static::CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION)) {
            $paymentOptions[] = $this->getExternalPaymentOption();
        }*/

        if (Configuration::get(static::CONFIG_PO_EMBEDDED_ENABLED)) {
            $paymentOptions[] = $this->getEmbeddedPaymentOption();
        }

        if (Configuration::get(static::CONFIG_PO_BINARY_ENABLED)) {
            $paymentOptions[] = $this->getBinaryPaymentOption();
        }

        return $paymentOptions;
    }

    /**
     * This hook is used to display additional information on BO Order View, under Payment block
     *
     * @since PrestaShop 1.7.7 This hook is replaced by displayAdminOrderMainBottom on migrated BO Order View
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayAdminOrderLeft(array $params)
    {
        if (empty($params['id_order'])) {
            return '';
        }

        $order = new Order((int) $params['id_order']);

        if (false === Validate::isLoadedObject($order) || $order->module !== $this->name) {
            return '';
        }

        $this->context->smarty->assign([
            'moduleName' => $this->name,
            'moduleDisplayName' => $this->displayName,
            'moduleLogoSrc' => $this->getPathUri() . 'logo.png',
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayAdminOrderLeft.tpl');
    }

    /**
     * This hook is used to display additional information on BO Order View, under Payment block
     *
     * @since PrestaShop 1.7.7 This hook replace displayAdminOrderLeft on migrated BO Order View
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayAdminOrderMainBottom(array $params)
    {
        if (empty($params['id_order'])) {
            return '';
        }

        $order = new Order((int) $params['id_order']);

        if (false === Validate::isLoadedObject($order) || $order->module !== $this->name) {
            return '';
        }

        $this->context->smarty->assign([
            'moduleName' => $this->name,
            'moduleDisplayName' => $this->displayName,
            'moduleLogoSrc' => $this->getPathUri() . 'logo.png',
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayAdminOrderMainBottom.tpl');
    }

    /**
     * This hook is used to display information in customer account
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayCustomerAccount(array $params)
    {
        $this->context->smarty->assign([
            'moduleDisplayName' => $this->displayName,
            'moduleLogoSrc' => $this->getPathUri() . 'logo.png',
            'transactionsLink' => $this->context->link->getModuleLink(
                $this->name,
                'account'
            ),
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayCustomerAccount.tpl');
    }

    /**
     * This hook is used to display additional information on order confirmation page
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayOrderConfirmation(array $params)
    {
        if (empty($params['order'])) {
            return '';
        }

        /** @var Order $order */
        $order = $params['order'];

        if (false === Validate::isLoadedObject($order) || $order->module !== $this->name) {
            return '';
        }

        $transaction = '';

        if ($order->getOrderPaymentCollection()->count()) {
            /** @var OrderPayment $orderPayment */
            $orderPayment = $order->getOrderPaymentCollection()->getFirst();
            $transaction = $orderPayment->transaction_id;
        }

        $this->context->smarty->assign([
            'moduleName' => $this->name,
            'transaction' => $transaction,
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayOrderConfirmation.tpl');
    }

    /**
     * This hook is used to display additional information on FO (Guest Tracking and Account Orders)
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayOrderDetail(array $params)
    {
        if (empty($params['order'])) {
            return '';
        }

        /** @var Order $order */
        $order = $params['order'];

        if (false === Validate::isLoadedObject($order) || $order->module !== $this->name) {
            return '';
        }

        $transaction = '';

        if ($order->getOrderPaymentCollection()->count()) {
            /** @var OrderPayment $orderPayment */
            $orderPayment = $order->getOrderPaymentCollection()->getFirst();
            $transaction = $orderPayment->transaction_id;
        }

        $this->context->smarty->assign([
            'moduleName' => $this->name,
            'transaction' => $transaction,
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayOrderDetail.tpl');
    }

    /**
     * This hook displays form generated by binaries during the checkout
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayPaymentByBinaries(array $params)
    {
        /** @var Cart $cart */
        $cart = $params['cart'];

        if (false === Validate::isLoadedObject($cart) || false === $this->checkCurrency($cart)) {
            return '';
        }

        $this->context->smarty->assign([
            'action' => $this->context->link->getModuleLink($this->name, 'validation', ['option' => 'binary'], true),
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayPaymentByBinaries.tpl');
    }

    /**
     * This hook is used to display additional information on bottom of order confirmation page
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayPaymentReturn(array $params)
    {
        if (empty($params['order'])) {
            return '';
        }

        /** @var Order $order */
        $order = $params['order'];

        if (false === Validate::isLoadedObject($order) || $order->module !== $this->name) {
            return '';
        }

        $transaction = '';

        if ($order->getOrderPaymentCollection()->count()) {
            /** @var OrderPayment $orderPayment */
            $orderPayment = $order->getOrderPaymentCollection()->getFirst();
            $transaction = $orderPayment->transaction_id;
        }

        $this->context->smarty->assign([
            'moduleName' => $this->name,
            'transaction' => $transaction,
            'transactionsLink' => $this->context->link->getModuleLink(
                $this->name,
                'account'
            ),
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayPaymentReturn.tpl');
    }

    /**
     * This hook is used to display additional information on Invoice PDF
     *
     * @param array $params
     *
     * @return string
     */
    public function hookDisplayPDFInvoice(array $params)
    {
        if (empty($params['object'])) {
            return '';
        }

        /** @var OrderInvoice $orderInvoice */
        $orderInvoice = $params['object'];

        if (false === Validate::isLoadedObject($orderInvoice)) {
            return '';
        }

        $order = $orderInvoice->getOrder();

        if (false === Validate::isLoadedObject($order) || $order->module !== $this->name) {
            return '';
        }

        $transaction = '';

        if ($order->getOrderPaymentCollection()->count()) {
            /** @var OrderPayment $orderPayment */
            $orderPayment = $order->getOrderPaymentCollection()->getFirst();
            $transaction = $orderPayment->transaction_id;
        }

        $this->context->smarty->assign([
            'moduleName' => $this->name,
            'transaction' => $transaction,
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/hook/displayPDFInvoice.tpl');
    }

    /**
     * Check if currency is allowed in Payment Preferences
     *
     * @param Cart $cart
     *
     * @return bool
     */
    private function checkCurrency(Cart $cart)
    {
        $currency_order = new Currency($cart->id_currency);
        /** @var array $currencies_module */
        $currencies_module = $this->getCurrency($cart->id_currency);

        if (empty($currencies_module)) {
            return false;
        }

        foreach ($currencies_module as $currency_module) {
            if ($currency_order->id == $currency_module['id_currency']) {
                return true;
            }
        }

        return false;
    }

    /**
     * Factory of PaymentOption for Offline Payment
     *
     * @return PaymentOption
     */
    private function getOfflinePaymentOption()
    {
        $offlineOption = new PaymentOption();
        $offlineOption->setModuleName($this->name);
        $offlineOption->setCallToActionText($this->l('Pay offline'));
        $offlineOption->setAction($this->context->link->getModuleLink($this->name, 'validation', ['option' => 'offline'], true));
        $offlineOption->setAdditionalInformation($this->context->smarty->fetch('module:positivepayment/views/templates/front/paymentOptionOffline.tpl'));
        $offlineOption->setLogo(Media::getMediaPath(_PS_MODULE_DIR_ . $this->name . '/views/img/option/offline.png'));

        return $offlineOption;
    }

    /**
     * Factory of PaymentOption for External Payment
     *
     * @return PaymentOption
     */
    private function getExternalPaymentOption()
    {
        $externalOption = new PaymentOption();
        $externalOption->setModuleName($this->name);
        $externalOption->setCallToActionText($this->l(Configuration::get('POS_DISPLAY_TITLE')));
        $externalOption->setAction($this->context->link->getModuleLink($this->name, 'external', [], true));
        $externalOption->setInputs([
            'token' => [
                'name' => 'token',
                'type' => 'hidden',
                'value' => '[5cbfniD+(gEV<59lYbG/,3VmHiE<U46;#G9*#NP#X.FA§]sb%ZG?5Q{xQ4#VM|7',
            ],
        ]);
        $externalOption->setAdditionalInformation($this->context->smarty->fetch('module:positivepayment/views/templates/front/paymentOptionExternal.tpl'));
        
        if ((int)Configuration::get('POSITIVEPAYLOGO_CONFIG_OPTION') == 1) {
            $externalOption->setLogo(Media::getMediaPath(_PS_MODULE_DIR_ . $this->name . '/views/img/option/positive_log_color.svg'));
        }

        return $externalOption;
    }

    /**
     * Factory of PaymentOption for Embedded Payment
     *
     * @return PaymentOption
     */
    private function getEmbeddedPaymentOption()
    {
        $embeddedOption = new PaymentOption();
        $embeddedOption->setModuleName($this->name);
        $embeddedOption->setCallToActionText($this->l('Pay embedded'));
        $embeddedOption->setForm($this->generateEmbeddedForm());
        $embeddedOption->setAdditionalInformation($this->context->smarty->fetch('module:positivepayment/views/templates/front/paymentOptionEmbedded.tpl'));
        $embeddedOption->setLogo(Media::getMediaPath(_PS_MODULE_DIR_ . $this->name . '/views/img/option/embedded.png'));

        return $embeddedOption;
    }

    /**
     * Factory of PaymentOption for binary Payment
     *
     * @return PaymentOption
     */
    private function getBinaryPaymentOption()
    {
        $binaryOption = new PaymentOption();
        $binaryOption->setModuleName($this->name);
        $binaryOption->setCallToActionText($this->l('Pay binary'));
        $binaryOption->setAdditionalInformation($this->context->smarty->fetch('module:positivepayment/views/templates/front/paymentOptionBinary.tpl'));
        $binaryOption->setLogo(Media::getMediaPath(_PS_MODULE_DIR_ . $this->name . '/views/img/option/binary.png'));
        $binaryOption->setBinary(true);

        return $binaryOption;
    }

    /**
     * Generate a form for Embedded Payment
     *
     * @return string
     */
    private function generateEmbeddedForm()
    {
        $this->context->smarty->assign([
            'action' => $this->context->link->getModuleLink($this->name, 'validation', ['option' => 'embedded'], true),
        ]);

        return $this->context->smarty->fetch('module:positivepayment/views/templates/front/paymentOptionEmbeddedForm.tpl');
    }

    /**
     * @return bool
     */
    private function installOrderState()
    {
        return $this->createOrderState(
            static::CONFIG_OS_OFFLINE,
            [
                'en' => 'Awaiting offline payment',
            ],
            '#00ffff',
            false,
            false,
            false,
            false,
            false,
            false,
            false,
            true,
            'awaiting-offline-payment'
        );
    }

    /**
     * Create custom OrderState used for payment
     *
     * @param string $configurationKey Configuration key used to store OrderState identifier
     * @param array $nameByLangIsoCode An array of name for all languages, default is en
     * @param string $color Color of the label
     * @param bool $isLogable consider the associated order as validated
     * @param bool $isPaid set the order as paid
     * @param bool $isInvoice allow a customer to download and view PDF versions of his/her invoices
     * @param bool $isShipped set the order as shipped
     * @param bool $isDelivery show delivery PDF
     * @param bool $isPdfDelivery attach delivery slip PDF to email
     * @param bool $isPdfInvoice attach invoice PDF to email
     * @param bool $isSendEmail send an email to the customer when his/her order status has changed
     * @param string $template Only letters, numbers and underscores are allowed. Email template for both .html and .txt
     * @param bool $isHidden hide this status in all customer orders
     * @param bool $isUnremovable Disallow delete action for this OrderState
     * @param bool $isDeleted Set OrderState deleted
     *
     * @return bool
     */
    private function createOrderState(
        $configurationKey,
        array $nameByLangIsoCode,
        $color,
        $isLogable = false,
        $isPaid = false,
        $isInvoice = false,
        $isShipped = false,
        $isDelivery = false,
        $isPdfDelivery = false,
        $isPdfInvoice = false,
        $isSendEmail = false,
        $template = '',
        $isHidden = false,
        $isUnremovable = true,
        $isDeleted = false
    ) {
        $tabNameByLangId = [];

        foreach ($nameByLangIsoCode as $langIsoCode => $name) {
            foreach (Language::getLanguages(false) as $language) {
                if (Tools::strtolower($language['iso_code']) === $langIsoCode) {
                    $tabNameByLangId[(int) $language['id_lang']] = $name;
                } elseif (isset($nameByLangIsoCode['en'])) {
                    $tabNameByLangId[(int) $language['id_lang']] = $nameByLangIsoCode['en'];
                }
            }
        }

        $orderState = new OrderState();
        $orderState->module_name = $this->name;
        $orderState->name = $tabNameByLangId;
        $orderState->color = $color;
        $orderState->logable = $isLogable;
        $orderState->paid = $isPaid;
        $orderState->invoice = $isInvoice;
        $orderState->shipped = $isShipped;
        $orderState->delivery = $isDelivery;
        $orderState->pdf_delivery = $isPdfDelivery;
        $orderState->pdf_invoice = $isPdfInvoice;
        $orderState->send_email = $isSendEmail;
        $orderState->hidden = $isHidden;
        $orderState->unremovable = $isUnremovable;
        $orderState->template = $template;
        $orderState->deleted = $isDeleted;
        $result = (bool) $orderState->add();

        if (false === $result) {
            $this->_errors[] = sprintf(
                'Failed to create OrderState %s',
                $configurationKey
            );

            return false;
        }

        $result = (bool) Configuration::updateGlobalValue($configurationKey, (int) $orderState->id);

        if (false === $result) {
            $this->_errors[] = sprintf(
                'Failed to save OrderState %s to Configuration',
                $configurationKey
            );

            return false;
        }

        $orderStateImgPath = $this->getLocalPath() . 'views/img/orderstate/' . $configurationKey . '.png';

        if (false === (bool) Tools::file_exists_cache($orderStateImgPath)) {
            $this->_errors[] = sprintf(
                'Failed to find icon file of OrderState %s',
                $configurationKey
            );

            return false;
        }

        if (false === (bool) Tools::copy($orderStateImgPath, _PS_ORDER_STATE_IMG_DIR_ . $orderState->id . '.gif')) {
            $this->_errors[] = sprintf(
                'Failed to copy icon of OrderState %s',
                $configurationKey
            );

            return false;
        }

        return true;
    }

    /**
     * Delete custom OrderState used for payment
     * We mark them as deleted to not break passed Orders
     *
     * @return bool
     */
    private function deleteOrderState()
    {
        $result = true;

        $orderStateCollection = new PrestaShopCollection('OrderState');
        $orderStateCollection->where('module_name', '=', $this->name);
        /** @var OrderState[] $orderStates */
        $orderStates = $orderStateCollection->getAll();

        foreach ($orderStates as $orderState) {
            $orderState->deleted = true;
            $result = $result && (bool) $orderState->save();
        }

        return $result;
    }

    /**
     * Install default module configuration
     *
     * @return bool
     */
    private function installConfiguration()
    {
        return (bool) Configuration::updateGlobalValue(static::CONFIG_PO_EXTERNAL_ENABLED, '1');
        return (bool) Configuration::updateGlobalValue(static::CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION, '1');
    }

    /**
     * Uninstall module configuration
     *
     * @return bool
     */
    private function uninstallConfiguration()
    {
        return (bool) Configuration::deleteByName(static::CONFIG_PO_EXTERNAL_ENABLED);
        return (bool) Configuration::deleteByName(static::CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION);
    }

    /**
     * Install Tabs
     *
     * @return bool
     */
    public function installTabs()
    {
        if (Tab::getIdFromClassName(static::MODULE_ADMIN_CONTROLLER)) {
            return true;
        }

        $tab = new Tab();
        $tab->class_name = static::MODULE_ADMIN_CONTROLLER;
        $tab->module = $this->name;
        $tab->active = true;
        $tab->id_parent = -1;
        $tab->name = array_fill_keys(
            Language::getIDs(false),
            $this->displayName
        );

        return (bool) $tab->add();
    }

    /**
     * Uninstall Tabs
     *
     * @return bool
     */
    public function uninstallTabs()
    {
        $id_tab = (int) Tab::getIdFromClassName(static::MODULE_ADMIN_CONTROLLER);

        if ($id_tab) {
            $tab = new Tab($id_tab);

            return (bool) $tab->delete();
        }

        return true;
    }
}
