<form method="POST">
    <div class="panel">
        <div class="panel-heading">
            {l s='Configuration' mod='positivepayment'}
        </div>
        <div class="panel-body">                
                <label for="posPayDisplayTitle">{l s='Display Title:' mod='positivepayment'}</label>
                <input type='text' name="posPayDisplayTitle" id="posPayDisplayTitle" class="form-control" value="{$POS_DISPLAY_TITLE}" />
                <br />
                <label for="merchantId">{l s='Merchant ID:' mod='positivepayment'}</label>
                <input type='text' name="merchantId" id="merchantId" class="form-control" value="{$MERCHANT_ID}" />
                <br />
                <label for="payAPIPublicKey">{l s='Pay API Public Key:' mod='positivepayment'}</label>
                <input type='text' name="payAPIPublicKey" id="payAPIPublicKey" class="form-control" value="{$PAY_API_PUBLIC_KEY}" />
                <br />                
                <label>{l s='Display POSitive Image Logo' mod='positivepayment'}</label>
								<br />
                <span class="switch prestashop-switch fixed-width-lg">
                  <input type="radio" name="posDisplayImage" id="POSITIVEPAYLOGO_CONFIG_OPTION_on" value="1"  {if {$checked} == 1} checked="checked"{/if}">
                  <label for="POSITIVEPAYLOGO_CONFIG_OPTION">Enabled</label>
                  <input type="radio" name="posDisplayImage" id="POSITIVEPAYLOGO_CONFIG_OPTION_off" value="0"  {if {$checked} == 0} checked="checked"{/if}">
                  <label for="POSITIVEPAYLOGO_CONFIG_OPTION">Disabled</label><a class="slide-button btn"></a>
								</span>
                <br />               
                <label>{l s='Log Transaction' mod='positivepayment'}</label>
								<br />
                <span class="switch prestashop-switch fixed-width-lg">
                  <input type="radio" name="posLogInfo" id="POSITIVEPAY_CONFIG_LOG_on" value="1"  {if {$checkedLog} == 1} checked="checked"{/if}">
                  <label for="POSITIVEPAY_CONFIG_LOG">Enabled</label>
                  <input type="radio" name="posLogInfo" id="POSITIVEPAY_CONFIG_LOG_on" value="0"  {if {$checkedLog} == 0} checked="checked"{/if}">
                  <label for="POSITIVEPAY_CONFIG_LOG">Disabled</label><a class="slide-button btn"></a>
								</span>
                <br />
                <div id="infoPart2" style="visibility: hidden">
					<label for="opsuiteApiUrlBad">{l s='DATACAP token initialization failed, Unable to Acquire Initial Api Key' mod='positivepayment'}</label>
				</div>
        </div>
        <div class="panel-footer">
            <button type="submit" value="saveButton" name="saveButton" class="btn btn-default pull-right">
                <i class="process-icon-save"></i>
                {l s="Save" mod="positivepayment"}
            </button>
            <button type="submit" value="rotateButton" name="rotateButton" class="btn btn-default pull-right" {if {$hideRotateButton} == 1} style="display:none;" "{/if}">
                <i class="process-icon-save"></i>
                {l s="Rotate Keys" mod="positivepayment"}
            </button>
        </div>
    </div>
</form>