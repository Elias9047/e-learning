<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RealState;
use Illuminate\Http\Request;

class RealstateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $realstates = RealState::all();
        return view('admin.realstate.index',compact('realstates'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.realstate.create');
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
            'title' => 'required|string',
            'price' => 'nullable|string|min:0',
            'location' => 'nullable|string|max:255',
            'property_type' => 'nullable|string|max:100',
            'size' => 'nullable|string|min:0',
            'completion_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'bedroom' => 'nullable|integer|min:0|max:50',
            'bathroom' => 'nullable|integer|min:0|max:50',
            'balcony' => 'nullable|integer|min:0|max:50',
            'lift' => 'nullable',
            'parking' => 'nullable',
            'purpose' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'required|image', 
            'status'=>'nullable'
        ]);

        $data = $request->all();

        $image = $request->file('image');
        if($image)
        {
            $image_name= uniqid();
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name. '.' .$ext;
            $upload_path = 'images/realState/';
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path, $image_full_name);
            if($success)
            {
                $data['image'] = $image_url;

            }

        }

        RealState::create($data);

        return redirect()->route('admin.realState.index')->with('success', 'Property added successfully!');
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
        $realState = RealState::findOrFail($id);
        return view('admin.realstate.edit',compact('realState'));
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
         $request->validate([
        'title' => 'required|string',
        'price' => 'nullable|string|min:0',
        'location' => 'nullable|string|max:255',
        'property_type' => 'nullable|string|max:100',
        'size' => 'nullable|string|min:0',
        'completion_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
        'bedroom' => 'nullable|integer|min:0|max:50',
        'bathroom' => 'nullable|integer|min:0|max:50',
        'balcony' => 'nullable|integer|min:0|max:50',
        'lift' => 'nullable',
        'parking' => 'nullable',
        'purpose' => 'nullable|string|max:50',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:3072', 
        'status' => 'nullable'
    ]);

    
    $realState = RealState::findOrFail($id);


    $data = $request->all();

        $image = $request->file('image');
        if($image)
        {
            $image_name= uniqid();
            $ext = strtolower($image->getClientOriginalExtension());
            $image_full_name = $image_name. '.' .$ext;
            $upload_path = 'images/realState/';
            $image_url = $upload_path.$image_full_name;
            $success = $image->move($upload_path, $image_full_name);
           if($success)
            {
                $old_image = $data['image'];
                if (file_exists($old_image)) {
                    unlink($old_image);
                }
                $data['image'] = $image_url;
            }

        }

         $realState->update($data);
 
    return redirect()->route('admin.realState.index')->with('success', 'Property updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $imagePath = RealState::where('id', $id)->first();
        $image = $imagePath->image;

        if (file_exists($image)) {
            unlink($image);
            RealState::where('id', $id)->delete();
        }else{
            RealState::where('id', $id)->delete();
        }


        return redirect()->back()->withFail('Property deleted successfully');
    }
    }

