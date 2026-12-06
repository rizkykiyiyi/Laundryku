<?php $__env->startSection('title', 'Layanan'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-laut">Layanan dan harga</h1>
    <a href="<?php echo e(route('layanan.create')); ?>" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah layanan</a>
</div>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Layanan</th><th class="p-3">Harga per kg</th><th class="p-3">Durasi</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium"><?php echo e($l->nama_layanan); ?></td>
                <td class="p-3">Rp <?php echo e(number_format($l->harga_per_kg, 0, ',', '.')); ?></td>
                <td class="p-3"><?php echo e($l->durasi_hari); ?> hari</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="<?php echo e(route('layanan.edit', $l)); ?>" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="<?php echo e(route('layanan.destroy', $l)); ?>" class="inline" onsubmit="return confirm('Hapus layanan ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada layanan. Tambahkan layanan agar pesanan bisa dibuat.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/layanan/index.blade.php ENDPATH**/ ?>