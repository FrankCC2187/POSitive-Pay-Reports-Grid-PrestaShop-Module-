<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}



class Report_Grid extends Module
{
    public function __construct()
    {
        $this->name = 'report_grid';
        $this->author = 'POSitive Technology';
        $this->version = '1.0.4';
        $this->tab = 'payments_gateways';
        $this->ps_versions_compliancy = ['min' => '1.7.7', 'max' => _PS_VERSION_];
        $this->displayName = $this->l('Positive Payment Report');
        $this->description = $this->l('Report displaying orders created using PositivePayments');

        parent::__construct();

        // See https://devdocs.prestashop.com/1.7/modules/concepts/controllers/admin-controllers/tabs/
        $tabNames = [];
        foreach (Language::getLanguages(true) as $lang) {
            $tabNames[$lang['locale']] = $this->trans('Positive Payment Report', [], 'Modules.Reportcontrollertabs.Admin', $lang['locale']);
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
        ];
    }

    public function getContent()
    {
        Tools::redirectAdmin(
            $this->context->link->getAdminLink('AdminReportGrid')
        );
    }
    
    public  function getDateFormating()
    {
        $dateFormat = $this->context->language->date_format_lite;
        return $dateFormat;
    }
}
