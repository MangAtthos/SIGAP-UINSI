<div class="grid gap-3 xl:grid-cols-2">
    @foreach ($tickets as $ticket)
        <x-ticket-card :ticket="$ticket" :show-reporter="true" />
    @endforeach
</div>
