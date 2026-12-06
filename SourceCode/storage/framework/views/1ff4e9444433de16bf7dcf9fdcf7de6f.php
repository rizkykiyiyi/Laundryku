<?php $__env->startSection('title', 'Kurir'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">Kurir</h1>
    <a href="<?php echo e(route('kurir.create')); ?>" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah kurir</a>
</div>
<form method="GET" class="mb-4 flex gap-2">
    <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama atau plat kendaraan" class="rounded border border-slate-300 px-3 py-2 text-sm w-72">
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Cari</button>
</form>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Nama</th><th class="p-3">No. HP</th><th class="p-3">Plat</th><th class="p-3">Status</th><th class="p-3">Pengiriman</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $kurir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium"><?php echo e($k->nama); ?></td>
                <td class="p-3"><?php echo e($k->no_hp); ?></td>
                <td class="p-3"><?php echo e($k->plat_kendaraan); ?></td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-xs <?php echo e($k->aktif ? 'bg-teal-100 text-teal-800' : 'bg-slate-200 text-slate-600'); ?>"><?php echo e($k->aktif ? 'Aktif' : 'Nonaktif'); ?></span></td>
                <td class="p-3"><?php echo e($k->pengiriman_count); ?></td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="<?php echo e(route('kurir.edit', $k)); ?>" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="<?php echo e(route('kurir.destroy', $k)); ?>" class="inline" onsubmit="return confirm('Hapus kurir ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="p-6 text-center text-slate-500">Belum ada kurir. Tambahkan kurir pertama.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/kurir/index.blade.php ENDPATH**/ ?>