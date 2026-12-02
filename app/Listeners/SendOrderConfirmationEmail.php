<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Mail\OrderCreatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail implements ShouldQueue
{
    public function handle(OrderCreated $event): void
    {
        // Если заказ сделал гость, берем email из заказа (если добавишь поле) или заглушку
        $email = $event->order->user?->email ?? 'guest@example.com';

        Mail::to($email)->send(new OrderCreatedMail($event->order));
    }
}
