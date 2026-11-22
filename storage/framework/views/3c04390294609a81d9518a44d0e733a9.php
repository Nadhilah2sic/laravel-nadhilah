<?php $__env->startSection('title', 'Booking Berhasil'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-xl px-4 py-12">
    <div class="text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-teal-100 text-2xl text-teal-600">✓</span>
        <h1 class="mt-4 text-2xl font-bold text-slate-900">Booking berhasil dikirim!</h1>
        <p class="text-sm text-slate-500">Terima kasih. Kami akan segera memproses booking untuk <?php echo e($booking->pet->name); ?>.</p>
    </div>

    <div class="card mt-6">
        <h2 class="text-sm font-bold text-slate-800">Detail permintaan booking</h2>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-xs text-slate-400">Kode booking</dt><dd class="font-bold text-slate-900"><?php echo e($booking->code); ?></dd></div>
            <div><dt class="text-xs text-slate-400">Hewan</dt><dd class="font-medium text-slate-800"><?php echo e($booking->pet->name); ?> — <?php echo e(trim($booking->pet->species.' '.$booking->pet->breed)); ?></dd></div>
            <div><dt class="text-xs text-slate-400">Dokter</dt><dd class="font-medium text-slate-800"><?php echo e($booking->doctor->name); ?></dd></div>
            <div><dt class="text-xs text-slate-400">Jadwal kunjungan</dt><dd class="font-medium text-slate-800"><?php echo e($booking->date_label); ?>, <?php echo e($booking->time_label); ?></dd></div>
        </dl>
        <div class="mt-4 rounded-lg bg-blue-50 p-3 text-xs text-blue-800">
            <b>Menunggu konfirmasi klinik.</b> Nomor antrian akan muncul di detail booking setelah disetujui admin.
        </div>
        <div class="mt-5 space-y-2">
            <a href="<?php echo e(route('booking.show', $booking)); ?>" class="btn btn-primary btn-block">Lihat Detail Booking</a>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline btn-block">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/success.blade.php ENDPATH**/ ?>