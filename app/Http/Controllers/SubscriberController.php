<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    public function subscriber(Request $request) {
         $this->validate($request, [
              
              'email' => 'required',
             
              ]);
    	$data = $request->all();
    	$count = Subscriber::where('email', $request->email)->count();
    	if ($count >= 1) {
			return redirect()->back()->with(['errors'=>'You have already subscribe Dealmania']);
    		// return response()->json(['error'=>'You have already subscribe viduradi.com']);
    	} else {
    	
	    	$subscribers = new Subscriber;
	    	$subscribers->email = $data['email'];
	    	$subscribers->save();
    	 	return redirect()->back()->with(['message'=>'Now you are the subscribers of the Dealmania']);
			//
    	}
    }
}
