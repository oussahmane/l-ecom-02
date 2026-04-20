@extends('layouts.store')

@section('content')
<div class="py-32 bg-[#f9f9f9] min-h-[85vh] flex items-center justify-center px-6">
    <div class="max-w-lg w-full bg-white border border-zinc-200 p-16 text-center">
        <div class="w-20 h-20 bg-black text-white flex items-center justify-center mx-auto mb-10">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-300 mb-4 block">Order Finalized</span>
        <h1 class="text-4xl font-black uppercase tracking-tighter text-black mb-8 font-display">Confirmed</h1>
        
        <p class="text-[13px] text-zinc-500 mb-12 max-w-xs mx-auto leading-relaxed font-medium">
            Your selection <span class="text-black font-black">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span> has been captured correctly. 
            Domestic shipping to <span class="text-black uppercase font-black">{{ $order->city }}</span> is now being organized.
        </p>

        <div class="border-y border-zinc-100 py-10 mb-12 space-y-8 text-[11px] font-black uppercase tracking-widest text-[#333333]">
             <div class="flex justify-between items-center text-zinc-400">
                 <span>Settlement</span>
                 <span class="text-black italic">Cash on Delivery</span>
             </div>
             <div class="flex justify-between items-center text-zinc-400">
                 <span>Items Count</span>
                 <span class="text-black">{{ count($order->items ?? []) }} Pieces</span>
             </div>
             <div class="flex justify-between items-center pt-8 border-t border-zinc-100 mt-4">
                 <span class="text-sm text-black">Total Paid at Door</span>
                 <span class="text-2xl font-black text-black">{{ number_format($order->total_amount, 0) }} DZD</span>
             </div>
        </div>

        <div class="space-y-6">
            <a href="{{ route('shop.index') }}" class="block w-full btn-primary py-6">Return to Collections</a>
            <p class="text-[9px] font-black uppercase tracking-widest text-zinc-300">Algeria Domestic Logistics &middot; Secure Handling</p>
        </div>
    </div>
</div>
@endsection
