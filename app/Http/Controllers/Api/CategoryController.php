<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        // $categories = Cache::remember('categories', 300, fn() => Category::all());
        return response()->json([
            'message' => 'ข้อมูลทั้งหมด',
            'data' => $categories
        ], 201);
    }

    public function store(Request $request)
    {
        // ✅ ตรวจสอบค่าที่ส่งมา
        $validated = $request->validate([
            'initials' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'display' => 'boolean'
        ]);

        // ✅ สร้างหมวดหมู่ใหม่
        $category = Category::create([
            'initials' => $validated['initials'],
            'title' => $validated['title'],
            'title_en' => $validated['title_en'],
            'display' => $validated['display'] ?? 1,
        ]);

        return response()->json([
            'message' => 'เพิ่มหมวดหมู่เรียบร้อยแล้ว',
            'data' => $category
        ], 201);
    }

    public function update(Request $request, $id)
    {
        // หา category ที่ต้องการอัปเดต
        $category = Category::findOrFail($id);

        // validate เฉพาะ field ที่ส่งมา
        $validated = $request->validate([
            'initials' => 'sometimes|required|string|max:255',
            'title' => 'sometimes|required|string|max:255',
            'title_en' => 'sometimes|required|string|max:255',
            'display' => 'sometimes|boolean',
        ]);

        // อัปเดตเฉพาะ field ที่ส่งมา
        $category->update($validated);

        return response()->json([
            'message' => 'อัปเดตหมวดหมู่เรียบร้อยแล้ว',
            'data' => $category
        ], 200);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();
        return response()->json([
            'message' => 'ลบหมวดหมู่สำเร็จ'
        ], 200);
    }
}
