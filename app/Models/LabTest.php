<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    use HasFactory;

    // Optional: specify table if not plural
    protected $table = 'lab_tests';

    // Add fillable fields if needed
    protected $fillable = ['name', 'description', 'price'];
}
