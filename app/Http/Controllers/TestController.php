<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateTestRequest;
use App\Models\Test;
use App\Models\TestImage;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    /**
     * Update the measurement values (C & T), notes, and uploaded images for a single test.
     */
    public function update(UpdateTestRequest $request, Test $test)
    {
        $validated = $request->validated();

        $test->update([
            'measurement_c' => $validated['measurement_c'],
            'measurement_t' => $validated['measurement_t'],
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('test_images', 'public');
                $test->images()->create([
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->back()
            ->with('success', "Test #{$test->test_number} (C: {$test->measurement_c}, T: {$test->measurement_t}) recorded successfully.");
    }

    /**
     * Remove an attached image from a test.
     */
    public function destroyImage(TestImage $image)
    {
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()->back()
            ->with('success', "Image removed successfully.");
    }
}
