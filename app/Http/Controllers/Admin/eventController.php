<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Str;
class eventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $events = Event::latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.events.create');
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
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:events,slug',
            'start_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $slug = $request->slug ?? Str::slug($request->title);

        $data = $request->all();
        $data['slug'] = $slug;

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/events'), $filename);
            $data['image'] = 'uploads/events/'.$filename;
        }

        Event::create($data);

        return redirect()->route('admin.event.index')->with('success', 'Event created successfully!');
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
    public function edit(Event $event)
    {
         return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Event $event)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:events,slug,'.$event->id,
            'start_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $slug = $request->slug ?? Str::slug($request->title);

        $data = $request->all();
        $data['slug'] = $slug;

        if($request->hasFile('image')){
            if($event->image && file_exists(public_path($event->image))){
                unlink(public_path($event->image));
            }
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/events'), $filename);
            $data['image'] = 'uploads/events/'.$filename;
        }

        $event->update($data);

        return redirect()->route('admin.event.index')->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Event $event)
    {
          if($event->image && file_exists(public_path($event->image))){
            unlink(public_path($event->image));
        }
        $event->delete();
        return redirect()->route('admin.event.index')->with('success', 'Event deleted successfully!');
    }
    }

