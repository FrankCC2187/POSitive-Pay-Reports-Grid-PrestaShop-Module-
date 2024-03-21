<?php

ini_set('display_errors', 1); 
error_reporting(E_ALL);

require_once(dirname(__FILE__,5).'/config/config.inc.php');
require_once(dirname(__FILE__,5).'/init.php');

class LogDataPositivePaymentController
{
    
    public function init()
    {
        parent::init();
        PrestaShopLogger::addLog('init method', 1, null, 'PositivePayment', 1);
    }

    // public function displayAjaxDoSomeAction()
    // {
    //     $var1 = Tools::getValue('variable_1');
    //     print_r($var2);
    //     die('actions');
    // }

    //displayAjaxDoSomeAction
    // Function to log info messages
    function logInfo($variable_1)
    {
        PrestaShopLogger::addLog('hitting method', 1, null, 'PositivePayment', 1);

        $message = Tools::getValue('variable_1');
        if (class_exists('PrestaShopLogger')) {
            PrestaShopLogger::addLog($message, 1, null, 'PositivePayment', 1);
        }
    }

    function displayAjaxLogInfo($variable_1)
    {
        PrestaShopLogger::addLog('hitting displat ajax method', 1, null, 'PositivePayment', 1);

        $message = Tools::getValue('variable_1');
        if (class_exists('PrestaShopLogger')) {
            PrestaShopLogger::addLog($message, 1, null, 'PositivePayment', 1);
        }
    }
}


switch($_GET['action']) {
    case 'logInfo':
        $loggerClass = new LogDataPositivePaymentController();
        $loggerClass->logInfo('test');
        break;
    default:
        PrestaShopLogger::addLog('hitting method', 1, null, 'PositivePayment', 1);
        return;
 }
