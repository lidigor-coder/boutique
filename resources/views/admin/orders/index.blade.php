@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-serif">Админка: Заказы</h1>
        <a href="{{ route('admin.products.index') }}" class="text-sm underline">Управление товарами &rarr;</a>
    </div>

    <div class="bg-white border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-100 border-b text-xs uppercase text-stone-500">
                <tr>
                    <th class="p-4">№</th>
                    <th class="p-4">Клиент</th>
                    <th class="p-4">Состав</th>
                    <th class="p-4">Сумма</th>
                    <th class="p-4">Статус</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b">
                        <td class="p-4 font-medium">#{{ $order->id }}</td>
                        <td class="p-4">
                            <div>{{ $order->customer_name }}</div>
                            <div class="text-xs text-stone-500">{{ $order->customer_phone }}</div>
                        </td>
                        <td class="p-4 text-xs">
                            @foreach ($order->items as $item)
                                <div>{{ $item->product_title }} &times; {{ $item->quantity }}</div>
                            @endforeach
                        </td>
                        <td class="p-4 font-semibold">${{ $order->total_price }}</td>
                        <td class="p-4">
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border p-1.5 rounded text-xs">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected($order->status === $status)>
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-stone-900 text-white px-3 py-1 rounded text-xs">ОК</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
