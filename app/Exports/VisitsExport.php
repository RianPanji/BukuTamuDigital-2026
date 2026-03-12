<?php

namespace App\Exports;

use App\Models\Visit;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class VisitsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private string $from,
        private string $to,
        private string $status,
        private string $q
    ) {}

    public function query()
    {
        return Visit::query()
            ->with(['department', 'employee'])
            ->when($this->q !== '', function (Builder $query) {
                $q = $this->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('code', 'like', "%{$q}%")
                        ->orWhere('guest_name', 'like', "%{$q}%")
                        ->orWhere('guest_phone', 'like', "%{$q}%")
                        ->orWhere('guest_institution', 'like', "%{$q}%");
                });
            })
            ->when($this->status !== '', function (Builder $query) {
                $query->where('status', $this->status);
            })
            ->when($this->from, fn($query) => $query->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn($query) => $query->whereDate('created_at', '<=', $this->to))
            ->latest();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Tanggal Input',
            'Nama',
            'Instansi',
            'No Telepon',
            'Email',
            'Alamat',
            'Bidang/Unit',
            'Pegawai',
            'Tujuan',
            'Status',
            'Diproses Pada',
        ];
    }

    public function map($visit): array
    {
        return [
            $visit->code,
            optional($visit->created_at)->format('Y-m-d H:i:s'),
            $visit->guest_name,
            $visit->guest_institution,
            $visit->guest_phone,
            $visit->guest_email ?? '',
            $visit->guest_address ?? '',
            $visit->department?->name ?? '',
            $visit->employee?->name ?? '',
            $visit->purpose,
            $visit->status,
            $visit->processed_at ? $visit->processed_at->format('Y-m-d H:i:s') : '',
        ];
    }
}
