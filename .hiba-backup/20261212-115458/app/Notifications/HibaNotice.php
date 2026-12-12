<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HibaNotice extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $body,
        public string $icon = 'notifications',
        public ?string $url = null,
        /** কোন ধরনের খবর — Notifier::TYPE_* (ইমেইল/SMS ফিল্টারে কাজে লাগে) */
        public string $type = 'general',
    ) {}

    /** v19 — চ্যানেলের তালিকা বাইরে থেকে দেওয়া যায় (ডাটাবেস + mail + ...) */
    public function forChannels(array $channels): static
    {
        $this->channelOverride = array_values(array_unique($channels));

        return $this;
    }

    /** @var array<int, string>|null */
    private ?array $channelOverride = null;

    public function via(object $notifiable): array
    {
        return $this->channelOverride ?? ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['icon' => $this->icon, 'title' => $this->title, 'body' => $this->body, 'url' => $this->url];
    }

    /** ইমেইল — ইনলাইন স্টাইলের সরল বাংলা মেইল (সব মেইল ক্লায়েন্টে দেখতে ভালো) */
    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject(setting('site.name', 'হীবা').' — '.$this->title)
            ->greeting('আসসালামু আলাইকুম'.(filled($notifiable->name ?? null) ? ' '.$notifiable->name : '').',')
            ->line($this->body);

        if ($this->url) {
            $mail->action('বিস্তারিত দেখুন', $this->url);
        }

        $mail->salutation('— '.setting('site.name', 'হীবা').' · প্রতিবেশী সহযোগিতা');

        // গ্রেটিং-স্যালুটেশন ইংরেজি টেমপ্লেটে "Hello/Regards" দেখায় — সেটা বন্ধ
        return $mail->line('আপনি এই মেইল পাচ্ছেন কারণ আপনি '.setting('site.name', 'হীবা').'-তে নিবন্ধিত।');
    }
}
