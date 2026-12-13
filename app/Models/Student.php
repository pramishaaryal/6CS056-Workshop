<?php

namespace App\Models;

use App\Models\Concerns\ResetsAutoIncrementWhenEmpty;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use ResetsAutoIncrementWhenEmpty;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
    ];
}