<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $verificationCode;
    public $userName;
    public $loginTime;

    /**
     * Tạo instance mới của mail xác thực đăng nhập
     */
    public function __construct($verificationCode, $userName, $loginTime)
    {
        $this->verificationCode = $verificationCode;
        $this->userName = $userName;
        $this->loginTime = $loginTime;
    }

    /**
     * Lấy envelope của mail
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mã xác thực đăng nhập - Furniture Shop',
        );
    }

    /**
     * Lấy nội dung của mail
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.login-verification',
            with: [
                'verificationCode' => $this->verificationCode,
                'userName' => $this->userName,
                'loginTime' => $this->loginTime,
            ],
        );
    }

    /**
     * Lấy attachments của mail
     */
    public function attachments(): array
    {
        return [];
    }
}
