<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstallmentController extends Controller
{
    public function index(): View
    {
        return view('installment.index');
    }

    public function calculate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otr' => ['required', 'numeric', 'min:1'],
            'dp_type' => ['required', 'in:percent,nominal'],
            'dp_value' => [
                'required',
                'numeric',
                'min:0',
                Rule::when($request->input('dp_type') === 'percent', ['lt:100']),
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    if ($request->input('dp_type') === 'nominal' && is_numeric($request->input('otr'))) {
                        if ((float) $value >= (float) $request->input('otr')) {
                            $fail('Nominal DP harus lebih kecil dari harga mobil (OTR).');
                        }
                    }
                },
            ],
            'tenor' => ['required', 'integer', 'min:1'],
        ], [
            'otr.required' => 'Harga mobil (OTR) wajib diisi.',
            'otr.numeric' => 'Harga mobil (OTR) harus berupa angka.',
            'otr.min' => 'Harga mobil (OTR) harus lebih dari 0.',
            'dp_value.required' => 'Down Payment (DP) wajib diisi.',
            'dp_value.numeric' => 'Down Payment (DP) harus berupa angka.',
            'dp_value.min' => 'Down Payment (DP) tidak boleh kurang dari 0.',
            'dp_value.lt' => 'Persentase DP harus kurang dari 100%.',
            'tenor.required' => 'Jangka waktu wajib diisi.',
            'tenor.integer' => 'Jangka waktu harus berupa bilangan bulat (bulan).',
            'tenor.min' => 'Jangka waktu minimal 1 bulan.',
        ]);

        $otr = (float) $validated['otr'];
        $dpType = $validated['dp_type'];
        $dpValue = (float) $validated['dp_value'];
        $tenor = (int) $validated['tenor'];

        $dpNominal = $dpType === 'percent'
            ? ($otr * $dpValue) / 100
            : $dpValue;

        $dpPercent = ($dpNominal / $otr) * 100;
        $pokokUtang = $otr - $dpNominal;

        $bungaRate = match (true) {
            $tenor <= 12 => 0.12,
            $tenor <= 24 => 0.14,
            default => 0.165,
        };

        $totalBunga = $pokokUtang * $bungaRate;
        $angsuranPerBulan = ($pokokUtang + $totalBunga) / $tenor;

        return redirect()
            ->route('installment.index')
            ->withInput()
            ->with('result', [
                'otr' => $otr,
                'dp_nominal' => $dpNominal,
                'dp_percent' => $dpPercent,
                'pokok_utang' => $pokokUtang,
                'tenor' => $tenor,
                'bunga_percent' => round($bungaRate * 100, 2),
                'total_bunga' => $totalBunga,
                'angsuran_per_bulan' => $angsuranPerBulan,
            ]);
    }
}
