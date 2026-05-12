@php
    $isEdit = isset($food);
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('foods.update', $food->id) : route('foods.store') }}"
    enctype="multipart/form-data"
    class="form-card"
>
    @csrf
    @if($isEdit)
        @method('PATCH')
    @endif

    <div class="form-field">
        <label for="food-name">{{ __('site.foods.name') }}</label>
        <input id="food-name" type="text" name="name" value="{{ old('name', $food->name ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="food-description">{{ __('site.foods.description') }}</label>
        <textarea id="food-description" name="description" rows="4" required>{{ old('description', $food->description ?? '') }}</textarea>
    </div>

    <div class="form-field">
        <label for="food-calories">{{ __('site.foods.calories') }}</label>
        <input id="food-calories" type="number" name="calories" min="0" value="{{ old('calories', $food->calories ?? '') }}">
    </div>

    <div class="form-field">
        <label for="food-price">{{ __('site.foods.price') }}</label>
        <input id="food-price" type="number" name="price" min="0" step="0.01" value="{{ old('price', $food->price ?? '') }}">
    </div>

    <div class="form-field">
        <label for="food-image">{{ __('site.foods.photo') }}</label>
        <input id="food-image" type="file" name="image" accept="image/*">
    </div>

    @if($isEdit && $food->image_path)
        @php
            $preview = \Illuminate\Support\Str::startsWith($food->image_path, ['http://', 'https://'])
                ? $food->image_path
                : asset($food->image_path);
        @endphp
        <p class="muted">{{ __('site.foods.current_image') }}</p>
        <img src="{{ $preview }}" alt="{{ __('site.foods.current_image') }}" class="food-preview">
    @endif

    @if($errors->any())
        <div class="flash flash-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="form-actions">
        <button class="btn" type="submit">{{ $isEdit ? __('site.foods.update_product') : __('site.foods.create_product') }}</button>
        <a href="{{ route('menu.index') }}">{{ __('site.foods.cancel') }}</a>
    </div>
</form>
