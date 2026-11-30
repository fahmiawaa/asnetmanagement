<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="min-w-0">
        <label for="name" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama</label>
        <input name="name" id="name" value="{{ old('name', $user->name ?? '') }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
        @error('name') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="min-w-0">
        <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
        @error('email') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="min-w-0">
        <label for="role" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Role</label>
        <select name="role" id="role" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
            @foreach (['owner' => 'Owner', 'admin' => 'Admin', 'teknisi' => 'Teknisi', 'pelanggan' => 'Pelanggan'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?? 'admin') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="min-w-0">
        <label for="customer_id" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Data pelanggan</label>
        <select name="customer_id" id="customer_id" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
            <option value="">Tidak terhubung</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected(old('customer_id', $user->customer_id ?? '') == $customer->id)>
                    {{ $customer->customer_code }} ({{ $customer->name }})
                </option>
            @endforeach
        </select>
        <p class="mt-1 text-[11px] text-slate-500">Wajib dipilih jika role adalah pelanggan.</p>
        @error('customer_id') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="min-w-0">
        <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Password {{ $creating ? '' : 'baru (opsional)' }}</label>
        <input type="password" name="password" id="password" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" {{ $creating ? 'required' : '' }} autocomplete="new-password">
        <p class="mt-1 text-[11px] text-slate-500">Minimal 12 karakter.</p>
        @error('password') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="min-w-0">
        <label for="password_confirmation" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Konfirmasi password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" {{ $creating ? 'required' : '' }} autocomplete="new-password">
    </div>
</div>

@unless ($creating)
    <input type="hidden" name="active" value="0">
    <label class="mt-5 flex min-h-[44px] items-center gap-2">
        <input type="checkbox" name="active" value="1" @checked(old('active', $user->active)) class="h-4 w-4 rounded border-slate-300 text-[#026FAF] focus:ring-[#026FAF]">
        <span class="text-xs font-medium text-slate-700">User aktif</span>
    </label>
@endunless