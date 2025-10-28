<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::all();
        return response()->json([
            'message' => 'ข้อมูลทั้งหมด',
            'data' => $types
        ], 201);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'initials' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'display' => 'boolean'
        ]);

        $type = Type::create($validated);

        return response()->json([
            'message' => 'เพิ่มประเภทเรียบร้อยแล้ว',
            'data' => $type
        ], 201);
    }

    public function update(Request $request, $id)
    {
        // หา Type ที่ต้องการอัปเดต
        $type = Type::findOrFail($id);

        // validate เฉพาะ field ที่ส่งมา
        $validated = $request->validate([
            'initials' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'display' => 'boolean'
        ]);

        // อัปเดตเฉพาะ field ที่ส่งมา
        $type->update($validated);

        return response()->json([
            'message' => 'อัปเดตหมวดหมู่เรียบร้อยแล้ว',
            'data' => $type
        ], 200);
    }

    public function show($id)
    {
        $type = Type::findOrFail($id);
        return response()->json($type);
    }

    public function destroy($id)
    {
        $type = Type::findOrFail($id);

        $type->delete();
        return response()->json([
            'message' => 'ลบหมวดหมู่สำเร็จ'
        ], 200);
    }
}
