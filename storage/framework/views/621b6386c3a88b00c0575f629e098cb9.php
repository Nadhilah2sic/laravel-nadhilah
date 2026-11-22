<?php $__env->startSection('title', 'Ubah Booking '.$booking->code); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-3xl px-4 py-8">
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <a href="<?php echo e(route('booking.show', $booking)); ?>" class="text-xs font-medium text-blue-600 hover:underline">← Detail booking</a>
    <h1 class="mt-1 text-2xl font-bold text-slate-900">Ubah Booking</h1>
    <p class="text-sm text-slate-500"><?php echo e($booking->code); ?> · <?php echo e($booking->pet->emoji); ?> <?php echo e($booking->pet->name); ?>. Perubahan hanya bisa dilakukan selama booking masih menunggu konfirmasi.</p>

    <form method="POST" action="<?php echo e(route('booking.update', $booking)); ?>" class="card mt-5 space-y-4">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

        <div>
            <p class="label">Pilih dokter</p>
            <div class="grid gap-2 sm:grid-cols-2">
                <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="cursor-pointer">
                        <input type="radio" name="doctor_id" value="<?php echo e($doctor->id); ?>" class="peer sr-only" required
                               <?php if((string) old('doctor_id', $booking->doctor_id) === (string) $doctor->id): echo 'checked'; endif; ?>>
                        <span class="block rounded-lg border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-200">
                            <span class="block text-sm font-bold text-slate-800"><?php echo e($doctor->name); ?></span>
                            <span class="block text-xs text-slate-500"><?php echo e($doctor->specialization); ?>

                                <?php if($doctor->ratings_avg_stars): ?> · ★ <?php echo e(number_format($doctor->ratings_avg_stars, 1)); ?> <?php endif; ?>
                            </span>
                            <span class="mt-1 block text-[11px] text-slate-400">Praktik: <?php echo e($doctor->schedules->map(fn ($s) => mb_substr($s->day_name, 0, 3))->implode(', ') ?: '—'); ?></span>
                        </span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['doctor_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="label" for="booking_date">Tanggal kunjungan</label>
            <input id="booking_date" type="date" name="booking_date"
                   min="<?php echo e(today()->toDateString()); ?>" max="<?php echo e(today()->addDays(60)->toDateString()); ?>"
                   value="<?php echo e(old('booking_date', $booking->booking_date->toDateString())); ?>" class="input sm:max-w-xs <?php $__errorArgs = ['booking_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <?php $__errorArgs = ['booking_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <p class="label">Jam tersedia</p>
            <div id="slots" class="flex flex-wrap gap-2 text-sm"></div>
            <p id="slotsHint" class="text-xs text-slate-400">Pilih dokter dan tanggal untuk melihat jam yang tersedia.</p>
            <?php $__errorArgs = ['booking_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label class="label" for="complaint">Keluhan utama</label>
            <textarea id="complaint" name="complaint" rows="3" class="input <?php $__errorArgs = ['complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('complaint', $booking->complaint)); ?></textarea>
            <?php $__errorArgs = ['complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="label" for="notes">Catatan tambahan (opsional)</label>
            <textarea id="notes" name="notes" rows="2" class="input"><?php echo e(old('notes', $booking->notes)); ?></textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="<?php echo e(route('booking.show', $booking)); ?>" class="btn btn-outline">Batal</a>
            <button class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php $currentTime = old('booking_time', substr($booking->booking_time, 0, 5)); ?>
<script>
    const slotsBox = document.getElementById('slots');
    const hint = document.getElementById('slotsHint');
    const dateInput = document.getElementById('booking_date');
    const selectedTime = <?php echo json_encode($currentTime, 15, 512) ?>;
    const slotUrl = <?php echo json_encode(route('booking.slots'), 15, 512) ?>;
    const ignoreId = <?php echo json_encode($booking->id, 15, 512) ?>;

    async function loadSlots() {
        const doctor = document.querySelector('input[name=doctor_id]:checked');
        slotsBox.innerHTML = '';
        if (!doctor || !dateInput.value) { hint.textContent = 'Pilih dokter dan tanggal untuk melihat jam yang tersedia.'; hint.hidden = false; return; }

        hint.textContent = 'Memuat jam…'; hint.hidden = false;
        try {
            const res = await fetch(`${slotUrl}?doctor_id=${doctor.value}&date=${dateInput.value}&ignore=${ignoreId}`, {headers: {'Accept': 'application/json'}});
            const data = await res.json();
            if (!data.slots || !data.slots.length) {
                hint.textContent = 'Tidak ada jam tersedia pada tanggal ini. Coba tanggal atau dokter lain.';
                return;
            }
            hint.hidden = true;
            data.slots.forEach((t) => {
                const label = document.createElement('label');
                label.className = 'cursor-pointer';
                label.innerHTML = `<input type="radio" name="booking_time" value="${t}" class="peer sr-only" ${t === selectedTime ? 'checked' : ''} required>
                    <span class="block rounded-lg border border-slate-200 px-3 py-1.5 font-medium text-slate-700 transition hover:bg-slate-50 peer-checked:border-blue-500 peer-checked:bg-blue-500 peer-checked:text-white">${t}</span>`;
                slotsBox.appendChild(label);
            });
        } catch (e) {
            hint.textContent = 'Gagal memuat jam. Muat ulang halaman.';
        }
    }

    document.querySelectorAll('input[name=doctor_id]').forEach((r) => r.addEventListener('change', loadSlots));
    dateInput.addEventListener('change', loadSlots);
    loadSlots();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/edit.blade.php ENDPATH**/ ?>