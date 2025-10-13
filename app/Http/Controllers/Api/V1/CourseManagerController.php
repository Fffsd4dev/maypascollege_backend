<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\CourseCategory;
use App\Models\Course;
use App\Models\CourseData;

class CourseManagerController extends Controller
{
    // ----------------- COURSE CATEGORIES ----------------------

    public function createCourseCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:course_categories,name',
            'excerpt' => 'required|string|max:320',
            'description' => 'nullable|string',
            'featured_image' => 'required|mimes:jpg,jpeg,png|max:2048',
        ]);
        unset($data['featured_image']);
        $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));

        $category = CourseCategory::create($data);
        return response()->json(['status' => 'success', 'data' => $category], 201);
    }

    public function getCourseCategories()
    {
        return response()->json(CourseCategory::orderBy('created_at', 'desc')->paginate(20));
    }

    public function updateCourseCategory(Request $request, $id)
    {
        $category = CourseCategory::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|unique:course_categories,name,' . $id,
            'excerpt' => 'required|string|max:320',
            'description' => 'nullable|string',
            'featured_image' => 'sometimes|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('featured_image')) {
            $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
        }
        unset($data['featured_image']);
        $category->update($data);
        return response()->json(['status' => 'success', 'data' => $category]);
    }

    public function deleteCourseCategory($id)
    {
        $category = CourseCategory::findOrFail($id);
        $category->delete();
        return response()->json(['status' => 'success', 'message' => 'Category deleted']);
    }

    // ----------------- COURSES ----------------------


public function createCourse(Request $request)
{
    $data = $request->validate([
        'course_category_id' => 'required|exists:course_categories,id',
        'title' => 'required|string',
        'excerpt' => 'required|string|max:320',
        'description' => 'nullable|string',
        'price' => 'nullable|numeric|min:0',
        'discount_price'              => 'nullable|numeric|min:0',
        'featured_image' => 'required|mimes:jpg,jpeg,png|max:2048',
        'course_info_name' => 'required|array',
        'course_info_name.*' => 'required|string|max:100',
        'course_info_value' => 'required|array',
        'course_info_value.*' => 'required|string|max:200000'
    ]);

    // Ensure equal count of names and values
    if (count($data['course_info_name']) !== count($data['course_info_value'])) {
        return response()->json(['error' => 'Mismatched course info name/value count'], 422);
    }

    // Store featured image
    $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
    unset($data['featured_image']);

    $course = Course::create($data);

    // Pair keys and values properly
    $course_data = [];
    foreach ($data['course_info_name'] as $index => $name) {
        $course_data[] = [
            'course_id' => $course->id,
            'course_info_key' => $name,
            'course_info_value' => $data['course_info_value'][$index],
            'created_at'=>now(),
        ];
    }
    $this->insertCourseData($course_data);

    return response()->json(['status' => 'success', 'data' => $course], 201);
}


   public function getCourses()
{
    $courses = Course::with('category')->paginate(20);
    return response()->json($courses);
}

public function getCourse($course_id)
{
    $id = (int) $course_id;
    if ($id <= 0) {
        return response()->json(['error' => 'Invalid course ID'], 400);
    }
    $course = Course::with(['courseData','category'])->find($id);
    return response()->json($course, 200);
}

    public function updateCourse(Request $request, $id)
{
    $id = (int)$id;
    
    $course = Course::findOrFail($id);

    $data = $request->validate([
        'course_category_id' => 'sometimes|exists:course_categories,id',
        'title'              => 'sometimes|string',
        'excerpt'            => 'sometimes|string|max:320',
        'description'        => 'sometimes|nullable|string',
        'price'              => 'sometimes|nullable|numeric|min:0',
        'discount_price'              => 'sometimes|nullable|numeric|min:0',
        'featured_image'     => 'sometimes|mimes:jpg,jpeg,png|max:2048',
        'course_info_name'   => 'sometimes|array',
        'course_info_name.*' => 'sometimes|string|max:100',
        'course_info_value'  => 'sometimes|array',
        'course_info_value.*'=> 'sometimes|string|max:200000'
    ]);

$data = array_filter($data, fn($v) => !is_null($v));

    // Handle featured image
    if ($request->hasFile('featured_image')) {
        $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
        unset($data['featured_image']);
    }


    // Update main course info
    $course->update($data);//update only supplied

    // Update course data only if provided
    if ($request->has('course_info_name') && $request->has('course_info_value')) {
        if (count($request->course_info_name) !== count($request->course_info_value)) {
            return response()->json(['error' => 'Mismatched course info name/value count'], 422);
        }

        $existingData = $course->courseData()->get()->keyBy('course_info_key'); // existing as key => record

        $submittedKeys = [];

        foreach ($request->course_info_name as $index => $name) {
            $value = $request->course_info_value[$index];
            $submittedKeys[] = $name;

            if ($existingData->has($name)) {
                $record = $existingData->get($name);

                // Update only if value changed
                if ($record->course_info_value !== $value) {
                    $record->update([
                        'course_info_value' => $value,
                        'updated_at'        => now(),
                    ]);
                }
            } else {
                // Insert new key-value pair
                CourseData::create([
                    'course_id'         => $course->id,
                    'course_info_key'   => $name,
                    'course_info_value' => $value,
                ]);
            }
        }

        // Delete keys not in submitted list
        $course->courseData()
            ->whereNotIn('course_info_key', $submittedKeys)
            ->delete();
    }

    return response()->json([
        'status' => 'success',
        'data'   => $course->load('courseData')
    ], 200);
}


    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return response()->json(['status' => 'success', 'message' => 'Course deleted']);
    }

    // ----------------- IMAGE UPLOAD METHOD ----------------------

    private function storeImage($file)
    {
        // Save to storage/app/public/featured, accessible via /storage/featured/...
        return $file->store('featured', 'public');
    }
    private function insertCourseData(array $data){
        CourseData::insert($data);
        return true;

    }
    private function updateCourseData(array $data){
        //update only supplied fields
    }
}
