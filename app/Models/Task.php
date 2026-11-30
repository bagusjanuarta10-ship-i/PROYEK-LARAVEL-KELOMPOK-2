<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    public const STATUSES = [
        'Belum dikerjakan',
        'Sedang dikerjakan',
        'Selesai',
    ];

    protected $fillable = [
        'judul',
        'mata_kuliah',
        'tenggat',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tenggat' => 'date',
        ];
    }
}
