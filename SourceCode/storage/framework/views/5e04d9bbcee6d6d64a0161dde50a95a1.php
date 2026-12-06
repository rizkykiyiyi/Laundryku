<div class="bg-white border border-slate-200 rounded overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-laut-soft text-left"><tr>
            <th class="p-3">Kode</th><th class="p-3">Pelanggan</th><th class="p-3">Masuk</th><th class="p-3">Estimasi</th><th class="p-3">Status</th><th class="p-3 text-right">Total</th><th class="p-3"></th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $daftar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-t border-slate-100">
                <td class="p-3">
                    <div class="font-medium"><?php echo e($p->kode_pesanan); ?></div>
                    <div class="text-xs text-slate-500"><?php echo e($p->pengiriman->contains('jenis', 'jemput') ? 'Antar-jemput' : ($p->pengiriman->isNotEmpty() ? 'Diantar' : 'Datang sendiri')); ?></div>
                </td>
                <td class="p-3"><?php echo e($p->pelanggan->nama); ?></td>
                <td class="p-3"><?php echo e($p->tanggal_masuk->format('d/m/Y')); ?></td>
                <td class="p-3"><?php echo e($p->estimasi_selesai->format('d/m/Y')); ?></td>
                <td class="p-3"><span class="px-2 py-0.5 rounded text-xs <?php echo e(\App\Models\Pesanan::BADGE[$p->status]); ?>"><?php echo e(ucfirst($p->status)); ?></span></td>
                <td class="p-3 text-right">Rp <?php echo e(number_format($p->total, 0, ',', '.')); ?></td>
                <td class="p-3 text-right"><a href="<?php echo e(route('pesanan.show', $p)); ?>" class="text-laut hover:underline">Lihat</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="p-6 text-center text-slate-500">Belum ada pesanan. Tambahkan pesanan pertama.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php /**PATH C:\laragon\www\laundryku\resources\views/pesanan/_tabel.blade.php ENDPATH**/ ?>