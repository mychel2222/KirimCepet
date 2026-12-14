<?php

namespace App\Http\Requests\Admin;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
{
    public const PERIOD_TODAY = 'today';

    public const PERIOD_7_DAYS = '7days';

    public const PERIOD_30_DAYS = '30days';

    public const PERIOD_THIS_MONTH = 'this_month';

    public const PERIOD_CUSTOM = 'custom';

    public const PERIODS = [
        self::PERIOD_TODAY,
        self::PERIOD_7_DAYS,
        self::PERIOD_30_DAYS,
        self::PERIOD_THIS_MONTH,
        self::PERIOD_CUSTOM,
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'period' => ['nullable', 'string', Rule::in(self::PERIODS)],
            'start_date' => ['nullable', 'required_if:period,custom', 'date'],
            'end_date' => ['nullable', 'required_if:period,custom', 'date', 'after_or_equal:start_date'],
        ];
    }

    /**
     * Get custom validation messages for report filters.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'period.in' => 'Periode laporan yang dipilih tidak valid.',
            'start_date.required_if' => 'Tanggal awal wajib diisi untuk rentang tanggal khusus.',
            'start_date.date' => 'Format tanggal awal tidak valid.',
            'end_date.required_if' => 'Tanggal akhir wajib diisi untuk rentang tanggal khusus.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ];
    }

    /**
     * Resolve the normalized period key and inclusive start/end Carbon bounds.
     *
     * @return array{period: string, startDate: Carbon, endDate: Carbon}
     */
    public function resolveDateRange(): array
    {
        $validated = $this->validated();
        $period = $validated['period'] ?? null;

        if (! empty($validated['start_date']) && ! empty($validated['end_date']) && ($period === null || $period === self::PERIOD_CUSTOM)) {
            return [
                'period' => self::PERIOD_CUSTOM,
                'startDate' => Carbon::parse($validated['start_date'])->startOfDay(),
                'endDate' => Carbon::parse($validated['end_date'])->endOfDay(),
            ];
        }

        $period = $period ?: self::PERIOD_7_DAYS;

        [$startDate, $endDate] = match ($period) {
            self::PERIOD_TODAY => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
            self::PERIOD_30_DAYS => [Carbon::today()->subDays(29)->startOfDay(), Carbon::today()->endOfDay()],
            self::PERIOD_THIS_MONTH => [Carbon::now()->startOfMonth()->startOfDay(), Carbon::today()->endOfDay()],
            self::PERIOD_CUSTOM => [
                Carbon::parse($validated['start_date'])->startOfDay(),
                Carbon::parse($validated['end_date'])->endOfDay(),
            ],
            default => [Carbon::today()->subDays(6)->startOfDay(), Carbon::today()->endOfDay()],
        };

        return [
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }
}
