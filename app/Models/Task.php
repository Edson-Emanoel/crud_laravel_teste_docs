<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Proteção contra Mass Assignment. Sem isso, o create() falha.
    protected $fillable = [
        'name', 
        'category', 
        'status'
    ];
}