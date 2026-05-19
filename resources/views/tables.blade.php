@foreach(\App\Models\Table::all() as $table)

<div style="padding:20px; border:1px solid #000; margin:10px;">
    <h3>{{ $table->name }}</h3>

    <p>
        Status:
        {{ $table->is_reserved ? '🔴 Dolu' : '🟢 Boş' }}
    </p>

    @if(!$table->is_reserved)
    <form method="POST" action="/tables/{{ $table->id }}/reserve">
        @csrf
        <button type="submit">Reserve</button>
    </form>
    @endif
</div>

@endforeach