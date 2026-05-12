<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function create(): View
    {
        return view('foods.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $maxImageKb = (int) config('foodexpress.uploads.max_image_kb', 2048 );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'calories' => ['nullable', 'integer', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:' . $maxImageKb],
        ]);

        $validated['image_path'] = $this->storeImage($request);

        Food::query()->create($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Food item created.');
    }

    public function edit(Food $food): View
    {
        return view('foods.edit', compact('food'));
    }

    public function update(Request $request, Food $food): RedirectResponse
    {
        $maxImageKb = (int) config('foodexpress.uploads.max_image_kb', 2048);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'calories' => ['nullable', 'integer', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:' . $maxImageKb],
        ]);

        $newImagePath = $this->storeImage($request);
        if ($newImagePath !== null) {
            $validated['image_path'] = $newImagePath;
        }

        $food->update($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Food item updated.');
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $relativeDirectory = trim((string) config('foodexpress.uploads.foods_dir', 'uploads/foods'), '/\\');
        $directory = public_path($relativeDirectory);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return $relativeDirectory . '/' . $filename;
    }
}
