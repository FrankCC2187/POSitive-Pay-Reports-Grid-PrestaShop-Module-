<?php

class LogDataController extends ModuleFrontController
{
    public function saveConfig($configValue) 
    {
        $this->logInfo('savedConfig');
        Configuration::updateValue('DatacapAccountKey', $configValue);
    }

    // Function to log info messages
    protected function logInfo($message)
    {
        if (class_exists('PrestaShopLogger')) {
            PrestaShopLogger::addLog($message, 1, null, 'PositivePayment', 1);
        }
    }
}