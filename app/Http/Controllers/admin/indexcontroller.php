<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Indexbanner;
use App\Models\Indexfooter;
use Illuminate\Http\Request;

class indexcontroller extends Controller
{
    public function add_Banner(){
        return view('admin.index.banner.banner');
    }
    public function add_Banner_submit(Request $request){
     
        $data=new Indexbanner;
        
        $file = $request->file('image');
        $fileFirstName = $file->getClientOriginalName();
        $filename = time() ."-". $fileFirstName;
        $file->move(public_path('index/banner'), $filename );
        $data->image=$filename;
        
        $data->save();
        return redirect('/admin/banner-table')->with('message','Banner add Successfully 👋');
       }




       public function Banner_table(){
         $data=Indexbanner::get();
         return view('admin.index.banner.banner-table')->with(compact('data'));
       }

       public function Banner_delete($id){
        $data=Indexbanner::find($id);
        $data->delete();
       return redirect()->back()->with('remove','Banner Delete Successfully 💀' );
       }

       public function Banner_edit($id){
        $find=Indexbanner::find($id);
        return view('admin.index.banner.banner')->with(compact('find'));
       }

       public function Banner_update($id ,Request $request){
        $data=Indexbanner::find($id);
      
        if($request->hasfile('image')) {
            $file = $request->file('image');
            $fileFirstName = $file->getClientOriginalName();
            $filename = time() ."-". $fileFirstName;
            $file->move(public_path('index/banner'), $filename );
            $data->image = $filename;
            
     }

     $data->save();
     return redirect('/admin/banner-table')->with('edit','Banner Update Successfully ✍🏿 ');

       }

       public function add_footer(){
        return view('admin.index.footer.footer');
    }
    public function add_footer_submit(Request $request){
        $data =new Indexfooter;
        $data->title1=$request->title1;
        $data->title2=$request->title2;
        $data->desc=$request->desc;
        $data->save();
        return redirect()->back();
    }
    
     public function edit_footer_submit(Request $request){
         
        
        $data=Indexfooter::find($request->id);
        
        $data->title1=$request->title1;
        $data->title2=$request->title2;
        $data->desc=$request->desc;
        $data->save();
        return redirect()->back();
    }
}
