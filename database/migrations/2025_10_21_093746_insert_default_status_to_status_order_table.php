<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('status_order')->insert([
            ['id' => 1, 'title' => 'รับออเดอร์',   'display' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'title' => 'ชำระเงิน',     'display' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'title' => 'กำลังจัดทำ',   'display' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'title' => 'มีข้อผิดพลาด', 'display' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'title' => 'จัดส่งสินค้า', 'display' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'title' => 'ยกเลิก',       'display' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'title' => 'สำเร็จ',       'display' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('status_order')->whereIn('id', [1, 2, 3, 4, 5, 6, 7])->delete();
    }
};
