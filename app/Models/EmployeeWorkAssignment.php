<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeWorkAssignment extends Model
{
    use HasFactory;

    protected $table = 'employee_work_assignments';

    protected $fillable = [
        'employee_id',
        'work_section_id',
        'shift_id',
        'assignment_date',
        'assigned_by',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'employee_id' => 'integer',
            'work_section_id' => 'integer',
            'shift_id' => 'integer',
            'assigned_by' => 'integer',
            'assignment_date' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function workSection(): BelongsTo
    {
        return $this->belongsTo(WorkSection::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}

