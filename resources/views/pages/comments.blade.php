@extends('layouts.app')

@section('content')
@if($word)
    <div class="card mb-3">
        <div class="card-body">
            <p class="mb-0 fw-bold">"{{ $word->word }}"</p>
            @if($word->definition)
                <p class="mb-0 mt-1">{{ $word->definition }}</p>
            @endif
            @if($word->example)
                <footer class="blockquote-footer mt-1">Example: {{ $word->example }}</footer>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-warning">Слово дня ещё не выбрано.</div>
@endif

@if($isAdmin && $comments->isNotEmpty())
    <form method="post" action="{{ route('comments.clear') }}" class="mb-3"
          onsubmit="return confirm('Скрыть все комментарии к этому слову?');">
        @csrf
        <button class="btn btn-outline-danger btn-sm">Очистить комментарии</button>
    </form>
@endif

@foreach($comments as $c)
    <div class="card mb-2">
        <div class="card-body py-2">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>{{ $c->user?->name ?? 'Гость' }}</strong>
                    <small class="text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</small>
                </div>
                <div class="rating-block" data-comment-id="{{ $c->id }}">
                    @if($isAdmin)
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" class="rating-star {{ ($c->rating?->rating ?? 0) >= $i ? 'active' : '' }}"
                                    data-value="{{ $i }}">★</button>
                        @endfor
                    @else
                        <span class="rating-info">
                            {{ $c->rating ? '★ ' . $c->rating->rating . '/5' : 'нет оценки' }}
                        </span>
                    @endif
                </div>
            </div>
            <p class="mb-0 mt-2">{{ $c->body }}</p>
        </div>
    </div>
@endforeach

@auth
    <form method="post" action="{{ route('comments.store') }}" class="mt-3">
        @csrf
        <textarea name="comment_text" rows="3" class="form-control" maxlength="1000" required
                  placeholder="Напишите сообщение…"></textarea>
        <button class="btn btn-primary mt-2">Отправить</button>
    </form>
@else
    <p class="text-muted mt-3">Чтобы оставить комментарий, <a href="{{ route('login') }}">войдите</a>.</p>
@endauth
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.rating-block').forEach(block => {
            const stars = block.querySelectorAll('.rating-star');
            const commentId = block.dataset.commentId;

            stars.forEach(star => {
                star.addEventListener('click', async () => {
                    const value = +star.dataset.value;
                    stars.forEach(s => s.classList.toggle('active', +s.dataset.value <= value));

                    try {
                        const res = await fetch(`/comments/${commentId}/rate`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ rating: value }),
                        });

                        if (res.status === 401) {
                            alert('Войдите, чтобы ставить оценки');
                            return;
                        }

                        const data = await res.json();
                        if (!data.success) {
                            alert(data.error || 'Ошибка');
                        }
                    } catch (err) {
                        console.error(err);
                        alert('Не удалось отправить оценку');
                    }
                });
            });
        });
    });
</script>
@endsection
