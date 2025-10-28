<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
       $tags = Tag::all();
        return response()->json([
            'message' => 'ข้อมูลทั้งหมด',
            'data' => $tags
        ], 201);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'display' => 'nullable|boolean',
        ]);

        $tag = Tag::create($validated);

        return response()->json([
            'message' => 'เพิ่มแท็กเรียบร้อยแล้ว',
            'data' => $tag,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'display' => 'nullable|boolean',
        ]);

        $tag->update($validated);

        return response()->json([
            'message' => 'อัพเดทแท็กเรียบร้อยแล้ว',
            'data' => $tag,
        ]);
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return response()->json([
            'message' => 'ลบแท็กเรียบร้อยแล้ว',
        ]);
    }
}
