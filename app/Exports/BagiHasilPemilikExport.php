<?php

namespace App\Exports;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BagiHasilPemilikExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private int $pemilikId,
        private ?string $from = null,
        private ?string $to   = null
    ) {}

    public function collection()
    {
        return Pembayaran::with(['penyewaan.motor'])
            ->where('pemilik_share', '>', 0)
            ->whereHas('penyewaan.motor', function ($q) {
                $q->where('users_id', $this->pemilikId);
            })
            ->when($this->from, fn($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to,   fn($q) => $q->whereDate('created_at', '<=', $this->to))
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'ID Sewa',
            'Motor',
            'No. Polisi',
            'Metode',
            'Total Bayar',
            'Bagian Pemilik (70%)',
            'Bagian Admin (30%)',
            'Status',
        ];
    }

    public function map($pembayaran): array
    {
        $motor = optional(optional($pembayaran->penyewaan)->motor);
        return [
            $pembayaran->created_at?->format('d/m/Y'),
            $pembayaran->sewa_id,
            trim(($motor->merk ?? '').' '.($motor->model ?? '')),
            $motor->no_polisi ?? '-',
            strtoupper($pembayaran->method),
            (int) $pembayaran->amount,
            (int) $pembayaran->pemilik_share,
            (int) $pembayaran->admin_share,
            strtoupper($pembayaran->status),
        ];
    }
}
