<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arsip extends Model
{
    use HasFactory; 
    protected $fillable = [
        'archive_code',
        'title',
        'description',
        'category',
        'upload_at',
        'file_path',
    ];
}
