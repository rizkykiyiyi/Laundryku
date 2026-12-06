<?php $__env->startSection('title', 'Pengiriman'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold text-laut mb-1">Pengiriman</h1>
<p class="text-sm text-slate-500 mb-4">Pengiriman dibuat dari form pesanan. Di sini kamu menugaskan kurir dan memperbarui statusnya.</p>
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <select name="jenis" class="rounded border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua jenis</option>
        <option value="jemput" <?php if(request('jenis') === 'jemput'): echo 'selected'; endif; ?>>Jemput</option>
        <option value="antar" <?php if(request('jenis') === 'antar'): echo 'selected'; endif; ?>>Antar</option>
    </select>
    <select name="status" class="rounded border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        <?php $__currentLoopData = \App\Models\Pengiriman::STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_', ' ', $s))); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Terapkan</button>
</form>
<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Pesanan</th><th class="p-3">Jenis</th><th class="p-3">Alamat</th><th class="p-3">Zona</th><th class="p-3">Kurir</th><th class="p-3">Jadwal</th><th class="p-3 text-right">Ongkir</th><th class="p-3">Status</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $pengiriman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3"><a href="<?php echo e(route('pesanan.show', $k->pesanan)); ?>" class="text-laut hover:underline font-medium"><?php echo e($k->pesanan->kode_pesanan); ?></a><div class="text-slate-500"><?php echo e($k->pesanan->pelanggan->nama); ?></div></td>
                <td class="p-3"><?php echo e(ucfirst($k->jenis)); ?></td>
                <td class="p-3"><?php echo e($k->alamat); ?></td>
                <td class="p-3"><?php echo e($k->zona->nama_zona); ?></td>
                <td class="p-3"><?php echo e($k->kurir->nama ?? '-'); ?></td>
                <td class="p-3"><?php echo e($k->jadwal->format('d/m/Y')); ?></td>
                <td class="p-3 text-right">Rp <?php echo e(number_format($k->ongkir, 0, ',', '.')); ?></td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-xs <?php echo e(\App\Models\Pengiriman::BADGE[$k->status]); ?>"><?php echo e(ucfirst(str_replace('_', ' ', $k->status))); ?></span></td>
                <td class="p-3 text-right whitespace-nowrap">
                    <a href="<?php echo e(route('pengiriman.edit', $k)); ?>" class="text-laut hover:underline mr-3">Ubah</a>
                    <form method="POST" action="<?php echo e(route('pengiriman.destroy', $k)); ?>" class="inline" onsubmit="return confirm('Hapus pengiriman ini? Total pesanan akan dihitung ulang.')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="9" class="p-6 text-center text-slate-500">Belum ada pengiriman. Pilih antar atau antar-jemput saat membuat pesanan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($pengiriman->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/pengiriman/index.blade.php ENDPATH**/ ?>