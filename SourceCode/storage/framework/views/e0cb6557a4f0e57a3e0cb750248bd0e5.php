<?php $__env->startSection('title', 'Zona ongkir'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-laut">Zona ongkir</h1>
    <a href="<?php echo e(route('zona.create')); ?>" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah zona</a>
</div>
<div class="bg-white border border-slate-200 rounded overflow-x-auto max-w-3xl">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Zona</th><th class="p-3">Tarif per pengiriman</th><th class="p-3">Dipakai</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $zona; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $z): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium"><?php echo e($z->nama_zona); ?></td>
                <td class="p-3">Rp <?php echo e(number_format($z->tarif, 0, ',', '.')); ?></td>
                <td class="p-3"><?php echo e($z->pengiriman_count); ?>x</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="<?php echo e(route('zona.edit', $z)); ?>" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="<?php echo e(route('zona.destroy', $z)); ?>" class="inline" onsubmit="return confirm('Hapus zona ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="p-6 text-center text-slate-500">Belum ada zona. Tambahkan zona agar pesanan bisa diantar.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/zona/index.blade.php ENDPATH**/ ?>