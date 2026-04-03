@extends('admin.layouts.app')

@section('title', 'Users - Admin')

@section('header', 'Users')

@section('content')
<div class="card rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="table-header">
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Name</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Email</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Orders</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Joined</th>
                <th class="text-left py-5 px-6 font-semibold text-warm-gray">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="table-row border-t transition" style="border-color: #E8D5A3;">
                <td class="py-5 px-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold to-gold-dark flex items-center justify-center text-white font-bold">{{ substr($user->name, 0, 1) }}</div>
                        <span class="font-semibold text-navy">{{ $user->name }}</span>
                    </div>
                </td>
                <td class="py-5 px-6 text-warm-gray">{{ $user->email }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ $user->orders->count() }}</td>
                <td class="py-5 px-6 text-warm-gray">{{ $user->created_at->format('M d, Y') }}</td>
                <td class="py-5 px-6">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg transition hover:scale-110" style="background: rgba(201, 162, 39, 0.1); color: #C9A227;">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-8">
    {{ $users->links() }}
</div>
@endsection
