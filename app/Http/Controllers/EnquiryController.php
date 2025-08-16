<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Enquiry;
use App\Models\Rental;

class EnquiryController extends Controller
{


    public function showEnquiryForm()
{
    $rentals = Rental::all(); // Get all rental records
    return view('add_enquiry', ['rentals' => $rentals]);
}
    function adddata(Request $req)
    {
        $menus=new Enquiry;
        $menus->title=$req->title;
        $menus->s_date=$req->s_date;
        $menus->e_date=$req->e_date;
        $menus->save();
        return redirect('e_list');
    }

    // function enquiry_listnew()
    // {
    //     $data=Enquiry::all();
    //     return view('e_list',['enquiries'=>$data]);
      
    // }

    function enquiry_listnew(Request $req)
{
    $search = $req->input('search');

    if ($search) {
        $data = Enquiry::where('title', 'like', "%$search%")->get();
    } else {
        $data = Enquiry::all();
    }

    return view('e_list', ['enquiries' => $data, 'search' => $search]);
}


    function showEnquirydata($id)
    {
        $data=Enquiry::find($id);
        return view('e_edits',['data'=>$data]);
        // here edits edits page view page name
        // here data is the key
    }

    function enquiryupdate(Request $req)
    {
        $data=Enquiry::find($req->id);
        
        $data->title=$req->title;
        $data->s_date=$req->s_date;
        $data->e_date=$req->e_date;
        $data->save();

        return redirect('e_list');
    }

    function enq_delete($id)
    {
        $data=Enquiry::find($id);
        $data->delete($id);
        return redirect('e_list');
    }
}