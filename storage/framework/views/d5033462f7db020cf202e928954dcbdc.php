<?php $__env->startSection('title', 'Konfirmasi Booking'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Konfirmasi Booking</h1>
    <p class="mb-5 text-sm text-slate-500">Periksa kembali data kunjungan sebelum dikirim.</p>

    <?php echo $__env->make('booking._stepper', ['step' => 3], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php $owner = auth()->user(); ?>
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <div class="card">
                <h2 class="text-sm font-bold text-slate-800">Data hewan & keluhan</h2>
                <div class="mt-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl">🐾</span>
                    <div>
                        <p class="text-sm font-bold text-slate-800"><?php echo e($draft['name']); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e(collect([trim(($draft['species'] ?? '').' '.($draft['breed'] ?? '')), $draft['gender'] ?? null, $draft['age'] ?? null])->filter()->implode(' · ')); ?></p>
                    </div>
                </div>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-400">Keluhan utama</dt><dd class="text-slate-800"><?php echo e($draft['complaint']); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Catatan tambahan</dt><dd class="text-slate-800"><?php echo e(($draft['notes'] ?? null) ?: 'Tidak ada catatan tambahan.'); ?></dd></div>
                </dl>
                <a href="<?php echo e(route('booking.create')); ?>" class="mt-3 inline-block text-xs font-semibold text-blue-600 hover:underline">Ubah data hewan</a>
            </div>

            <div class="card">
                <h2 class="text-sm font-bold text-slate-800">Informasi pemilik</h2>
                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-400">Nama pemilik</dt><dd class="font-medium text-slate-800"><?php echo e($owner->name); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Nomor WhatsApp</dt><dd class="font-medium text-slate-800"><?php echo e($owner->phone); ?></dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-400">Email</dt><dd class="font-medium text-slate-800"><?php echo e($owner->email); ?></dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-xs text-blue-800">
                <b>Jangan lupa untuk mengecek ulang booking!</b>
                Admin klinik akan meninjau booking Anda, dan nomor antrian diberikan setelah booking disetujui.
            </div>
        </div>

        <aside>
            <div class="card">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-800">Ringkasan booking</h2>
                    <span class="badge bg-amber-100 text-amber-700">Menunggu konfirmasi</span>
                </div>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-400">Dokter</dt><dd class="font-semibold text-slate-800"><?php echo e($doctor->name); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Tanggal kunjungan</dt><dd class="font-semibold text-slate-800"><?php echo e($date); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Jam kunjungan</dt><dd class="font-semibold text-slate-800"><?php echo e($draft['booking_time']); ?> WIB</dd></div>
                    <div><dt class="text-xs text-slate-400">Lokasi</dt><dd class="font-semibold text-slate-800"><?php echo e(config('clinic.name')); ?> · <?php echo e(config('clinic.address')); ?></dd></div>
                </dl>

                <?php if($errors->any()): ?>
                    <p class="field-error mt-3"><?php echo e($errors->first()); ?></p>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('booking.store')); ?>" class="mt-4 space-y-2">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-primary btn-block">Kirim Booking</button>
                </form>
                <a href="<?php echo e(route('booking.schedule')); ?>" class="btn btn-outline btn-block mt-2">Kembali</a>
            </div>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/step3.blade.php ENDPATH**/ ?>