<?php $__env->startSection('title', $pesanan->kode_pesanan); ?>
<?php $__env->startSection('content'); ?>
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold text-laut"><?php echo e($pesanan->kode_pesanan); ?></h1>
    <div class="flex gap-2">
        <a href="<?php echo e(route('pesanan.edit', $pesanan)); ?>" class="border border-slate-300 bg-white text-sm px-4 py-2 rounded">Ubah</a>
        <form method="POST" action="<?php echo e(route('pesanan.destroy', $pesanan)); ?>" onsubmit="return confirm('Hapus pesanan ini?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="border border-red-300 text-red-700 bg-white text-sm px-4 py-2 rounded">Hapus</button>
        </form>
    </div>
</div>

<?php $urutan = \App\Models\Pesanan::STATUS; $idx = array_search($pesanan->status, $urutan); ?>
<ol class="flex items-center mb-5 text-sm overflow-x-auto">
    <?php $__currentLoopData = $urutan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="flex items-center <?php echo e($loop->last ? '' : 'flex-1'); ?>">
            <span class="flex items-center gap-2 whitespace-nowrap">
                <span class="w-7 h-7 rounded-full grid place-items-center text-xs font-bold <?php echo e($i <= $idx ? 'bg-laut text-white' : 'bg-slate-200 text-slate-500'); ?>"><?php echo e($i < $idx ? '✓' : $i + 1); ?></span>
                <span class="<?php echo e($i <= $idx ? 'font-medium text-laut' : 'text-slate-500'); ?>"><?php echo e(ucfirst($s)); ?></span>
            </span>
            <?php if (! ($loop->last)): ?>
                <span class="flex-1 min-w-4 h-0.5 mx-3 <?php echo e($i < $idx ? 'bg-laut' : 'bg-slate-200'); ?>"></span>
            <?php endif; ?>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ol>

<div class="grid md:grid-cols-3 gap-4">
    <div class="bg-white border border-slate-200 rounded p-4 text-sm space-y-1">
        <div><span class="text-slate-500">Pelanggan:</span> <?php echo e($pesanan->pelanggan->nama); ?></div>
        <div><span class="text-slate-500">No. HP:</span> <?php echo e($pesanan->pelanggan->no_hp); ?></div>
        <div><span class="text-slate-500">Masuk:</span> <?php echo e($pesanan->tanggal_masuk->format('d/m/Y')); ?></div>
        <div><span class="text-slate-500">Estimasi selesai:</span> <?php echo e($pesanan->estimasi_selesai->format('d/m/Y')); ?></div>
        <div><span class="text-slate-500">Catatan:</span> <?php echo e($pesanan->catatan ?? '-'); ?></div>
        <div class="pt-2"><span class="px-2 py-0.5 rounded text-xs <?php echo e(\App\Models\Pesanan::BADGE[$pesanan->status]); ?>"><?php echo e(ucfirst($pesanan->status)); ?></span></div>
    </div>

    <div class="md:col-span-2 space-y-4">
        <div class="bg-white border border-slate-200 rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-laut-soft text-left"><tr>
                    <th class="p-3">Layanan</th><th class="p-3 text-right">Berat</th><th class="p-3 text-right">Harga/kg</th><th class="p-3 text-right">Subtotal</th>
                </tr></thead>
                <tbody>
                <?php $__currentLoopData = $pesanan->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t border-slate-100">
                        <td class="p-3"><?php echo e($d->layanan->nama_layanan); ?></td>
                        <td class="p-3 text-right"><?php echo e(rtrim(rtrim($d->berat_kg, '0'), '.')); ?> kg</td>
                        <td class="p-3 text-right">Rp <?php echo e(number_format($d->harga_satuan, 0, ',', '.')); ?></td>
                        <td class="p-3 text-right">Rp <?php echo e(number_format($d->subtotal, 0, ',', '.')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($pesanan->pengiriman->isNotEmpty()): ?>
                        <tr class="border-t border-slate-100">
                            <td class="p-3" colspan="3">Subtotal cucian</td>
                            <td class="p-3 text-right">Rp <?php echo e(number_format($pesanan->detail->sum('subtotal'), 0, ',', '.')); ?></td>
                        </tr>
                        <tr class="border-t border-slate-100">
                            <td class="p-3" colspan="3">Ongkir (<?php echo e($pesanan->pengiriman->count()); ?> pengiriman)</td>
                            <td class="p-3 text-right">Rp <?php echo e(number_format($pesanan->pengiriman->sum('ongkir'), 0, ',', '.')); ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr class="border-t border-slate-200 font-bold">
                        <td class="p-3" colspan="3">Total</td>
                        <td class="p-3 text-right">Rp <?php echo e(number_format($pesanan->total, 0, ',', '.')); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="bg-white border border-slate-200 rounded p-4">
            <div class="text-sm font-medium mb-2">Pengiriman</div>
            <?php $__empty_1 = true; $__currentLoopData = $pesanan->pengiriman->sortBy(fn ($k) => $k->jenis === 'jemput' ? 0 : 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm py-2 border-t border-slate-100 first:border-0">
                    <div>
                        <span class="font-medium"><?php echo e(ucfirst($k->jenis)); ?></span>, <?php echo e($k->jadwal->format('d/m/Y')); ?>

                        <div class="text-slate-500"><?php echo e($k->zona->nama_zona); ?> · <?php echo e($k->alamat); ?> · Kurir: <?php echo e($k->kurir->nama ?? 'belum ditugaskan'); ?></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-0.5 rounded text-xs <?php echo e(\App\Models\Pengiriman::BADGE[$k->status]); ?>"><?php echo e(ucfirst(str_replace('_', ' ', $k->status))); ?></span>
                        <a href="<?php echo e(route('pengiriman.edit', $k)); ?>" class="text-laut hover:underline">Ubah</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-sm text-slate-500">Datang sendiri, tanpa pengiriman.</div>
            <?php endif; ?>
        </div>

        <div class="bg-white border border-slate-200 rounded p-4">
            <div class="text-sm font-medium mb-2">Ubah status</div>
            <div class="flex flex-wrap gap-2">
                <?php $__currentLoopData = \App\Models\Pesanan::STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <form method="POST" action="<?php echo e(route('pesanan.status', $pesanan)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <input type="hidden" name="status" value="<?php echo e($s); ?>">
                        <button <?php if($pesanan->status === $s): echo 'disabled'; endif; ?> class="text-sm px-3 py-1.5 rounded border <?php echo e($pesanan->status === $s ? 'bg-laut text-white border-laut' : 'border-slate-300 hover:bg-laut-soft'); ?>"><?php echo e(ucfirst($s)); ?></button>
                    </form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\laundryku\resources\views/pesanan/show.blade.php ENDPATH**/ ?>