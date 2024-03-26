<?php
require_once(dirname(__FILE__,7).'/config/config.inc.php');
require_once(dirname(__FILE__,7).'/init.php');

class DateFormatFactory extends Module {
    public function init(){
        parent::init();
    }
    public  function getDateFormating()
    {
        $dateFormat = $this->context->language->date_format_lite;
        return $dateFormat;
    }
}