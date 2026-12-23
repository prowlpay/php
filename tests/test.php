<?php
require __DIR__ . '/../src/ProwlPay.php';
use function ProwlPay\verifyWebhookSignature;
$body = '{"event":"payment.success"}';
$sig = 'sha256=' . hash_hmac('sha256', $body, 'whsec_test');
assert(verifyWebhookSignature($body, $sig, 'whsec_test') === true);
assert(verifyWebhookSignature($body, $sig, 'wrong') === false);
echo "ok\n";
