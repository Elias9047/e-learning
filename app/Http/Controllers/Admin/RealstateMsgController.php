<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RealState_msg;
use App\Models\RealState_setting;

class RealstateMsgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $realState_msgs = RealState_msg::all();
        return view('admin.realstate.realState_msg',compact('realState_msgs'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.realstate.realState_setting');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
        'logo' => 'required|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        'status' => 'required'
    ]);

    $data = [];
    $image = $request->file('logo');

    if($image)
    {
        $image_name = uniqid();
        $ext = strtolower($image->getClientOriginalExtension());
        $image_full_name = $image_name . '.' . $ext;
        $upload_path = 'images/logo/'; // public/images/logo/
        $image_url = $upload_path . $image_full_name;
        $success = $image->move($upload_path, $image_full_name);
        if($success)
        {
            $data['logo'] = $image_url;
        }
    }

    $data['status'] = $request->status;
    $data['created_at'] = now();
    $data['updated_at'] = now();

     RealState_setting::create($data);

    return redirect()->back()->with('success', 'Logo uploaded successfully!');
    
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
