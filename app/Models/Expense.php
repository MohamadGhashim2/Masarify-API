<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    // أضف هذا السطر للسماح بإدخال هذه البيانات
    protected $fillable = [
        'user_id',
        'title',
        'amount',
        'category',
        'entry_date',
        'image', 
    ];
}