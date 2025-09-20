<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy tất cả sản phẩm
        $products = Product::all();
        
        // Lấy một số user để tạo đánh giá
        $users = User::where('is_admin', false)->take(10)->get();
        
        if ($users->isEmpty()) {
            // Tạo user mẫu nếu chưa có
            $users = collect();
            for ($i = 1; $i <= 5; $i++) {
                $user = User::create([
                    'name' => "Khách hàng {$i}",
                    'email' => "customer{$i}@example.com",
                    'password' => bcrypt('password'),
                    'is_admin' => false,
                ]);
                $users->push($user);
            }
        }

        // Đánh giá mẫu với nội dung đa dạng
        $sampleReviews = [
            [
                'rating' => 5,
                'comments' => [
                    'Sản phẩm rất đẹp và chất lượng tốt!',
                    'Giao hàng nhanh, đóng gói cẩn thận.',
                    'Rất hài lòng với sản phẩm này.',
                    'Chất lượng vượt mong đợi, sẽ mua lại.',
                    'Sản phẩm đẹp, giá cả hợp lý.',
                    'Thiết kế hiện đại, phù hợp với không gian.',
                    'Chất liệu tốt, bền đẹp.',
                    'Dịch vụ tư vấn nhiệt tình.',
                    'Sản phẩm đúng như mô tả.',
                    'Rất recommend cho mọi người!'
                ]
            ],
            [
                'rating' => 4,
                'comments' => [
                    'Sản phẩm tốt, giá cả hợp lý.',
                    'Chất lượng ổn, giao hàng đúng hẹn.',
                    'Thiết kế đẹp, phù hợp với nội thất.',
                    'Sản phẩm đúng như hình ảnh.',
                    'Chất liệu tốt, giá cả phải chăng.',
                    'Giao hàng nhanh, đóng gói cẩn thận.',
                    'Sản phẩm đẹp, sẽ cân nhắc mua thêm.',
                    'Chất lượng tốt, thiết kế hiện đại.',
                    'Hài lòng với sản phẩm.',
                    'Sản phẩm đúng như mong đợi.'
                ]
            ],
            [
                'rating' => 3,
                'comments' => [
                    'Sản phẩm ổn, không có gì đặc biệt.',
                    'Chất lượng bình thường, giá cả hợp lý.',
                    'Sản phẩm đúng như mô tả.',
                    'Thiết kế đơn giản, phù hợp.',
                    'Chất liệu ổn, giá cả phải chăng.',
                    'Sản phẩm đúng như hình ảnh.',
                    'Chất lượng bình thường.',
                    'Thiết kế đẹp nhưng chất liệu hơi mỏng.',
                    'Sản phẩm ổn, không có gì nổi bật.',
                    'Chất lượng đúng với giá tiền.'
                ]
            ],
            [
                'rating' => 2,
                'comments' => [
                    'Sản phẩm không như mong đợi.',
                    'Chất lượng hơi thấp so với giá.',
                    'Thiết kế đẹp nhưng chất liệu không tốt.',
                    'Sản phẩm có một số lỗi nhỏ.',
                    'Giao hàng chậm hơn dự kiến.',
                    'Chất lượng không ổn định.',
                    'Sản phẩm có thể tốt hơn.',
                    'Thiết kế đẹp nhưng độ bền chưa cao.',
                    'Chất liệu hơi mỏng.',
                    'Sản phẩm cần cải thiện thêm.'
                ]
            ],
            [
                'rating' => 1,
                'comments' => [
                    'Sản phẩm không đúng như mô tả.',
                    'Chất lượng rất thấp, không nên mua.',
                    'Sản phẩm có nhiều lỗi.',
                    'Giao hàng chậm, đóng gói không cẩn thận.',
                    'Chất liệu kém, dễ hỏng.',
                    'Sản phẩm không đáng giá tiền.',
                    'Thiết kế không đẹp như hình.',
                    'Chất lượng rất tệ.',
                    'Sản phẩm có vấn đề về chất lượng.',
                    'Không hài lòng với sản phẩm này.'
                ]
            ]
        ];

        // Tạo đánh giá cho mỗi sản phẩm
        foreach ($products as $product) {
            // Tạo 3-8 đánh giá ngẫu nhiên cho mỗi sản phẩm
            $reviewCount = rand(3, 8);
            
            for ($i = 0; $i < $reviewCount; $i++) {
                $reviewData = $sampleReviews[array_rand($sampleReviews)];
                $rating = $reviewData['rating'];
                $comment = $reviewData['comments'][array_rand($reviewData['comments'])];
                $user = $users->random();
                
                // Tạo đơn hàng mẫu cho đánh giá
                $order = Order::create([
                    'user_id' => $user->id,
                    'receiver_name' => $user->name,
                    'phone' => '0' . rand(100000000, 999999999),
                    'address' => 'Địa chỉ mẫu ' . rand(1, 100),
                    'total' => $product->current_price,
                    'status' => 'delivered',
                    'payment_status' => 'paid',
                    'is_paid' => true,
                    'payment_method' => 'COD',
                    'created_at' => Carbon::now()->subDays(rand(1, 90)),
                ]);

                // Tạo order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => 1,
                    'price' => $product->current_price,
                    'subtotal' => $product->current_price,
                ]);

                // Tạo đánh giá
                Review::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'rating' => $rating,
                    'comment' => $comment,
                    'is_approved' => true,
                    'created_at' => Carbon::now()->subDays(rand(1, 60)),
                ]);
            }
        }

        $this->command->info('Đã tạo ' . Review::count() . ' đánh giá mẫu cho ' . $products->count() . ' sản phẩm');
    }
}
