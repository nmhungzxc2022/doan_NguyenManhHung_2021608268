<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Create payment and redirect to VNPay
     */
    public function create(Request $request, Course $course)
    {
        // Validate request
        $request->validate([
            'terms' => 'required',
            'payment_method' => 'required|in:vnpay'
        ]);

        // Check if user already purchased this course
        $existingOrder = Order::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->first();

        if ($existingOrder) {
            return redirect()->route('lessons.index', $course->id)
                ->with('success', 'Bạn đã mua khóa học này rồi!');
        }

        // Create order with pending status
        $order = Order::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'total_price' => $course->price,
            'status' => 'pending',
        ]);

        // Generate VNPay payment URL
        $paymentUrl = $this->generateVNPayUrl($order, $course);

        return redirect($paymentUrl);
    }

    /**
     * Generate VNPay payment URL - Chuẩn xác theo yêu cầu của VNPay
     */
    private function generateVNPayUrl(Order $order, Course $course)
    {
        // Set timezone to Vietnam (UTC+7) - IMPORTANT for VNPay
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        
        // VNPay Configuration
        $vnp_TmnCode = env('VNPAY_TMN_CODE');
        $vnp_HashSecret = env('VNPAY_HASH_SECRET');
        $vnp_Url = env('VNPAY_URL');
        $vnp_ReturnUrl = env('VNPAY_RETURN_URL');

        // Chuẩn bị dữ liệu theo tiêu chuẩn VNPay
        $vnp_Amount = intval($order->total_price * 100); // Bắt buộc là integer, nhân 100
        $vnp_CreateDate = date('YmdHis'); // Format chuẩn: YmdHis (không dấu gạch)
        $vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes')); // Hết hạn sau 15 phút
        $vnp_TxnRef = $order->id . '_' . time(); // Duy nhất, tránh trùng lặp
        
        // OrderInfo: không dấu, không ký tự đặc biệt
        $courseTitle = preg_replace('/[^a-zA-Z0-9\s]/', '', $course->title);
        $vnp_OrderInfo = 'Thanh toan don hang ' . $order->id; // Không dấu, an toàn nhất
        
        // IP Address: xử lý IPv6 localhost (::1)
        $vnp_IpAddr = $this->getClientIp();
        if ($vnp_IpAddr === '::1') {
            $vnp_IpAddr = '127.0.0.1';
        }

        // Các trường bắt buộc của VNPay
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_Command" => "pay",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_CurrCode" => "VND",
            "vnp_TxnRef" => $vnp_TxnRef,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => "billpayment",
            "vnp_Locale" => "vi",
            "vnp_ReturnUrl" => $vnp_ReturnUrl,
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_CreateDate" => $vnp_CreateDate,
            "vnp_ExpireDate" => $vnp_ExpireDate,
        );

        // Sắp xếp theo thứ tự từ điển (BẮTBUỘC)
        ksort($inputData);

        // Log tất cả tham số được build
        Log::info('VNPay Input Data After Sort', [
            'parameters' => $inputData
        ]);

        // Xây dựng chuỗi hash và query string
        // THEO CHUẨN VNPAY OFFICIAL: Cả hai đều phải urlencode key và value!
        $hashData = "";          // Để tính SecureHash
        $queryString = "";       // Để build URL
        $i = 0;

        foreach ($inputData as $key => $value) {
            // Query string: urlencode cả key và value
            $queryString .= urlencode($key) . "=" . urlencode($value) . '&';

            // Hash data: CŨNG urlencode cả key và value (Đây là sai lầm trước!)
            if ($i == 0) {
                $hashData = urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= "&" . urlencode($key) . "=" . urlencode($value);
            }
            $i++;
        }

        // Loại bỏ '&' cuối cùng của query string
        $queryString = rtrim($queryString, '&');

        // Tính toán SecureHash (SHA512 HMAC) - Trim hash secret để loại bỏ space
        $vnpSecureHash = hash_hmac('sha512', $hashData, trim($vnp_HashSecret));

        // Ghép URL thanh toán
        $vnp_Url = $vnp_Url . "?" . $queryString . "&vnp_SecureHash=" . $vnpSecureHash;

        Log::info('VNPay Payment URL Generated', [
            'order_id' => $order->id,
            'amount' => $vnp_Amount,
            'txn_ref' => $vnp_TxnRef,
            'create_date' => $vnp_CreateDate,
            'tmn_code' => $vnp_TmnCode,
            'return_url' => $vnp_ReturnUrl,
            'locale' => 'vn',
            'currency' => 'VND',
            'order_type' => 'billpayment',
            'all_params_count' => count($inputData),
            'query_string_length' => strlen($queryString),
            'secure_hash_length' => strlen($vnpSecureHash),
            'final_url_first_200_chars' => substr($vnp_Url, 0, 200)
        ]);

        return $vnp_Url;
    }

    /**
     * Handle VNPay return URL - xác thực chữ ký theo chuẩn VNPay
     */
    public function return(Request $request)
    {
        // LOG RAW REQUEST DATA
        Log::info('=== VNPay Callback Started ===', [
            'url' => $request->url(),
            'method' => $request->method(),
            'client_ip' => $request->ip()
        ]);
        
        $vnp_HashSecret = env('VNPAY_HASH_SECRET');
        
        // Check hash secret character by character
        Log::info('VNPAY_HASH_SECRET Analysis', [
            'secret' => $vnp_HashSecret,
            'length' => strlen($vnp_HashSecret),
            'trimmed_length' => strlen(trim($vnp_HashSecret)),
            'first_char_code' => ord($vnp_HashSecret[0]),
            'last_char_code' => ord($vnp_HashSecret[strlen($vnp_HashSecret)-1]),
            'has_leading_space' => ($vnp_HashSecret[0] === ' '),
            'has_trailing_space' => ($vnp_HashSecret[strlen($vnp_HashSecret)-1] === ' ')
        ]);
        
        $vnp_SecureHash = $request->input('vnp_SecureHash');
        $vnp_ResponseCode = $request->input('vnp_ResponseCode');
        $vnp_TxnRef = $request->input('vnp_TxnRef');

        // Lấy tất cả tham số từ request
        $inputData = $request->all();
        
        // Log tất cả tham số nhận được
        Log::info('VNPay Callback - All Parameters Received', [
            'all_params' => $inputData,
            'param_count' => count($inputData)
        ]);
        
        // CHỈ GIỮ LẠI CÁC THAM SỐ VNPay (bắt đầu với vnp_)
        // Loại bỏ vnp_SecureHash và các tham số không phải của VNPay
        $vnp_Params = array();
        foreach ($inputData as $key => $value) {
            if (substr($key, 0, 4) == "vnp_" && $key != "vnp_SecureHash") {
                $vnp_Params[$key] = $value;
            }
        }

        Log::info('VNPay Params After Filtering', [
            'filtered_params' => $vnp_Params,
            'filtered_count' => count($vnp_Params),
            'param_keys' => array_keys($vnp_Params)
        ]);

        // Sắp xếp theo thứ tự từ điển (BẮTBUỘC)
        ksort($vnp_Params);

        Log::info('VNPay Params After Sort', [
            'sorted_keys' => array_keys($vnp_Params)
        ]);

        // Xây dựng chuỗi hash data - VNPay gửi callback đã được Laravel decode tự động
        // Nên KHÔNG urlencode lại khi build hash data cho callback
        $hashData = "";
        $i = 0;
        foreach ($vnp_Params as $key => $value) {
            if ($i == 0) {
                $hashData = urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= "&" . urlencode($key) . "=" . urlencode($value);
            }
            $i++;
        }

        Log::info('VNPay Hash Data Built', [
            'hash_data' => $hashData,
            'hash_data_length' => strlen($hashData)
        ]);

        // Tính toán SecureHash - Trim hash secret để loại bỏ space
        $secureHash = hash_hmac('sha512', $hashData, trim($vnp_HashSecret));

        // Log để debug
        Log::info('VNPay Return Verification Complete', [
            'vnp_TxnRef' => $vnp_TxnRef,
            'vnp_ResponseCode' => $vnp_ResponseCode,
            'received_hash' => $vnp_SecureHash,
            'calculated_hash' => $secureHash,
            'hash_match' => ($secureHash === $vnp_SecureHash),
            'hash_algo' => 'sha512_hmac'
        ]);

        // Xác thực chữ ký
        if ($secureHash !== $vnp_SecureHash) {
            Log::error('VNPay Hash Verification FAILED - Signatures Do Not Match', [
                'vnp_TxnRef' => $vnp_TxnRef,
                'received_hash' => $vnp_SecureHash,
                'calculated_hash' => $secureHash,
                'hash_secret_length' => strlen($vnp_HashSecret),
                'hash_data_length' => strlen($hashData)
            ]);
            
            return redirect()->route('payment.error')
                ->with('error', 'Xác thực chữ ký không thành công!');
        }

        // Trích xuất Order ID từ TxnRef (định dạng: {order_id}_{timestamp})
        $txnRefParts = explode('_', $vnp_TxnRef);
        $orderId = $txnRefParts[0] ?? null;

        if (!$orderId) {
            Log::error('VNPay Order ID Extraction Failed', [
                'vnp_TxnRef' => $vnp_TxnRef
            ]);
            
            return redirect()->route('payment.error')
                ->with('error', 'Không tìm thấy đơn hàng!');
        }

        // Tìm đơn hàng
        $order = Order::find($orderId);
        if (!$order) {
            Log::error('VNPay Order Not Found', [
                'order_id' => $orderId
            ]);
            
            return redirect()->route('payment.error', $orderId)
                ->with('error', 'Đơn hàng không tồn tại!');
        }

        // NOTE: VNPay callback từ server-to-server không có user session
        // Hash verification đã đảm bảo security, nên không cần check authorization
        // VNPay đã verify vnp_SecureHash trước khi callback, vì vậy request đã secure
        
        // Xử lý kết quả thanh toán
        if ($vnp_ResponseCode == '00') {
            // Thanh toán thành công
            $order->update(['status' => 'completed']);
            
            Log::info('VNPay Payment Success', [
                'order_id' => $orderId,
                'amount' => $order->total_price,
                'vnp_TxnRef' => $vnp_TxnRef
            ]);
            
            return redirect()->route('payment.success', $order->id)
                ->with('success', 'Thanh toán thành công!');
        } else {
            // Thanh toán thất bại
            $order->update(['status' => 'failed']);
            
            Log::warning('VNPay Payment Failed', [
                'order_id' => $orderId,
                'response_code' => $vnp_ResponseCode,
                'vnp_TxnRef' => $vnp_TxnRef
            ]);
            
            return redirect()->route('payment.error', $order->id)
                ->with('error', 'Thanh toán thất bại. Mã lỗi: ' . $vnp_ResponseCode);
        }
    }

    /**
     * Payment success page
     */
    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.success', compact('order'));
    }

    /**
     * Payment error page
     */
    public function error(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.error', compact('order'));
    }

    /**
     * Get client IP - xử lý IPv6 localhost (::1) thành 127.0.0.1
     */
    private function getClientIp()
    {
        $ip = '';
        
        // Kiểm tra các biến server để lấy IP thực
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        } else {
            $ip = request()->ip();
        }

        // Xử lý IPv6 localhost (::1) thành 127.0.0.1
        if ($ip === '::1' || $ip === '::') {
            $ip = '127.0.0.1';
        }

        return trim($ip);
    }
}
