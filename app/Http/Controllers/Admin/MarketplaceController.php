<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marketplace;

use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $logos = Marketplace::all();
        return view('admin.marketplace.index', compact('logos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.marketplace.create');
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
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:0,1',
        ]);

        $file = $request->file('logo');
        $logoName = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/marketplace'), $logoName);

        Marketplace::create([
            'logo' => 'uploads/marketplace/'.$logoName,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.marketplace.index')->with('success','Logo added successfully.');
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
         $logo = Marketplace::findOrFail($id);
         return view('admin.marketplace.edit', compact('logo'));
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
        $logo = Marketplace::findOrFail($id);

        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:0,1',
        ]);

        if ($request->hasFile('logo')) {
            if (file_exists(public_path($logo->logo))) {
                unlink(public_path($logo->logo));
            }
            $file = $request->file('logo');
            $logoName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/marketplace'), $logoName);
            $logo->logo = 'uploads/marketplace/'.$logoName;
        }

        $logo->status = $request->status;
        $logo->save();

        return redirect()->route('admin.marketplace.index')->with('success','Logo updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $logo = Marketplace::findOrFail($id);
        if (file_exists(public_path($logo->logo))) {
            unlink(public_path($logo->logo));
        }
        $logo->delete();

        return redirect()->route('admin.marketplace.index')->with('success','Logo deleted successfully.');
    }
}
