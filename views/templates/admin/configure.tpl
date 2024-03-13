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
                <label class="control-label col-lg-4">{l s='POSitive Image Logo' mod='positivepayment'}</label>
								<br />
                <br />
                <span class="switch prestashop-switch fixed-width-lg">
                  <input type="radio" name="posDisplayImage" id="POSITIVEPAYLOGO_CONFIG_OPTION_on" value="1" checked="{$checked}">
                  <label for="POSITIVEPAYLOGO_CONFIG_OPTION">ENABLED</label>
                  <input type="radio" name="posDisplayImage" id="POSITIVEPAYLOGO_CONFIG_OPTION_off" value="0">
                  <label for="POSITIVEPAYLOGO_CONFIG_OPTION">DISABLED</label><a class="slide-button btn"></a>
								</span>
                <br />
                <div id="infoPart2" style="visibility: hidden">
					<label for="opsuiteApiUrlBad">{l s='DATACAP token initialization failed, Unable to Acquire Initial Api Key' mod='positivepayment'}</label>
				</div>
        </div>
        <div class="panel-footer">
            <button type="submit" name="save" class="btn btn-default pull-right">
                <i class="process-icon-save"></i>
                {l s="Save" mod="positivepayment"}
            </button>
        </div>
    </div>
</form>