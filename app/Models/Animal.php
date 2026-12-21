<?php

namespace App\Models;

use Database\Factories\AnimalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    /** @use HasFactory<AnimalFactory> */
    use HasFactory;

    protected $table = 'animals';

    protected $fillable = [
        'name',
        'scientific_name',
        'description',
        'size',
        'weight',
        'visits',
        'feed_class_id',
        'category_id',
        'extinction_risk_id',
        'status_id',
    ];

    public $timestamps = false;
}
