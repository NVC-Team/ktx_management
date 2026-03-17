<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Xóa Tài khoản') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Khi tài khoản của bạn bị xóa, toàn bộ tài nguyên và dữ liệu sẽ mất hoàn toàn. Hãy tải về các thông tin bạn muốn giữ lại trước khi đăng xuất.') }}
        </p>
    </header>

    <x-danger-button x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">{{ __('Xóa Tài khoản') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Bạn có chắc chắn muốn xóa tài khoản này không?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __('Khi tài khoản bị xóa, toàn bộ tài nguyên và dữ liệu sẽ mất hoàn toàn. Vui lòng nhập mật khẩu để xác nhận bạn muốn xóa vĩnh viễn.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Mật khẩu') }}" class="sr-only" />

                <x-text-input id="password" name="password" type="password" class="mt-1 block w-3/4"
                    placeholder="{{ __('Mật khẩu') }}" />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Hủy bỏ') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Xóa Tài khoản') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>