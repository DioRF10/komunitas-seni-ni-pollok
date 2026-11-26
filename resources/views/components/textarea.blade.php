@props(['name', 'label', 'value' => null, 'rows' => 3])
<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-ink">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
              {{ $attributes->merge(['class' => 'w-full rounded-xl border border-ink/20 bg-white px-4 py-2.5 text-sm outline-none focus:border-gold focus:ring-2 focus:ring-gold/30']) }}>{{ old($name, $value) }}</textarea>
    @error($name)<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
</div>
