<?php $__env->startSection('title', 'Riwayat Booking'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-6xl px-4 py-8">
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Booking</h1>
            <p class="text-sm text-slate-500">Semua booking yang pernah Anda buat.</p>
        </div>
        <a href="<?php echo e(route('booking.create', ['baru' => 1])); ?>" class="btn btn-primary">Buat Booking Baru</a>
    </div>

    <div class="mt-5 flex flex-wrap gap-2 text-xs">
        <a href="<?php echo e(route('booking.history')); ?>" class="badge <?php echo e($filter ? 'bg-white text-slate-600 border border-slate-200' : 'bg-blue-500 text-white'); ?>">Semua</a>
        <?php $__currentLoopData = \App\Models\Booking::STATUS_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('booking.history', ['status' => $key])); ?>" class="badge <?php echo e($filter === $key ? 'bg-blue-500 text-white' : 'bg-white text-slate-600 border border-slate-200'); ?>"><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4 space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card flex flex-wrap items-center justify-between gap-3 hover:border-blue-300">
                <a href="<?php echo e(route('booking.show', $b)); ?>" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl"><?php echo e($b->pet->emoji); ?></span>
                    <div>
                        <p class="text-sm font-bold text-slate-800"><?php echo e($b->pet->name); ?> <span class="font-normal text-slate-400">· <?php echo e($b->code); ?></span></p>
                        <p class="text-xs text-slate-500"><?php echo e($b->doctor->name); ?> · <?php echo e($b->booking_date->locale('id')->translatedFormat('j F Y')); ?>, <?php echo e($b->time_label); ?></p>
                    </div>
                </a>
                <div class="flex flex-wrap items-center gap-2">
                    <?php if($b->status === 'completed' && ! $b->rating): ?>
                        <span class="badge bg-amber-100 text-amber-700">Belum dinilai</span>
                    <?php endif; ?>
                    <span class="badge <?php echo e($b->status_color); ?>"><?php echo e($b->status_label); ?></span>
                    <a href="<?php echo e(route('booking.show', $b)); ?>" class="btn btn-outline">Detail</a>
                    <?php if($b->can_edit): ?>
                        <a href="<?php echo e(route('booking.edit', $b)); ?>" class="btn btn-outline">Ubah</a>
                    <?php endif; ?>
                    <?php if($b->can_delete): ?>
                        <form method="POST" action="<?php echo e(route('booking.destroy', $b)); ?>" onsubmit="return confirm('Hapus booking <?php echo e($b->code); ?> dari riwayat?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-outline text-red-600">Hapus</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card text-center text-sm text-slate-500">Belum ada booking<?php echo e($filter ? ' dengan status ini' : ''); ?>.</div>
        <?php endif; ?>
    </div>

    <div class="mt-5"><?php echo e($bookings->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/history.blade.php ENDPATH**/ ?>