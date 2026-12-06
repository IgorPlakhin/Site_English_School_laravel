@extends('layouts.app')

@section('content')
    <div class="row">

        <section class="col-md-8 col-xl-6">

            <article>

                <h1>{{ $title }}</h1>

                <p>Добро пожаловать на главную страницу.</p>
@php $word = \App\Support\WordApi::getWordOfTheDay(); @endphp
<button type="button" class="btn btn-primary">
    <img src="{{ asset('img/chat-left-text.svg') }}" alt="Bootstrap" width="32" height="32">

<i class="bi bi-cloud-upload-fill"></i> My comments
</button>

    @if($word)
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Слово дня: {{ $word['word'] }}</h2>
                @isset($word['definitions'][0]['text'])
                    <p class="card-text">{{ $word['definitions'][0]['text'] }}</p>
                @endisset
            </div>
        </div>
    @endif
            </article>

        </section>

        <aside class="col-md-4 col-xl-5">

            <section>

                <h2>Боковая панель</h2>

                <p>Здесь может быть дополнительная информация.</p>

            </section>

        </aside>

    </div>

    
@endsection


