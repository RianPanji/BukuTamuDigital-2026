<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'guest_name',
        'guest_institution',
        'guest_phone',
        'guest_email',
        'guest_address',

        // sekarang department/employee bisa null (kamu lagi hapus dari form)
        'department_id',
        'employee_id',

        'purpose',
        'photo_path',
        'signature_path',

        'status',

        'processed_by',
        'processed_at',
        'admin_note',

        'finished_at',

        // ✅ JAM MASUK/KELUAR
        'check_in_at',
        'check_out_at',
    ];

    protected $casts = [
        'processed_at'  => 'datetime',
        'finished_at'   => 'datetime',
        'check_in_at'   => 'datetime',
        'check_out_at'  => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function statusLogs()
    {
        return $this->hasMany(VisitStatusLog::class);
    }
}
