@extends('layouts.staff')

@section('title', 'User Management')

@section('content')
<div class="space-y-12">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-black text-gray-900 leading-none font-outfit">User Management</h2>
            <p class="text-sm font-medium text-gray-500 mt-3 tracking-tight">Manage staff permissions and customer portal access.</p>
        </div>
        <button class="bg-[#F53003] text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-red-500/20 hover:bg-[#D42902] transition-all flex items-center gap-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New User
        </button>
    </div>

    <!-- User Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex items-center gap-6">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354l1.1.274a2 2 0 002.348 1.487l.453-.113a2.001 2.001 0 011.054 3.86l-.454.113a2 2 0 00-1.487 2.347l.274 1.1a2 2 0 01-3.86 1.054l-.274-1.1a2 2 0 00-2.347-1.487l-.453.113a2.001 2.001 0 01-1.054-3.86l.454-.113a2 2 0 001.487-2.347l-.274-1.1a2 2 0 013.86-1.054z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Staff</p>
                <h3 class="text-3xl font-black text-gray-900 font-outfit">12</h3>
            </div>
        </div>
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex items-center gap-6">
            <div class="w-16 h-16 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Active Customers</p>
                <h3 class="text-3xl font-black text-gray-900 font-outfit">842</h3>
            </div>
        </div>
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex items-center gap-6">
            <div class="w-16 h-16 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center border border-green-100">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 10c-1.397 0-2.731-.239-3.974-.682m11.416 0A12.02 12.02 0 003 12c0 3.84 1.79 7.27 4.584 9.518m11.416-13.534A12.02 12.02 0 003 12c0-3.84 1.79-7.27 4.584-9.518"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Online Now</p>
                <h3 class="text-3xl font-black text-gray-900 font-outfit">5</h3>
            </div>
        </div>
    </div>

    <!-- User Table -->
    <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">User Details</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Role</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Last Active</th>
                        <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach([
                        ['name' => 'Admin User', 'email' => 'admin@autocheck.com', 'role' => 'Administrator', 'status' => 'Active', 'active' => 'Now'],
                        ['name' => 'Staff Member', 'email' => 'staff1@autocheck.com', 'role' => 'Staff', 'status' => 'Active', 'active' => '10m ago'],
                        ['name' => 'Robert Johnson', 'email' => 'robert.johnson@email.com', 'role' => 'Customer', 'status' => 'Active', 'active' => '2h ago'],
                        ['name' => 'Maria Santos', 'email' => 'maria@example.com', 'role' => 'Customer', 'status' => 'Inactive', 'active' => '2d ago'],
                    ] as $user)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center font-black text-gray-400 text-xs">
                                    {{ substr($user['name'], 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-gray-900 leading-none">{{ $user['name'] }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 mt-2">{{ $user['email'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $user['role'] === 'Administrator' ? 'bg-purple-50 text-purple-600' : ($user['role'] === 'Staff' ? 'bg-blue-50 text-blue-600' : 'bg-gray-100 text-gray-500') }}">
                                {{ $user['role'] }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full {{ $user['status'] === 'Active' ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                <span class="text-[10px] font-bold text-gray-600 tracking-tight">{{ $user['status'] }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-xs text-gray-500 font-bold uppercase tracking-tighter">
                            {{ $user['active'] }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button class="p-2 text-gray-400 hover:text-gray-900 transition-colors rounded-lg hover:bg-gray-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-rose-600 transition-colors rounded-lg hover:bg-rose-50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
