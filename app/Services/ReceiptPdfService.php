<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreSetting;

class ReceiptPdfService
{
    public function generate(Order $order): string
    {
        $order->loadMissing(['items', 'customer', 'user']);
        $store = StoreSetting::getAllMap();
        $storeName = $store['store_name'] ?? 'Toko Firman';
        $storeAddress = $store['address'] ?? 'Labuhan Ratu, Kec. Kedaton, Bandar Lampung';
        $storePhone = $store['whatsapp'] ?? '6282280666436';

        $lines = [
            'NAIKOMZET - SMART CASHIER',
            strtoupper($storeName),
            $this->wrapText($storeAddress, 42)[0] ?? $storeAddress,
            'Telp/WA: +' . $storePhone,
            str_repeat('=', 44),
            'No. Transaksi : ' . $order->order_code,
            'Tanggal       : ' . $order->created_at->format('d/m/Y H:i'),
            'Kasir         : ' . ($order->user?->name ?? 'Admin'),
            'Pelanggan     : ' . ($order->customer_name ?: 'Pelanggan Umum'),
            'Metode Bayar  : ' . strtoupper($order->payment_method ?? 'cash'),
            'Status        : ' . strtoupper($order->status),
            str_repeat('-', 44),
        ];

        foreach ($order->items as $item) {
            $lines[] = substr($item->product_name, 0, 44);
            $qtyLine = sprintf(
                '  %dx @ Rp %s',
                $item->quantity,
                number_format($item->unit_price, 0, ',', '.')
            );
            $subStr = 'Rp ' . number_format($item->subtotal, 0, ',', '.');
            $space = max(1, 44 - strlen($qtyLine) - strlen($subStr));
            $lines[] = $qtyLine . str_repeat(' ', $space) . $subStr;
        }

        $lines[] = str_repeat('-', 44);
        $lines[] = $this->formatPair('Subtotal', 'Rp ' . number_format($order->subtotal_amount ?: $order->total_amount, 0, ',', '.'));
        if ($order->discount_amount > 0) {
            $lines[] = $this->formatPair('Diskon', '- Rp ' . number_format($order->discount_amount, 0, ',', '.'));
        }
        $lines[] = $this->formatPair('TOTAL BAYAR', 'Rp ' . number_format($order->total_amount, 0, ',', '.'));
        $lines[] = $this->formatPair('Diterima', 'Rp ' . number_format($order->payment_received ?: $order->total_amount, 0, ',', '.'));
        $lines[] = $this->formatPair('Kembalian', 'Rp ' . number_format($order->change_amount, 0, ',', '.'));
        $lines[] = str_repeat('=', 44);
        $lines[] = 'Terima kasih telah berbelanja di ' . $storeName . '!';

        return $this->buildSimplePdf($lines);
    }

    private function formatPair(string $left, string $right): string
    {
        $space = max(1, 44 - strlen($left) - strlen($right));
        return $left . str_repeat(' ', $space) . $right;
    }

    private function wrapText(string $text, int $width): array
    {
        return explode("\n", wordwrap($text, $width, "\n", true));
    }

    private function buildSimplePdf(array $lines): string
    {
        $y = 770;
        $stream = "BT\n/F1 10 Tf\n";
        foreach ($lines as $line) {
            $safe = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $stream .= sprintf("40 %d Td (%s) Tj\n", $y, $safe);
            $y = -14; // relative Td after first? Wait: Td is relative after first, so use Tm!
        }

        // Rebuild using absolute Tm so every line position is exact
        $stream = "BT\n/F1 10 Tf\n";
        $posY = 780;
        foreach ($lines as $line) {
            if ($posY < 40) {
                break;
            }
            $safe = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $stream .= sprintf("1 0 0 1 40 %d Tm (%s) Tj\n", $posY, $safe);
            $posY -= 14;
        }
        $stream .= "ET\n";

        $objects = [];
        $objects[] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
        $objects[] = "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n";
        $objects[] = "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 360 820] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n";
        $objects[] = "4 0 obj << /Length " . strlen($stream) . " >> stream\n" . $stream . "endstream\nendobj\n";
        $objects[] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Courier >> endobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

        return $pdf;
    }
}
