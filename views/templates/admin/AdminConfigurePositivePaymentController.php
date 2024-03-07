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
                    'custom_text_field_2' => [
                        'type' => 'text',
                        'title' => $this->l('Merchant ID'),
                        'required' => false,
                        'id' => 'merchantId',
                    ],
                    'custom_text_field_3' => [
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

        $return['config_text'] = $this->table->get(static::POS_DISPLAY_TITLE);
        $return['config_text'] = $this->table->get(static::PAY_API_PUBLIC_KEY);
        $return['config_text'] = $this->table->get(static::MERCHANT_ID);
        return $return;
    }

    public function updateConfiguration(array $table): array
    {
        $errors = [];

        if ($this->validateConfiguration($table)) {
            if (strlen($table['config_text']) <= static::CONFIG_MAXLENGTH) {
                $this->table->set(static::DEMO_SYMFONY_FORM_SIMPLE_TEXT_TYPE, $table['config_text']);
                $this->table->set(static::CONFIG_DISPLAY_LOGO, (bool)$table[PositivePayment::CONFIG_POSITIVEPAYLOGO_CONFIG_OPTION]);
            } else {
                $errors[] = 'POS_DISPLAY_TITLE value is too long';
            }
        }

        /* Errors are returned here. */
        return $errors;
    }
    public function validateConfiguration(array $table): bool
    {
        return isset($table['config_text']);
    }

}

    



