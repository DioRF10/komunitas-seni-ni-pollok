@props(['name', 'label', 'options' => [], 'value' => null, 'kosong' => null])
<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-ink">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'w-full rounded-xl border border-ink/20 bg-white px-4 py-2.5 text-sm outline-none focus:border-gold focus:ring-2 focus:ring-gold/30']) }}>
        @if($kosong !== null)<option value="">{{ $kosong }}</option>@endif
        @foreach($options as $k => $v)
            <option value="{{ $k }}" @selected((string) old($name, $value) === (string) $k)>{{ $v }}</option>
        @endforeach
    </select>
    @error($name)<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
</div>
