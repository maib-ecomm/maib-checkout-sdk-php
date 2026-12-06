<?php
require __DIR__  . '/config.php';

$baseUrl = "https://sandbox.maibmerchants.md/v2/"; // optional, if is not provided, the production url will be used by default

// Get Access Token with Client ID and Client Secret
$auth = MaibCheckoutAuthRequest::create($baseUrl)->generateToken(CLIENT_ID, CLIENT_SECRET);

$token = $auth->accessToken;

$checkoutId = '5c99c642-3aa2-486b-9b64-d62e9c7f8b5r';

// Cancel checkout by id
$cancelResponse = MaibCheckoutApiRequest::create($baseUrl)->cancelCheckout($checkoutId, $token);

if (isset($cancelResponse->ok) && $cancelResponse->ok){
    $jsonData = json_encode($cancelResponse->result);
    echo $jsonData;
}
else{
    foreach ($cancelResponse->errors as $error) {
        echo $error->errorCode . ": " . $error->errorMessage;
    }
}
