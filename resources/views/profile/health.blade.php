<x-app-layout><x-slot name="header"><h1 class="text-2xl font-black">Hồ sơ thể trạng & mục tiêu</h1></x-slot><section class="card mx-auto max-w-4xl" x-data="{ editing: @js(!$profile || $errors->any()) }">
    @if($profile)
        <div class="mb-5 flex flex-wrap gap-3">
            <button type="button" class="btn-secondary" @click="editing = true; $nextTick(() => $refs.birthDate.focus())" :aria-expanded="editing" aria-controls="health-profile-fields">{{ __('Sửa hồ sơ') }}</button>
            <button type="button" class="btn-secondary text-red-700 dark:text-red-300" @click="$refs.deleteProfile.showModal()">{{ __('Xóa hồ sơ') }}</button>
        </div>
        <dialog x-ref="deleteProfile" class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-xl border border-zinc-300 bg-white p-5 text-zinc-900 backdrop:bg-black/50 dark:bg-zinc-900 dark:text-white" aria-labelledby="delete-health-profile-title">
            <h2 id="delete-health-profile-title" class="text-lg font-bold">{{ __('Xóa hồ sơ thể trạng?') }}</h2>
            <p class="mt-2">{{ __('Các thông tin và mục tiêu trong hồ sơ sẽ bị xóa. Nhật ký dinh dưỡng vẫn được giữ.') }}</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <button type="button" class="btn-secondary" autofocus @click="$refs.deleteProfile.close()">{{ __('Hủy') }}</button>
                <form method="POST" action="{{ route('health-profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn bg-red-700 text-white" type="submit">{{ __('Xác nhận xóa hồ sơ') }}</button>
                </form>
            </div>
        </dialog>
    @endif
<form method="POST" action="{{ route('health-profile.update') }}" >@csrf @method('PUT')
@if($profile)<noscript><p>{{ __('Bạn có thể sửa và lưu thông tin hồ sơ bên dưới.') }}</p></noscript>@endif
<div id="health-profile-fields">
<fieldset :disabled="!editing" :class="!editing && 'opacity-80'"><div class="grid gap-4 md:grid-cols-2"><div><label class="label">Ngày sinh</label><input name="birth_date" x-ref="birthDate" type="date" class="input" value="{{ old('birth_date',optional($profile?->birth_date)->format('Y-m-d')) }}"></div><div><label class="label">Giới tính</label><select name="gender" class="input"><option value="male" @selected($profile?->gender==='male')>Nam</option><option value="female" @selected($profile?->gender==='female')>Nữ</option></select></div><div><label class="label">Chiều cao (cm)</label><input name="height_cm" type="number" step="0.1" class="input" value="{{ old('height_cm',$profile?->height_cm) }}"></div><div><label class="label">Cân nặng (kg)</label><input name="weight_kg" type="number" step="0.1" class="input" value="{{ old('weight_kg',$profile?->weight_kg) }}"></div><div><label class="label">Mức vận động</label><select name="activity_level" class="input">@foreach(['sedentary'=>'Ít vận động','light'=>'Nhẹ','moderate'=>'Vừa','active'=>'Nhiều','very_active'=>'Rất nhiều'] as $k=>$v)<option value="{{ $k }}" @selected($profile?->activity_level===$k)>{{ $v }}</option>@endforeach</select></div><div><label class="label">Mục tiêu</label><select name="goal" class="input">@foreach(['maintain'=>'Duy trì','lose'=>'Giảm cân','gain'=>'Tăng cơ'] as $k=>$v)<option value="{{ $k }}" @selected($profile?->goal===$k)>{{ $v }}</option>@endforeach</select></div><div><label class="label">Cân nặng mục tiêu</label><input name="target_weight_kg" type="number" step="0.1" class="input" value="{{ $profile?->target_weight_kg }}"></div><div><label class="label">Thời hạn mục tiêu</label><input name="target_date" type="date" class="input" value="{{ optional($profile?->target_date)->format('Y-m-d') }}"></div><div><label class="label">Mục tiêu nước (ml)</label><input name="water_target_ml" type="number" class="input" value="{{ $profile?->water_target_ml ?: 2000 }}"></div></div><fieldset class="mt-5"><legend class="label">Dị ứng / hạn chế</legend><div class="flex flex-wrap gap-3">@foreach($allergies as $allergy)<label class="badge"><input class="mr-2" type="checkbox" name="allergy_ids[]" value="{{ $allergy->id }}" @checked($profile?->allergies?->contains($allergy))>{{ $allergy->name }}</label>@endforeach</div></fieldset><fieldset class="mt-5"><legend class="label">Nhắc nhở cục bộ</legend><label><input type="checkbox" name="reminders[meals]" value="1" @checked(data_get($profile?->reminders,'meals'))> Nhắc giờ ăn</label> <label class="ml-4"><input type="checkbox" name="reminders[water]" value="1" @checked(data_get($profile?->reminders,'water'))> Nhắc uống nước</label><button type="button" onclick="enableNutritionReminders(this)" class="btn-secondary ml-4">Cho phép thông báo</button><p class="text-muted mt-2 text-xs">Thông báo hoạt động cục bộ trên trình duyệt khi ứng dụng đang mở hoặc còn service worker hoạt động.</p></fieldset><button class="btn mt-6" type="submit">Tính lại BMI/BMR/TDEE và lưu</button>
</fieldset>
</div>
</form>
</section>
</x-app-layout>
