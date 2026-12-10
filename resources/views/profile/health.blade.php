<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-black">
                {{ __('Hồ sơ thể trạng & mục tiêu') }}
            </h1>
            @if($profile)
                <a class="btn" download href="{{ route('health-profile.pdf') }}">{{ __('Xuất hồ sơ PDF') }}</a>
            @endif
        </div>
    </x-slot>

    @php
    $hasOldInput = session()->hasOldInput();

    $selectedAllergies = (array) old(
    'allergy_ids',
    $hasOldInput ? [] : ($profile?->allergies?->modelKeys() ?? [])
    );

    $selectedReminders = old(
    'reminders',
    $hasOldInput ? [] : ($profile?->reminders ?? [])
    );
    @endphp

    <section
        class="card mx-auto max-w-4xl"
        x-data="{ editing: @js(!$profile || $errors->any()) }">
        @if($profile)
        <div class="mb-5 flex flex-wrap gap-3">
            <button
                type="button"
                class="action-edit"
                @click="editing = true; $nextTick(() => $refs.birthDate.focus())"
                :aria-expanded="editing"
                aria-controls="health-profile-fields">
                {{ __('Sửa hồ sơ') }}
            </button>

            <button
                type="button"
                class="action-delete"
                @click="$refs.deleteProfile.showModal()">
                {{ __('Xóa hồ sơ') }}
            </button>
        </div>

        <dialog
            x-ref="deleteProfile"
            class="m-auto w-[min(26rem,calc(100%-2rem))] rounded-xl border border-zinc-300 bg-white p-5 text-zinc-900 backdrop:bg-black/50 dark:bg-zinc-900 dark:text-white"
            aria-labelledby="delete-health-profile-title">
            <h2
                id="delete-health-profile-title"
                class="text-lg font-bold">
                {{ __('Xóa hồ sơ thể trạng?') }}
            </h2>

            <p class="mt-2">
                {{ __('Các thông tin và mục tiêu trong hồ sơ sẽ bị xóa. Nhật ký dinh dưỡng vẫn được giữ.') }}
            </p>

            <div class="mt-5 flex flex-wrap gap-3">
                <button
                    type="button"
                    class="btn-secondary"
                    autofocus
                    @click="$refs.deleteProfile.close()">
                    {{ __('Hủy') }}
                </button>

                <form
                    method="POST"
                    action="{{ route('health-profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <button
                        class="action-delete"
                        type="submit">
                        {{ __('Xác nhận xóa hồ sơ') }}
                    </button>
                </form>
            </div>
        </dialog>
        @endif

        <form
            method="POST"
            action="{{ route('health-profile.update') }}">
            @csrf
            @method('PUT')

            @if($profile)
            <noscript>
                <p>
                    {{ __('Bạn có thể sửa và lưu thông tin hồ sơ bên dưới.') }}
                </p>
            </noscript>
            @endif

            <div id="health-profile-fields">
                <fieldset
                    :disabled="!editing"
                    :class="!editing && 'opacity-80'">
                    <div class="grid gap-4 md:grid-cols-2">

                        {{-- Ngày sinh --}}
                        <div>
                            <label for="birth_date" class="label">
                                {{ __('Ngày sinh') }}
                            </label>

                            <input
                                id="birth_date"
                                name="birth_date"
                                x-ref="birthDate"
                                type="date"
                                class="input"
                                value="{{ old('birth_date', optional($profile?->birth_date)->format('Y-m-d')) }}">
                        </div>

                        {{-- Giới tính --}}
                        <div>
                            <label for="gender" class="label">
                                {{ __('Giới tính') }}
                            </label>

                            <select
                                id="gender"
                                name="gender"
                                class="input">
                                <option
                                    value="male"
                                    @selected(old('gender', $profile?->gender) === 'male')
                                    >
                                    {{ __('Nam') }}
                                </option>

                                <option
                                    value="female"
                                    @selected(old('gender', $profile?->gender) === 'female')
                                    >
                                    {{ __('Nữ') }}
                                </option>
                            </select>
                        </div>

                        {{-- Chiều cao --}}
                        <div>
                            <label for="height_cm" class="label">
                                {{ __('Chiều cao (cm)') }}
                            </label>

                            <input
                                id="height_cm"
                                name="height_cm"
                                type="number"
                                step="0.1"
                                min="100"
                                max="250"
                                class="input"
                                value="{{ old('height_cm', $profile?->height_cm) }}">
                        </div>

                        {{-- Cân nặng hiện tại --}}
                        <div>
                            <label for="weight_kg" class="label">
                                {{ __('Cân nặng (kg)') }}
                            </label>

                            <input
                                id="weight_kg"
                                name="weight_kg"
                                type="number"
                                step="0.1"
                                min="30"
                                max="300"
                                class="input"
                                value="{{ old('weight_kg', $profile?->weight_kg) }}">
                        </div>

                        {{-- Mức vận động --}}
                        <div>
                            <label for="activity_level" class="label">
                                {{ __('Mức vận động') }}
                            </label>

                            <select
                                id="activity_level"
                                name="activity_level"
                                class="input">
                                @foreach([
                                'sedentary' => 'Ít vận động',
                                'light' => 'Nhẹ',
                                'moderate' => 'Vừa',
                                'active' => 'Nhiều',
                                'very_active' => 'Rất nhiều'
                                ] as $k => $v)
                                <option
                                    value="{{ $k }}"
                                    @selected(old('activity_level', $profile?->activity_level) === $k)
                                    >
                                    {{ __($v) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Mục tiêu dinh dưỡng --}}
                        <div>
                            <label for="goal" class="label">
                                {{ __('Mục tiêu') }}
                            </label>

                            <select
                                id="goal"
                                name="goal"
                                class="input">
                                @foreach([
                                'maintain' => 'Duy trì',
                                'lose' => 'Giảm cân',
                                'gain' => 'Tăng cơ'
                                ] as $k => $v)
                                <option
                                    value="{{ $k }}"
                                    @selected(old('goal', $profile?->goal) === $k)
                                    >
                                    {{ __($v) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Cân nặng mục tiêu --}}
                        <div>
                            <label
                                for="target_weight_kg"
                                class="label">
                                {{ __('Cân nặng mục tiêu') }}
                            </label>

                            <input
                                id="target_weight_kg"
                                name="target_weight_kg"
                                type="number"
                                step="0.1"
                                min="30"
                                max="300"
                                class="input @error('target_weight_kg') border-red-500 ring-1 ring-red-500 @enderror"
                                value="{{ old('target_weight_kg', $profile?->target_weight_kg) }}"
                                aria-invalid="{{ $errors->has('target_weight_kg') ? 'true' : 'false' }}"
                                @error('target_weight_kg')
                                aria-describedby="target-weight-error"
                                @enderror>

                            @error('target_weight_kg')
                            <p
                                id="target-weight-error"
                                class="mt-2 text-sm font-medium text-red-600 dark:text-red-400"
                                role="alert">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Thời hạn mục tiêu --}}
                        <div>
                            <label for="target_date" class="label">
                                {{ __('Thời hạn mục tiêu') }}
                            </label>

                            <input
                                id="target_date"
                                name="target_date"
                                type="date"
                                class="input"
                                value="{{ old('target_date', optional($profile?->target_date)->format('Y-m-d')) }}">
                        </div>

                        {{-- Mục tiêu nước --}}
                        <div>
                            <label
                                for="water_target_ml"
                                class="label">
                                {{ __('Mục tiêu nước (ml)') }}
                            </label>

                            <input
                                id="water_target_ml"
                                name="water_target_ml"
                                type="number"
                                min="500"
                                max="6000"
                                class="input"
                                value="{{ old('water_target_ml', $profile?->water_target_ml ?: 2000) }}">
                        </div>
                    </div>

                    {{-- Dị ứng và hạn chế --}}
                    <fieldset class="mt-5">
                        <legend class="label">
                            {{ __('Dị ứng / hạn chế') }}
                        </legend>

                        <div class="flex flex-wrap gap-3">
                            @foreach($allergies as $allergy)
                            <label class="badge">
                                <input
                                    class="mr-2"
                                    type="checkbox"
                                    name="allergy_ids[]"
                                    value="{{ $allergy->id }}"
                                    @checked(in_array($allergy->id, $selectedAllergies))
                                >

                                {{ __($allergy->name) }}
                            </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- Nhắc nhở cục bộ --}}
                    <fieldset class="mt-5">
                        <legend class="label">
                            {{ __('Nhắc nhở cục bộ') }}
                        </legend>

                        <label>
                            <input
                                type="checkbox"
                                name="reminders[meals]"
                                value="1"
                                @checked(data_get($selectedReminders, 'meals' ))>

                            {{ __('Nhắc giờ ăn') }}
                        </label>

                        <label class="ml-4">
                            <input
                                type="checkbox"
                                name="reminders[water]"
                                value="1"
                                @checked(data_get($selectedReminders, 'water' ))>

                            {{ __('Nhắc uống nước') }}
                        </label>

                        <button
                            type="button"
                            onclick="enableNutritionReminders(this)"
                            data-notifications-unsupported="{{ __('Trình duyệt không hỗ trợ') }}"
                            data-notifications-granted="{{ __('Đã cho phép thông báo') }}"
                            data-notifications-denied="{{ __('Thông báo chưa được cho phép') }}"
                            class="btn-secondary ml-4">
                            {{ __('Cho phép thông báo') }}
                        </button>

                        <p class="text-muted mt-2 text-xs">
                            {{ __('Thông báo hoạt động cục bộ trên trình duyệt khi ứng dụng đang mở hoặc còn service worker hoạt động.') }}
                        </p>
                    </fieldset>

                    {{-- Lưu hồ sơ --}}
                    <button
                        class="btn mt-6"
                        type="submit">
                        {{ __('Tính lại BMI/BMR/TDEE và lưu') }}
                    </button>
                </fieldset>
            </div>
        </form>
    </section>
</x-app-layout>
