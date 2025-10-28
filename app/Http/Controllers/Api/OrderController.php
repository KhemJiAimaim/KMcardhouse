<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        try {
            $orders = Order::all();
            return response()->json([
                'message' => 'ข้อมูลทั้งหมด',
                'data' => $orders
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
            // ✅ Validate ข้อมูล order
            $validated = $request->validate([
                'number_order'     => 'required|string|max:50|unique:orders,number_order',
                'tracking_number'  => 'nullable|string|max:100',
                'transport_id'     => 'nullable|integer|exists:transports,id',
                'product_id'       => 'required|integer|exists:products,id',
                'status_id'        => 'required|integer|exists:status_order,id',
                'price'            => 'required|numeric|min:0',
                'discount_percent' => 'nullable|integer|min:0|max:100',
                'special_discount' => 'nullable|numeric|min:0',
                'quantity'         => 'required|integer|min:1',
                'total_all'        => 'required|numeric|min:0',
                'discount_all'     => 'required|numeric|min:0',
                'detail'           => 'nullable|string',
                'thumbnail_slip'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'customer.name'    => 'required|string|max:100',
                'customer.phone'   => 'required|string|max:100',
                'customer.address' => 'required|string|max:255',
            ]);

            // ✅ Upload slip
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail_slip')) {
                $year = now()->year;
                $month = now()->format('m');
                $filename = time() . '_' . Str::random(8) . '.' . $request->file('thumbnail_slip')->getClientOriginalExtension();
                $path = "slip/{$year}/{$month}";
                $thumbnailPath = $request->file('thumbnail_slip')->storeAs($path, $filename, 'public');
            }

            // ✅ สร้าง Order
            $order = Order::create([
                'number_order'     => $validated['number_order'],
                'tracking_number'  => $validated['tracking_number'] ?? null,
                'transport_id'     => $validated['transport_id'] ?? null,
                'product_id'       => $validated['product_id'],
                'status_id'        => $validated['status_id'],
                'price'            => $validated['price'],
                'discount_percent' => $validated['discount_percent'] ?? 0,
                'special_discount' => $validated['special_discount'] ?? 0,
                'quantity'         => $validated['quantity'],
                'total_all'        => $validated['total_all'],
                'discount_all'     => $validated['discount_all'],
                'detail'           => $validated['detail'] ?? null,
                'thumbnail_slip'   => $thumbnailPath,
                'customer'         => [
                    'name'    => $validated['customer']['name'],
                    'phone'   => $validated['customer']['phone'],
                    'address' => $validated['customer']['address'],
                ],
            ]);

            return response()->json([
                'message' => 'สร้างคำสั่งซื้อเรียบร้อยแล้ว',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Order $order)
    {
        return $order->load('product');
    }

    public function update(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);

            // ✅ Validate แบบ optional (partial update)
            $validated = $request->validate([
                'number_order'     => 'sometimes|string|max:50|unique:orders,number_order,' . $order->id,
                'tracking_number'  => 'sometimes|string|max:100',
                'transport_id'     => 'sometimes|integer|exists:transports,id',
                'product_id'       => 'sometimes|integer|exists:products,id',
                'status_id'        => 'sometimes|integer|exists:status_order,id',
                'price'            => 'sometimes|numeric|min:0',
                'discount_percent' => 'sometimes|integer|min:0|max:100',
                'special_discount' => 'sometimes|numeric|min:0',
                'quantity'         => 'sometimes|integer|min:1',
                'total_all'        => 'sometimes|numeric|min:0',
                'discount_all'     => 'sometimes|numeric|min:0',
                'detail'           => 'sometimes|string',
                'thumbnail_slip'   => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
                'customer.name'    => 'sometimes|string|max:100',
                'customer.phone'   => 'sometimes|string|max:100',
                'customer.address' => 'sometimes|string|max:255',
            ]);

            // ✅ Upload slip ถ้ามี และลบเก่า
            if ($request->hasFile('thumbnail_slip')) {
                // ลบไฟล์เก่า
                if ($order->thumbnail_slip && Storage::disk('public')->exists($order->thumbnail_slip)) {
                    Storage::disk('public')->delete($order->thumbnail_slip);
                }

                $year = now()->year;
                $month = now()->format('m');
                $filename = time() . '_' . Str::random(8) . '.' . $request->file('thumbnail_slip')->getClientOriginalExtension();
                $path = "slip/{$year}/{$month}";
                $thumbnailPath = $request->file('thumbnail_slip')->storeAs($path, $filename, 'public');

                $order->thumbnail_slip = $thumbnailPath;
                $order->save();
            }

            // ✅ อัปเดตเฉพาะ field ที่ส่งมา
            $order->update([
                'number_order'     => $validated['number_order'] ?? $order->number_order,
                'tracking_number'  => $validated['tracking_number'] ?? $order->tracking_number,
                'transport_id'     => $validated['transport_id'] ?? $order->transport_id,
                'product_id'       => $validated['product_id'] ?? $order->product_id,
                'status_id'        => $validated['status_id'] ?? $order->status_id,
                'price'            => $validated['price'] ?? $order->price,
                'discount_percent' => $validated['discount_percent'] ?? $order->discount_percent,
                'special_discount' => $validated['special_discount'] ?? $order->special_discount,
                'quantity'         => $validated['quantity'] ?? $order->quantity,
                'total_all'        => $validated['total_all'] ?? $order->total_all,
                'discount_all'     => $validated['discount_all'] ?? $order->discount_all,
                'detail'           => $validated['detail'] ?? $order->detail,
                'thumbnail_slip'   => $thumbnailPath ?? $order->thumbnail_slip,
                'customer'         => [
                    'name'    => $validated['customer']['name'] ?? $order->customer['name'],
                    'phone'   => $validated['customer']['phone'] ?? $order->customer['phone'],
                    'address' => $validated['customer']['address'] ?? $order->customer['address'],
                ],
            ]);

            return response()->json([
                'message' => 'อัปเดตคำสั่งซื้อเรียบร้อยแล้ว',
                'data' => $order
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        if ($order->thumbnail_slip && Storage::disk('public')->exists($order->thumbnail_slip)) {
            Storage::disk('public')->delete($order->thumbnail_slip);
        }

        $order->delete();
        return response()->json([
            'message' => 'ลบคำสั่งซื้อสำเร็จ'
        ], 200);
    }
}
