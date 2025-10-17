<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductImport;

class ImportCSVProductController extends Controller
{
    public function importForm(){
        return view('admin.import.import-product');
    }
    public function storeCSVProduct(Request $request){
        
        $this->validate($request ,[
            'importFile'=>'required'
        ]);

        Excel::import(new ProductImport, $request->file('importFile')->store('temp'));
        return back()->with('message', 'Import product successfully!');
    }
}
