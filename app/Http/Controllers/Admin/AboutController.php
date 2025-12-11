<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Team;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    { 
        $abouts = About::all();
        return view('admin.about.index',compact('abouts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.about.create');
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
            'introduction' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'offline_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'online_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'record_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image','offline_image','online_image','record_image','certificate_image']);

        // Handle multiple image uploads
        foreach (['image','offline_image','online_image','record_image','certificate_image'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                $filename = time().'_'.$fileField.'.'.$file->getClientOriginalExtension();
                $file->move(public_path('about'), $filename);
                $data[$fileField] = 'about/'.$filename;
            }
        }

        About::create($data);

        return redirect()->back()->with('success','About section created successfully!');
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
        $about = About::findOrFail($id);
        return view('admin.about.edit',compact('about'));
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
         $about = About::findOrFail($id);

        $request->validate([
            'introduction' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'offline_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'online_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'record_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image','offline_image','online_image','record_image','certificate_image']);

        // Handle multiple image uploads with old image delete
        foreach (['image','offline_image','online_image','record_image','certificate_image'] as $fileField) {
            if ($request->hasFile($fileField)) {
                // delete old file
                if ($about->$fileField && File::exists(public_path($about->$fileField))) {
                    File::delete(public_path($about->$fileField));
                }

                $file = $request->file($fileField);
                $filename = time().'_'.$fileField.'.'.$file->getClientOriginalExtension();
                $file->move(public_path('about'), $filename);
                $data[$fileField] = 'about/'.$filename;
            }
        }

        $about->update($data);

        return redirect()->back()->with('success','About section updated successfully!');
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    $about = About::findOrFail($id);

    $imageFields = ['image','offline_image','online_image','record_image','certificate_image'];
    foreach($imageFields as $field){
        if($about->$field && file_exists(public_path($about->$field))){
            unlink(public_path($about->$field));
        }
    }

    $about->delete();

    return redirect()->route('admin.about.index')->with('success', 'About deleted successfully.');
    }
}
