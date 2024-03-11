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