<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\admin;
use App\Models\Subscriber;


class DashboardController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }
    public function profile(Request $request){
        $id=Auth::guard('admin')->User()->id;
        $data=admin::where('id' ,$id)->first();
        return view('admin.profile')->with(compact('data'));
    }

    public function storeprofile(Request $request) {

        $data = admin::find($request->id);
        $data->name = $request->name;
         $data->mobile = $request->mobile;
		 if($request->hasfile('photo')) {
		        $file = $request->file('photo');
		        $fileFirstName = $file->getClientOriginalName();
		        $filename = time() ."-". $fileFirstName;
		        $file->move('admin/photo/', $filename );
		        $data->photo = $filename;
		    }
    	$data->save();
        return redirect()->back()->with('mess' ,'Profile Update Successfully');

    }
    
    public function view_subscriber(){
        return view('admin.subscriber');
    }
    
    public function subscriber_delete(Request $request){
        $data = Subscriber::find($request->id);
      	$data->delete();
        return redirect()->back()->with('success' ,'Subscriber Delete Successfully');
    }
    
    
    


    
}
