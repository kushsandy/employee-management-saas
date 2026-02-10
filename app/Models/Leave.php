<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Leave extends Model
{
    protected $fillable = [
        'company_id',
        'employee_id',
        'leave_type',
        'start_date',
        'end_date',
        'reason',
        'status',
    ];

    protected static function booted()
    {
        static::addGlobalScope('company', function (Builder $builder) {
            if (auth()->check()) {
                $builder->where('company_id', auth()->user()->company_id);
            }
        });
    }

    public function employee()
{
    return $this->belongsTo(Employee::class)
        ->withoutGlobalScopes();
}


    public function getTotalDaysAttribute()
    {
        return now()->parse($this->start_date)
            ->diffInDays(now()->parse($this->end_date)) + 1;
    }
}
