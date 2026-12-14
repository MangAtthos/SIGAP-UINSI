@props(['category' => 'GEDUNG'])

<span {{ $attributes->merge(['class' => 'badge badge-cat']) }}><x-icon :name="$category === 'IT' ? 'laptop' : 'building'" :size="12" />{{ $category }}</span>
