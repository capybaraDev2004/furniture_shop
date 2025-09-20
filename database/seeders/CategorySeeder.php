<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Giường Ngủ',
                'description' => 'Các loại giường ngủ cao cấp, thiết kế hiện đại',
                'slug' => 'giuong-ngu',
            ],
            [
                'name' => 'Tủ Quần Áo',
                'description' => 'Tủ quần áo đa năng, tiết kiệm không gian',
                'slug' => 'tu-quan-ao',
            ],
            [
                'name' => 'Tủ Bếp',
                'description' => 'Tủ bếp thông minh, thiết kế tiện dụng',
                'slug' => 'tu-bep',
            ],
            [
                'name' => 'Bàn Ghế',
                'description' => 'Bàn ghế ăn, bàn làm việc chất lượng cao',
                'slug' => 'ban-ghe',
            ],
            [
                'name' => 'Sofa',
                'description' => 'Sofa phòng khách, sofa góc đẹp mắt',
                'slug' => 'sofa',
            ],
            [
                'name' => 'Tủ Trang Trí',
                'description' => 'Tủ trang trí, kệ sách đa dạng mẫu mã',
                'slug' => 'tu-trang-tri',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Categories seeded successfully!');
    }
}
