<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator Angsuran — IMS Finance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex items-center justify-center p-4">
    <main class="w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">IMS Finance</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Kalkulator Angsuran Kredit</h1>
            <p class="mt-1 text-sm text-slate-500">Hitung estimasi cicilan bulanan kendaraan Anda.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <form action="{{ route('installment.calculate') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="otr" class="block text-sm font-medium text-slate-700">Harga Mobil (OTR)</label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400">Rp</span>
                        <input
                            type="number"
                            name="otr"
                            id="otr"
                            min="1"
                            step="any"
                            value="{{ old('otr') }}"
                            placeholder="240000000"
                            required
                            class="block w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none focus:ring-1 focus:ring-slate-900"
                        >
                    </div>
                    @error('otr')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    @php
                        $dpType = old('dp_type', 'percent');
                    @endphp
                    <div class="flex items-center justify-between">
                        <label for="dp_value" class="block text-sm font-medium text-slate-700">Down Payment (DP)</label>
                        <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-0.5 text-xs font-medium">
                            <button
                                type="button"
                                data-dp-mode="percent"
                                class="dp-mode-btn rounded-md px-2.5 py-1 transition {{ $dpType === 'percent' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-700' }}"
                            >
                                Persen (%)
                            </button>
                            <button
                                type="button"
                                data-dp-mode="nominal"
                                class="dp-mode-btn rounded-md px-2.5 py-1 transition {{ $dpType === 'nominal' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-700' }}"
                            >
                                Nominal (Rp)
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="dp_type" id="dp_type" value="{{ $dpType }}">

                    <div class="relative mt-1.5">
                        <span
                            id="dp_prefix"
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm text-slate-400 {{ $dpType === 'nominal' ? '' : 'hidden' }}"
                        >Rp</span>
                        <input
                            type="number"
                            name="dp_value"
                            id="dp_value"
                            min="0"
                            step="any"
                            value="{{ old('dp_value') }}"
                            placeholder="{{ $dpType === 'percent' ? '20' : '48000000' }}"
                            required
                            class="block w-full rounded-lg border border-slate-300 bg-white py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none focus:ring-1 focus:ring-slate-900 {{ $dpType === 'nominal' ? 'pl-10 pr-3.5' : 'pl-3.5 pr-10' }}"
                        >
                        <span
                            id="dp_suffix"
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-sm text-slate-400 {{ $dpType === 'percent' ? '' : 'hidden' }}"
                        >%</span>
                    </div>
                    @error('dp_value')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tenor" class="block text-sm font-medium text-slate-700">Jangka Waktu</label>
                    <div class="relative mt-1.5">
                        <input
                            type="number"
                            name="tenor"
                            id="tenor"
                            min="1"
                            step="1"
                            value="{{ old('tenor') }}"
                            placeholder="18"
                            required
                            class="block w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-3.5 pr-16 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none focus:ring-1 focus:ring-slate-900"
                        >
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-sm text-slate-400">Bulan</span>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-400">Bunga: ≤ 12 bln (12%) · 13–24 bln (14%) · &gt; 24 bln (16,5%)</p>
                    @error('tenor')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 cursor-pointer"
                >
                    Hitung Angsuran
                </button>
            </form>
        </div>
    </main>

    @if (session('result'))
        @php
            $result = session('result');
            $formatRupiah = fn (float $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
        @endphp
        <div
            id="result-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
        >
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Hasil Simulasi</p>
                        <h2 id="modal-title" class="mt-0.5 text-lg font-semibold text-slate-900">Rincian Angsuran Kredit</h2>
                    </div>
                    <button
                        type="button"
                        data-close-modal
                        aria-label="Tutup modal"
                        class="rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 cursor-pointer"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mt-5 rounded-xl bg-slate-900 p-4 text-white">
                    <p class="text-xs text-slate-300">Angsuran per Bulan</p>
                    <p class="mt-1 text-2xl font-semibold tracking-tight">{{ $formatRupiah($result['angsuran_per_bulan']) }}</p>
                </div>

                <dl class="mt-5 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Harga Mobil (OTR)</dt>
                        <dd class="font-medium text-slate-900">{{ $formatRupiah($result['otr']) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Down Payment ({{ rtrim(rtrim(number_format($result['dp_percent'], 2, ',', '.'), '0'), ',') }}%)</dt>
                        <dd class="font-medium text-slate-900">{{ $formatRupiah($result['dp_nominal']) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Pokok Utang</dt>
                        <dd class="font-medium text-slate-900">{{ $formatRupiah($result['pokok_utang']) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Jangka Waktu</dt>
                        <dd class="font-medium text-slate-900">{{ $result['tenor'] }} Bulan</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Suku Bunga</dt>
                        <dd class="font-medium text-slate-900">{{ str_replace('.', ',', (string) $result['bunga_percent']) }}%</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Total Bunga</dt>
                        <dd class="font-medium text-slate-900">{{ $formatRupiah($result['total_bunga']) }}</dd>
                    </div>
                </dl>

                <button
                    type="button"
                    data-close-modal
                    class="mt-5 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    @endif

    <script>
        (() => {
            const dpTypeInput = document.getElementById('dp_type');
            const dpValueInput = document.getElementById('dp_value');
            const dpPrefix = document.getElementById('dp_prefix');
            const dpSuffix = document.getElementById('dp_suffix');
            const modeButtons = document.querySelectorAll('.dp-mode-btn');

            modeButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const mode = btn.dataset.dpMode;
                    dpTypeInput.value = mode;

                    modeButtons.forEach((item) => {
                        const active = item.dataset.dpMode === mode;
                        item.classList.toggle('bg-white', active);
                        item.classList.toggle('text-slate-900', active);
                        item.classList.toggle('shadow-xs', active);
                        item.classList.toggle('text-slate-500', !active);
                    });

                    if (mode === 'nominal') {
                        dpPrefix.classList.remove('hidden');
                        dpSuffix.classList.add('hidden');
                        dpValueInput.classList.remove('pl-3.5', 'pr-10');
                        dpValueInput.classList.add('pl-10', 'pr-3.5');
                        dpValueInput.placeholder = '48000000';
                    } else {
                        dpPrefix.classList.add('hidden');
                        dpSuffix.classList.remove('hidden');
                        dpValueInput.classList.remove('pl-10', 'pr-3.5');
                        dpValueInput.classList.add('pl-3.5', 'pr-10');
                        dpValueInput.placeholder = '20';
                    }
                });
            });

            const modal = document.getElementById('result-modal');
            if (modal) {
                const closeModal = () => modal.remove();

                modal.querySelectorAll('[data-close-modal]').forEach((el) => {
                    el.addEventListener('click', closeModal);
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeModal();
                    }
                });
            }
        })();
    </script>
</body>
</html>
