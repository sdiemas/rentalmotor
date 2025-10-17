<?php

namespace App\Exports;

use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PemilikBagiHasilExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected int $ownerId;
    protected ?string $from;
    protected ?string $to;

    public function __construct(int $ownerId, ?string $from = null, ?string $to = null)
    {
        $this->ownerId = $ownerId;
        $this->from    = $from;
        $this->to      = $to;
    }

    public function collection()
    {
        $q = Pembayaran::with(['penyewaan.motor','penyewaan.penyewa'])
            ->where('status','paid')
            ->whereHas('penyewaan.motor', fn($mq) => $mq->where('users_id', $this->ownerId));

        if ($this->from) $q->whereDate('paid_at', '>=', $this->from);
        if ($this->to)   $q->whereDate('paid_at', '<=', $this->to);

        return $q->orderBy('paid_at')->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Bayar',
            'ID Pembayaran',
            'ID Sewa',
            'Motor',
            'Penyewa',
            'Nominal (Gross)',
            'Admin 30%',
            'Pemilik 70%',
        ];
    }

    public function map($row): array
    {
        return [
            optional($row->paid_at)->format('Y-m-d H:i'),
            $row->pembayaran_id,
            $row->sewa_id,
            ($row->penyewaan->motor->merk ?? '-') . ' ' . ($row->penyewaan->motor->model ?? ''),
            $row->penyewaan->penyewa->name ?? '-',
            (float) $row->amount,
            (float) $row->admin_share,
            (float) $row->pemilik_share,
        ];
    }
}
