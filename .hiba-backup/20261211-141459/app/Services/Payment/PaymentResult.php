<?php

namespace App\Services\Payment;

class PaymentResult
{
    public function __construct(
        public bool $success,
        public ?string $gatewayTrxId = null,
        public ?string $message = null,
        public array $raw = [],
        public string $status = 'completed', // completed | failed
    ) {}

    public static function ok(?string $trxId, array $raw = []): self
    {
        return new self(true, $trxId, null, $raw);
    }

    public static function fail(string $message, array $raw = []): self
    {
        return new self(false, null, $message, $raw, 'failed');
    }
}
