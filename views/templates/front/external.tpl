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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

{extends "$layout"}
{block name="content"}
  <section id="positivepayment-external">
    <form id="payment_form" action="{$action}" method="post" class="form-horizontal mb-1">
      <div class="container container-table">
        <span id="amount_displayHTML" 
            style="margin: auto;display: block;padding-right: 30px;text-align: center;font-size: xx-large;font-weight: bold;">Total: {$amount|format_currency:USD}</span>  
           <div class="row vertical-center-row" style="display: flex; justify-content: center;">
              <div class="col-xs-8 col-md-4 col-md-offset-4" style="border-style: solid; border-width: thin; background-color: #f5f5f5; border-color: #ddd; padding: 0px;border-radius: 10px;max-width: 400px;width: 100%;">
                  <div class="panel panel-default credit-card-box" style="background: white;border-radius: 10px;">
                      <div class="panel-heading display-table">
                          <div style="padding-top: 10px;">
                              <div style="width: auto;">
                          <div style="float:left;padding-left: 20px;padding-top: 6px;"><h2 class="panel-title display-td" style="">Payment Details</h2></div>
                          <div style="width: auto;float:right;padding-left: 19px;padding-right: 3px;/* padding-bottom: 8px; */"><img class="img-responsive pull-right" src="https://storage.googleapis.com/shared-prod/AcceptedMethods.png" style="width: 160px;"></div>
                        </div>
                        <div style="clear: both;"></div>
                        </div>
                      </div>
                      <div class="panel-body" style="padding-top: 20px;">
                              <div class="row" style="padding: 10px;">
                                  <div class="col-xs-12">
                                      <div class="form-group">
                                          <label for="cardNumber" style="text-align: left; !important"><b>Card Number</b></label>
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
                                    <button id="submitPayment" hidden type="submit" class="btn btn-warning">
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
        // Submit payment form
        //document.getElementById("payment_form").submit();

        var logTokenstring = 'DATACAP Token: ' + response.Token;
        logInfo(logTokenstring);
        processEMVTransaction(response.Token);
      }
    }
    // Function to call for tokenization
    var tokenize = function(formName) {
        var tokenHTML = document.getElementById("publicKey_target").textContent; 
        DatacapWebToken.requestToken(tokenHTML, formName, tokenCallback);
    }
  </script>

  <span id="merchantId_target" style="display: none;">{$merchantId}</span>
  <span id="base64_target" style="display: none;">{$base64Value}</span>
  <span id="amount_target" style="display: none;">{$amount}</span>
  <span id="publicKey_target" style="display: none;">{$payAPIPublicKey}</span>

  <span id="orderNumber" style="display: none;">{$orderNumber}</span>
  <script>
    var processEMVTransaction = function(token) {
        var amount = document.getElementById("amount_target").textContent; 

        var merchantId = document.getElementById("base64_target").textContent;
        var auth = "Basic " + merchantId;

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
                var orderId = document.getElementById("orderNumber").textContent; 
                var approvalString = 'Approved Transaction, AuthCode: ' + response.AuthCode + ', Presta OrderId: ' + orderId + ', RefNo:' + response.RefNo;
                logInfo(approvalString, response.AuthCode);
                // let logging finish, not always necessary but prevents locks that make order processing take long
                setTimeout(function() {
                    var submitButton = document.getElementById("submitPayment");
                    submitButton.click();
                }, 1000);
            } else {
                document.getElementById('payment_errors').innerHTML = response.Status;
                document.getElementById('pay_button').disabled = false;
            }
        }).fail(function(xhr, status, error) {
            // error handling
            // Handle tokenization errors
            var responseOrigin = xhr.responseJSON.ResponseOrigin || '';
            var responseStatus = xhr.responseJSON.Status || '';
            var error = responseOrigin + ': ' +  'Status - ' + responseStatus + "<br />" + xhr.responseJSON.Message;
            document.getElementById('payment_errors').innerHTML = error;
            document.getElementById('pay_button').disabled = false;
            logInfo(xhr.responseText);
        });    
    };
    </script>

    <script>
    function logInfo(message, secondVar ='')
    {
        $.ajax({
            type: 'GET',
            url: logData,
            cache: false,
            data: 
            {
                ajax : true,
                variable_1 : message,
                variable_2 : secondVar,
                action : 'logInfo',
            },
            success: function (obj, textstatus) {
                       //do nothing it logged
                    },
            error: function(err) {
                //alert(err); debug the error on client side
            }
        });
    }
    </script>

    <script type="text/javascript">
    // tpl forms handle enter differently then expected
    // tab then enter on the form works but enter executes button click
    // regardless of position leading to potential false enters
    // block enter unless they are are tabing through the form
        window.addEventListener('keydown',function(e) {
            if (e.keyIdentifier=='U+000A' || e.keyIdentifier=='Enter' || e.keyCode==13) {
                if (e.target.nodeName=='INPUT') {
                    e.preventDefault();
                    return false;
                }
            }
        }, true);
    </script>

<input type="hidden" id="token" />
{/block}