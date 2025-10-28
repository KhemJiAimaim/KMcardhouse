<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = Product::all();
            return response()->json([
                'message' => 'ข้อมูลทั้งหมด',
                'data' => $products
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $requestData = $request->all();

            // ถ้า typeId เป็น empty string ให้แปลงเป็น null
            if (isset($requestData['typeId']) && $requestData['typeId'] === '') {
                $requestData['typeId'] = null;
            } elseif (isset($requestData['typeId'])) {
                $requestData['typeId'] = (int) $requestData['typeId'];
            }

            $validated = validator($requestData, [
                'categoryId'    => 'required|integer|exists:categories,id',
                'typeId'        => 'nullable|integer|exists:types,id',
                'prefix'        => 'required|string|max:255',
                'codeProduct'   => 'required|string|unique:products,codeProduct',
                'tagId'         => 'nullable|array',
                'tagId.*'       => 'integer|exists:tags,id',
                'theme'         => 'nullable|array',
                'thumbnail'     => 'nullable|image|max:2048',
                'thumbnail_sub' => 'nullable|image|max:2048',
                'images.*'      => 'nullable|image|max:2048',
                'description'   => 'nullable|string',
                'price'         => 'required|numeric',
                'display'       => 'boolean',
            ])->validate();

            // Upload files
            // อัปโหลด thumbnail
            $year = Carbon::now()->year;   // 2025
            $month = Carbon::now()->format('m'); // 09

            // ฟังก์ชันช่วยอัปโหลดไฟล์
            $uploadFile = function ($file) use ($year, $month) {
                $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $path = "products/{$year}/{$month}";
                return $file->storeAs($path, $filename, 'public');
            };

            // thumbnail
            $thumbnailPath = $request->hasFile('thumbnail') ? $uploadFile($request->file('thumbnail')) : null;

            // thumbnail_sub
            $thumbnailSubPath = $request->hasFile('thumbnail_sub') ? $uploadFile($request->file('thumbnail_sub')) : null;

            // images array
            $imagesPaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $imagesPaths[] = $uploadFile($image);
                }
            }

            $product = Product::create([
                'category_id'    => $validated['categoryId'],
                'type_id'        => $validated['typeId'],
                'prefix'    => $validated['prefix'],
                'codeProduct'    => $validated['codeProduct'],
                'tag_ids'        => isset($validated['tagId']) ? json_encode($validated['tagId']) : null,
                'theme'          => isset($validated['theme']) ? json_encode($validated['theme']) : null,
                'thumbnail'      => $thumbnailPath,
                'thumbnail_sub'  => $thumbnailSubPath,
                'images'         => !empty($imagesPaths) ? json_encode($imagesPaths) : null,
                'description'    => $validated['description'] ?? null,
                'price'          => $validated['price'],
                'display'        => $validated['display'] ?? 0,
            ]);

            return response()->json($product, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            // ✅ validate ข้อมูล
            $validated = $request->validate([
                'categoryId'    => 'sometimes|required|integer|exists:categories,id',
                'typeId'        => 'sometimes|nullable|integer|exists:types,id',
                'prefix'        => 'sometimes|required|string',
                'codeProduct'   => 'sometimes|required|string|unique:products,codeProduct,' . $id,
                'tagId'         => 'sometimes|nullable|array',
                'tagId.*'       => 'integer|exists:tags,id',
                'theme'         => 'sometimes|nullable',
                'thumbnail'     => 'sometimes|nullable|image|max:2048',
                'thumbnail_sub' => 'sometimes|nullable|image|max:2048',
                'images.*'      => 'sometimes|nullable|image|max:2048',
                'description'   => 'sometimes|nullable|string',
                'price'         => 'sometimes|nullable|numeric',
                'display'       => 'sometimes|boolean',
            ]);

            $year = now()->year;
            $month = now()->format('m');

            // 📁 ฟังก์ชันอัปโหลดไฟล์
            $uploadFile = function ($file) use ($year, $month) {
                $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $path = "products/{$year}/{$month}";
                return $file->storeAs($path, $filename, 'public');
            };

            // ✅ 1. Thumbnail
            $thumbnailPath = $product->thumbnail;
            if ($request->hasFile('thumbnail')) {
                if ($thumbnailPath && Storage::disk('public')->exists($thumbnailPath)) {
                    Storage::disk('public')->delete($thumbnailPath);
                }
                $thumbnailPath = $uploadFile($request->file('thumbnail'));
            }

            // ✅ 2. Thumbnail_sub
            $thumbnailSubPath = $product->thumbnail_sub;
            if ($request->hasFile('thumbnail_sub')) {
                if ($thumbnailSubPath && Storage::disk('public')->exists($thumbnailSubPath)) {
                    Storage::disk('public')->delete($thumbnailSubPath);
                }
                $thumbnailSubPath = $uploadFile($request->file('thumbnail_sub'));
            }

            // ✅ 3. Images (หลายรูป)
            $currentImages = json_decode($product->images ?? '[]', true);
            if (!is_array($currentImages)) $currentImages = [];

            // --- รับค่ารูปที่ยังเหลืออยู่จากฝั่ง React ---
            $keepImages = $request->input('existing_images');
            if (is_string($keepImages)) {
                $keepImages = json_decode($keepImages, true);
            }
            if (!is_array($keepImages)) {
                $keepImages = $currentImages;
            }

            // --- ลบรูปที่ผู้ใช้ลบออก ---
            $deletedImages = array_diff($currentImages, $keepImages);
            foreach ($deletedImages as $oldImg) {
                if ($oldImg && Storage::disk('public')->exists($oldImg)) {
                    Storage::disk('public')->delete($oldImg);
                }
            }

            // --- เพิ่มรูปใหม่ ---
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $keepImages[] = $uploadFile($image); // ✅ ใช้ path เดียวกัน
                }
            }

            // ✅ จัดการ tagIds
            $tagData = $request->has('tagId')
                ? (is_array($request->tagId) ? json_encode($request->tagId) : $request->tagId)
                : $product->tag_ids;

            // ✅ จัดการ theme
            $themeData = $request->has('theme')
                ? (is_array($request->theme) ? json_encode($request->theme) : $request->theme)
                : $product->theme;

            // ✅ ประมวลผล typeId
            $typeId = $validated['typeId'] ?? $product->type_id;
            if (($validated['categoryId'] ?? $product->category_id) === 6) {
                $typeId = null;
            }

            // ✅ อัปเดตข้อมูลทั้งหมด
            $product->update([
                'category_id'    => $validated['categoryId'] ?? $product->category_id,
                'type_id'        => $typeId,
                'codeProduct'    => $validated['codeProduct'] ?? $product->codeProduct,
                'tag_ids'        => $tagData,
                'theme'          => $themeData,
                'thumbnail'      => $thumbnailPath,
                'thumbnail_sub'  => $thumbnailSubPath,
                'images'         => json_encode(array_values($keepImages)),
                'description'    => $validated['description'] ?? $product->description,
                'price'          => $validated['price'] ?? $product->price,
                'display'        => $validated['display'] ?? $product->display,
                'prefix'         => $validated['prefix'] ?? $product->prefix,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'อัปเดตข้อมูลสินค้าสำเร็จ',
                'data' => $product,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'เกิดข้อผิดพลาดในการอัปเดตสินค้า',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // ลบไฟล์ thumbnail
        if ($product->thumbnail && Storage::disk('public')->exists($product->thumbnail)) {
            Storage::disk('public')->delete($product->thumbnail);
        }

        // ลบไฟล์ thumbnail_sub
        if ($product->thumbnail_sub && Storage::disk('public')->exists($product->thumbnail_sub)) {
            Storage::disk('public')->delete($product->thumbnail_sub);
        }

        // ลบไฟล์ images array
        if ($product->images) {
            $images = json_decode($product->images, true);
            foreach ($images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        // ลบ product record
        $product->delete();

        return response()->json([
            'message' => 'ลบสินค้าสำเร็จ'
        ], 200);
    }
}
