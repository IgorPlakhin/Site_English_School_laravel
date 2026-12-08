{{-- Слово дня --}}
@if($wotd)
  <div class="card mb-3">
    <div class="card-body">
      <p class="mb-0 fw-bold">"{{ $wotd->word }}"</p>
      @if($wotd->definition) <p class="mb-0 mt-1">{{ $wotd->definition }}</p> @endif
      @if($wotd->example) <footer class="blockquote-footer mt-1">Example: {{ $wotd->example }}</footer> @endif
    </div>
  </div>
@else
  <div class="alert alert-warning">Слово дня ещё не выбрано. Ждём, пока Игорь его напишет!</div>
@endif

@auth
  @if(auth()->user()->name === 'Игорь')
    <form method="post" action="{{ route('word.save') }}">
      @csrf
      {{-- поля word_text, word_definition, word_example — как в твоей разметке --}}
      <button class="chalk-btn">{{ $wotd ? 'Изменить' : 'Записать на доску' }}</button>
    </form>
  @endif
@endauth

{{-- Комментарии --}}
@foreach($comments as $c)
  <div class="card mb-2">
    <div class="card-body py-2">
      <strong>{{ $c->user->name }}</strong>
      <small class="text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</small>

      <div class="rating-block" data-comment-id="{{ $c->id }}">
        @if(auth()->check() && auth()->user()->name === 'Игорь')
          @for($i = 1; $i <= 5; $i++)
            <button type="button" class="rating-star {{ $i <= ($c->rating->rating ?? 0) ? 'active' : '' }}"
                    data-value="{{ $i }}">★</button>
          @endfor
        @endif
        <span class="rating-info">{{ ($c->rating->rating ?? 0) > 0 ? '★ ' . $c->rating->rating : 'нет оценки' }}</span>
      </div>

      <p class="mb-0 mt-2">{{ $c->body }}</p>
    </div>
  </div>
@endforeach

@auth
  <form method="post" action="{{ route('word.comment') }}">
    @csrf
    <textarea name="comment_text" rows="3" maxlength="1000" required class="form-control"
              placeholder="Напишите сообщение мелом…"></textarea>
    <button class="chalk-btn">Отправить</button>
  </form>
@else
  <p class="text-muted mt-3">Чтобы оставить комментарий, <a href="{{ route('login') }}">войдите</a>.</p>
@endauth
