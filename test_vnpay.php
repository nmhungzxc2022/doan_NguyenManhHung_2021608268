<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\Order;
use App\Models\Course;

// Get or create test order
$order = Order::where('status', 'pending')->first() ?? Order::create([
    'user_id' => 1,
    'course_id' => Course::first()->id ?? 1,
    'total_price' => 299000,
    'status' => 'pending'
]);

echo "=== TEST VNPAY URL GENERATION ===\n\n";

// Hardcoded values
$vnp_TmnCode = "HVFHTIKH";
$vnp_HashSecret = "4PMI924MWLJ59D53UXMFM5SR72WFEJ29";
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
$vnp_ReturnUrl = "http://127.0.0.1:8000/payment/vnpay-return";

$vnp_Amount = intval($order->total_price * 100);
$vnp_TxnRef = $order->id . '_' . time();
$vnp_IpAddr = '127.0.0.1';

echo "Order ID: {$order->id}\n";
echo "Amount: {$vnp_Amount} (in cents)\n";
echo "TxnRef: {$vnp_TxnRef}\n";
echo "Return URL: {$vnp_ReturnUrl}\n";
echo "IP Address: {$vnp_IpAddr}\n";
echo "Merchant Code: {$vnp_TmnCode}\n";
echo "Hash Secret: {$vnp_HashSecret}\n\n";

// Build request data
$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_Command" => "pay",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_CurrCode" => "VND",
    "vnp_TxnRef" => $vnp_TxnRef,
    "vnp_OrderInfo" => "Thanh toan don hang " . $order->id,
    "vnp_OrderType" => "billpayment",
    "vnp_Locale" => "vi",
    "vnp_ReturnUrl" => $vnp_ReturnUrl,
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_ExpireDate" => date('YmdHis', strtotime('+15 minutes')),
);

ksort($inputData);

echo "=== SORTED PARAMETERS ===\n";
foreach ($inputData as $key => $value) {
    echo "$key: $value\n";
}
echo "\n";

// Build hash
$hashData = "";
$queryString = "";
$i = 0;

foreach ($inputData as $key => $value) {
    $queryString .= urlencode($key) . "=" . urlencode($value) . '&';
    
    if ($i == 0) {
        $hashData = urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData .= "&" . urlencode($key) . "=" . urlencode($value);
    }
    $i++;
}

$queryString = rtrim($queryString, '&');
$vnpSecureHash = hash_hmac('sha512', $hashData, trim($vnp_HashSecret));

echo "=== HASH CALCULATION ===\n";
echo "Hash Data:\n{$hashData}\n\n";
echo "Computed SecureHash:\n{$vnpSecureHash}\n\n";

$finalUrl = $vnp_Url . "?" . $queryString . "&vnp_SecureHash=" . $vnpSecureHash;

echo "=== FINAL VNPAY URL ===\n";
echo substr($finalUrl, 0, 100) . "...\n\n";
echo "Full length: " . strlen($finalUrl) . " characters\n\n";

// Verify hash components
echo "=== VERIFICATION ===\n";
echo "Merchant Code in URL: " . (strpos($finalUrl, $vnp_TmnCode) !== false ? "✓ FOUND" : "✗ NOT FOUND") . "\n";
echo "Return URL in URL: " . (strpos($finalUrl, urlencode($vnp_ReturnUrl)) !== false ? "✓ FOUND" : "✗ NOT FOUND") . "\n";
echo "Hash Secret is: " . (strlen($vnp_HashSecret) . " chars") . "\n";
?>
