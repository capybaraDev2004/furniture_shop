<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Tiêu đề tin tức
            $table->string('slug')->unique(); // URL slug
            $table->text('excerpt'); // Tóm tắt ngắn
            $table->longText('content'); // Nội dung chi tiết
            $table->string('featured_image')->nullable(); // Ảnh đại diện
            $table->enum('type', ['trend', 'promotion', 'general'])->default('general'); // Loại tin tức
            $table->enum('status', ['draft', 'published'])->default('draft'); // Trạng thái
            $table->integer('views')->default(0); // Lượt xem
            $table->timestamp('published_at')->nullable(); // Ngày xuất bản
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
