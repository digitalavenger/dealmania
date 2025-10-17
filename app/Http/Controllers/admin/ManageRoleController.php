<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin;

class ManageRoleController extends Controller
{
    public function manage_role(){
        $data=admin::get();
        return view('admin.manage-role.manage-role')->with(compact('data'));

    }
    public function add_manage_role(){
    return view('admin.manage-role.add-manage-role');
    }


    public function create_role(Request $request) {
        $this->validate($request ,[
            'name'=> 'required',
            'email'=> 'required|email',
             'mobile'=> 'required',
             'password'=> 'required',
            ]);
             $data = new admin;
  
          $data->name  =  $request->name;
          $data->email  =  $request->email;
          $data->mobile =  $request->mobile;
          $data->password =  bcrypt($request->password);
           $data->user_type  =  $request->user_type;
           $data->store  =  $request->store;
           $data->category  =  $request->category;
           $data->product  =  $request->product;
           $data->index  =  $request->index;
            $data->subscriber  =  $request->subscriber;
           $data->status  = $request->status; 
         
          $data->save();
          return redirect('/admin/manage-role')->with('addmessage' ,'Manage role add Successfully !');
      }
      
    public function edit_manage_role(Request $request){
         $data=admin::find($request->id);
         
     return view('admin.manage-role.edit-manage-role')->with(compact('data'));
    }
    
       public function editRoleSubmit(Request $request) {
           $this->validate($request ,[
            'name'=> 'required',
        
             'mobile'=> 'required',
             
            ]);
    
        $data=admin::find($request->id);
  
          $data->name  =  $request->name;
         
          $data->mobile =  $request->mobile;
       
           $data->user_type  =  $request->user_type;
           $data->store  =  $request->store;
           $data->category  =  $request->category;
           $data->product  =  $request->product;
           $data->index  =  $request->index;
            $data->subscriber  =  $request->subscriber;
           $data->status  = $request->status; 
         
          $data->save();
          return redirect('/admin/manage-role')->with('addmessage' ,'Manage role edit Successfully !');
      }
      
      
      

   public function deleteRole(Request $request){
       
        $data=admin::find($request->id);
         
        $data->delete(); 
        
    return redirect()->back()->with('message' ,'Manage role delete Successfully !');
    }

  

       
}
