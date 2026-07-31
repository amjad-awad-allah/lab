<?php

namespace App\Services;

class StatisticsService
{
    /**
     * Calculate statistical parameters for a list of numeric measurements.
     * Uses Sample Standard Deviation (N - 1) as per laboratory measurement standards.
     *
     * @param array|\Illuminate\Support\Collection $values
     * @return array
     */
    public function calculateSingle($values): array
    {
        $numbers = collect($values)
            ->filter(fn ($v) => $v !== null && $v !== '' && is_numeric($v))
            ->map(fn ($v) => (float) $v)
            ->values()
            ->toArray();

        $n = count($numbers);

        if ($n === 0) {
            return [
                'count' => 0,
                'mean' => 0.0,
                'median' => 0.0,
                'min' => 0.0,
                'max' => 0.0,
                'variance' => 0.0,
                'sd' => 0.0,
                'se' => 0.0,
                'cv' => 0.0,
            ];
        }

        $min = min($numbers);
        $max = max($numbers);
        $sum = array_sum($numbers);
        
        $meanRaw = $sum / $n;
        $mean = round($meanRaw, 4);

        $sorted = $numbers;
        sort($sorted);
        if ($n % 2 === 0) {
            $medianRaw = ($sorted[($n / 2) - 1] + $sorted[$n / 2]) / 2.0;
        } else {
            $medianRaw = $sorted[(int) floor($n / 2)];
        }
        $median = round($medianRaw, 4);

        if ($n > 1) {
            // Sample Variance (N - 1)
            $sumSquaredDiffs = 0.0;
            foreach ($numbers as $val) {
                $sumSquaredDiffs += pow($val - $meanRaw, 2);
            }
            $varianceRaw = $sumSquaredDiffs / ($n - 1);
            $sdRaw = sqrt($varianceRaw);
            $seRaw = $sdRaw / sqrt($n);

            $variance = round($varianceRaw, 4);
            $sd = round($sdRaw, 4);
            $se = round($seRaw, 4);

            // CV% = (SD / Mean) * 100
            if ($mean != 0) {
                $cv = round(($sd / abs($mean)) * 100.0, 2);
            } else {
                $cv = 0.0;
            }
        } else {
            $variance = 0.0;
            $sd = 0.0;
            $se = 0.0;
            $cv = 0.0;
        }

        return [
            'count' => $n,
            'mean' => $mean,
            'median' => $median,
            'min' => round($min, 4),
            'max' => round($max, 4),
            'variance' => $variance,
            'sd' => $sd,
            'se' => $se,
            'cv' => $cv,
        ];
    }

    /**
     * Calculate dual channel (C & T) and ratio statistics for a collection of Test models.
     *
     * @param \Illuminate\Support\Collection $tests
     * @return array
     */
    public function calculateForGroup($tests): array
    {
        $cValues = $tests->pluck('measurement_c');
        $tValues = $tests->pluck('measurement_t');
        $ratios = $tests->map(fn ($t) => $t->ratio);

        $recordedCount = $tests->filter(fn ($t) => $t->measurement_c !== null || $t->measurement_t !== null)->count();

        return [
            'count' => $recordedCount,
            'c' => $this->calculateSingle($cValues),
            't' => $this->calculateSingle($tValues),
            'ratio' => $this->calculateSingle($ratios),
        ];
    }
}
