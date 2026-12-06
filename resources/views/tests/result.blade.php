<h1>{{ $test->title }} — результат</h1>
<p>Правильных ответов: <strong>{{ $correct }}</strong> из <strong>{{ $total }}</strong></p>
<p>Ваш результат: <strong>{{ $attempt->score_percent }}%</strong></p>
<a href="{{ url('/') }}">На главную</a>
