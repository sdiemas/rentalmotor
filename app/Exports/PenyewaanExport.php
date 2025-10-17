<?php

namespace App\Exports;

use App\Models\Penyewaan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PenyewaanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Penyewaan::with(['motor','penyewa'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Sewa ID','Penyewa','Motor','Mulai','Selesai','Durasi (hari)',
            'Harga/Hari','Total','Status'
        ];
    }

    public function map($s): array
    {
        return [
            $s->sewa_id,
            optional($s->penyewa)->name,
            optional($s->motor)->merk.' '.optional($s->motor)->model,
            $s->tanggal_mulai,
            $s->tanggal_selesai,
            (int) $s->lama_hari,
            (float) $s->harga_harian,
            (float) $s->total_biaya,
            $s->status,
        ];
    }
}
