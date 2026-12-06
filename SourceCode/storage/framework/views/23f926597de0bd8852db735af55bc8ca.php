<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'LaundryKu'); ?> | LaundryKu</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect x='2' y='2' width='28' height='28' rx='8' fill='%230b7fa6'/%3E%3Ccircle cx='16' cy='18' r='8' fill='none' stroke='white' stroke-width='2.5'/%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
            borderRadius: { DEFAULT: '0.6rem' },
            colors: {
                laut: { DEFAULT: '#0b7fa6', dark: '#065a78', soft: '#e6f5fa' },
                busa: '#f2f9fb'
            }
        } } }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        main .bg-white.border { box-shadow: 0 1px 2px rgb(15 23 42 / .04), 0 6px 18px -8px rgb(11 127 166 / .25); }
        tbody tr:hover { background: #f4fafc; }
        h1 { letter-spacing: -0.01em; }
        ::selection { background: #bde6f3; }
    </style>
</head>
<body class="bg-busa text-slate-800 font-sans text-[15px]">
<div x-data="{ buka: false }" class="min-h-screen">
<?php if(auth()->guard()->check()): ?>
    
    <div class="md:hidden flex items-center justify-between bg-laut-dark text-white px-4 py-3 sticky top-0 z-30">
        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2 font-bold"><?php if (isset($component)) { $__componentOriginal987d96ec78ed1cf75b349e2e5981978f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal987d96ec78ed1cf75b349e2e5981978f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.logo','data' => ['class' => 'w-8 h-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-8 h-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal987d96ec78ed1cf75b349e2e5981978f)): ?>
<?php $attributes = $__attributesOriginal987d96ec78ed1cf75b349e2e5981978f; ?>
<?php unset($__attributesOriginal987d96ec78ed1cf75b349e2e5981978f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal987d96ec78ed1cf75b349e2e5981978f)): ?>
<?php $component = $__componentOriginal987d96ec78ed1cf75b349e2e5981978f; ?>
<?php unset($__componentOriginal987d96ec78ed1cf75b349e2e5981978f); ?>
<?php endif; ?> LaundryKu</a>
        <button type="button" @click="buka = !buka" class="p-1" aria-label="Menu">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <?php
        $menu = [
            'Operasional' => [
                ['dashboard', 'Beranda', 'dashboard', '<path d="M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10"/>'],
                ['pesanan.index', 'Pesanan', 'pesanan.*', '<path d="M9 4h6v3H9zM7 5.5H5V21h14V5.5h-2M9 12h6M9 16h6"/>'],
                ['pengiriman.index', 'Pengiriman', 'pengiriman.*', '<path d="M2 6h11v10H2zM13 9h5l3 3v4h-8"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>'],
            ],
            'Data master' => [
                ['pelanggan.index', 'Pelanggan', 'pelanggan.*', '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 5a3.5 3.5 0 0 1 0 6.5M18 14.5c2.2.6 3.5 2.5 3.5 5.5"/>'],
                ['layanan.index', 'Layanan', 'layanan.*', '<path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-4 3-7 6-11z"/>'],
                ['kurir.index', 'Kurir', 'kurir.*', '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>'],
                ['zona.index', 'Zona ongkir', 'zona.*', '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>'],
            ],
            'Analisis' => [
                ['laporan', 'Laporan', 'laporan', '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>'],
            ],
        ];
    ?>

    <aside :class="buka ? 'flex' : 'hidden md:flex'" class="relative md:fixed md:inset-y-0 md:left-0 md:w-64 z-20 flex-col overflow-hidden bg-gradient-to-b from-laut-dark to-laut text-white">
        <span class="pointer-events-none absolute -left-10 bottom-28 w-40 h-40 rounded-full bg-white/5"></span>
        <span class="pointer-events-none absolute -right-8 bottom-6 w-28 h-28 rounded-full bg-white/10"></span>
        <span class="pointer-events-none absolute right-6 top-44 w-6 h-6 rounded-full bg-white/10"></span>

        <a href="<?php echo e(route('dashboard')); ?>" class="relative hidden md:flex items-center gap-3 px-6 py-6">
            <?php if (isset($component)) { $__componentOriginal987d96ec78ed1cf75b349e2e5981978f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal987d96ec78ed1cf75b349e2e5981978f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.logo','data' => ['class' => 'w-10 h-10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-10 h-10']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal987d96ec78ed1cf75b349e2e5981978f)): ?>
<?php $attributes = $__attributesOriginal987d96ec78ed1cf75b349e2e5981978f; ?>
<?php unset($__attributesOriginal987d96ec78ed1cf75b349e2e5981978f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal987d96ec78ed1cf75b349e2e5981978f)): ?>
<?php $component = $__componentOriginal987d96ec78ed1cf75b349e2e5981978f; ?>
<?php unset($__componentOriginal987d96ec78ed1cf75b349e2e5981978f); ?>
<?php endif; ?>
            <span class="text-xl font-bold">LaundryKu</span>
        </a>

        <nav class="relative flex-1 overflow-y-auto px-3 pb-4 pt-2 md:pt-0 space-y-5">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $judul => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="px-3 mb-1 text-[11px] uppercase tracking-wider text-white/50"><?php echo e($judul); ?></div>
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$rt, $label, $pat, $ikon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($rt)); ?>" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition <?php echo e(request()->routeIs($pat) ? 'bg-white text-laut-dark font-semibold shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white'); ?>">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $ikon; ?></svg>
                            <?php echo e($label); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="relative border-t border-white/15 p-4 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-white/20 grid place-items-center font-bold"><?php echo e(strtoupper(mb_substr(auth()->user()->name, 0, 1))); ?></div>
            <div class="min-w-0 flex-1">
                <div class="text-sm font-medium truncate"><?php echo e(auth()->user()->name); ?></div>
                <div class="text-xs text-white/60 truncate"><?php echo e(auth()->user()->email); ?></div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button title="Keluar" class="p-2 rounded-lg hover:bg-white/10" aria-label="Keluar">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg>
                </button>
            </form>
        </div>
    </aside>
<?php endif; ?>

    <div class="<?php echo e(auth()->check() ? 'md:ml-64' : ''); ?>">
        <main class="max-w-6xl mx-auto px-5 md:px-8 py-8">
            <?php if(session('success')): ?>
                <div class="mb-5 rounded-lg bg-teal-50 border border-teal-200 text-teal-800 px-4 py-2.5 text-sm"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-2.5 text-sm"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-2.5 text-sm">
                    <ul class="list-disc list-inside"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
        <footer class="max-w-6xl mx-auto px-5 md:px-8 pb-6 text-xs text-slate-400">LaundryKu · Proyek Akhir Pemrograman Berbasis Web</footer>
    </div>
</div>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\laundryku\resources\views/layouts/app.blade.php ENDPATH**/ ?>