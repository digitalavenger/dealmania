<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Store;
use Illuminate\Support\Str;
use Carbon\Carbon;


class ProductImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $storeIds = Store::pluck("id", "url")->toArray();
        $categoryIds = Category::pluck("id", "url")->toArray();

        $currentDateTime = Carbon::now('Asia/Kolkata');
        $formattedDateTime = $currentDateTime->format('Y-m-d\TH:i');
        
        return new Product([
            'title' => $row['product_name'],
            'url' => Str::slug($row['product_name']),
            'discount_price' => $row['price'],
            'percentage' => preg_replace('/[^0-9]/', '', $row['discount_percentage']),
            'redirect_url' => $row['product_url'],
            'main_price' =>$row['mrp_price'],
            'product_desc' => $row['about_this_item'],
            'image_url' => $row['image_url'],
            'store_id' => isset($storeIds[Str::slug($row['store_name'])])? $storeIds[Str::slug($row['store_name'])] : null,
            'category_id' => isset($categoryIds[Str::slug($row['category'])])? $categoryIds[Str::slug($row['category'])] : null,
            'metaTitle' => $row['meta_title'],
            'metaDescription' => $row['meta_description'],
            'disclaimer' => $formattedDateTime,
            // 'disclaimer' => "",
            'image' => "",
            's_desc' => "The prices and Availability of products are provided based on the latest information available at the indicated date and time. However, they are subject to potential changes in the future.",
            'product_details' => "",

        ]);
    }
}
