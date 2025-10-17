<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indexfooter extends Model
{
    use HasFactory;
    protected $table="indexfooters";
    protected $fillable = [
        'title1',
        'desc',
        'title2'
       
        
    ];
}
