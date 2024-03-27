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
        //$this->context->language->date_format_lite;

        // $cookie = array_key_exists('stringdate', $_COOKIE) ? $_COOKIE['stringdate'] : '';
        // if(empty($this->$cookie))
        // {
        //     echo setcookie('stringdate',Context::context()->language->date_format_lite,2147483647,'/');
        // }
        // $cookie = $this->context->cookie;
        // $cookie->stringdate = 'm/d/Y';
         
        

        $this->name = 'report_grid';
        $this->author = 'PrestaShop';
        $this->version = '1.0.3';
        $this->ps_versions_compliancy = ['min' => '1.7.7', 'max' => _PS_VERSION_];

        parent::__construct();

        $this->displayName = $this->l('Report grid');
        $this->description = $this->l('Demonstration of Grid in PrestaShop');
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
