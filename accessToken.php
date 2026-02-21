<?php
# Your mpesa API keys
$consumerkey = "7i3TGnxK1kRay7oi0QzGrtV0nksgPBopJGIOwIOvr5hkEPOd";
$consumerSecret = "MRlJ7fRFCbAqcZ5Ccl8KvKdK0z0IDGzG7oycU1AJzPOGdg1BiA3g9gpl4m5LcVFj";
# Access token url
$access_token_url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";
$headers = ['Content-Type:application/json; charset=utf8'];
$curl = curl_init($access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($curl, CURLOPT_HEADER, FALSE);
curl_setopt($curl, CURLOPT_USERPWD, $consumerkey . ':' . $consumerSecret);
$result = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$result = json_decode($result);
echo $access_token = $result->access_token;
curl_close($curl);