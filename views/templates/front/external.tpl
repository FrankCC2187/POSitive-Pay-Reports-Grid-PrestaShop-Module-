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


html, body, .container-table {
    height: 100%;
}
.container-table {
    display: table;
}
.vertical-center-row {
    display: table-cell;
    vertical-align: middle;
}

.credit-card-box .panel-title {
    display: inline;
    font-weight: bold;
}
.credit-card-box .form-control.error {
    border-color: red;
    outline: 0;
    box-shadow: inset 0 1px 1px rgba(0,0,0,0.075),0 0 8px rgba(255,0,0,0.6);
}
.credit-card-box label.error {
  font-weight: bold;
  color: red;
  padding: 2px 8px;
  margin-top: 2px;
}
.credit-card-box .payment-errors {
  font-weight: bold;
  color: red;
  padding: 2px 8px;
  margin-top: 2px;
}
.credit-card-box label {
    display: block;
}
.credit-card-box .display-table {
    display: table;
}
.credit-card-box .display-tr {
    display: table-row;
}
.credit-card-box .display-td {
    display: table-cell;
    vertical-align: middle;
    width: 50%;
}

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

{block name="content"}
  <section id="positivepayment-external">
    <form id="payment_form" action="{$action}" method="post" class="form-horizontal mb-1">
      <div class="container container-table">
          <div class="row vertical-center-row" style="padding-top: 25px; width: 100%; display: flex; justify-content: center;">
              <div class="col-xs-8 col-md-4 col-md-offset-4">
                  <div class="panel panel-default card-data">
                      <div class="panel-heading display-table">
                          <div class="row display-tr">
                              <div style="width: auto;">
                          <div style="float:left;"><h2 class="panel-title display-td" style="">Payment Details</h2></div>
                          <div style="width: auto;float:right;"><img class="img-responsive pull-right" src="https://storage.googleapis.com/shared-prod/AcceptedMethods.png" style="width: 152px;"></div>
                        </div>
                        <div style="clear: both;"></div>
                        </div>
                      </div>
                      <div class="panel-body" style="padding-top: 20px;">
                              <div class="row">
                                  <div class="col-xs-12">
                                      <div class="form-group">
                                          <label for="cardNumber">Card Number</label>
                                          <div class="input-group">
                                              <input type="tel" class="form-control" data-token="card_number" placeholder="Valid Card Number" style="height: 42px;" required autofocus />
                                              <input type="hidden" id="payment_token" />
                                              <span class="input-group-addon" style="width:50px"><span class="material-icons">credit_card</span></span>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              <div class="row">
                                <div class="col-xs-4 col-md-4">
                                    <div class="form-group">
                                        <label>Exp Month</label>
                                        <input type="tel" class="form-control" data-token="exp_month" placeholder="MM" maxlength="2" required />
                                    </div>
                                </div>
                                  <div class="col-xs-4 col-md-4">
                                      <div class="form-group">
                                          <label>Exp Year</label>
                                          <input type="tel" class="form-control" data-token="exp_year" placeholder="YYYY" maxlength="4" required />
                                      </div>
                                  </div>
                                  <div class="col-xs-4 col-md-4 pull-right">
                                      <div class="form-group">
                                          <label>CVV Code</label>
                                          <input type="tel" class="form-control" data-token="cvv" placeholder="CVV" maxlength="4" required />
                                      </div>
                                  </div>
                              </div>
                              <div class="row" style="margin-top:20px;">
                                  <div class="col-xs-12">
                                    <button id="submitPayment" hidden type="submit" class="btn btn-primary">
                                        {l s='Pay' mod='positivepayment'}
                                      </button>
                                      <button id="pay_button" class="btn btn-success btn-lg btn-block" type="button" onclick="tokenize('payment_form'); this.disabled=true;"><b>Submit Payment</b></button>
                                  </div>
                              </div>
                              <div class="row">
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

<script src="https://token-cert.dcap.com/v1/client"></script>
<script>
    // Tokenization Callback
    var tokenCallback = function(response) {
      if (response.Error) {
        // Handle tokenization errors
        var error = response.Error;
        document.getElementById('payment_errors').innerHTML = error;
        document.getElementById('pay_button').disabled = false;
      }
      else {
        var token = response.Token;
        // Add token to payment form control
        document.getElementById('pay_button').disabled = false;
        // Submit payment form
        //document.getElementById("payment_form").submit();
        var submitButton = document.getElementById("submitPayment");
        submitButton.click();
      }
    }
    // Function to call for tokenization
    var tokenize = function(formName) {
        DatacapWebToken.requestToken("a936aa6a2f4645278a63328c0c9594bc", formName, tokenCallback);
    }
  </script>
<input type="hidden" id="token" />

{/block}
