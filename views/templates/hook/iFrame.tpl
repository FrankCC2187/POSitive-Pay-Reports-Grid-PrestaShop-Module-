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

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Datacap WebToken</title>
        <script src="/v1/client"></script>
        <script src="/v1/client/css"></script>
        <script src="/v1/client/i"></script>
    </head>
    <body>
        <div class="container">
            <form id="payment_form" action="javascript:requestToken();">
                <div class="row row-card-data-number">
                    <div class="left-col">
                        <label class="card-data-number-label">Card Number</label>
                    </div>
                    <div class="right-col">
                        <input type="tel" class="card-data card-data-number" data-token="card_number" placeholder="Card Number" maxlength="19">
                    </div>
                </div>
                <div class="row row-card-data-exp-month">
                    <div class="left-col">
                        <label class="card-data-exp-month-label">Expiration Month</label>
                    </div>
                    <div class="right-col">
                        <select class="card-data card-data-exp-month" data-token="exp_month">
                            <option value="01">01</option>
                            <option value="02">02</option>
                            <option value="03">03</option>
                            <option value="04">04</option>
                            <option value="05">05</option>
                            <option value="06">06</option>
                            <option value="07">07</option>
                            <option value="08">08</option>
                            <option value="09">09</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>
                </div>
                <div class="row row-card-data-exp-year">
                    <div class="left-col">
                        <label class="card-data-exp-year-label">Expiration Year</label>
                    </div>
                    <div class="right-col">
                        <select class="card-data card-data-exp-year" data-token="exp_year"><option value="2024">2024</option><option value="2025">2025</option><option value="2026">2026</option><option value="2027">2027</option><option value="2028">2028</option><option value="2029">2029</option><option value="2030">2030</option><option value="2031">2031</option><option value="2032">2032</option><option value="2033">2033</option><option value="2034">2034</option></select>
                    </div>
                </div>
                <div class="row row-card-data-cvv">
                    <div class="left-col">
                        <label class="card-data-cvv-label">CVV</label>
                    </div>
                    <div class="right-col">
                        <input type="tel" data-token="cvv" class="card-data card-data-cvv" placeholder="CVV" maxlength="4" title="3-or-4-digit CVV">
                    </div>
                </div>
                <input type="submit" id="card-data-submit" hidden="hidden" style="display:none">
            </form>
        </div>
        <script>
            var today = new Date();
            var expMonthControl = document.querySelector("[data-token=exp_month]");
            if (expMonthControl !== null) {
                var thisMonth = today.getMonth() + 1;
                thisMonth = ('0' + thisMonth).slice(-2);
                expMonthControl.value = thisMonth;
            }
            var expYearControl = document.querySelector("[data-token=exp_year]");
            if (expYearControl !== null) {
                var thisYear = today.getFullYear();
                for (var i = 0; i <= 10; i++) {
                    var opt = document.createElement('option');
                    opt.value = thisYear + i;
                    opt.innerHTML = thisYear + i;
                    expYearControl.appendChild(opt);
                }
            }
        </script>
    
    </body>
</html>
