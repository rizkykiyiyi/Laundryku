<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['terang' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['terang' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $bg = $terang ? '#0f4c5c' : '#ffffff';
    $fg = $terang ? '#ffffff' : '#0f4c5c';
?>
<svg <?php echo e($attributes->merge(['class' => 'w-8 h-8'])); ?> viewBox="0 0 32 32" aria-hidden="true">
    <rect x="2" y="2" width="28" height="28" rx="8" fill="<?php echo e($bg); ?>"/>
    <circle cx="9" cy="8" r="1.3" fill="<?php echo e($fg); ?>"/>
    <circle cx="13" cy="8" r="1.3" fill="<?php echo e($fg); ?>"/>
    <circle cx="16" cy="18" r="8" fill="none" stroke="<?php echo e($fg); ?>" stroke-width="2.5"/>
    <path d="M10.5 18.5c1.8-2 3.6-2 5.5 0s3.7 2 5.5 0" fill="none" stroke="<?php echo e($fg); ?>" stroke-width="2" stroke-linecap="round"/>
</svg>
<?php /**PATH C:\laragon\www\laundryku\resources\views/components/logo.blade.php ENDPATH**/ ?>