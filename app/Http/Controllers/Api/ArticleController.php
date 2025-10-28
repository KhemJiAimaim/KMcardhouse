<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        return response()->json(Article::all());
    }

    public function show($id)
    {
        return response()->json(Article::findOrFail($id));
    }

    public function store(Request $request)
    {

        try {
            // ✅ Validate ข้อมูล article
            $validated = $request->validate([
                'title'           => 'required|string|max:255',
                'thumbnail'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'description'     => 'nullable|string',
                'content_article' => 'nullable|string',
                'category_id'     => 'nullable|exists:categories,id',
                'tag_id'          => 'nullable|array',
                'tag_id.*'        => 'integer|exists:tags,id',
                'author_id'       => 'nullable|exists:users,id',
                'status'          => 'required|in:draft,published',
                'display'         => 'boolean',
                'published_at'    => 'nullable|date',
            ]);

            // ✅ Upload article
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
                $year = now()->year;
                $month = now()->format('m');
                $filename = time() . '_' . Str::random(8) . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $path = "article/{$year}/{$month}";
                $thumbnailPath = $request->file('thumbnail')->storeAs($path, $filename, 'public');
            }

            // ✅ สร้าง article
            $article = Article::create([
                'title'           => $validated['title'],
                'description'     => $validated['description'] ?? null,
                'content_article' => $validated['content_article'] ?? null,
                'category_id'     => $validated['category_id'] ?? null,
                'tag_id'          => $validated['tag_id'] ?? null, // array → JSON อัตโนมัติ
                'author_id'       => $validated['author_id'] ?? null,
                'status'          => $validated['status'],
                'display'         => $validated['display'] ?? 1,
                'published_at'    => $validated['published_at'] ?? null,
                'thumbnail'       => $thumbnailPath,
            ]);


            return response()->json([
                'message' => 'สร้างบทความเรียบร้อย',
                'data' => $article
            ], 201);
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
            $article = Article::findOrFail($id);

            $validated = $request->validate([
                'title'           => 'sometimes|required|string|max:255',
                'thumbnail'       => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'description'     => 'sometimes|nullable|string',
                'content_article' => 'sometimes|nullable|string',
                'category_id'     => 'sometimes|nullable|exists:categories,id',
                'tag_id'          => 'sometimes|nullable|array',
                'tag_id.*'        => 'integer|exists:tags,id',
                'author_id'       => 'sometimes|nullable|exists:users,id',
                'status'          => 'sometimes|required|in:draft,published',
                'display'         => 'sometimes|boolean',
                'published_at'    => 'sometimes|nullable|date',
            ]);

            if ($request->hasFile('thumbnail')) {
                // ลบไฟล์เก่า
                if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                    Storage::disk('public')->delete($article->thumbnail);
                }

                $year = now()->year;
                $month = now()->format('m');
                $filename = time() . '_' . Str::random(8) . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $path = "article/{$year}/{$month}";
                $thumbnailPath = $request->file('thumbnail')->storeAs($path, $filename, 'public');

                $article->thumbnail = $thumbnailPath;
                $article->save();
            }

            $article->update([
                'title'           => $validated['title'] ?? $article->title,
                'description'     => $validated['description'] ?? $article->description,
                'content_article' => $validated['content_article'] ?? $article->content_article,
                'category_id'     => $validated['category_id'] ?? $article->category_id,
                'tag_id'          => $validated['tag_id'] ?? $article->tag_id,
                'author_id'       => $validated['author_id'] ?? $article->author_id,
                'status'          => $validated['status'] ?? $article->status,
                'display'         => $validated['display'] ?? $article->display,
                'published_at'    => $validated['published_at'] ?? $article->published_at,
                'thumbnail'       => $thumbnailPath ?? $article->thumbnail,
            ]);


            return response()->json([
                'message' => 'อัปเดตบทความสำเร็จ',
                'data' => $article
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if ($article->thumbnail&& Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();
        return response()->json([
            'message' => 'บทความสำเร็จ'
        ], 200);
    }
}
