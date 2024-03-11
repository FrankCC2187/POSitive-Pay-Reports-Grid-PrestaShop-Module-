<?php

declare(strict_types=1);


use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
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
class AdminConfigurePositivePaymentController extends ModuleAdminController
{
    public const POS_DISPLAY_TITLE = 'POS_DISPLAY_TITLE';
    public const PAY_API_PUBLIC_KEY = 'PAY_API_PUBLIC_KEY';
    public const MERCHANT_ID = 'MERCHANT_ID';
    public const CONFIG_DISPLAY_LOGO = 'CONFIG_DISPLAY_LOGO';
    public const CONFIG_MAXLENGTH = 32;

    public function __construct()
    {
        $this->bootstrap = true;
        $this->className = 'Configuration';
        $this->table = 'configuration';

        parent::__construct();

        if (empty(Currency::checkPaymentCurrencies($this->module->id))) {
            $this->warnings[] = $this->l('No currency has been set for this module.');
        }

        $this->fields_options = [
            $this->module->name => [
                'fields' => [
                    PositivePayment::CONFIG_PO_EXTERNAL_ENABLED => [
                        'type' => 'bool',
                        'title' => $this->l('Allow to pay with external method'),
                        'validation' => 'isBool',
                        'cast' => 'intval',
                        'required' => false,
                    ],
                    PositivePayment::CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION => [
                        'type' => 'bool',
                        'title' => $this->l('Display Positive Pay Logo'),
                        'validation' => 'isBool',
                        'cast' => 'intval',
                        'required' => false,
                    ],
                    'POS_DISPLAY_TITLE' => [
                        'type' => 'text',
                        'title' => $this->l('Display Title'),
                        'required' => false,
                        'id' => 'POS_DISPLAY_TITLE',
                    ],
                    'MERCHANT_ID' => [
                        'type' => 'text',
                        'title' => $this->l('Merchant ID'),
                        'required' => false,
                        'id' => 'merchantId',
                    ],
                    'PAY_API_PUBLIC_KEY' => [
                        'type' => 'text',
                        'title' => $this->l('Pay API Public Key'),
                        'required' => false,
                        'id' => 'payApi',
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                ],
            ],
        ];
    
    }
    public function getConfiguration(): array
    {
        $return = [];

        $this->logInfo('getConfiguration');
        $return['POS_DISPLAY_TITLE'] = $this->table->get(static::POS_DISPLAY_TITLE);
        $return['PAY_API_PUBLIC_KEY'] = $this->table->get(static::PAY_API_PUBLIC_KEY);
        $return['MERCHANT_ID'] = $this->table->get(static::MERCHANT_ID);
        return $return;
    }

    public function updateConfiguration(array $table): array
    {
        $errors = [];

        $this->logInfo('updateConfiguration');
        if ($this->validateConfiguration($table)) {
            if (strlen($table['POS_DISPLAY_TITLE']) <= static::CONFIG_MAXLENGTH) {
                $this->table->set(static::DEMO_SYMFONY_FORM_SIMPLE_TEXT_TYPE, $table['POS_DISPLAY_TITLE']);
                $this->table->set(static::CONFIG_DISPLAY_LOGO, (bool)$table[PositivePayment::CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION]);
            } else {
                $errors[] = 'POS_DISPLAY_TITLE value is too long';
            }
        }

        $this->makeAPICalls();
        /* Errors are returned here. */
        return $errors;
    }
    public function validateConfiguration(array $table): bool
    {
        return isset($table['POS_DISPLAY_TITLE']);
    }

    public function makeAPICalls() {
        $this->logInfo('Making API Calls');
        $newInfo = false;

        // MerchantId changed process new one
        if (Tools::getValue('merchantId') != $this->table->get(static::MERCHANT_ID)){
            $newInfo = true;
        }

        $merchantId = Tools::getValue('merchantId');
        $payAPIPublicKey = Tools::getValue('payAPIPublicKey');
        $posPayDisplayTitle = Tools::getValue('posPayDisplayTitle');

        //Configuration::updateValue('DatacapAccountKey', 'ZCM99FVXLwCRCRgKPkwVzG9pSOv6MTxT6vApULg4qyjqF0Hey8cwHovxS28tk7cHANiYUiKMxpdI1DmhvT8lEQ');
        //Configuration::updateValue('DatacapAccountKey', '');
                    
        $accountKey = Configuration::get('DatacapAccountKey');

        if(empty($accountKey)) {
             $newInfo = false; // AcquireApiKey will also generate newkeys prevent double calls
             $this->logInfo('Generated Key');
        //         $curl = curl_init();
        //         curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'https://pay-cert.dcap.com/v2/Admin/AcquireInitialApiKey',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'POST',
        //         CURLOPT_POSTFIELDS =>'{
        //             "PayAPIPublicKey": "'.$payAPIPublicKey.'"
        //         }',
        //         CURLOPT_HTTPHEADER => array(
        //             'Authorization: '.$merchantId.'',
        //             'Content-Type: application/json'
        //         ),
        //     ));

        //     $response = curl_exec($curl);
        //     curl_close($curl);            

        //     $this->logInfo('hittingAPI');

        //     // work with $response here:
        //     $jsonData = $response;//"{\"ResponseOrigin\": \"DSILogicEngine\",\"ReturnCode\": \"000000\",\"Status\": \"Success\",\"Message\": \"Success\",\"ApiKey\": \"51hd9YImmF2aXcDN8i9_DmgkNdUYHoaB9AYrP-EG0Ea-VcmFxPvuSMkBLawiW1UHlZy6AXGVzlVr4bu-ZebqDg\"}";//json_decode($response,true);
        //     $jsonArray = json_decode($jsonData, true);

        //     if ($jsonArray['Message'] != 'Success') {
                   $this->warnings[] = $this->l('Error Rotating Token.');
        //         echo '<style>#infoPart1{visibility: hidden;}</style>';
        //         echo '<style>#infoPart2{visibility: visible !important;}</style>';
        //     } else {
        //         $accountKey = $jsonArray['ApiKey'];
        //         Configuration::updateValue('DatacapAccountKey', $accountKey);
        //     }   
        }
        
        if ($newInfo) {
             $this->logInfo('Rotating Key');
        //     $password = base64_encode($merchantId.':'.$accountKey);
        //     $curl = curl_init();

        //     curl_setopt_array($curl, array(
        //     CURLOPT_URL => 'https://pay-cert.dcap.com/v2/Admin/AcquireApiKey',
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => '',
        //     CURLOPT_MAXREDIRS => 10,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => 'POST',
        //     CURLOPT_POSTFIELDS =>'{
        //         "PayAPIPublicKey": "'.$payAPIPublicKey.'"
        //     }',
        //     CURLOPT_HTTPHEADER => array(
        //         'Authorization: Basic '.$password.'',
        //         'Content-Type: application/json'
        //     ),
        //     ));

        //     $response = curl_exec($curl);
        //     curl_close($curl); 

        //     $this->logInfo('hittingAPI');

        //     // work with $response here:
        //     $jsonData = $response;
        //     $jsonArray = json_decode($jsonData, true);

        //     $this->logInfo($jsonArray['Message']);
        //     if ($jsonArray['Message'] != 'Success') {
                   $this->warnings[] = $this->l('Error Rotating Token.');
        //         echo '<style>#infoPart1{visibility: hidden;}</style>';
        //         echo '<style>#infoPart2{visibility: visible !important;}</style>';
        //     } else {
        //         $accountKey = $jsonArray['ApiKey'];
        //         Configuration::updateValue('DatacapAccountKey', $accountKey);
        //     } 
        }
    }

    // Function to log info messages
    public function logInfo($message)
    {
        if (class_exists('PrestaShopLogger')) {
            PrestaShopLogger::addLog($message, 1, null, 'PositivePayment', 1);
        }
    }
}