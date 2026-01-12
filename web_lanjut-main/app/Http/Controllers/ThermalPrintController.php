<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

// Include TCPDF manually
require_once(base_path('vendor/tecnickcom/tcpdf/tcpdf.php'));

class ThermalPrintController extends Controller
{
    public function printInvoice($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);
        
        // Create new PDF document dengan ukuran custom 58mm
        $pdf = new \TCPDF('P', 'mm', array(58, 200), true, 'UTF-8', false);
        
        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        
        // Set margins
        $pdf->SetMargins(2, 2, 2);
        $pdf->SetAutoPageBreak(true, 2);
        
        $pdf->AddPage();
        
        // Set font
        $pdf->SetFont('helvetica', 'B', 10);
        
        // Header Toko
        $pdf->Cell(0, 4, 'TOKO ANDA', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 3, 'Jl. Alamat Toko No. 123', 0, 1, 'C');
        $pdf->Cell(0, 3, 'Telp: 08123456789', 0, 1, 'C');
        $pdf->Ln(2);
        
        // Garis pemisah
        $pdf->Line(2, $pdf->GetY(), 56, $pdf->GetY());
        $pdf->Ln(2);
        
        // Info Invoice
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(25, 4, 'INVOICE', 0, 0);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 4, ': #' . str_pad($order->id, 6, '0', STR_PAD_LEFT), 0, 1);
        
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(25, 4, 'TANGGAL', 0, 0);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 4, ': ' . $order->created_at->format('d/m/Y H:i'), 0, 1);
        
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(25, 4, 'KASIR', 0, 0);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 4, ': ' . ($order->user->name ?? 'Customer'), 0, 1);
        
        $pdf->Ln(2);
        $pdf->Line(2, $pdf->GetY(), 56, $pdf->GetY());
        $pdf->Ln(2);
        
        // Info Customer
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(0, 4, 'PENERIMA:', 0, 1);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 4, $order->recipient_name, 0, 1);
        
        // Handle alamat yang panjang
        $shippingAddress = $order->shipping_address;
        $addressLines = wordwrap($shippingAddress, 40, "\n", true);
        $lines = explode("\n", $addressLines);
        foreach ($lines as $line) {
            $pdf->Cell(0, 4, $line, 0, 1);
        }
        
        if ($order->phone) {
            $pdf->Cell(0, 4, 'Telp: ' . $order->phone, 0, 1);
        }
        
        $pdf->Ln(2);
        $pdf->Line(2, $pdf->GetY(), 56, $pdf->GetY());
        $pdf->Ln(2);
        
        // Header Tabel Items
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(22, 4, 'PRODUK', 0, 0);
        $pdf->Cell(8, 4, 'QTY', 0, 0, 'C');
        $pdf->Cell(12, 4, 'HARGA', 0, 0, 'R');
        $pdf->Cell(14, 4, 'TOTAL', 0, 1, 'R');
        $pdf->Line(2, $pdf->GetY(), 56, $pdf->GetY());
        $pdf->Ln(1);
        
        // Items
        $pdf->SetFont('helvetica', '', 7);
        foreach ($order->items as $item) {
            // Nama produk (dipotong jika terlalu panjang)
            $productName = $item->nama;
            if (strlen($productName) > 18) {
                $productName = substr($productName, 0, 18) . '...';
            }
            
            $pdf->Cell(22, 4, $productName, 0, 0);
            $pdf->Cell(8, 4, $item->qty, 0, 0, 'C');
            $pdf->Cell(12, 4, number_format($item->subtotal / $item->qty, 0, ',', '.'), 0, 0, 'R');
            $pdf->Cell(14, 4, number_format($item->subtotal, 0, ',', '.'), 0, 1, 'R');
        }
        
        $pdf->Ln(2);
        $pdf->Line(2, $pdf->GetY(), 56, $pdf->GetY());
        $pdf->Ln(2);
        
        // Total
        $subtotal = $order->items->sum('subtotal');
        $shippingCost = $order->shipping_method === 'pickup' ? 0 : 
                       ($order->shipping_method === 'express' ? 50000 : 20000);
        
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(35, 4, 'Subtotal:', 0, 0, 'R');
        $pdf->Cell(0, 4, 'Rp' . number_format($subtotal, 0, ',', '.'), 0, 1, 'R');
        
        $pdf->Cell(35, 4, 'Ongkir:', 0, 0, 'R');
        $pdf->Cell(0, 4, $shippingCost == 0 ? 'GRATIS' : 'Rp' . number_format($shippingCost, 0, ',', '.'), 0, 1, 'R');
        
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->Cell(35, 5, 'TOTAL:', 0, 0, 'R');
        $pdf->Cell(0, 5, 'Rp' . number_format($order->total, 0, ',', '.'), 0, 1, 'R');
        
        $pdf->Ln(3);
        $pdf->Line(2, $pdf->GetY(), 56, $pdf->GetY());
        $pdf->Ln(3);
        
        // Pembayaran
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(0, 4, 'PEMBAYARAN:', 0, 1);
        $pdf->SetFont('helvetica', '', 8);
        $paymentMethod = $order->payment_method === 'cash' ? 'TUNAI' :
                        ($order->payment_method === 'mock_card' ? 'KARTU' : 'TRANSFER');
        $pdf->Cell(0, 4, $paymentMethod, 0, 1);
        
        $pdf->Ln(3);
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(0, 4, 'TERIMA KASIH', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 7);
        $pdf->Cell(0, 3, 'Barang yang sudah dibeli tidak dapat ditukar/dikembalikan', 0, 1, 'C');
        
        // Output PDF
        $pdf->Output('invoice_' . $order->id . '.pdf', 'I');
        
        exit;
    }

    public function printDirect($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);
        
        $content = $this->generateThermalContent($order);
        
        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Length', strlen($content));
    }
    
    private function generateThermalContent($order)
    {
        $content = "";
        
        // ESC/POS Commands
        $init = chr(27)."@"; // Initialize printer
        $center = chr(27)."a".chr(1); // Center align
        $left = chr(27)."a".chr(0); // Left align
        $boldOn = chr(27)."E".chr(1); // Bold on
        $boldOff = chr(27)."E".chr(0); // Bold off
        $cut = chr(29)."V".chr(65).chr(0); // Partial cut
        
        // Header
        $content .= $init;
        $content .= $center . $boldOn . "TOKO ANDA\n" . $boldOff;
        $content .= $center . "Jl. Alamat Toko No. 123\n";
        $content .= $center . "Telp: 08123456789\n";
        $content .= "==============================\n";
        
        // Invoice Info
        $content .= $left . $boldOn . "INVOICE    : #" . str_pad($order->id, 6, '0', STR_PAD_LEFT) . "\n";
        $content .= "TANGGAL   : " . $order->created_at->format('d/m/Y H:i') . "\n";
        $content .= "KASIR     : " . ($order->user->name ?? 'Customer') . "\n" . $boldOff;
        $content .= "==============================\n";
        
        // Customer Info
        $content .= $boldOn . "PENERIMA:\n" . $boldOff;
        $content .= $order->recipient_name . "\n";
        
        // Handle alamat panjang
        $addressLines = wordwrap($order->shipping_address, 32, "\n");
        $content .= $addressLines . "\n";
        
        if ($order->phone) {
            $content .= "Telp: " . $order->phone . "\n";
        }
        $content .= "==============================\n";
        
        // Items Header
        $content .= $boldOn . str_pad("PRODUK", 18) . str_pad("QTY", 4, ' ', STR_PAD_LEFT) 
                  . str_pad("HARGA", 10, ' ', STR_PAD_LEFT) . "\n" . $boldOff;
        $content .= "------------------------------\n";
        
        // Items
        foreach ($order->items as $item) {
            $productName = $item->nama;
            if (strlen($productName) > 18) {
                $productName = substr($productName, 0, 18);
            }
            
            $content .= str_pad($productName, 18);
            $content .= str_pad($item->qty, 4, ' ', STR_PAD_LEFT);
            $content .= str_pad(number_format($item->subtotal / $item->qty, 0, ',', '.'), 10, ' ', STR_PAD_LEFT);
            $content .= "\n";
            
            // Subtotal per item
            $content .= str_pad("", 18) . str_pad("", 4) 
                      . str_pad(number_format($item->subtotal, 0, ',', '.'), 10, ' ', STR_PAD_LEFT) . "\n";
        }
        
        $content .= "==============================\n";
        
        // Totals
        $subtotal = $order->items->sum('subtotal');
        $shippingCost = $order->shipping_method === 'pickup' ? 0 : 
                       ($order->shipping_method === 'express' ? 50000 : 20000);
        
        $content .= str_pad("Subtotal:", 23, ' ', STR_PAD_LEFT) 
                  . str_pad(number_format($subtotal, 0, ',', '.'), 9, ' ', STR_PAD_LEFT) . "\n";
        $content .= str_pad("Ongkir:", 23, ' ', STR_PAD_LEFT) 
                  . str_pad($shippingCost == 0 ? 'GRATIS' : number_format($shippingCost, 0, ',', '.'), 9, ' ', STR_PAD_LEFT) . "\n";
        $content .= $boldOn . str_pad("TOTAL:", 23, ' ', STR_PAD_LEFT) 
                  . str_pad(number_format($order->total, 0, ',', '.'), 9, ' ', STR_PAD_LEFT) . "\n" . $boldOff;
        
        $content .= "==============================\n";
        
        // Payment Method
        $content .= $boldOn . "PEMBAYARAN: " . $boldOff;
        $content .= ($order->payment_method === 'cash' ? 'TUNAI' : 
                    ($order->payment_method === 'mock_card' ? 'KARTU' : 'TRANSFER')) . "\n";
        
        $content .= "\n";
        $content .= $center . $boldOn . "TERIMA KASIH\n" . $boldOff;
        $content .= $center . "Barang sudah dibeli\n";
        $content .= $center . "tidak dapat ditukar\n";
        
        // Cut paper
        $content .= "\n\n\n" . $cut;
        
        return $content;
    }

    // ALTERNATIF: Simple HTML Thermal Print
    public function printThermalHtml($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);
        
        return view('prints.thermal', compact('order'));
    }
}