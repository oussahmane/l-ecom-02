@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-normal text-gray-800">Users</h1>
    </div>

    <div class="bg-white border border-zinc-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="text-[11px] text-zinc-800 uppercase bg-zinc-50 border-b border-zinc-200">
                <tr>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest">User Identity</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Security Role</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Registration</th>
                    <th scope="col" class="px-6 py-3 font-black tracking-widest text-center">Activity</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200">
                @forelse($users as $user)
                    <tr class="bg-white hover:bg-zinc-50/50 transition duration-75">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 bg-zinc-700 border border-zinc-600 rounded-full overflow-hidden flex-shrink-0">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=ffffff&background=1d2327" alt="avatar">
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-black text-zinc-800 text-sm">{{ $user->name }}</span>
                                    <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($user->role === 'admin')
                                <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest border border-red-200 bg-red-50 text-red-700 italic">Administrator</span>
                            @else
                                <span class="px-2 py-1 text-[9px] font-black uppercase tracking-widest border border-blue-200 bg-blue-50 text-blue-700">Subscriber</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-bold text-zinc-500">{{ $user->created_at->format('M d, Y') }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-black text-zinc-800">{{ $user->orders_count ?? 0 }}</span>
                            <span class="text-[9px] text-zinc-400 font-bold ml-1 uppercase">Orders</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-zinc-400 italic">No users registered in the platform.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($users->hasPages())
            <div class="px-6 py-4 bg-zinc-50 border-t border-zinc-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
