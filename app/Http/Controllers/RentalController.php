<?php

namespace App\Http\Controllers;

use App\Models\Rental;

use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function storeImage(Request $request){
        $data=new Rental();
       
        if($request->file('image')){
            $file=$request->file('image');
            $filename=date('ymdHi').$file->getClientOriginalName();
            $file->move(public_path('public/Image'),$filename);
            $data['image']=$filename;
     
        }
        $data->name=$request->name;
        $data->sku=$request->sku;
        $data->stock=$request->stock;
        $data->save();
        return redirect()->route('lists');
    }

    function listnew()
    {
        $data=Rental::all();
        return view('lists',['product'=>$data]);
        // here memberss is a key
        // lists view page name
    }

    function showdata($id)
    {
        $data=Rental::find($id);
        return view('edits',['data'=>$data]);
        // here edits edits page view page name
        // here data is the key
    }


     


    function update(Request $req)
    {
        $data=Rental::find($req->id);
        if($req->file('image')){
            $file=$req->file('image');
            $filename=date('ymdHi').$file->getClientOriginalName();
            $file->move(public_path('public/Image'),$filename);
            $data['image']=$filename;
     
        
        $data->name=$req->name;
        $data->sku=$req->sku;
        $data->stock=$req->stock;
        $data->image= $data['image'];

        $data->save();
        }

        return redirect('lists');
        
    }

    function delete($id)
    {
        $data=Rental::find($id);
        $data->delete($id);
        return redirect('lists');
    }

}
