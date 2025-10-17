<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Store;
use App\Models\Product;


class FilterController extends Controller
{
    
    public function filter(Request $request){
        $keyword = $request->input('keyword');
        $discount = $request->input('discount');
        $categories = $request->input('category' ,[]);
        $stores = $request->input('store' ,[]);

        if(!empty($keyword) && !empty($discount) && !empty($categories) && !empty($stores)){
            $allproduct = collect(); 
            foreach($categories as $category){
                foreach($stores as $store){
                    
                    $products = Product::with('store' ,'category')
                                    ->where('title','Like','%'.$keyword.'%')
                                    ->where('percentage', '>=', $discount)
                                    ->where('store_id', $store)
                                    ->where('category_id', $category)
                                    ->get();  
                    $allproduct = $allproduct->merge($products); 
                }
            }
        }else{
            
        $quer = Product::query();
        
             if (!empty($keyword)) {
                $quer->where('title', 'Like','%'.$keyword.'%');
            }
             if (!empty($discount)) {
                $quer->where('percentage', '>=', $discount);
            }
            if (!empty($categories)) {
            $quer->whereIn('category_id', $categories);
            }
        
            if (!empty($stores)) {
                $quer->whereIn('store_id', $stores);
            }
            
         $allproduct = $quer->with('store' ,'category')->latest()->get();
        }
        
    return view('filter')->with(compact('allproduct'));
    }
        
        
        
        

    public function search(Request $request){
        $sort = $request->input('search');

        $search = Product::with('category')->where('title', 'Like', '%' . $request->search . '%')
                            ->orWhere('s_desc', 'Like', '%' . $request->search . '%')
                            ->orWhere('s_desc', 'Like', '%' . $request->search . '%')
                             ->orWhere('product_desc', 'Like', '%' . $request->search . '%')
                             ->orWhere('product_details', 'Like', '%' . $request->search . '%')
                            ->get();
                                    
        return view('search')->with(compact('search' ,'sort'));
    }
}
