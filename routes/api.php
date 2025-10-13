<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CourseManagerController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\ContentController;
use App\Http\Controllers\Api\V1\FaqController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\Api\V1\TestimonialController;
use App\Http\Controllers\Api\V1\FeaturedCoursesController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {

    //  Unprotected Routes
    Route::post('stripe/payment/intent/create', [StripeController::class, 'createIntent']);
    Route::post('stripe/payment/intent/confirm', [StripeController::class, 'confirmStripePayment']);
    
    //  Unprotected Routes
    Route::post('user/login', [UserController::class, 'login']);
    Route::post('admin/login', [AdminController::class, 'login']);
    Route::get('list', [CourseManagerController::class, 'getCourses']);
    Route::get('course/categories', [CourseManagerController::class, 'getCourseCategories']);
    Route::get('pages/get', [ContentController::class, 'getPages']);
    Route::get('page/get/{id}', [ContentController::class, 'getPage']);
    Route::get('blogs/get', [ContentController::class, 'getBlogs']);
    Route::get('blog/get/{id}', [ContentController::class, 'getBlog']);
    
    Route::get('courses/get', [CourseManagerController::class, 'getCourses']);
    Route::get('/course/get/{id}', [CourseManagerController::class, 'getCourse']);
    Route::get('/faq/get/all', [FaqController::class, 'index']);
    Route::get('/faq/get/{id}', [FaqController::class, 'show']);
    Route::get('/testimonial/get/all', [TestimonialController::class, 'index']);
    Route::get('/testimonial/get/{id}', [TestimonialController::class, 'show']);
    Route::get('/featured-courses/all', [FeaturedCoursesController::class, 'index']);
    Route::get('/featured-courses/get/{id}', [FeaturedCoursesController::class, 'show']);

   
    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('admin')->group(function () {
            Route::post('logout', [AdminController::class, 'logout']);
            Route::post('user/create', [UserController::class, 'createUser']);
            Route::get('users/all', [UserController::class, 'getUser']);
            Route::post('user/update/{id}', [UserController::class, 'updateUser']);
            Route::get('/testimonial/get/all', [TestimonialController::class, 'index']);
        });
        Route::post('user/logout', [UserController::class, 'logout']);
       Route::prefix('course')->group(function () {
    // -------- Course Categories --------
    
   

        });

Route::prefix('contents')->group(function () {

    // ----- Pages -----
   
    Route::post('page/create', [ContentController::class, 'createPage']);
    
    Route::post('pages/update/{id}', [ContentController::class, 'updatePage']);
    Route::post('page/delete/{id}', [ContentController::class, 'deletePage']);

    // ----- Blogs -----
    
    Route::post('blog/create', [ContentController::class, 'createBlog']);
    Route::get('blogs/{id}', [ContentController::class, 'getBlog']);
    Route::post('blog/update/{id}', [ContentController::class, 'updateBlog']);
    Route::post('blog/delete/{id}', [ContentController::class, 'deleteBlog']);

    Route::post('category/create', [CourseManagerController::class, 'createCourseCategory']);
    Route::post('category/update/{id}', [CourseManagerController::class, 'updateCourseCategory']);
    Route::post('category/delete/{id}', [CourseManagerController::class, 'deleteCourseCategory']);

    // -------- Courses --------
    
    Route::post('/course/create', [CourseManagerController::class, 'createCourse']);
    Route::post('/course/update/{id}', [CourseManagerController::class, 'updateCourse']);
    Route::post('/course/delete/{id}', [CourseManagerController::class, 'deleteCourse']);
    
    //----faqs -----------
    Route::post('/faq/create', [FaqController::class, 'store']);
    Route::post('/faq/update/{id}', [FaqController::class, 'update']);
    Route::post('/faq/delete/{id}', [FaqController::class, 'destroy']);
    
    //Manage testimonials
    Route::post('/testimonial/create', [TestimonialController::class, 'store']);
    Route::post('/testimonial/update/{id}', [TestimonialController::class, 'update']);
    Route::post('/testimonial/delete/{id}', [TestimonialController::class, 'destroy']);
    

Route::post('/featured-courses/create', [FeaturedCoursesController::class, 'store']);
Route::post('/featured-courses/update/{id}', [FeaturedCoursesController::class, 'update']);
Route::post('/featured-courses/delete/{id}', [FeaturedCoursesController::class, 'destroy']);
});
    });
});
