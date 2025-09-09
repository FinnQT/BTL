<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'employee_code',
        'full_name',
        'dob',
        'hometown',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function user() {
        return $this->hasOne(User::class);
    }

    public function department() {
        return $this->belongsTo(Department::class);
    }
}
