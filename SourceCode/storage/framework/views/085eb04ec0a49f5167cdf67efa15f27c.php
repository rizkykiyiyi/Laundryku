<?php $__env->startSection('title', 'Ubah pengiriman'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold text-laut mb-4">Ubah pengiriman</h1>
<form method="POST" action="<?php echo e(route('pengiriman.update', $pengiriman)); ?>" class="bg-white border border-slate-200 rounded p-5 max-w-lg space-y-3">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="text-sm bg-laut-soft rounded p-3 space-y-0.5">
        <div><span class="text-slate-500">Pesanan:</span> <?php echo e($pengiriman->pesanan->kode_pesanan); ?> (<?php echo e($pengiriman->pesanan->pelanggan->nama); ?>)</div>
        <div><span class="text-slate-500">Jenis:</span> <?php echo e(ucfirst($pengiriman->jenis)); ?></div>
        <div><span class="text-slate-500">Zona:</span> <?php echo e($pengiriman->zona->nama_zona); ?>, ongkir Rp <?php echo e(number_format($pengiriman->ongkir, 0, ',', '.')); ?></div>
        <div class="text-slate-500">Zona dan ongkir diubah lewat menu Ubah di halaman pesanan.</div>
    </div>
    <div>
        <label class="block text-sm mb-1">Kurir</label>
        <select name="kurir_id" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
            <option value="">Belum ditugaskan</option>
            <?php $__currentLoopData = $kurir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k->id); ?>" <?php if(old('kurir_id', $pengiriman->kurir_id) == $k->id): echo 'selected'; endif; ?>><?php echo e($k->nama); ?> (<?php echo e($k->plat_kendaraan); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label class="block text-sm mb-1">Alamat</label>
        <input name="alamat" value="<?php echo e(old('alamat', $pengiriman->alamat)); ?>" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm mb-1">Jadwal</label>
            <input type="date" name="jadwal" value="<?php echo e(old('jadwal', $pengiriman->jadwal->toDateString())); ?>" required class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm mb-1">Status</label>
            <select name="status" class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                <?php $__currentLoopData = \App\Models\Pengiriman::STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php if(old('status', $pengiriman->status) === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_', ' ', $s))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    <div class="flex gap-2">
        <button class="bg-laut hover:bg-laut-dark text-white text-sm px-4 py-2 rounded">Simpan</button>
        <a href="<?php echo e(route('pengiriman.index')); ?>" class="border border-slate-300 text-sm px-4 py-2 rounded">Batal</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/pengiriman/form.blade.php ENDPATH**/ ?>