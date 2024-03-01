<?php
// Dynamically retrieve the WebToken from the Datacap API
// Replace the following lines with your actual logic to get the WebToken
$merchantId = 'your_merchant_id';
$merchantKeyId = 'your_merchant_key_id';
$merchantSecretKey = 'your_merchant_secret_key';
$amount = 100.00; // Replace with the actual amount
$invoiceNumber = '123456'; // Replace with the actual invoice number

// Datacap API endpoint for obtaining WebToken
$apiEndpoint = 'https://www.dsidevportal.com/api/payapi/get-token';

// Build the request payload
$requestData = [
    'merchantId' => $merchantId,
    'merchantKeyId' => $merchantKeyId,
    'merchantSecretKey' => $merchantSecretKey,
    'amount' => $amount,
    'invoiceNumber' => $invoiceNumber,
];

// Initialize cURL session
$ch = curl_init($apiEndpoint);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

// Execute cURL session
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
    // Handle error as needed
} else {
    // Decode the JSON response
    $responseData = json_decode($response, true);

    // Check if the request was successful
    if (isset($responseData['success']) && $responseData['success']) {
        // WebToken obtained successfully
        $webToken = $responseData['token'];
    } else {
        // Handle API error
        echo 'Error: ' . $responseData['error'];
    }
}

// Close cURL session
curl_close($ch);
?>

<html><head>
    <title>Datacap Hosted WebToken Demo</title>
    <link rel="stylesheet" href="stylesheets/example.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css">
    <script src="https://token-cert.dcap.com/v1/client/hosted"></script>
    <script>
      // Tokenization Callback
      var tokenCallback = function(response) {
        if (response.Error) {
          // Handle tokenization errors
          var error = response.Error;
          window.alert("Tokenization error: " + error);
        }
        else {
          var token = response.Token;
          // Add token to payment form control
          window.alert("Token received: \n" + JSON.stringify(response, null, 2));
          document.getElementById("token_text").innerHTML = JSON.stringify(response, null, 2);
        }
      }
    </script>
  </head>
  <body>
    <div class="container container-table">
        <div class="row vertical-center-row">
            <div class="col-xs-10 col-md-5 col-md-offset-4">
                <div class="panel panel-default credit-card-box">
                    <div class="panel-heading display-table">
                        <div class="row display-tr">
                            <h3 class="panel-title display-td">Payment Details</h3>
                            <div class="display-td">
                                <img class="img-responsive pull-right" src="accepted.png">
                            </div>
                        </div>
                    </div>
                    <div class="panel-body" style="word-break: break-all;">
                        <iframe id="token-frame" width="100%" height="260" frameborder="0" src="https://token-cert.dcap.com/v1/view/i"></iframe>
                        <input type="button" class="btn btn-success pull-right" onclick="DatacapHostedWebToken.requestToken()" value="Submit">
                        <h3>Token:</h3>
                        <p id="token_text"></p>
                    </div>
  
                </div>
            </div>
        </div>
    </div>
    <script>
    DatacapHostedWebToken.init("af7c40d3667d477784a3fc24d34e4f9a", "token-frame", tokenCallback);
    </script>
  
  
  </body></html>