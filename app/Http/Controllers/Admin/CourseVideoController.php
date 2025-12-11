<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseVideo;
class CourseVideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $courseVideos = CourseVideo::with('course')->latest()->get();
        return view('admin.courseVideo.index', compact('courseVideos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         $courses = Course::get();
        return view('admin.courseVideo.create',compact('courses'));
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
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'video_link' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        CourseVideo::create($request->all());

        return redirect()->route('admin.courseVideo.index')->with('success', 'Course video added successfully!');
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
        $courses = Course::all();
        $courseVideo = CourseVideo::findOrFail($id);
        return view('admin.courseVideo.edit', compact('courseVideo', 'courses'));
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
          $courseVideo = CourseVideo::findOrFail($id);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'video_link' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $courseVideo->update($request->all());

        return redirect()->route('admin.courseVideo.index')->with('success', 'Course video updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $courseVideo = CourseVideo::findOrFail($id);
        $courseVideo->delete();

        return redirect()->route('admin.courseVideo.index')->with('success', 'Course video deleted successfully!');
    }
}
