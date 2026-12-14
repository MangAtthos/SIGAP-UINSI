@props([])

<span {{ $attributes->merge(['class' => 'badge badge-overdue']) }}><x-icon name="alert" :size="12" />SLA Overdue</span>
