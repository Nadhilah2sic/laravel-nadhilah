<?php $__env->startSection('title', 'Buat Booking — Dokter & Jadwal'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Buat Booking Baru</h1>
    <p class="mb-5 text-sm text-slate-500">Pilih dokter, tanggal, dan jam kunjungan.</p>

    <?php echo $__env->make('booking._stepper', ['step' => 2], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <form method="POST" action="<?php echo e(route('booking.store-schedule')); ?>" class="grid gap-4 lg:grid-cols-3">
        <?php echo csrf_field(); ?>
        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Dokter & jadwal</h2>
            <p class="mb-4 text-xs text-slate-500">Langkah 2 dari 3</p>

            <p class="label">Pilih dokter</p>
            
            <?php if($doctors->isEmpty()): ?>
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                    Belum ada dokter aktif, jadi jadwal belum bisa dipilih. Silakan hubungi klinik atau coba lagi nanti.
                </div>
            <?php endif; ?>
            <div class="grid gap-2 sm:grid-cols-2">
                <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="cursor-pointer">
                        <input type="radio" name="doctor_id" value="<?php echo e($doctor->id); ?>" class="peer sr-only"
                               data-days="<?php echo e($doctor->schedules->pluck('day_of_week')->implode(',')); ?>"
                               <?php if((string) old('doctor_id', $draft['doctor_id'] ?? '') === (string) $doctor->id): echo 'checked'; endif; ?>>
                        <span class="block rounded-lg border border-slate-200 p-3 transition peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-200">
                            <span class="block text-sm font-bold text-slate-800"><?php echo e($doctor->name); ?></span>
                            <span class="block text-xs text-slate-500"><?php echo e($doctor->specialization); ?>

                                <?php if($doctor->ratings_avg_stars): ?> · ★ <?php echo e(number_format($doctor->ratings_avg_stars, 1)); ?> <?php endif; ?>
                            </span>
                            <span class="mt-1 block text-[11px] text-slate-400">
                                Praktik: <?php echo e($doctor->schedules->map(fn ($s) => mb_substr($s->day_name, 0, 3))->implode(', ') ?: '—'); ?>

                            </span>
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

            <div class="mt-4">
                <label class="label" for="booking_date">Tanggal kunjungan</label>
                <input id="booking_date" type="date" name="booking_date"
                       min="<?php echo e(today()->toDateString()); ?>" max="<?php echo e(today()->addDays(60)->toDateString()); ?>"
                       value="<?php echo e(old('booking_date', $draft['booking_date'] ?? '')); ?>" class="input sm:max-w-xs <?php $__errorArgs = ['booking_date'];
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

            <div class="mt-4">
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

            <div class="mt-5 flex justify-between">
                <a href="<?php echo e(route('booking.create')); ?>" class="btn btn-outline">← Kembali</a>
                <button class="btn btn-primary">Lanjutkan →</button>
            </div>
        </div>

        <aside class="card h-fit">
            <h3 class="text-sm font-bold text-slate-800">Hewan terpilih</h3>
            <p class="mt-2 text-sm font-semibold text-slate-800"><?php echo e($draft['name']); ?></p>
            <p class="text-xs text-slate-500"><?php echo e(collect([trim(($draft['species'] ?? '').' '.($draft['breed'] ?? '')), $draft['gender'] ?? null, $draft['age'] ?? null])->filter()->implode(' · ')); ?></p>
            <p class="mt-3 text-xs text-slate-400">Keluhan</p>
            <p class="text-xs text-slate-700"><?php echo e(\Illuminate\Support\Str::limit($draft['complaint'], 120)); ?></p>
        </aside>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const slotsBox = document.getElementById('slots');
    const hint = document.getElementById('slotsHint');
    const dateInput = document.getElementById('booking_date');
    const selectedTime = <?php echo json_encode(old('booking_time', $draft['booking_time'] ?? ''), 512) ?>;
    const slotUrl = <?php echo json_encode(route('booking.slots'), 15, 512) ?>;

    async function loadSlots() {
        const doctor = document.querySelector('input[name=doctor_id]:checked');
        slotsBox.innerHTML = '';
        if (!doctor || !dateInput.value) { hint.textContent = 'Pilih dokter dan tanggal untuk melihat jam yang tersedia.'; hint.hidden = false; return; }

        hint.textContent = 'Memuat jam…'; hint.hidden = false;
        try {
            const res = await fetch(`${slotUrl}?doctor_id=${doctor.value}&date=${dateInput.value}`, {headers: {'Accept': 'application/json'}});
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

    document.querySelectorAll('input[name=doctor_id]').forEach((r) => r.addEventListener('change', () => { loadSlots(); }));
    dateInput.addEventListener('change', loadSlots);
    loadSlots();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/step2.blade.php ENDPATH**/ ?>