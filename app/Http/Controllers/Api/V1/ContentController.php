<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Blog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    // ---------- Pages ----------

    public function getPages()
    {
        return response()->json(Page::latest()->get(), 200);
    }

    public function createPage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug',
            'content' => 'required|string',
            'featured_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
             'status'=>'nullable|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only('title', 'slug', 'content','status');

        if ($request->hasFile('featured_image')) {
            $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
        }
 $data['user_id'] = $request->user()->id;
        $page = Page::create($data);
        return response()->json(['message' => 'Page created', 'data' => $page], 201);
    }

    public function getPage($id)
    {
        $page = Page::find($id);
        if (!$page) return response()->json(['message' => 'Page not found'], 404);

        return response()->json($page, 200);
    }

    public function updatePage(Request $request, $id)
    {
        $page = Page::find($id);
        if (!$page) return response()->json(['message' => 'Page not found'], 404);

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|unique:pages,slug,' . $id,
            'content' => 'sometimes|string',
            'featured_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
             'status'=>'sometimes|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only('title', 'slug', 'content','status');

        if ($request->hasFile('featured_image')) {
            $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
        }

        $page->update($data);
        return response()->json(['message' => 'Page updated', 'data' => $page], 200);
    }

    public function deletePage($id)
    {
        $page = Page::find($id);
        if (!$page) return response()->json(['message' => 'Page not found'], 404);

        $page->delete();
        return response()->json(['message' => 'Page deleted'], 200);
    }

    // ---------- Blogs ----------

    public function getBlogs()
    {
        return response()->json(Blog::latest()->get(), 200);
    }

    public function createBlog(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:blogs,slug',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100',
            'status'=>'nullable|string|max:10',
            'featured_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
      

        $data = $request->only('title', 'slug', 'content', 'author','status');

        if ($request->hasFile('featured_image')) {
            $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
        }
 $data['user_id'] = $request->user()->id;
        $blog = Blog::create($data);
        return response()->json(['message' => 'Blog created', 'data' => $blog], 201);
    }

    public function getBlog($id)
    {
        $blog = Blog::find($id);
        if (!$blog) return response()->json(['message' => 'Blog not found'], 404);

        return response()->json($blog, 200);
    }

    public function updateBlog(Request $request, $id)
    {
        $blog = Blog::find($id);
        if (!$blog) return response()->json(['message' => 'Blog not found'], 404);

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|unique:blogs,slug,' . $id,
            'content' => 'sometimes|string',
            'author' => 'sometimes|string|max:100',
            'featured_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
             'status'=>'sometimes|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only('title', 'slug', 'content', 'author','status');

        if ($request->hasFile('featured_image')) {
            $data['featured_image_path'] = $this->storeImage($request->file('featured_image'));
        }

        $blog->update($data);
        return response()->json(['message' => 'Blog updated', 'data' => $blog], 200);
    }

    public function deleteBlog($id)
    {
        $blog = Blog::find($id);
        if (!$blog) return response()->json(['message' => 'Blog not found'], 404);

        $blog->delete();
        return response()->json(['message' => 'Blog deleted'], 200);
    }

    // ---------- Image Upload Utility ----------

    private function storeImage($file)
    {
        return $file->store('uploads', 'public'); // saves to storage/app/public/uploads
    }
}
