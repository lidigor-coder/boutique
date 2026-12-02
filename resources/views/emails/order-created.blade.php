<h2>Спасибо за заказ №{{ $order->id }}!</h2>
<p>Здравствуйте, {{ $order->customer_name }}!</p>
<p>Ваш заказ на сумму <strong>${{ number_format($order->total_price, 2) }}</strong> принят в обработку.</p>
<p>Адрес доставки: {{ $order->shipping_address }}</p>
