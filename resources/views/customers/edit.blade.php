<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            {{ __('Edit Pelanggan') }}
        </h2>
    </x-slot>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <form method="POST" action="{{ route('customers.update', $customer) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-x-5 gap-y-5 md:grid-cols-2">

                        <div class="">
                            <label for="customer_code" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Nomor Pelanggan
                            </label>

                            <input
                                type="text"
                                name="customer_code"
                                id="customer_code"
                                value="{{ old('customer_code', $customer->customer_code) }}"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                required
                            >

                            @error('customer_code')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="">
                            <label for="name" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Nama Pelanggan
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $customer->name) }}"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                required
                            >

                            @error('name')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="internet_package_id" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Paket Internet
                            </label>

                            <select
                                name="internet_package_id"
                                id="internet_package_id"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                required
                            >
                                <option value="">Pilih Paket Internet</option>

                                @foreach ($packages as $package)
                                    <option
                                        value="{{ $package->id }}"
                                        @selected(
                                            old('internet_package_id', $customer->internet_package_id) == $package->id
                                        )
                                    >
                                        {{ $package->name }}
                                        - Rp {{ number_format((float) $package->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>

                            @error('internet_package_id')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label
                                for="pppoe_account_id"
                                class="mb-1.5 block text-xs font-semibold text-slate-700"
                            >
                                Akun PPPoE
                            </label>

                            <select
                                name="pppoe_account_id"
                                id="pppoe_account_id"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                            >
                                <option value="">
                                    Belum dipetakan
                                </option>

                                @foreach ($pppoeAccounts as $pppoeAccount)
                                    <option
                                        value="{{ $pppoeAccount->id }}"
                                        @selected(
                                            old(
                                                'pppoe_account_id',
                                                $customer->pppoe_account_id
                                            ) == $pppoeAccount->id
                                        )
                                    >
                                        {{ $pppoeAccount->username }}
                                        -
                                        {{ $pppoeAccount->profile ?? 'Tanpa profile' }}
                                        -
                                        {{ $pppoeAccount->mikrotikDevice->name ?? 'MikroTik' }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-1 text-[11px] text-slate-400">
                                Pilih akun PPPoE yang sesuai dengan pelanggan ini.
                            </p>

                            @error('pppoe_account_id')
                                <p class="mt-1 text-[11px] text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="">
                            <label for="whatsapp_number" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Nomor WhatsApp
                            </label>

                            <input
                                type="text"
                                name="whatsapp_number"
                                id="whatsapp_number"
                                value="{{ old('whatsapp_number', $customer->whatsapp_number) }}"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                required
                            >

                            @error('whatsapp_number')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Alamat
                            </label>

                            <textarea
                                name="address"
                                id="address"
                                rows="3"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                required
                            >{{ old('address', $customer->address) }}</textarea>

                            @error('address')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <div class="flex items-center justify-between gap-3">
                                <label class="mb-1.5 block text-xs font-semibold text-slate-700">
                                    Lokasi Pelanggan
                                </label>
                                <button
                                    type="button"
                                    id="use-current-location"
                                    class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline"
                                >
                                    Gunakan lokasi perangkat
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-1">
                                <div>
                                    <label for="latitude" class="block text-xs text-gray-500">Latitude</label>
                                    <input
                                        type="number"
                                        name="latitude"
                                        id="latitude"
                                        value="{{ old('latitude', $customer->latitude) }}"
                                        step="0.0000001"
                                        min="-90"
                                        max="90"
                                        placeholder="-6.2000000"
                                        class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                    >
                                </div>
                                <div>
                                    <label for="longitude" class="block text-xs text-gray-500">Longitude</label>
                                    <input
                                        type="number"
                                        name="longitude"
                                        id="longitude"
                                        value="{{ old('longitude', $customer->longitude) }}"
                                        step="0.0000001"
                                        min="-180"
                                        max="180"
                                        placeholder="106.8166667"
                                        class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                    >
                                </div>
                            </div>

                            <p class="mt-1 text-[11px] text-slate-400">
                                Hapus kedua nilai untuk menghilangkan titik pelanggan dari peta.
                            </p>
                            @error('latitude')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                            @error('longitude')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="mt-3 overflow-hidden rounded-xl border border-slate-200">
                                <p class="text-[11px] text-slate-500">
                                    Peta dibuka di sekitar Desa Banyuputih, Kabupaten Batang. Klik posisi pelanggan, lalu geser pin untuk menyesuaikan titik secara presisi.
                                </p>
                                <div id="customer-location-map" class="customer-location-map"></div>
                            </div>
                        </div>

                        <div class="">
                            <label for="installation_date" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Tanggal Pemasangan
                            </label>

                            <input
                                type="date"
                                name="installation_date"
                                id="installation_date"
                                value="{{ old('installation_date', optional($customer->installation_date)->format('Y-m-d')) }}"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                            >

                            @error('installation_date')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="">
                            <label for="due_day" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Tanggal Jatuh Tempo
                            </label>

                            <input
                                type="number"
                                name="due_day"
                                id="due_day"
                                value="{{ old('due_day', $customer->due_day) }}"
                                min="1"
                                max="31"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                                required
                            >

                            @error('due_day')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="notes" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Catatan
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="3"
                                class="mt-1.5 min-h-[44px] w-full rounded-lg border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#026FAF] focus:ring-[#026FAF]"
                            >{{ old('notes', $customer->notes) }}</textarea>

                            @error('notes')
                                <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                            <div class="md:col-span-2 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-5">
                                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Perubahan</button>
                                <a href="{{ route('customers.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
                            </div>
            </div>
        </form>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapElement = document.getElementById('customer-location-map');
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');

            if (!mapElement || !latitudeInput || !longitudeInput || !window.L) {
                return;
            }

            const defaultLocation = [-6.9682295, 109.9462228];
            const initialLatitude = Number.parseFloat(latitudeInput.value);
            const initialLongitude = Number.parseFloat(longitudeInput.value);
            const hasInitialLocation = Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude);
            const initialLocation = hasInitialLocation
                ? [initialLatitude, initialLongitude]
                : defaultLocation;
            const map = L.map(mapElement).setView(initialLocation, hasInitialLocation ? 16 : 15);
            let marker = null;

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            const setLocation = (latitude, longitude) => {
                const lat = Number(latitude).toFixed(7);
                const lng = Number(longitude).toFixed(7);
                latitudeInput.value = lat;
                longitudeInput.value = lng;

                if (!marker) {
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.bindTooltip('Geser pin untuk menyesuaikan lokasi');
                    marker.on('dragend', () => {
                        const position = marker.getLatLng();
                        setLocation(position.lat, position.lng);
                    });
                } else {
                    marker.setLatLng([lat, lng]);
                }

                map.setView([lat, lng], Math.max(map.getZoom(), 16));
            };

            if (hasInitialLocation) {
                setLocation(initialLatitude, initialLongitude);
            }

            map.on('click', (event) => setLocation(event.latlng.lat, event.latlng.lng));

            document.getElementById('use-current-location')?.addEventListener('click', function () {
                if (!navigator.geolocation) {
                    alert('Browser tidak mendukung pembacaan lokasi.');
                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    (position) => setLocation(position.coords.latitude, position.coords.longitude),
                    () => alert('Lokasi tidak dapat dibaca. Pastikan izin lokasi browser sudah diberikan.'),
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            });
        });
    </script>
</x-app-layout>