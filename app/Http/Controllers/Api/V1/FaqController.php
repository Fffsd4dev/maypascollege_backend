<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FAQ;

class FaqController extends Controller
{
    /**
     * Display a listing of FAQs.
     */
    public function index()
    {
        $faqs = FAQ::active()->orderBy('ordering')->get();
        return response()->json($faqs);
    }

    /**
     * Store a newly created FAQ.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'answer'   => 'required|string',
            'is_active'=> 'boolean',
            'ordering' => 'integer|min:0',
        ]);

        $faq = FAQ::create($data);

        return response()->json([
            'message' => 'FAQ created successfully',
            'data'    =>[],
        ], 201);
    }

    /**
     * Display the specified FAQ.
     */
    public function show($id)
    {
        $faq = FAQ::find((int)$id);

        if (!$faq) {
            return response()->json(['message' => 'FAQ not found'], 404);
        }

        return response()->json(['message'=>'retrieved successfully', 'data'=>$faq]);
    }

    /**
     * Update the specified FAQ.
     */
    public function update(Request $request, $id)
    {
        $faq = FAQ::find((int)$id);

        if (!$faq) {
            return response()->json(['message' => 'FAQ not found'], 404);
        }

        $data = $request->validate([
            'question' => 'sometimes|string|max:255',
            'answer'   => 'sometimes|string',
            'is_active'=> 'sometimes|boolean',
            'ordering' => 'sometimes|integer|min:0',
        ]);

        $faq->update($data);

        return response()->json([
            'message' => 'FAQ updated successfully',
            'data'    =>[]
        ]);
    }

    /**
     * Remove the specified FAQ.
     */
    public function destroy($id)
    {
        $faq = FAQ::find((int)$id);

        if (!$faq) {
            return response()->json(['message' => 'FAQ not found'], 404);
        }

        $faq->delete();

        return response()->json(['message' => 'FAQ deleted successfully']);
    }
}
