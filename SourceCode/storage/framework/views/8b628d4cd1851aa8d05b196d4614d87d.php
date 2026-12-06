<?php $__env->startSection('title', 'Pelanggan'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut">Pelanggan</h1>
    <a href="<?php echo e(route('pelanggan.create')); ?>" class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Tambah pelanggan</a>
</div>
<form method="GET" class="mb-4 flex gap-2">
    <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama atau nomor HP" class="rounded border border-slate-300 px-3 py-2 text-sm w-72">
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Cari</button>
</form>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Nama</th><th class="p-3">No. HP</th><th class="p-3">Alamat</th><th class="p-3">Pesanan</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $pelanggan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3 font-medium"><?php echo e($p->nama); ?></td>
                <td class="p-3"><?php echo e($p->no_hp); ?></td>
                <td class="p-3"><?php echo e($p->alamat ?? '-'); ?></td>
                <td class="p-3"><?php echo e($p->pesanan_count); ?></td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="<?php echo e(route('pelanggan.edit', $p)); ?>" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="<?php echo e(route('pelanggan.destroy', $p)); ?>" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="p-6 text-center text-slate-500">Belum ada pelanggan. Tambahkan pelanggan pertama.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($pelanggan->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/pelanggan/index.blade.php ENDPATH**/ ?>