<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $table = 'leave_balances';

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'quota',
        'used',
        'remaining',
    ];

    protected $casts = [
        'year'      => 'integer',
        'quota'     => 'integer',
        'used'      => 'integer',
        'remaining' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(
            LeaveType::class,
            'leave_type_id'
        );
    }

    /**
     * Kurangi sisa cuti setelah pengajuan disetujui.
     */
    public function deduct(int $days): void
    {
        $this->used += $days;
        $this->remaining = max(
            0,
            $this->quota - $this->used
        );

        $this->save();
    }
}
