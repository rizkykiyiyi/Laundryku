<?php $__env->startSection('title', $pelanggan->exists ? 'Ubah pelanggan' : 'Tambah pelanggan'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold text-laut mb-4"><?php echo e($pelanggan->exists ? 'Ubah pelanggan' : 'Tambah pelanggan'); ?></h1>
<form method="POST" action="<?php echo e($pelanggan->exists ? route('pelanggan.update', $pelanggan) : route('pelanggan.store')); ?>" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    <?php echo csrf_field(); ?>
    <?php if($pelanggan->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div>
        <label class="block text-sm mb-1">Nama</label>
        <input name="nama" value="<?php echo e(old('nama', $pelanggan->nama)); ?>" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">No. HP</label>
        <input name="no_hp" value="<?php echo e(old('no_hp', $pelanggan->no_hp)); ?>" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm mb-1">Alamat</label>
        <textarea name="alamat" rows="3" class="w-full rounded border border-slate-300 px-3 py-2 text-sm"><?php echo e(old('alamat', $pelanggan->alamat)); ?></textarea>
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="<?php echo e(route('pelanggan.index')); ?>" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/pelanggan/form.blade.php ENDPATH**/ ?>