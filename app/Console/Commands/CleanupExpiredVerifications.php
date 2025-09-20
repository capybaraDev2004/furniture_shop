<?php

namespace App\Console\Commands;

use App\Services\LoginVerificationService;
use Illuminate\Console\Command;

class CleanupExpiredVerifications extends Command
{
    /**
     * Tên và signature của command
     */
    protected $signature = 'verification:cleanup {--force : Bỏ qua xác nhận}';

    /**
     * Mô tả command
     */
    protected $description = 'Dọn dẹp các mã xác thực đăng nhập đã hết hạn';

    /**
     * Service xử lý verification
     */
    protected $verificationService;

    /**
     * Tạo instance mới của command
     */
    public function __construct(LoginVerificationService $verificationService)
    {
        parent::__construct();
        $this->verificationService = $verificationService;
    }

    /**
     * Thực thi command
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('Bạn có chắc chắn muốn dọn dẹp các mã xác thực đã hết hạn?')) {
                $this->info('Đã hủy bỏ.');
                return 0;
            }
        }

        $this->info('Đang dọn dẹp các mã xác thực đã hết hạn...');

        try {
            // Gọi service để dọn dẹp
            $this->verificationService->cleanupExpiredCodes();

            $this->info('✅ Dọn dẹp thành công!');
            $this->info('Các mã xác thực đã hết hạn và đã sử dụng đã được xóa.');

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Có lỗi xảy ra: ' . $e->getMessage());
            return 1;
        }
    }
}
