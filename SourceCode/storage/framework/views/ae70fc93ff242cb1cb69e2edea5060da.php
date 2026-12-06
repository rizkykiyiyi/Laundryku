<?php $__env->startSection('title', $zona->exists ? 'Ubah zona' : 'Tambah zona'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold text-laut mb-4"><?php echo e($zona->exists ? 'Ubah zona ongkir' : 'Tambah zona ongkir'); ?></h1>
<form method="POST" action="<?php echo e($zona->exists ? route('zona.update', $zona) : route('zona.store')); ?>" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    <?php echo csrf_field(); ?>
    <?php if($zona->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div>
        <label class="block text-sm mb-1">Nama zona</label>
        <input name="nama_zona" value="<?php echo e(old('nama_zona', $zona->nama_zona)); ?>" required placeholder="Contoh: Radius 3 km" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Tarif per pengiriman (Rp)</label>
        <input type="number" name="tarif" value="<?php echo e(old('tarif', $zona->tarif)); ?>" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="<?php echo e(route('zona.index')); ?>" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/zona/form.blade.php ENDPATH**/ ?>