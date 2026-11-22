<?php $__env->startSection('title', 'Detail Booking '.$booking->code); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-5xl px-4 py-8">
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <a href="<?php echo e(route('booking.history')); ?>" class="text-xs font-medium text-blue-600 hover:underline">← Riwayat booking</a>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">
        <?php echo e($booking->status === 'completed' ? 'Kunjungan Selesai' : 'Detail Booking'); ?>

    </h1>
    <p class="text-sm text-slate-500"><?php echo e($booking->code); ?> · <?php echo e($booking->date_label); ?>, <?php echo e($booking->time_label); ?></p>

    <div class="mt-5 grid gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <div class="card">
                <div class="flex items-start justify-between">
                    <h2 class="text-sm font-bold text-slate-800">Ringkasan booking</h2>
                    <span class="badge <?php echo e($booking->status_color); ?>"><?php echo e($booking->status_label); ?></span>
                </div>
                <div class="mt-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl"><?php echo e($booking->pet->emoji); ?></span>
                    <div>
                        <p class="text-sm font-bold text-slate-800"><?php echo e($booking->pet->name); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($booking->pet->description); ?></p>
                    </div>
                </div>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-400">Dokter pemeriksa</dt><dd class="font-medium text-slate-800"><?php echo e($booking->doctor->name); ?> · <?php echo e($booking->doctor->specialization); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Tanggal kunjungan</dt><dd class="font-medium text-slate-800"><?php echo e($booking->date_label); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Jam kunjungan</dt><dd class="font-medium text-slate-800"><?php echo e($booking->time_label); ?></dd></div>
                    <div><dt class="text-xs text-slate-400">Lokasi</dt><dd class="font-medium text-slate-800"><?php echo e(config('clinic.name')); ?> · <?php echo e(config('clinic.address')); ?></dd></div>
                </dl>
            </div>

            <div class="card">
                <h2 class="text-sm font-bold text-slate-800">Keluhan & catatan</h2>
                <dl class="mt-3 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-400">Keluhan utama</dt><dd class="text-slate-800"><?php echo e($booking->complaint); ?></dd></div>
                    <?php if($booking->notes): ?>
                        <div><dt class="text-xs text-slate-400">Catatan tambahan</dt><dd class="text-slate-800"><?php echo e($booking->notes); ?></dd></div>
                    <?php endif; ?>
                    <?php if($booking->status === 'rejected' && $booking->admin_message): ?>
                        <div class="rounded-lg bg-red-50 p-3"><dt class="text-xs font-semibold text-red-700">Alasan penolakan</dt><dd class="text-red-800"><?php echo e($booking->admin_message); ?></dd></div>
                    <?php endif; ?>
                    <?php if($booking->status === 'completed' && $booking->doctor_notes): ?>
                        <div class="rounded-lg bg-emerald-50 p-3"><dt class="text-xs font-semibold text-emerald-700">Pemeriksaan selesai</dt><dd class="text-emerald-900"><?php echo e($booking->doctor_notes); ?></dd></div>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <aside class="space-y-4">
            <?php if($booking->status === 'approved'): ?>
                <div class="card text-center">
                    <p class="text-xs text-slate-400">Nomor antrian Anda</p>
                    <p class="my-1 text-5xl font-extrabold tracking-tight text-slate-900"><?php echo e($booking->queue_number); ?></p>
                    <p class="text-xs text-slate-500">Tunjukkan nomor ini kepada petugas saat tiba di klinik.</p>
                    <a href="https://wa.me/<?php echo e(config('clinic.whatsapp')); ?>?text=<?php echo e(urlencode('Halo KHP Vet, saya ingin bertanya tentang booking '.$booking->code)); ?>" target="_blank" rel="noopener" class="btn btn-primary btn-block mt-4">Hubungi Klinik</a>
                    <form method="POST" action="<?php echo e(route('booking.cancel', $booking)); ?>" onsubmit="return confirm('Batalkan booking ini?')" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-outline btn-block text-red-600">Batalkan Booking</button>
                    </form>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800">Booking Anda sudah disetujui. Harap tiba 10 menit sebelum jadwal.</div>

            <?php elseif($booking->status === 'pending'): ?>
                <div class="card">
                    <p class="text-sm font-bold text-slate-800">Menunggu konfirmasi</p>
                    <p class="mt-1 text-xs text-slate-500">Admin klinik sedang meninjau booking Anda. Nomor antrian muncul setelah disetujui.</p>
                    <a href="<?php echo e(route('booking.edit', $booking)); ?>" class="btn btn-primary btn-block mt-4">Ubah Jadwal / Keluhan</a>
                    <form method="POST" action="<?php echo e(route('booking.cancel', $booking)); ?>" onsubmit="return confirm('Batalkan booking ini?')" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-outline btn-block text-red-600">Batalkan Booking</button>
                    </form>
                </div>

            <?php elseif($booking->status === 'completed'): ?>
                <div class="card">
                    <h2 class="text-sm font-bold text-slate-800">Bagaimana kunjungan <?php echo e($booking->pet->name); ?>?</h2>
                    <?php if($booking->rating): ?>
                        <p class="mt-2 text-lg text-amber-500"><?php echo e(str_repeat('★', $booking->rating->stars)); ?><span class="text-slate-300"><?php echo e(str_repeat('★', 5 - $booking->rating->stars)); ?></span></p>
                        <p class="text-xs text-slate-500">Terima kasih, penilaian Anda sudah tersimpan.</p>
                    <?php else: ?>
                        <p class="mt-1 text-xs text-slate-500">Penilaian Anda membantu kami meningkatkan layanan.</p>
                        <a href="<?php echo e(route('rating.create', $booking)); ?>" class="btn btn-primary btn-block mt-3">Beri Penilaian</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="card text-sm text-slate-500">Booking ini <?php echo e(strtolower($booking->status_label)); ?>.
                    <a href="<?php echo e(route('booking.create', ['baru' => 1, 'hewan' => $booking->pet_id])); ?>" class="mt-3 block btn btn-primary">Buat Booking Baru</a>
                    <?php if($booking->can_delete): ?>
                        <form method="POST" action="<?php echo e(route('booking.destroy', $booking)); ?>" onsubmit="return confirm('Hapus booking ini dari riwayat?')" class="mt-2">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-outline btn-block text-red-600">Hapus dari Riwayat</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/show.blade.php ENDPATH**/ ?>