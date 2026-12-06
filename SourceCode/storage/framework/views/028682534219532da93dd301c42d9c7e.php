<?php $__env->startSection('title', 'Pesanan'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">Pesanan</h1>
    <a href="<?php echo e(route('pesanan.create')); ?>" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah pesanan</a>
</div>
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode atau nama pelanggan" class="rounded border border-slate-300 px-3 py-2 text-sm w-72">
    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        <?php $__currentLoopData = \App\Models\Pesanan::STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst($s)); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Cari</button>
</form>
<?php echo $__env->make('pesanan._tabel', ['daftar' => $pesanan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="mt-4"><?php echo e($pesanan->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/pesanan/index.blade.php ENDPATH**/ ?>