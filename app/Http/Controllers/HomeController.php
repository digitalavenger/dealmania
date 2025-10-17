<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use App\Models\Category;
use App\Models\Comment;
use App\Models\PageView;
use App\Models\Rating;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function product_deatils(Request $request){
       $product=Product::with('store')->where('url' , $request->title )->first();
        
       
        $pageView = PageView::firstOrCreate(['page' => $product->id]);
        $pageView->count++;
        $pageView->save();
        
        $session_id = Session::getId();
        
       
    return view('product-description')->with(compact('product'));
    }
    
    
    
      public function rating(Request $request){
          
          $session_id = Session::getId();
          
            $existsrating =  Rating::where('session_id' ,$session_id)->where('product_id', $request->product_id)->first();
        
         if($existsrating){
             
             $existsrating->rating =  $request->input('rating');
             $existsrating->update();
             
         }else{
                $rating = new Rating;
                $rating->product_id = $request->input('product_id');
                $rating->session_id = Session::getId();
                $rating->rating = $request->input('rating');
                $rating->save();
         }
      
    
        return response()->json(['count' => $count]);
    }

        
     
    
    
    
    
      public function store_name(Request $request){
          
         
        $h=Store::where('url' , $request->name)->first();
    
        $data=Product::with('store')->where('store_id' ,$h->id)->get();
    
        return view('stores')->with(compact('data'));
    }
    
      public function category_name(Request $request){
          
        $category=Category::where('url' ,$request->name)->first();

        $data=Product::with('store')->where('category_id' ,$category->id)->get();
    
        return view('stores')->with(compact('data'));
    }
     public function comment(Request $request){
          $this->validate($request, [
              'name' => 'required',
              'email' => 'required',
              'message' => 'required',
              'g-recaptcha-response' => 'required',
              ]);
              
        $comment = new Comment;
	   $comment->product_id = $request->id;
	   $comment->name = $request->name;
	   $comment->email = $request->email;
	    $comment->message = $request->message;
	    $comment->save();
        return redirect()->back()->with(['message'=>'Comment sent Successfully !!']);
    
     }
     
     
     public function hot_deal(){
    return view('hot');
    }
     
     
    
}
