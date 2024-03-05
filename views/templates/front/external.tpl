{**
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
 *}

{extends "$layout"}
{block name="content"}
  <section id="positivepayment-external">
    <form id="payment_form" action="{$action}" method="post" class="form-horizontal mb-1">
      <div class="container container-table">
          <div class="row vertical-center-row" style="padding-top: 25px; width: 100%; display: flex; justify-content: center;">
              <div class="col-xs-8 col-md-4 col-md-offset-4" style="border-style: solid; border-width: thin; background-color: #f5f5f5; border-color: #ddd; padding: 0px;border-radius: 10px;">
                  <div class="panel panel-default credit-card-box" style="background: white;border-radius: 10px;">
                      <div class="panel-heading display-table" style="color: #333;background-color: #cfcccc;border-color: #cfcccc;border-style: solid;border-radius: 10px 10px 0px 0px;">
                          <div class="row display-tr" style="padding-top: 10px;">
                              <div style="width: auto;">
                          <div style="float:left;padding-left: 20px;padding-top: 6px;"><h2 class="panel-title display-td" style="">Payment Details</h2></div>
                          <div style="width: auto;float:right;padding-right: 14px;padding-bottom: 8px;"><img class="img-responsive pull-right" src="https://storage.googleapis.com/shared-prod/AcceptedMethods.png" style="width: 152px;"></div>
                        </div>
                        <div style="clear: both;"></div>
                        </div>
                      </div>
                      <div class="panel-body" style="padding-top: 20px;">
                              <div class="row" style="padding: 10px;">
                                  <div class="col-xs-12">
                                      <div class="form-group">
                                          <label for="cardNumber"><b>Card Number</b></label>
                                          <div class="input-group">
                                              <input type="tel" class="form-control" data-token="card_number" placeholder="Valid Card Number" style="height: 42px;" required autofocus />
                                              <input type="hidden" id="payment_token" />
                                              <span class="input-group-addon" style="width:50px"><span class="material-icons">credit_card</span></span>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              <div class="row" style="padding: 10px 20px 10px;">
                                <div class="col-xs-4 col-md-4">
                                    <div class="form-group">
                                        <label><b>Exp Month</b></label>
                                        <input type="tel" class="form-control" data-token="exp_month" placeholder="MM" maxlength="2" required />
                                    </div>
                                </div>
                                  <div class="col-xs-4 col-md-4">
                                      <div class="form-group">
                                          <label><b>Exp Year</b></label>
                                          <input type="tel" class="form-control" data-token="exp_year" placeholder="YYYY" maxlength="4" required />
                                      </div>
                                  </div>
                                  <div class="col-xs-4 col-md-4 pull-right">
                                      <div class="form-group">
                                          <label><b>CVV Code</b></label>
                                          <input type="tel" class="form-control" data-token="cvv" placeholder="CVV" maxlength="4" required />
                                      </div>
                                  </div>
                              </div>
                              <div class="row" style="padding: 10px; margin-top:20px;">
                                  <div class="col-xs-12">
                                    <button id="submitPayment" hidden type="submit" class="btn btn-primary">
                                        {l s='Pay' mod='positivepayment'}
                                      </button>
                                      <button id="pay_button" class="btn btn-success btn-lg btn-block" type="button" onclick="tokenize('payment_form'); this.disabled=true;"><b>Submit Payment</b></button>
                                  </div>
                              </div>
                              <div class="row" style="padding: 10px;">
                                  <div class="col-xs-12">
                                      <p id="payment_errors" class="payment-errors text-center" style="font-weight: bold;color: red;padding: 8px 8px;margin-top: 2px;text-align: center;"></p>
                                  </div>
                              </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </form>
  </section>
  
<script src="/modules/positivepayment/views/js/datacap.js"></script>
<script>
    // Tokenization Callback
    var tokenCallback = function(response) {
      if (response.Error) {
        // Handle tokenization errors
        var error = response.Error.join('<br />');
        document.getElementById('payment_errors').innerHTML = error;
        document.getElementById('pay_button').disabled = false;
      }
      else {
        var token = response.Token;
        // Add token to payment form control
        document.getElementById('pay_button').disabled = false;
        // Submit payment form
        //document.getElementById("payment_form").submit();
        processEMVTransaction(response.Token);
      }
    }
    // Function to call for tokenization
    var tokenize = function(formName) {
        DatacapWebToken.requestToken("a936aa6a2f4645278a63328c0c9594bc", formName, tokenCallback);
    }
  </script>

  <span id="merchantId_target" style="display: none;">{$merchantId}</span>
  <span id="base64_target" style="display: none;">{$base64Value}</span>
  <span id="generateKey_target" style="display: none;">{$generateKey}</span>
  <span id="amount_target" style="display: none;">{$amount}</span>

  <script>
    var processEMVTransaction = function(token) {
        var generateKey = document.getElementById("generateKey_target").textContent; 
        var amount = document.getElementById("amount_target").textContent; 

        var auth = "";
        if (generateKey == 'true') {
            auth = "Basic " + generateApiKey();
        } else {
            var merchantId = document.getElementById("base64_target").textContent;
            auth = "Basic " + merchantId;
        }

        var settings = {
        "url": "https://pay-cert.dcap.com/v2/credit/sale",
        "method": "POST",
        "timeout": 0,
        "headers": {
            "Authorization": auth,
            "Content-Type": "application/json"
        },
        "data": JSON.stringify({
            "Token": token,
            "Amount": amount
        }),
        };

        $.ajax(settings).done(function (response) {
            if (response.Status == "Approved") {
                var submitButton = document.getElementById("submitPayment");
                submitButton.click();
            } else {
                document.getElementById('payment_errors').innerHTML = response.Status;
                document.getElementById('pay_button').disabled = false;
            }
        }).fail(function(xhr, status, error) {
            // error handling
            console.log('err');
        });    
    };

    var generateApiKey = function() {
        var encryptedKey = btoa(merchantId + ":51hd9YImmF2aXcDN8i9_DmgkNdUYHoaB9AYrP-EG0Ea-VcmFxPvuSMkBLawiW1UHlZy6AXGVzlVr4bu-ZebqDg");

        return encryptedKey;

        var merchantId = document.getElementById("merchantId_target").textContent;
        var settings = {
            "url": "https://pay-cert.dcap.com/v2/Admin/AcquireInitialApiKey",
            "method": "POST",
            "timeout": 0,
            "headers": {
                "Authorization": merchantId,
                "Content-Type": "application/json"
            },
            "data": JSON.stringify({
                "PayAPIPublicKey": "a936aa6a2f4645278a63328c0c9594bc"
            }),
        };

        $.ajax(settings).done(function (response) {
            if (response.Message == "Success") {
                var encryptedKey = btoa(merchantId + ":" + Response.ApiKey);
                document.write(' <?php saveConfig(encryptedKey); ?> ');
                return "Basic " + btoa(merchantId + ":" + Response.ApiKey);
            }
        }).fail(function(xhr, status, error) {
            // error handling
            console.log('err');
        });  
    };
    </script>
<input type="hidden" id="token" />
{/block}