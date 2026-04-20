@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-zinc-900">
            Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} details
        </h1>
        <div class="flex items-center space-x-4">
            <span class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Placed on {{ $order->created_at->format('M d, Y \a\t H:i') }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 mb-6 border-l-4 border-green-500 bg-white shadow-sm text-sm text-zinc-800" role="alert">
            <span class="font-bold uppercase text-[10px] tracking-widest mr-2">Success:</span> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Main Fulfillment Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Universal Order Info -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Order Logistics Matrix</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 divide-x divide-zinc-100">
                    <!-- General -->
                    <div class="p-6">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-4 block">General</label>
                        <div class="space-y-2">
                            <p class="text-xs font-black uppercase text-zinc-800">Date: <span class="font-bold normal-case text-zinc-600">{{ $order->created_at->format('Y-m-d H:i') }}</span></p>
                            <p class="text-xs font-black uppercase text-zinc-800">Status: <span class="px-2 py-0.5 bg-zinc-900 text-white text-[9px] tracking-widest">{{ $order->status }}</span></p>
                            <p class="text-xs font-black uppercase text-zinc-800">Customer: <span class="font-bold normal-case text-blue-600 underline">{{ $order->user_id ?? 'Guest Client' }}</span></p>
                        </div>
                    </div>
                    <!-- Billing -->
                    <div class="p-6">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-4 block">Billing Information</label>
                        <address class="not-italic space-y-1">
                            <p class="text-sm font-black text-zinc-900">{{ $order->full_name }}</p>
                            <p class="text-xs font-bold text-blue-600">{{ $order->email }}</p>
                            <p class="text-xs font-bold text-zinc-600">{{ $order->phone }}</p>
                        </address>
                    </div>
                    <!-- Shipping -->
                    <div class="p-6">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-400 mb-4 block">Shipping Destination</label>
                        <address class="not-italic space-y-1">
                            <p class="text-sm font-bold text-zinc-800">{{ $order->address }}</p>
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">{{ $order->city }}, {{ $order->postal_code }}</p>
                            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">Algeria (Standard)</p>
                        </address>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="wp-box overflow-hidden">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Composition & Scale</h2>
                </div>
                <table class="wp-table">
                    <thead>
                        <tr>
                            <th class="w-16"></th>
                            <th>Garment / Attribute</th>
                            <th class="text-right">Rate</th>
                            <th class="text-center w-20">Qty</th>
                            <th class="text-right">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td class="py-3 px-4">
                                <div class="w-12 h-12 bg-zinc-100 border border-zinc-100 overflow-hidden">
                                    @if($item->product && $item->product->primaryImage)
                                        <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" class="w-full h-full object-cover grayscale">
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-col">
                                    <span class="font-black text-zinc-900 text-sm">{{ $item->product->name ?? 'Archived Component' }}</span>
                                    <div class="flex items-center space-x-3 mt-1">
                                        @if($item->color)
                                            <div class="flex items-center space-x-1">
                                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $item->color->hex }}"></span>
                                                <span class="text-[9px] font-black uppercase text-zinc-400 tracking-tighter">{{ $item->color->name }}</span>
                                            </div>
                                        @endif
                                        @if($item->size)
                                            <span class="text-[9px] font-black uppercase text-zinc-400 tracking-tighter">Size: {{ $item->size->size }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-right font-bold text-zinc-500">{{ number_format($item->price, 0) }} DZD</td>
                            <td class="text-center font-black text-zinc-900">{{ $item->quantity }}</td>
                            <td class="text-right font-black text-zinc-900">{{ number_format($item->price * $item->quantity, 0) }} DZD</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-zinc-50">
                        <tr>
                            <td colspan="4" class="py-4 px-6 text-right text-[10px] font-black uppercase tracking-widest text-zinc-400">Fulfillment Total</td>
                            <td class="py-4 px-6 text-right text-xl font-black text-zinc-900">{{ number_format($order->total_amount, 0) }} DZD</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Sidebar Actions Column -->
        <div class="space-y-6">
            <!-- Order Actions -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Order Actions</h2>
                </div>
                <div class="p-6 space-y-6">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PATCH')
                        
                        <div>
                            <label for="status" class="block text-[9px] font-black uppercase tracking-widest text-zinc-400 mb-3">Fulfillment Status</label>
                            <select name="status" id="status" class="block w-full border-zinc-200 bg-zinc-50 text-[11px] font-black uppercase tracking-widest focus:ring-blue-500 py-2.5">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div>
                            <label for="payment_status" class="block text-[9px] font-black uppercase tracking-widest text-zinc-400 mb-3">Financial Pulse</label>
                            <select name="payment_status" id="payment_status" class="block w-full border-zinc-200 bg-zinc-50 text-[11px] font-black uppercase tracking-widest focus:ring-blue-500 py-2.5">
                                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Verified Paid</option>
                                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed Transaction</option>
                                <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>

                        <button type="submit" class="wp-btn-primary w-full py-4">
                            Apply Execution
                        </button>
                    </form>
                </div>
            </div>

            <!-- Notes -->
            @if($order->notes)
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Client Intelligence</h2>
                </div>
                <div class="p-6 bg-yellow-50/30">
                    <p class="text-xs font-bold text-zinc-600 leading-relaxed italic border-l-2 border-zinc-200 pl-4">"{{ $order->notes }}"</p>
                </div>
            </div>
            @endif

            <!-- Telemetry -->
            <div class="wp-box">
                <div class="wp-box-header">
                    <h2 class="wp-box-title">Telemetery Hash</h2>
                </div>
                <div class="p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Protocol</span>
                        <span class="text-[10px] font-black text-zinc-800 uppercase">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-zinc-50 pt-3">
                        <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Hash ID</span>
                        <span class="text-[9px] font-bold text-zinc-400 truncate max-w-[120px]">{{ $order->transaction_id ?? 'None' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
