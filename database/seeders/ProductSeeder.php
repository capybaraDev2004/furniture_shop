<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Thêm dòng này
use Illuminate\Support\Carbon;     // Nếu dùng now()

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('products')->insert([
        [
            'category_id'=>1,
            'name'=>'Giường gỗ sồi Bắc Âu 1m6',
            'description'=>'Thiết kế tối giản, vân gỗ sồi đẹp.',
            'price'=>6990000,
            'image'=>'https://images.unsplash.com/photo-1549187774-b4e9b0445b41?q=80&w=1200&auto=format&fit=crop',
            'created_at'=>now(),'updated_at'=>now()
        ],
        [
            'category_id'=>2,
            'name'=>'Tủ quần áo cửa lùa 2m',
            'description'=>'Cửa lùa tiết kiệm diện tích, kính mờ.',
            'price'=>11290000,
            'image'=>'https://images.unsplash.com/photo-1600573472591-ee6c8e695012?q=80&w=1200&auto=format&fit=crop',
            'created_at'=>now(),'updated_at'=>now()
        ],
        [
            'category_id'=>3,
            'name'=>'Combo Giường 1m6 + Tủ 2m',
            'description'=>'Combo tiết kiệm 12%, tặng lắp đặt.',
            'price'=>15990000,
            'image'=>'https://images.unsplash.com/photo-1616596874458-2981d5f3e3bb?q=80&w=1200&auto=format&fit=crop',
            'created_at'=>now(),'updated_at'=>now()
        ],
    ]);
}

}
