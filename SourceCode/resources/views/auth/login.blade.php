@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="max-w-3xl mx-auto mt-8 grid md:grid-cols-2 rounded-lg overflow-hidden border border-slate-200 bg-white shadow-sm">
    <div class="relative overflow-hidden bg-gradient-to-br from-laut-dark to-laut text-white p-8 flex flex-col justify-between gap-8">
        <span class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-white/10"></span>
        <span class="absolute -left-8 bottom-10 w-28 h-28 rounded-full bg-white/10"></span>
        <div class="relative">
            <div class="flex items-center gap-3 mb-6">
                <x-logo class="w-11 h-11" />
                <span class="text-2xl font-bold">LaundryKu</span>
            </div>
            <p class="text-white/80 text-sm">Kelola pesanan laundry kiloan, antar-jemput, dan laporan pendapatan dalam satu tempat, tanpa nota kertas.</p>
        </div>
        <ul class="relative space-y-2 text-sm text-white/90">
            <li>Pesanan dan status cucian</li>
            <li>Antar-jemput dengan kurir dan zona ongkir</li>
            <li>Laporan pendapatan berdasarkan rentang tanggal</li>
        </ul>
    </div>
    <div class="p-8">
        <h1 class="text-xl font-bold text-laut">Masuk</h1>
        <p class="text-sm text-slate-500 mb-5">Gunakan akun admin atau kasir.</p>
        <form method="POST" action="{{ route('login') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm mb-1">Kata sandi</label>
                <input type="password" name="password" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
            <button class="w-full bg-laut hover:bg-laut-dark text-white text-sm py-2 rounded">Masuk</button>
        </form>
    </div>
</div>
@endsection
