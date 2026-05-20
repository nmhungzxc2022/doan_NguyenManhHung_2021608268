<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Create payment and redirect to VNPay
     */
    public function create(Request $request, Course $course)
    {
        $request->validate([
            'terms' => 'required',
            'payment_method' => 'required|in:vnpay'
        ]);

        $existingOrder = Order::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->first();

        if ($existingOrder) {
            return redirect()->route('lessons.index', $course->id)
                ->with('success', 'Bạn đã mua khóa học này rồi!');
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'total_price' => $course->price,
            'status' => 'pending',
        ]);

        return $this->redirectToVNPay($order, $course);
    }

    /**
     * Redirect to VNPay payment
     */
    private function redirectToVNPay(Order $order, Course $course)
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        $vnp_TmnCode = "HVFHTIKH";
        $vnp_HashSecret = "4PMI924MWLJ59D53UXMFM5SR72WFEJ29";
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_ReturnUrl = "http://127.0.0.1:8000/payment/vnpay-return";

        $vnp_Amount = intval($order->total_price * 100);
        $vnp_CreateDate = date('YmdHis');
        $vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes'));
        $vnp_TxnRef = $order->id . '_' . time();
        $vnp_OrderInfo = 'Thanh toan don hang ' . $order->id;
        $vnp_IpAddr = '127.0.0.1';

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

        ksort($inputData);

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
        $vnp_Url = $vnp_Url . "?" . $queryString . "&vnp_SecureHash=" . $vnpSecureHash;

        Log::info('VNPay Payment URL', [
            'order_id' => $order->id,
            'amount' => $vnp_Amount,
            'return_url' => $vnp_ReturnUrl,
            'ip_addr' => $vnp_IpAddr
        ]);

        return redirect()->away($vnp_Url);
    }

    /**
     * Handle VNPay return
     */
    public function return(Request $request)
    {
        $vnp_HashSecret = "4PMI924MWLJ59D53UXMFM5SR72WFEJ29";
        $vnp_SecureHash = $request->input('vnp_SecureHash');
        $vnp_ResponseCode = $request->input('vnp_ResponseCode');
        $vnp_TxnRef = $request->input('vnp_TxnRef');

        $inputData = $request->all();

        $vnp_Params = array();
        foreach ($inputData as $key => $value) {
            if (substr($key, 0, 4) == "vnp_" && $key != "vnp_SecureHash") {
                $vnp_Params[$key] = $value;
            }
        }

        ksort($vnp_Params);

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

        $secureHash = hash_hmac('sha512', $hashData, trim($vnp_HashSecret));

        if ($secureHash !== $vnp_SecureHash) {
            Log::error('Hash verification failed', ['vnp_TxnRef' => $vnp_TxnRef]);
            return redirect()->route('payment.error')
                ->with('error', 'Xác thực chữ ký không thành công!');
        }

        $txnRefParts = explode('_', $vnp_TxnRef);
        $orderId = $txnRefParts[0] ?? null;

        if (!$orderId) {
            Log::error('Order ID extraction failed', ['vnp_TxnRef' => $vnp_TxnRef]);
            return redirect()->route('payment.error')
                ->with('error', 'Không tìm thấy đơn hàng!');
        }

        $order = Order::find($orderId);
        if (!$order) {
            Log::error('Order not found', ['order_id' => $orderId]);
            return redirect()->route('payment.error', $orderId)
                ->with('error', 'Đơn hàng không tồn tại!');
        }

        if ($vnp_ResponseCode == '00') {
            // Update order status
            $order->update(['status' => 'completed']);

            // Create order item
            $existingItem = OrderItem::where('order_id', $order->id)
                ->where('course_id', $order->course_id)
                ->first();

            if (!$existingItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'course_id' => $order->course_id,
                    'quantity' => 1,
                    'unit_price' => $order->course->price,
                    'total_price' => $order->total_price,
                ]);
            }

            // Create invoice
            $customer = $order->user;
            $invoice = Invoice::create([
                'order_id' => $order->id,
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'user_name' => $customer->name,
                'user_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'customer_address' => $customer->address,
                'course_title' => $order->course->title,
                'course_price' => $order->course->price,
                'total_amount' => $order->total_price,
                'status' => 'paid',
                'issued_at' => now(),
                'paid_at' => now(),
                'due_at' => now()->addYear(),
                'payment_bank' => 'NCB',
                'payment_card_number' => '9704198526191432198',
                'payment_card_holder' => 'NGUYEN VAN A',
                'payment_card_expiry' => '07/15',
                'payment_otp' => '123456',
            ]);

            Log::info('Payment success', [
                'order_id' => $orderId,
                'invoice_id' => $invoice->id
            ]);

            session(['payment_order_id' => $order->id]);

            return redirect()->route('payment.success', $order->id)
                ->with('success', 'Thanh toán thành công!');
        } else {
            $order->update(['status' => 'failed']);

            Log::warning('Payment failed', [
                'order_id' => $orderId,
                'response_code' => $vnp_ResponseCode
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
        $sessionOrderId = session('payment_order_id');
        
        if ($sessionOrderId && $sessionOrderId == $order->id) {
            $invoice = $order->invoice;
            return view('payment.success', compact('order', 'invoice'));
        }
        
        if (auth()->check() && $order->user_id === auth()->id()) {
            $invoice = $order->invoice;
            return view('payment.success', compact('order', 'invoice'));
        }
        
        abort(403);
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
}

