<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'sub_heading',
        'location',
        'program_date',
        'description',
    ];

    protected $casts = [
        'program_date' => 'date',
    ];
}
