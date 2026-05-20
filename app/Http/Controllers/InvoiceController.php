<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class InvoiceController extends Controller
{
    /**
     * Danh sách tất cả hóa đơn của người dùng hiện tại.
     */
    public function index(): View
    {
        $invoices = Invoice::whereHas('order', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->orderBy('issued_at', 'desc')
        ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Xem chi tiết hóa đơn.
     */
    public function show(Invoice $invoice): View
    {
        // Kiểm tra quyền: người dùng chỉ có thể xem hóa đơn của mình
        if ($invoice->order->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Tải hóa đơn dưới dạng PDF.
     */
    public function downloadPdf(Invoice $invoice): Response
    {
        // Kiểm tra quyền: người dùng chỉ có thể tải hóa đơn của mình
        if ($invoice->order->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền tải hóa đơn này.');
        }

        $pdf = PDF::loadView('invoices.pdf', compact('invoice'))
            ->setPaper('a4')
            ->setOption('margin-top', 0)
            ->setOption('margin-right', 0)
            ->setOption('margin-bottom', 0)
            ->setOption('margin-left', 0);

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
