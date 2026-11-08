<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeFace extends Model
{
    use HasFactory;

    protected $table = 'employee_faces';

    protected $fillable = [
        'employee_id',
        'face_encoding',
        'photo_path',
        'is_active',
        'registered_at',
    ];

    protected $casts = [
        'face_encoding' => 'array',
        'is_active' => 'boolean',
        'registered_at' => 'datetime',
    ];

    /**
     * Relasi ke karyawan.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    /**
     * Apakah wajah aktif?
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Aktifkan wajah.
     */
    public function activate(): void
    {
        $this->update([
            'is_active' => true,
        ]);
    }

    /**
     * Nonaktifkan wajah.
     */
    public function deactivate(): void
    {
        $this->update([
            'is_active' => false,
        ]);
    }
}
