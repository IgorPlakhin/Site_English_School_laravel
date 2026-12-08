@extends('layouts.app')

@section('content')
<style>
    @media (min-width: 992px) {
        .offcanvas-lg {
            position: sticky;
            top: 0;
            height: 100vh;
            width: 260px;
            border-right: 1px solid #dee2e6;
            background-color: #f8f9fa;
        }
    }
    .offcanvas-lg .nav-link {
        padding: 10px 16px;
        color: #495057;
        border-radius: 6px;
    }
    .offcanvas-lg .nav-link:hover {
        background-color: #e9ecef;
        color: #0d6efd;
    }
    .offcanvas-lg .nav-link.active {
        background-color: #0d6efd;
        color: #fff;
    }
    .lib-card {
        border: 1px solid #ccc;
        border-radius: 8px;
        overflow: hidden;
        text-align: center;
        padding-bottom: 10px;
    }
    .lib-card h3 {
        margin: 5px 0;
        font-size: 1.1rem;
    }
    .lib-card a {
        display: inline-block;
        width: 80%;
        padding: 8px;
        background-color: #f0f0f0;
        color: #333;
        text-decoration: none;
        border-radius: 4px;
        margin-top: 5px;
    }
    .lib-card a:hover { background-color: #e9ecee; }
    .pdf-preview {
        width: 100%;
        height: 200px;
        border: 0;
    }
</style>

<div class="container-fluid p-0">
    <div class="row m-0">

        <!-- Боковое меню -->
        <aside class="col-lg-auto p-0">
            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar"
                 aria-labelledby="sidebarLabel">

                <div class="offcanvas-header d-lg-none">
                    <h5 class="offcanvas-title" id="sidebarLabel">Меню</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#sidebar" aria-label="Закрыть"></button>
                </div>

                <div class="offcanvas-body d-flex flex-column">
                    <a href="{{ route('home') }}" class="d-none d-lg-flex align-items-center p-3 text-decoration-none">
                        <img src="{{ asset('img/favicon-96x96.png') }}" alt="logo" width="40" height="40">
                    </a>

                    <nav class="nav flex-column p-2">
                        @foreach($categories as $cat)
                            <a href="{{ route('library', ['cat' => $cat->slug]) }}"
                               class="nav-link {{ $cat->id === $activeCat->id ? 'active' : '' }}">
                                {{ $cat->title }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </aside>

        <!-- Контент -->
        <main class="col p-4">
            <header class="d-flex flex-wrap justify-content-between align-items-center py-3 mb-4 border-bottom">
                <h2 class="mb-0">{{ $activeCat->title }}</h2>
                <nav class="nav nav-pills">
                    <a href="{{ route('home') }}" class="nav-link">Home</a>
                    <a href="{{ route('about') }}" class="nav-link">About</a>
                   <a class="nav-link" href="{{ route('word.day') }}">Комментарии</a>


                </nav>
            </header>

            <div class="row g-4">
                @if($activeCat->files->isEmpty())
                    <div class="col-12">
                        <p class="text-muted">В этой категории пока нет файлов.</p>
                    </div>
                @endif

                @foreach($activeCat->files as $file)
                    <div class="col-xl-4 col-md-6 col-12">
                        <div class="card lib-card h-100">
                            <iframe src="{{ asset($file->rel_path) }}#page=1&toolbar=0"
                                    class="pdf-preview"></iframe>
                            <h3>{{ $file->title }}</h3>
                            <a href="{{ asset($file->rel_path) }}" target="_blank">open PDF</a>
                            <a href="{{ asset($file->rel_path) }}" download>download</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </main>
    </div>
</div>
@endsection
