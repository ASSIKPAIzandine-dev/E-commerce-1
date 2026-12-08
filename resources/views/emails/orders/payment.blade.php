<h1>Paiement confirmé</h1>

<p>Commande : <strong>{{ $order->order_number }}</strong></p>

<p>Un paiement a été confirmé pour votre commande passée chez <strong>{{ \App\Support\Settings::get('store_name') }}</strong>.</p>

@if ($order->items->isNotEmpty())
    <ul>
        @foreach ($order->items as $item)
            <li>{{ $item->quantity }} × {{ $item->product_name }} — {{ number_format((float) $item->unit_price, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</li>
        @endforeach
    </ul>
@endif

<p>Total : <strong>{{ number_format((float) $order->total, 0, ',', ' ') }} {{ \App\Support\Settings::get('currency_symbol') }}</strong></p>

<p>Moyen de paiement : <strong>{{ $order->payment_method_label }}</strong></p>

<p>Expédition de : <strong>{{ $order->customer_name }}</strong> — {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_zip }}, {{ $order->shipping_country }}</p>

<p>Un e-mail de suivi vous a été adressé à l’adresse indiquée lors de la commande.</p>
