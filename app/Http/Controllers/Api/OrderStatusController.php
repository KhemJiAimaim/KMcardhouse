<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderStatus;
use App\Models\Transport;
use Illuminate\Http\Request;

class OrderStatusController extends Controller
{
    // transport
    public function index()
    {
        try {
            $transport = Transport::all();
            return response()->json([
                'message' => 'ข้อมูลทั้งหมด',
                'data' => $transport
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
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'display' => 'boolean'
            ]);

            $transport = Transport::create($validated);

            return response()->json([
                'message' => 'เพิ่มขนส่งเรียบร้อยแล้ว',
                'data' => $transport
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $transport = Transport::findOrFail($id);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'display' => 'boolean'
            ]);

            $transport->update($validated);

            return response()->json([
                'message' => 'เพิ่มขนส่งเรียบร้อยแล้ว',
                'data' => $transport
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $transport = Transport::findOrFail($id);

            $transport->delete();

            return response()->json([
                'message' => 'เพิ่มหมวดหมู่เรียบร้อยแล้ว',
                'data' => $transport
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    // orderStatus
    public function indexOrderStatus()
    {
        try {
            $orderStatus = OrderStatus::all();
            return response()->json([
                'message' => 'ข้อมูลทั้งหมด',
                'data' => $orderStatus
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function storeOrderStatus(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'display' => 'boolean'
            ]);

            $orderStatus = OrderStatus::create($validated);

            return response()->json([
                'message' => 'เพิ่มสถานะออเดอร์เรียบร้อยแล้ว',
                'data' => $orderStatus
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateOrderStatus(Request $request, string $id)
    {
        try {
            $orderStatus = OrderStatus::findOrFail($id);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'display' => 'boolean'
            ]);

            $orderStatus->update($validated);

            return response()->json([
                'message' => 'อัพเดทสถานะออเดอร์เรียบร้อยแล้ว',
                'data' => $orderStatus
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroyOrderStatus(string $id)
    {
        try {
            $orderStatus = OrderStatus::findOrFail($id);

            $orderStatus->delete();

            return response()->json([
                'message' => 'ลบสถานะออเดอร์เรียบร้อยแล้ว',
                'data' => $orderStatus
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
