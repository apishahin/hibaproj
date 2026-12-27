<?php

namespace App\Services\Payment;

use App\Models\Donation;

/**
 * প্রতিটি পেমেন্ট গেটওয়েকে এই চুক্তি মানতে হবে।
 * নতুন গেটওয়ে (নগদ, রকেট) যোগ করতে শুধু একটি ক্লাস লিখলেই হবে।
 */
interface PaymentGateway
{
    /** Donation কে গেটওয়েতে পাঠানোর জন্য পেমেন্ট URL/অ্যাকশন তৈরি করে */
    public function start(Donation $donation): PaymentRedirect;

    /** গেটওয়ে থেকে ফেরত আসা কলব্যাক যাচাই করে */
    public function verify(array $payload, ?Donation $donation = null): PaymentResult;
}
