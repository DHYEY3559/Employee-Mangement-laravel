<?php

namespace App\Models;

use App\Http\Enums\EmployeeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'department',
        'position',
        'joining_date',
        'employment_status',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'employment_status' => EmployeeStatus::class,
    ];

}
