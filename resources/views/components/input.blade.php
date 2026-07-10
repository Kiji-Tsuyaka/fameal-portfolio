<div>
    @if ($label ?? false)
        <label class="block text-[#4A3C31] mb-1 font-bold">{{ $label }}</label>
    @endif
    <input {{ $attributes->merge(['class' => 'border rounded p-2 w-full']) }}>
</div>