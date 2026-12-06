<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-laut-dark to-laut text-white p-6 md:p-8 mb-6">
    <span class="absolute -right-10 -top-12 w-48 h-48 rounded-full bg-white/10"></span>
    <span class="absolute right-24 -bottom-10 w-24 h-24 rounded-full bg-white/10"></span>
    <div class="relative">
        <p class="text-white/70 text-sm"><?php echo e(now()->locale('id')->translatedFormat('l, d F Y')); ?></p>
        <h1 class="text-2xl md:text-3xl font-bold mt-1">Halo, <?php echo e(auth()->user()->name); ?></h1>
        <p class="text-white/80 text-sm mt-1">Ada <?php echo e($diproses); ?> pesanan sedang diproses dan <?php echo e($siapDiambil); ?> siap diambil.</p>
        <div class="flex flex-wrap gap-2 mt-5 text-sm">
            <a href="<?php echo e(route('pesanan.create')); ?>" class="bg-white text-laut-dark font-semibold px-4 py-2 rounded-lg hover:bg-laut-soft">Tambah pesanan</a>
            <a href="<?php echo e(route('pelanggan.create')); ?>" class="bg-white/15 hover:bg-white/25 px-4 py-2 rounded-lg">Pelanggan baru</a>
            <a href="<?php echo e(route('pengiriman.index')); ?>" class="bg-white/15 hover:bg-white/25 px-4 py-2 rounded-lg">Lihat pengiriman</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <?php $__currentLoopData = [
        ['Pesanan masuk hari ini', $masukHariIni, 'border-l-sky-500'],
        ['Sedang diproses', $diproses, 'border-l-amber-400'],
        ['Siap diambil', $siapDiambil, 'border-l-teal-500'],
        ['Pengiriman hari ini', $kirimHariIni, 'border-l-indigo-400'],
        ['Pendapatan bulan ini', 'Rp '.number_format($pendapatan, 0, ',', '.'), 'border-l-cyan-500'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $nilai, $warna]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white border border-slate-200 border-l-4 <?php echo e($warna); ?> rounded-xl p-4">
            <div class="text-xs text-slate-500"><?php echo e($label); ?></div>
            <div class="text-2xl font-bold mt-1 text-slate-800 break-words"><?php echo e($nilai); ?></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="flex items-center justify-between mb-3">
    <h2 class="font-bold text-lg text-slate-800">Pesanan terbaru</h2>
    <a href="<?php echo e(route('pesanan.index')); ?>" class="text-sm text-laut hover:underline">Lihat semua</a>
</div>
<?php echo $__env->make('pesanan._tabel', ['daftar' => $terbaru], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/dashboard.blade.php ENDPATH**/ ?>