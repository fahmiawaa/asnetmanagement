<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Edit User') }}</h2></x-slot>

    <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Edit User</h2>
        </div>
        <form method="POST" action="{{ route('users.update', $user) }}" class="p-5 sm:p-6">
            @csrf
            @method('PUT')
            @include('users._form', ['creating' => false])
            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Perubahan</button>
                <a href="{{ route('users.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </section>
</x-app-layout>