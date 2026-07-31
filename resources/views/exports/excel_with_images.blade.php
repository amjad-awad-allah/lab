<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Cube Measurements Export</title>
<style>
    body { font-family: Arial, sans-serif; font-size: 11pt; margin: 20px; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
    th { background-color: #0f172a; color: #ffffff; font-weight: bold; border: 1px solid #000000; padding: 8px; text-align: center; vertical-align: middle; }
    td { border: 1px solid #d1d5db; padding: 6px; text-align: center; vertical-align: middle; }
    .img-container { text-align: center; }
    .img-thumb { width: 60px; height: 60px; border-radius: 4px; border: 1px solid #94a3b8; }
</style>
</head>
<body>

<h2>Cube Laboratory Measurements & CV % Precision Report</h2>
<p style="color: #64748b;">Generated on {{ date('Y-m-d H:i') }}</p>

@foreach ($cubesData as $cData)
    @php
        $cube = $cData['cube'];
        $groupsData = $cData['groupsData'];
    @endphp

    <div style="background-color: #f8fafc; padding: 10px; border: 1px solid #cbd5e1; margin-bottom: 10px; border-left: 6px solid {{ $cube->color ?? '#3b82f6' }};">
        <h3 style="margin: 0;">
            Cube Serial: {{ $cube->serial_number }} 
            &nbsp;|&nbsp; Color: <span style="background-color: {{ $cube->color ?? '#3b82f6' }}; color: #ffffff; padding: 2px 8px; border-radius: 4px;">{{ $cube->color ?? '#3b82f6' }}</span>
        </h3>
    </div>

    @foreach ($groupsData as $gData)
        @php
            $group = $gData['group'];
            $stats = $gData['statistics'];
        @endphp

        <h4 style="color: #1e293b; margin-top: 15px; margin-bottom: 5px;">Test Group: {{ $group->name }} {{ $group->unit ? "({$group->unit})" : '' }}</h4>

        <!-- Raw Measurements Table -->
        <table>
            <thead>
                <tr>
                    <th>Cube Serial</th>
                    <th style="width: 100px;">Color</th>
                    <th>Test Group</th>
                    <th>Test #</th>
                    <th>Measurement C</th>
                    <th>Measurement T</th>
                    <th>T / C Ratio</th>
                    <th style="width: 160px;">Attached Test Photos</th>
                    <th>Notes</th>
                    <th>Date Recorded</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($group->tests as $test)
                    <tr>
                        <td><strong>{{ $cube->serial_number }}</strong></td>
                        <td style="background-color: {{ $cube->color ?? '#3b82f6' }}; color: #ffffff; font-weight: bold; text-align: center;">
                            {{ $cube->color ?? '#3b82f6' }}
                        </td>
                        <td>{{ $group->name }}</td>
                        <td><strong>#{{ $test->test_number }}</strong></td>
                        <td>{{ $test->measurement_c !== null ? number_format($test->measurement_c, 2) : '-' }}</td>
                        <td>{{ $test->measurement_t !== null ? number_format($test->measurement_t, 2) : '-' }}</td>
                        <td><strong>{{ $test->ratio !== null ? number_format($test->ratio, 2) : '-' }}</strong></td>
                        <td class="img-container">
                            @if ($test->images->count() > 0)
                                @foreach ($test->images as $img)
                                    @php
                                        $base64 = '';
                                        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($img->image_path)) {
                                            $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($img->image_path);
                                            $ext = pathinfo($fullPath, PATHINFO_EXTENSION);
                                            $data = file_get_contents($fullPath);
                                            $base64 = 'data:image/' . $ext . ';base64,' . base64_encode($data);
                                        }
                                    @endphp
                                    @if ($base64)
                                        <img src="{{ $base64 }}" class="img-thumb" width="60" height="60" alt="Photo">
                                    @else
                                        <span>[Image]</span>
                                    @endif
                                @endforeach
                            @else
                                <span style="color: #94a3b8; font-style: italic;">No photos</span>
                            @endif
                        </td>
                        <td>{{ $test->notes ?? '-' }}</td>
                        <td>{{ $test->updated_at ? $test->updated_at->format('Y-m-d H:i') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Focused CV % Summary Table -->
        <h5 style="margin-top: 10px; margin-bottom: 5px; color: #0f172a;">CV % Precision Summary (Group: {{ $group->name }})</h5>
        <table>
            <thead>
                <tr style="background-color: #0f172a; color: #ffffff;">
                    <th>Channel</th>
                    <th>Coefficient of Variation (CV %)</th>
                    <th>Mean (x̄)</th>
                    <th>Count (N)</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background-color: #eff6ff;">
                    <td><strong>Line C</strong></td>
                    <td style="color: #1d4ed8; font-weight: bold; font-size: 12pt;">{{ number_format($stats['c']['cv'], 2) }}%</td>
                    <td>{{ number_format($stats['c']['mean'], 2) }}</td>
                    <td>{{ $stats['c']['count'] }}</td>
                </tr>
                <tr style="background-color: #f3e8ff;">
                    <td><strong>Line T</strong></td>
                    <td style="color: #6d28d9; font-weight: bold; font-size: 12pt;">{{ number_format($stats['t']['cv'], 2) }}%</td>
                    <td>{{ number_format($stats['t']['mean'], 2) }}</td>
                    <td>{{ $stats['t']['count'] }}</td>
                </tr>
                <tr style="background-color: #fdf2f8;">
                    <td><strong>T / C Ratio</strong></td>
                    <td style="color: #be185d; font-weight: bold; font-size: 12pt;">{{ number_format($stats['ratio']['cv'], 2) }}%</td>
                    <td><strong>{{ number_format($stats['ratio']['mean'], 2) }}</strong></td>
                    <td>{{ $stats['ratio']['count'] }}</td>
                </tr>
            </tbody>
        </table>
        <hr style="border: none; border-top: 1px dashed #cbd5e1; margin-top: 20px; margin-bottom: 20px;">
    @endforeach
@endforeach

</body>
</html>
