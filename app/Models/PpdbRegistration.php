<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'registration_number',
        'full_name',
        'nisn',
        'nik',
        'gender',
        'birth_place',
        'birth_date',
        'religion',
        'address',
        'school_origin',
        'program_choice',
        'parent_name',
        'parent_phone',
        'parent_job',
        'parent_address',
        'file_kk',
        'file_akta',
        'file_raport',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function period()
    {
        return $this->belongsTo(PpdbPeriod::class, 'period_id');
    }

    public static function generateRegistrationNumber(int $year): string
    {
        $prefix = "PPDB-{$year}-";
        $last = self::where('registration_number', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $num = (int) substr($last->registration_number, strlen($prefix)) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
