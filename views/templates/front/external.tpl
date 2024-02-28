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

<script src="https://token.dcap.com/v1/client/hosted"></script>
<iframe id="token-iframe" frameborder="0"></iframe>
<input type="hidden" id="token" />

<script>
  console.log('hit script');
  var tokenCallback = function(response) {
          if (response.Error)
          {
            alert("Token error: " + response.Error);
            console.log('hit script');
          }
          else
          {
            console.log('got token');
            var token = response.Token;
            document.getElementById("token").value = token;
          }
        }

  console.log(document.getElementById("token").value);
  var customCSS = ".card-data { background-color: #ADD8E6; color: white; }";
  DatacapHostedWebToken.init(document.getElementById("token").value, 'token-iframe', tokenCallback, customCSS);
</script>

<input type="button" onclick="DatacapHostedWebToken.requestToken()" value="Submit" />

  <section id="positivepayment-external" class="card card-block mb-2">
    <p>{l s='This page simulate an external payment gateway test page : Order will be created with OrderState "Remote payment accepted".' mod='positivepayment'}</p>
    <form action="{$action}" method="post" class="form-horizontal mb-1">
      <div class="text-sm-center">
        <button type="cancel" class="btn btn-secondary">
          {l s='Cancel'}
        </button>
        <button type="submit" class="btn btn-primary">
          {l s='Pay' mod='positivepayment'}
        </button>
      </div>
    </form>
  </section>
{/block}
