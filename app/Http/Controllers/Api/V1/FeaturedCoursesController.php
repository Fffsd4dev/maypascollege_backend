<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\FeaturedCoursesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FeaturedCoursesController extends Controller
{
    /**
     * Display a listing of featured courses.
     */
    public function index()
    {
        $featuredCourses = FeaturedCoursesModel::join('course', 'course.id', '=', 'featured_courses_models.course_id')->join('course_categories', 'course_categories.id', 'course.course_category_id')
        ->select('course.id as course_id', 'course.title', 'course.excerpt', 'course.description','course.price','course.discount_price','course.featured_image_path',
        'featured_courses_models.priority_number', 'course_categories.name as course_category_name', 'course_categories.excerpt as course_categories_excerpt',
        'course_categories.description as course_categories_description', 'course_categories.featured_image_path as course_category_featured_image') 
        ->get(); 


        return response()->json([
            'status' => true,
            'message' => 'Featured courses retrieved successfully.',
            'data' => $featuredCourses
        ], 200);
    }

    /**
     * Store a newly created featured course.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:course,id|unique:featured_courses_models,course_id',
            'priority_number' => 'required|integer|min:1'
        ]);
        

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors()
            ], 422);
        }

        $featured = FeaturedCoursesModel::create($request->only('course_id', 'priority_number'));

        return response()->json([
            'status' => true,
            'message' => 'Featured course added successfully.',
        ], 201);
    }

    /**
     * Display a specific featured course.
     */
    public function show($id)
    { $id = (int)$id;
        $featured= FeaturedCoursesModel::where('featured_courses_models.id',$id)->join('course', 'course.id', '=', 'featured_courses_models.course_id')->join('course_categories', 'course_categories.id', 'course.course_category_id')
        ->select('course.id as course_id', 'course.title', 'course.excerpt', 'course.description','course.price','course.discount_price','course.featured_image_path',
        'featured_courses_models.priority_number', 'course_categories.name as course_category_name', 'course_categories.excerpt as course_categories_excerpt',
        'course_categories.description as course_categories_description', 'course_categories.featured_image_path as course_category_featured_image') 
        ->get();
        if (!$featured) {
            return response()->json([
                'status' => false,
                'message' => 'Featured course not found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Featured course retrieved successfully.',
            'data' => $featured
        ], 200);
    }

    /**
     * Update a featured course.
     */
    public function update(Request $request, $id)
    {
        $featured = FeaturedCoursesModel::find((int)$id);
        
    

        if (!$featured) {
            return response()->json([
                'status' => false,
                'message' => 'Featured course not found.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'course_id' => 'sometimes|exists:courses,id|unique:featured_courses_models,course_id,' . $id,
            'priority_number' => 'sometimes|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors()
            ], 422);
        }

        $featured->update($request->only('course_id', 'priority_number'));

        return response()->json([
            'status' => true,
            'message' => 'Featured course updated successfully.',
        ], 200);
    }

    /**
     * Remove a featured course.
     */
    public function destroy($id)
    {
        $featured = FeaturedCoursesModel::find($id);

        if (!$featured) {
            return response()->json([
                'status' => false,
                'message' => 'Featured course not found.'
            ], 404);
        }

        $featured->delete();

        return response()->json([
            'status' => true,
            'message' => 'Featured course deleted successfully.'
        ], 200);
    }
}
