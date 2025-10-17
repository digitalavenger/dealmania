<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'url', 'discount_price', 'percentage', 'redirect_url', 'main_price', 'product_desc', 'product_details', 'image_url', 'store_id', 'category_id', 'metaTitle', 'metaDescription', 'disclaimer', 'image', 's_desc'];
    
    public function store(){
    return $this->belongsTo(Store::class);
   }
   
     public function category(){
    return $this->belongsTo(Store::class);
   }
   
    public function view(){
    return $this->belongsTo(PageView::class);
   }
   
   
}
