<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonials as Testimonial;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
public function index(Request $request)
{
    $query = Testimonial::select(
        'testimonials.*',
        'course.id as course_id',
        'course.title as course_title'
    );

    if (!$request->user()) {
        $query->where('is_approved', true);
    }

    $testimonials = $query->join('course', 'testimonials.course_id', '=', 'course.id')
                          ->paginate(10);

    return response()->json([
        'message' => 'Retrieved successfully',
        'data'    => $testimonials
    ], 200);
}


    public function store(Request $request)
    {
        $data = $request->validate([
            'student_name'   => 'required|string|max:255',
            'course_id'      => 'required|exists:course,id',
            'content'        => 'required|string',
            'rating'         => 'nullable|integer|min:1|max:5',
            'student_photo'  => 'nullable|image|max:2048', // optional photo
        ]);
        if ($request->hasFile('student_photo')) {
    
            $data['student_photo'] = $request->file('student_photo')->store('testimonials', 'public');
        }
        $testimonial = Testimonial::create($data);

        return response()->json([
            'message' => 'Testimonial submitted successfully. Pending approval.',
            'data'    => []
        ], 201);
    }

    public function show($id)
    {
        $testimonial = Testimonial::find((int)$id);

        if (!$testimonial) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }

        return response()->json([
            'message' => 'Retrieved successfully',
            'data'    => $testimonial
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::find((int)$id);

        if (!$testimonial) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }

        $data = $request->validate([
            'student_name'   => 'sometimes|string|max:255',
            'course_id'      => 'sometimes|exists:course,id',
            'content'        => 'sometimes|string',
            'rating'         => 'nullable|integer|min:1|max:5',
            'student_photo'  => 'nullable|image|max:2048',
            'is_approved'=>'required|boolean'
        ]);

        if ($request->hasFile('student_photo')) {
            // Delete old photo if exists
            if ($testimonial->student_photo && Storage::disk('public')->exists($testimonial->student_photo)) {
                Storage::disk('public')->delete($testimonial->student_photo);
            }
            $data['student_photo'] = $request->file('student_photo')->store('testimonials', 'public');
        }

        $testimonial->update($data);

        return response()->json([
            'message' => 'Testimonial updated successfully',
            'data'    => []
        ], 200);
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::find($id);

        if (!$testimonial) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }

        if ($testimonial->student_photo && Storage::disk('public')->exists($testimonial->student_photo)) {
            Storage::disk('public')->delete($testimonial->student_photo);
        }

        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted successfully']);
    }

    public function approve($id)
    {
        $testimonial = Testimonial::find((int)$id);

        if (!$testimonial) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }

        $testimonial->is_approved = true;
        $testimonial->save();

        return response()->json([
            'message' => 'Testimonial approved successfully',
            'data'    =>[]
        ], 200);
    }
}
