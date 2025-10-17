<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductController extends Controller
{
   
    public function add_store(){
        return view('admin.store.add-store');
    }
    public function add_store_submit(Request $request){
         $this->validate($request ,[
            'name'=> 'required',
            'image'=>'required | mimes:jpeg,png,jpg,webp',
            ]);
     
        $data=new Store;
        $data->name=$request['name'];
        $data->url=Str::slug($request->name, '-');
        $file = $request->file('image');
            $fileFirstName = $file->getClientOriginalName();
            $filename = time() ."-". $fileFirstName;
            $file->move('store', $filename );
            $data->image = $filename;
        

        $data->save();
        return redirect('/admin/store')->with('message','Store add Successfully 👋');
       }

       public function store_table(){
         $data=Store::get();
         return view('admin.store.store')->with(compact('data'));
       }

       public function store_delete($id){
        $data=Store::find($id);
        $data->delete();
       return redirect('/admin/store')->with('remove','Store Delete Successfully 💀' );
       }

       public function store_edit($id){
        $find=Store::find($id);
        return view('admin.store.add-store')->with(compact('find'));
       }

       public function store_update($id ,Request $request){
         $this->validate($request ,[
        'name'=> 'required',
        'image'=>'mimes:jpeg,png,jpg,webp',
        ]);
            
        $data=Store::find($id);
        $data->name=$request['name'];
        $data->url=Str::slug($request->name, '-');
        if($request->hasfile('image')) {
            $file = $request->file('image');
            $fileFirstName = $file->getClientOriginalName();
            $filename = time() ."-". $fileFirstName;
            $file->move('store', $filename );
            $data->image = $filename;
            
     }

     $data->save();
     return redirect('/admin/store')->with('edit','Store Update Successfully ✍🏿 ');

       }

       public function add_product(){
        return view('admin.product.add-product');
    }   

    public function add_product_submit(Request $request){
          $this->validate($request ,[
            'title'=> 'required',
            'percentage'=> 'required',
            'main_price'=> 'required',
            'redirect_url'=> 'required',
            'image'=>'required | mimes:jpeg,png,jpg,webp',
            'discount_price'=> 'required',
            'store_id'=> 'required',
            'category_id'=> 'required',
            's_desc'=> 'required',
            'redirect_url'=> 'required',
            'product_desc'=> 'required',    
            'product_details'=> 'required',
            'product_desc'=> 'required', 
            'metaTitle'=> 'required',
            'metaDescription'=> 'required', 
             'disclaimer'=> 'required',
            ]);
     
      $data=new Product;
      $data->title=$request['title'];
      $data->store_id=$request['store_id'];
      $data->category_id=$request['category_id'];
      
          if($request->hasfile('image')) {
        $file = $request->file('image');
        $fileFirstName = $file->getClientOriginalName();
        $filename = time() ."-". $fileFirstName;
        $file->move('product', $filename );
        $data->image = $filename;
        
 }
      
      $data->url=Str::slug($request->title, '-');
      $data->percentage=$request['percentage'];
      $data->s_desc=$request['s_desc'];
      $data->main_price=$request['main_price'];
      $data->discount_price=$request['discount_price'];
      $data->redirect_url=$request['redirect_url'];
      $data->product_desc=$request['product_desc'];
      $data->product_details=$request['product_details'];
      $data->disclaimer=$request['disclaimer'];
      $data->metaTitle=$request['metaTitle'];
      $data->metaDescription=$request['metaDescription'];
      $data->save();
      return redirect('/admin/product-table')->with('message','Product add Successfully 👋');
     }

     public function product_table(){
      
      $data=Product::orderBy('id' ,'DESC')->get();
      return view('admin.product.product')->with(compact('data'));
    }

    public function product_delete($id){
      $data=Product::find($id);
      $data->delete();
     return redirect()->back()->with('remove','Product Delete Successfully 💀' );
     }

     public function product_edit($id){
      $find=Product::find($id);
      return view('admin.product.add-product')->with(compact('find'));
     }

     public function product_update($id, Request $request){
           $this->validate($request ,[
            'title'=> 'required',
            'percentage'=> 'required',
            'main_price'=> 'required',
            'redirect_url'=> 'required',
            'discount_price'=> 'required',
            'store_id'=> 'required',
            'image'=>'mimes:jpeg,png,jpg,webp',
            'category_id'=> 'required',
            's_desc'=> 'required',
            'redirect_url'=> 'required',
            'product_desc'=> 'required',    
            'product_details'=> 'required',
            'product_desc'=> 'required',
            'metaTitle'=> 'required',
            'metaDescription'=> 'required',
            'disclaimer'=> 'required',
            ]);
      $data=Product::find($id);
      $data->title=$request['title'];
      $data->url=Str::slug($request->title, '-');
      $data->store_id=$request['store_id'];
      $data->category_id=$request['category_id'];
      $data->s_desc=$request['s_desc'];
      $data->main_price=$request['main_price'];
      $data->discount_price=$request['discount_price'];
      $data->redirect_url=$request['redirect_url'];
      $data->product_desc=$request['product_desc'];
      $data->product_details=$request['product_details'];
      $data->disclaimer=$request['disclaimer'];
      $data->percentage=$request['percentage'];
      $data->metaTitle=$request['metaTitle'];
      $data->metaDescription=$request['metaDescription'];
      if($request->hasfile('image')) {
        $file = $request->file('image');
        $fileFirstName = $file->getClientOriginalName();
        $filename = time() ."-". $fileFirstName;
        $file->move('product', $filename );
        $data->image = $filename;
        
 }

      $data->save();
      return redirect('/admin/product-table')->with('message','Product Update Successfully 👋');
    
    }






    public function category(){
        return view('admin.category.category');
    }
    public function add_category(){
        return view('admin.category.add-category');
    }

    public function store_category(Request $request){
       $this->validate($request ,[
        'name'=> 'required',
        
        ]);
        $data=new Category;
        $data->name=$request['name'];
        $data->url=Str::slug($request->name, '-');
        $data->save();
        return redirect('/admin/category')->with('message','Category add Successfully 👋');
    }

    public function edit_category(Request $request){
        $find=Category::find($request->id);
        return view('admin.category.edit-category')->with(compact('find'));
    }
    public function update_category(Request $request){
      $this->validate($request ,[
        'name'=> 'required',
        
        ]);
        $data=Category::find($request->id);
        $data->name=$request['name'];
        $data->url=Str::slug($request->name, '-');
        $data->save();
        return redirect('/admin/category')->with('message','Category Edit Successfully 👋');
    }

    public function delete_category($id){
        $data=Category::find($id);
        $data->delete();
       return redirect('/admin/category')->with('remove','Category Delete Successfully 💀' );
       }
    
}
