<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Tutor;

class TutorController extends Controller
{
    // ---------- LIST TUTORS ----------
    public function index()
    {
        $tutors = Tutor::latest()->get();
        return response()->json($tutors, 200);
    }

    // ---------- CREATE TUTOR ----------
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:tutors,email',
            'phone'         => 'nullable|string|max:20',
            'profile_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'bio'           => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'first_name', 'last_name', 'email', 'phone', 'bio', 'is_active'
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('tutors', 'public');
        }

        $tutor = Tutor::create($data);

        return response()->json(['message' => 'Tutor created successfully', 'data' => $tutor], 201);
    }

    // ---------- VIEW SINGLE TUTOR ----------
    public function show($id)
    {
        $tutor = Tutor::find($id);
        if (!$tutor) {
            return response()->json(['message' => 'Tutor not found'], 404);
        }

        return response()->json($tutor, 200);
    }

    // ---------- UPDATE TUTOR ----------
    public function update(Request $request, $id)
    {
        $tutor = Tutor::find($id);
        if (!$tutor) {
            return response()->json(['message' => 'Tutor not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name'    => 'sometimes|string|max:255',
            'last_name'     => 'sometimes|string|max:255',
            'email'         => 'sometimes|email|unique:tutors,email,' . $id,
            'phone'         => 'nullable|string|max:20',
            'profile_image' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'bio'           => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->only([
            'first_name', 'last_name', 'email', 'phone', 'bio', 'is_active'
        ]);

        if ($request->hasFile('profile_image')) {
            // delete old if exists
            if ($tutor->profile_image && Storage::disk('public')->exists($tutor->profile_image)) {
                Storage::disk('public')->delete($tutor->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('tutors', 'public');
        }

        $tutor->update($data);

        return response()->json(['message' => 'Tutor updated successfully', 'data' => $tutor], 200);
    }

    // ---------- DELETE TUTOR ----------
    public function destroy($id)
    {
        $tutor = Tutor::find($id);
        if (!$tutor) {
            return response()->json(['message' => 'Tutor not found'], 404);
        }

        if ($tutor->profile_image && Storage::disk('public')->exists($tutor->profile_image)) {
            Storage::disk('public')->delete($tutor->profile_image);
        }

        $tutor->delete();

        return response()->json(['message' => 'Tutor deleted successfully'], 200);
    }
}
