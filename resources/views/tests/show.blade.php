<h1>{{ $test->title }}</h1>
@if($test->description)<p>{{ $test->description }}</p>@endif

<form method="POST" action="{{ route('test.submit', $test->slug) }}">
    @csrf
    @foreach($questions as $i => $q)
        <div class="question">
            <p><strong>{{ $i + 1 }}. {{ $q->body }}</strong></p>

            @if($q->type === 'radio' || $q->type === 'checkbox')
                @foreach($q->options as $opt)
                    <label>
                        <input type="{{ $q->type === 'radio' ? 'radio' : 'checkbox' }}"
                               name="answers[{{ $q->id }}]{{ $q->type === 'checkbox' ? '[]' : '' }}"
                               value="{{ $opt->id }}">
                        {{ $opt->body }}
                    </label><br>
                @endforeach
            @else
                <input type="text" name="answers[{{ $q->id }}]">
            @endif
        </div>
    @endforeach

    <button type="submit">Завершить тест</button>
</form>
