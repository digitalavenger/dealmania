<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Rules\MatchOldPassword;
use Mail; 
use Carbon\Carbon; 



class AuthController extends Controller
{
    public function adminlogin(){
        return view('admin.admin-login');
    }

    public function registerUpload(Request $request) {

        $validatedData = $request->validate([
            'name' => 'required',
            'password' => 'required|min:6',
            'email' => 'required|email|unique:admins',
            'mobile' => 'required|digits:10'
        ]);

        $email = $request->email;
       $password = $request->password;
       $check = admin::where('email', $email)->first();
       if ($check) {
           $message = "You are already register";
           session::flash('error', $message);
           return redirect('admin-login');
       }else {
           $data = new admin;
           $data->name = $request->name;
           $data->mobile = $request->mobile;
           $data->email = $email;
           $data->password = bcrypt($password);
           $data->user_type = 'admin';
           $data->status = 0;
           $data->save();
           $message = "You are successfully register";
           session::flash('error', $message);
           return redirect('admin-login');
       }
   }


   public function loginCheck(Request $request) {
        $validatedData = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
    if ($request->isMethod('post')) {
        $data = $request->all();
    
        if(Auth::guard('admin')->attempt(['email'=>$data['email'], 'password'=>$data['password']])){
            //check email is activate or not
            $UserStatus = admin::where('email',$data['email'])->first();
            if ($UserStatus->status==0) {
                Auth::logout();
                $message = "Your Account Is not activated yet!! Plese wait Admin Confirm your account!";
                session::put('error',$message);
                return redirect()->back();
            }
            // print Auth::guard('admin')->user()->id;die;
            return redirect('/admin/dashboard');  
        }else {
            return redirect()->back()->with('alert','Invalid Admin User or Password');
        }
    }
}

        ////Logout///
    public function logout()
   {
       Auth::guard('admin')->logout();
       return redirect('/admin-login')->with('error' , 'Logout successfully');
   }

   ////forgetpassword///

   public function forget () {
    return view('admin.forget-password');
    }

    public function forgetpassword(Request $request){
        $request->validate([
            'email' => 'required|email|exists:admins',
        ]);
        $email=$request->email;
        $token = Str::random(64);
        DB::table('password_resets')->insert([
            'email' =>  $email, 
            'token' => $token, 
            'created_at' => Carbon::now()
            ]);
            Mail::send('email.forgetPassword', ['token' => $token], function($message) use($request){
                $message->to($request->email);
                $message->subject('Reset Password');
            });
        return redirect()->back()->with('message', 'Reset Password Link has been sent to your registered Email Id  !');
}

    public function resetpassword($token) {
        return view('admin.new-password'  , ['token' => $token]);
    }

    public function resets(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);
        $updatePasswords = DB::table('password_resets')
                            ->select('email' , 'token')
                            ->get();

        foreach($updatePasswords as $updatePassword){
            $email= $updatePassword->email;
        }
        if($updatePassword == null){
            return back()->withInput()->with('error', 'Invalid token!');
        }
        $user = Admin::where('email', $email)
                    ->update(['password' =>bcrypt($request->password)]);

        DB::table('password_resets')->where(['email'=> $email])->delete();
        return redirect('/admin-login')->with('error', 'Your password has been changed!');
    }


    public function changepassword($id) {
        return view('admin.change-password');
    }

    public function storenewpassword(Request $request) {
       
         $newpassword =$request->new_password;
    
        
       
        if (Hash::check($newpassword , Auth::guard('admin')->User()->password))
        {
            
           
        return redirect()->back()->with('failed', "New password should be differnt");
        }else{
            
        
            
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);
        
      
        
        $ids=Auth::guard('admin')->User()->id;
        $password=$request->new_password;
            $data=admin::find($ids);
            $data->password = bcrypt($password);
            $data->save();
   
        return redirect()->back()->with('message' ,'Password change Successfully');

        
    }
}


}

