<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // โมเดลที่ใช้ในการจัดการออเดอร์

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // ตรวจสอบข้อมูลที่ส่งเข้ามา
        $validatedData = $request->validate([
            'items' => 'required|array', // ข้อมูลรายการต้องมี
            'phone' => 'required|string', // ต้องมีหมายเลขโทรศัพท์
            'name' => 'required|string', // ต้องมีชื่อ
        ]);

        // สร้างคำสั่งซื้อใหม่
        try {
            $order = Order::create([
                'user_id' => auth()->id(), // ใช้ ID ของผู้ใช้งานที่เข้าสู่ระบบ
                'items' => json_encode($validatedData['items']), // แปลงรายการเป็น JSON
                'phone' => $validatedData['phone'],
                'name' => $validatedData['name'],
            ]);

            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred while placing the order.']);
        }
    }
}

