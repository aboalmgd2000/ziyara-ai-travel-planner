<?php

namespace App\Mail;

use App\Models\Booking; // تأكد من استدعاء الموديل
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartnerBookingNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $booking; // تعريف المتغير اللي هيشيل الداتا

    /**
     * نمرر الحجز هنا وقت ما بننادي على الإيميل
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * عنوان الرسالة اللي هيظهر للبارتنر في الإيميل
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ziyara - New Booking Confirmation #' . $this->booking->id,
        );
    }

    /**
     * هنا بنحدد الفيو (HTML) اللي هيتبعت كإيميل
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.partner_notification', // لازم نكريت الملف ده في الفولدر ده
        );
    }

    public function attachments(): array
    {
        return [];
    }
}