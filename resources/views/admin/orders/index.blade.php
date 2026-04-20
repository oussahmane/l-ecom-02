@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-gray-800">Orders</h1>
    </div>

    @if(session('success'))
        <div class="p-4 mb-6 border-l-4 border-green-500 bg-white shadow-sm text-sm text-zinc-800" role="alert">
            <span class="font-bold">Success:</span> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="text-[11px] text-zinc-800 uppercase bg-zinc-50 border-b border-zinc-200">
                <tr>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Order ID</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Customer</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Amount</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Status</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">Date</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @forelse($orders as $order)
                    <tr class="bg-white hover:bg-zinc-50/50 transition duration-75">
                        <td class="px-6 py-4">
                            <span class="font-black text-zinc-900">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-zinc-800 text-sm">{{ $order->full_name }}</span>
                                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest">{{ $order->email }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-black text-zinc-900">{{ number_format($order->total_amount, 0) }} DZD</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusClasses = [
                                    'pending' => 'border-orange-200 bg-orange-50 text-orange-700',
                                    'processing' => 'border-blue-200 bg-blue-50 text-blue-700',
                                    'shipped' => 'border-cyan-200 bg-cyan-50 text-cyan-700',
                                    'delivered' => 'border-green-200 bg-green-50 text-green-700',
                                    'cancelled' => 'border-red-200 bg-red-50 text-red-700',
                                ];
                                $currentStatusClass = $statusClasses[$order->status] ?? 'border-zinc-200 bg-zinc-50 text-zinc-700';
                            @endphp
                            <span class="px-2 py-1 border text-[9px] font-black uppercase tracking-widest {{ $currentStatusClass }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-zinc-500 uppercase">{{ $order->created_at->format('M d, Y') }}</span>
                            <div class="text-[9px] text-zinc-300 font-bold tracking-widest">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-widest underline underline-offset-4 transition">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-400 italic">No orders received on the platform.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($orders->hasPages())
            <div class="px-6 py-4 bg-zinc-50 border-t border-zinc-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
