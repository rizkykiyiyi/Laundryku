<?php $__env->startSection('title', 'Laporan'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold text-laut mb-4">Laporan pendapatan</h1>
<form method="GET" class="mb-4 flex flex-wrap items-end gap-2">
    <div>
        <label class="block text-sm mb-1">Dari</label>
        <input type="date" name="dari" value="<?php echo e($dari); ?>" class="rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Sampai</label>
        <input type="date" name="sampai" value="<?php echo e($sampai); ?>" class="rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tampilkan</button>
</form>

<div class="grid grid-cols-3 gap-3 mb-6 max-w-2xl">
    <div class="bg-white border border-slate-200 rounded p-4">
        <div class="text-sm text-slate-500">Jumlah pesanan</div>
        <div class="text-xl font-bold"><?php echo e($pesanan->count()); ?></div>
    </div>
    <div class="bg-white border border-slate-200 rounded p-4">
        <div class="text-sm text-slate-500">Total pendapatan (cucian + ongkir)</div>
        <div class="text-xl font-bold">Rp <?php echo e(number_format($pesanan->sum('total'), 0, ',', '.')); ?></div>
    </div>
    <div class="bg-white border border-slate-200 rounded p-4">
        <div class="text-sm text-slate-500">Dari ongkir</div>
        <div class="text-xl font-bold">Rp <?php echo e(number_format($ongkir, 0, ',', '.')); ?></div>
    </div>
</div>

<h2 class="font-bold mb-2">Per layanan (hanya cucian)</h2>
<div class="bg-white border border-slate-200 rounded overflow-x-auto mb-6 max-w-xl">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr><th class="p-3">Layanan</th><th class="p-3 text-right">Berat</th><th class="p-3 text-right">Pendapatan</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $perLayanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3"><?php echo e($l->nama_layanan); ?></td>
                <td class="p-3 text-right"><?php echo e(rtrim(rtrim(number_format($l->kg, 2, '.', ''), '0'), '.')); ?> kg</td>
                <td class="p-3 text-right">Rp <?php echo e(number_format($l->pendapatan, 0, ',', '.')); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="3" class="p-4 text-center text-slate-500">Tidak ada transaksi pada periode ini.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<h2 class="font-bold mb-2">Daftar pesanan</h2>
<?php echo $__env->make('pesanan._tabel', ['daftar' => $pesanan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/laporan.blade.php ENDPATH**/ ?>