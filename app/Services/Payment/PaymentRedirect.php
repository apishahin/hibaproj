<?php

namespace App\Services\Payment;

/** গেটওয়েতে পাঠানোর ফল — হয় بیرونی URL, নয়তো সাইটের ভেতরের ডেমো পেমেন্ট পাতা */
class PaymentRedirect
{
    public function __construct(
        public string $url,
        public bool $external = false,
        public string $method = 'GET',
        public ?string $gatewayReference = null,
    ) {}
}
