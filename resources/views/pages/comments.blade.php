<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Patrick+Hand&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/comment.css') }}">
  <title>Слово дня — обсуждение</title>
</head>

<body>
  <div class="container">
    <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">
      <a href="{{ url('/') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
        <div class="navbar-brand sec-">
          <img src="{{ asset('img/favicon-96x96.png') }}" alt="logo">
        </div>
      </a>

      <nav class="nav nav-pills">
        <a href="{{ url('/') }}" class="nav-link">Home</a>
        <a href="{{ url('/library') }}" class="nav-link">Library</a>
        <a href="{{ url('/contacts') }}" class="nav-link">Contacts</a>
        <a href="{{ url('/about') }}" class="nav-link">About</a>
        <a href="{{ url('/dog') }}" class="nav-link">Dog 🐕</a>
      </nav>
    </header>

    {{-- ===== Слово дня ===== --}}
{{-- ===== Слово дня ===== --}}
<article>
  <h3 class="fw-bold">- Слово дня</h3>

  @if($wotd)
    <div class="card mb-3">
      <div class="card-body">
        <p class="mb-0 fw-bold">"{{ $wotd->word }}"</p>

        @if($wotd->part_of_speech)
          <span class="badge bg-secondary mt-1">{{ $wotd->part_of_speech }}</span>
        @endif

        @if($wotd->definition)
          <p class="mb-0 mt-1">{!! nl2br(e($wotd->definition)) !!}</p>
        @endif

        @if($wotd->example)
          <footer class="blockquote-footer mt-1">Example: {{ $wotd->example }}</footer>
        @endif

        <small class="text-muted d-block mt-2">
          Слово выбрал: {{ \Illuminate\Support\Carbon::parse($wotd->api_date)->format('d.m.Y') }}
        </small>
      </div>
    </div>
  @else
    <div class="alert alert-warning" role="alert">
      Слово дня ещё не выбрано. Ждём, пока Игорь его напишет!
    </div>
  @endif

  @auth
    @if(auth()->user()->name === 'Игорь')
      {{-- Форма ввода слова дня — только для Игоря --}}
      <form method="post" action="{{ route('word.save') }}" class="mt-2 mb-4">
        @csrf
        <div class="col-12 col-md-8">
          <div class="chalkboard mb-3">
            <div class="mb-2">
              <input type="text" name="word_text" class="form-control chalk-input"
                     placeholder="Слово дня…" maxlength="100"
                     value="{{ old('word_text', $wotd->word ?? '') }}" required>
            </div>
            <div class="mb-2">
              <textarea name="word_definition" rows="2" class="form-control"
                        placeholder="Определение (необязательно)" maxlength="1000">{{ old('word_definition', $wotd->definition ?? '') }}</textarea>
            </div>
            <div class="mb-2">
              <textarea name="word_example" rows="2" class="form-control"
                        placeholder="Пример употребления (необязательно)" maxlength="1000">{{ old('word_example', $wotd->example ?? '') }}</textarea>
            </div>
            <button type="submit" class="chalk-btn">
              {{ $wotd ? 'Изменить' : 'Записать на доску' }}
            </button>
          </div>
        </div>
      </form>
    @endif
  @endauth
</article>

{{-- ===== Комментарии ===== --}}
<div id="comments" class="comments-scroll">
  <h4>Обсуждение слова «{{ $wotd->word ?? '—' }}»</h4>

  @auth
    @if(auth()->user()->name === 'Игорь' && $comments->isNotEmpty())
      <form method="post"
            action="{{ route('word.clear', $wotd) }}"
            class="mb-3"
            onsubmit="return confirm('Удалить все комментарии к этому слову?');">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">🗑 Очистить комментарии</button>
      </form>
    @endif
  @endauth

  @foreach($comments as $c)
    <div class="card mb-2">
      <div class="card-body py-2">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <strong>{{ $c->user->name ?? 'Гость' }}</strong>
            <small class="text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</small>
          </div>

          <div class="rating-block" data-comment-id="{{ $c->id }}">
            @auth
              @if(auth()->user()->name === 'Игорь')
                @for($i = 1; $i <= 5; $i++)
                  <button type="button"
                          class="rating-star {{ $i <= ($c->rating->rating ?? 0) ? 'active' : '' }}"
                          data-value="{{ $i }}">★</button>
                @endfor
                <span class="rating-info">
                  {{ $c->rating ? $c->rating->rating . ' (1)' : 'нет оценок' }}
                </span>
              @else
                <span class="rating-info">
                  {{ $c->rating ? '★ ' . $c->rating->rating . ' (1)' : 'нет оценок' }}
                </span>
              @endif
            @endauth
          </div>
        </div>

        <p class="mb-0 mt-2">{!! nl2br(e($c->body)) !!}</p>
      </div>
    </div>
  @endforeach

 
</div>

{{-- ===== Скрипт оценки (только для Игоря) ===== --}}
@auth
  @if(auth()->user()->name === 'Игорь')
    <script>
      document.querySelectorAll('.rating-star').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const block = btn.closest('.rating-block');
          const commentId = block.dataset.commentId;
          const value = btn.dataset.value;

          fetch("{{ route('word.rate') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Accept': 'application/json',
            },
            body: JSON.stringify({ comment_id: commentId, rating: value }),
          })
            .then(r => r.json())
            .then(data => {
              if (!data.success) { alert(data.error || 'Ошибка'); return; }
              block.querySelectorAll('.rating-star').forEach(s =>
                s.classList.toggle('active', +s.dataset.value <= data.rating)
              );
              const info = block.querySelector('.rating-info');
              if (info) info.textContent = data.rating + ' (1)';
            })
            .catch(() => alert('Не удалось отправить оценку'));
        });
      });
    </script>
  @endif
@endauth

    </article>

    {{-- ===== Комментарии ===== --}}
    <div id="comments" class="comments-scroll">
      

      @auth
        @if(auth()->user()->name === 'Игорь' && $comments->isNotEmpty())
          <form method="post" action="{{ route('word.clear', $wotd) }}" class="mb-3"
            onsubmit="return confirm('Удалить все комментарии к этому слову?');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">🗑 Очистить комментарии</button>
          </form>
        @endif
      @endauth

      @forelse($comments as $c)
        <div class="card mb-2">
          <div class="card-body py-2">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <strong>{{ $c->user->name }}</strong>
                <small class="text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</small>
              </div>

              <div class="rating-block" data-comment-id="{{ $c->id }}">
                @if(auth()->check() && auth()->user()->name === 'Игорь')
                  @for($i = 1; $i <= 5; $i++)
                    <button type="button" class="rating-star {{ $i <= ($c->rating->rating ?? 0) ? 'active' : '' }}"
                      data-value="{{ $i }}">★</button>
                  @endfor
                  <span class="rating-info">{{ ($c->rating->rating ?? 0) > 0 ? '★ ' . $c->rating->rating : 'нет оценки' }}</span>
                @else
                  <span class="rating-info">{{ ($c->rating->rating ?? 0) > 0 ? '★ ' . $c->rating->rating : 'нет оценки' }}</span>
                @endif
              </div>
            </div>
            <p class="mb-0 mt-2">{!! nl2br(e($c->body)) !!}</p>
          </div>
        </div>
      @empty
        @if($wotd)
          <p class="text-muted">Комментариев пока нет — будь первым!</p>
        @endif
      @endforelse

      @auth
        @if($wotd)
          <form method="post" action="{{ route('word.comment') }}" class="mt-3">
            @csrf
            <div class="col-12 col-md-6">
              <div class="chalkboard mb-3">
                <div class="mb-3">
                  <textarea name="comment_text" rows="3" class="form-control" placeholder="Напишите сообщение мелом…"
                    maxlength="1000" required></textarea>
                </div>
                <button type="submit" class="chalk-btn">Отправить</button>
              </div>
            </div>
          </form>
        @endif
      @else
        <p class="text-muted mt-3">
          Чтобы оставить комментарий, <a href="{{ route('login') }}">войдите</a> в систему.
        </p>
      @endauth
    </div>















    
    {{-- ===== Питомец (без изменений) ===== --}}
    <div id="pet-scene">
      <div id="bubble"></div>
      <div id="dream">
        <span class="dream-bunny">🐇</span>
        <span class="dream-dog">🐶</span>
        <div class="dream-label">…догоню-догоню…</div>
      </div>
      <div id="pet"><img id="pet-body" src="{{ asset('img/dog.png') }}" alt="Питомец"></div>
      <span id="paw">🐾</span>
      <div id="heart">💛</div>
      <div id="zzz">💤</div>
      <div id="bowl">🥣</div>
    </div>

    <div class="stats">
      <div class="bar-row">🍖 <div class="bar" id="hunger-bar"><div></div></div></div>
      <div class="bar-row">😊 <div class="bar" id="happy-bar"><div></div></div></div>
    </div>

    <div class="buttons">
      <button data-action="feed">🍖 Покормить</button>
      <button data-action="pet">✋ Погладить</button>
      <button data-action="sit">🪑 Сидеть</button>
      <button data-action="jump">🤸 Прыгать</button>
    </div>

    <div class="command-row">
      <input id="command" placeholder="Скажите команду…">
      <button id="say-btn">Сказать</button>
    </div>
    <div class="hint">Команды: сидеть, лежать, прыгать, дай лапу, фу, гулять</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Скрипт рейтинга — обновлённый --}}
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.rating-block').forEach(block => {
        const stars = block.querySelectorAll('.rating-star');
        const info = block.querySelector('.rating-info');
        const commentId = block.dataset.commentId;

        stars.forEach(star => {
          star.addEventListener('click', async () => {
            const value = +star.dataset.value;
            stars.forEach(s => s.classList.toggle('active', +s.dataset.value <= value));

            try {
              const res = await fetch('{{ route('word.rate') }}', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ comment_id: commentId, rating: value })
              });
              const data = await res.json();
              if (data.success) {
                info.textContent = '★ ' + data.rating;
              } else {
                alert(data.error || 'Ошибка');
                stars.forEach(s => s.classList.toggle('active', +s.dataset.value <= (data.rating || 0)));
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

  {{-- Скрипт питомца — вставь сюда целиком из старого файла, без изменений --}}
   <script>
    const scene = document.getElementById('pet-scene');
    const pet = document.getElementById('pet');
    const body = document.getElementById('pet-body');
    const bubble = document.getElementById('bubble');
    const heart = document.getElementById('heart');
    const paw = document.getElementById('paw');
    const zzz = document.getElementById('zzz');
    const dream = document.getElementById('dream');
    const hungerBar = document.querySelector('#hunger-bar > div');
    const happyBar = document.querySelector('#happy-bar > div');

    const IDLE_TIMEOUT = 5 * 60 * 1000; // засыпает через 5 минут без движения мыши и кликов

    const state = {
      hunger: 70,
      happy: 70,
      sitting: false,
      lying: false,
      busy: false,
      sleeping: false,
      meals: 0,        // сколько раз покормили
      learned: false,  // запомнил дорогу к миске после 5 кормлений
      atBowl: false,
      lastActive: Date.now()
    };

    const phrases = {
      hungry: ['Гав! Хочу есть!', 'Миска пустая…', 'Живот урчит 🥺'],
      happy: ['Гав-гав! Ура!', 'Я так рад!', 'Ты лучший!'],
      neutral: ['Хм?', 'Что делаем?', 'Гав?', 'Ты меня звал?'],
      petted: ['Мур-р-р… ай, приятно!', 'Ещё-ещё!', 'Ты лучший друг!'],
      fed: ['Ням-ням!', 'Вкуснотища!', 'Спасибо!'],
      fedLearned: ['Сам нашёл миску! Я молодец?', 'Ем у миски, как большой!'],
      sat: ['Сиджу, слушаюсь!', 'Вот так?'],
      lie: ['Устроился поудобнее…'],
      jumped: ['Йуху!', 'Смотри, как я могу!'],
      paw: ['Держи лапку! 🐾', 'Дай пять!'],
      fu: ['Что я сделал?! 🥺', 'Ушёл грустить…'],
      walk: ['Гулять! Гулять-гулять!', 'А где поводок?'],
      confused: ['Не понял… 🤔', 'Такой команды я не знаю'],
      wake: ['Ай! Я так сладко спал…', 'Ммм, а кролик-то был быстрый…'],
      asleep: ['Zzz…']
    };

    const random = arr => arr[Math.floor(Math.random() * arr.length)];

    function say(text) {
      bubble.textContent = text;
      bubble.classList.add('show');
      clearTimeout(say.timer);
      say.timer = setTimeout(() => bubble.classList.remove('show'), 2200);
    }

    function updateBars() {
      hungerBar.style.width = state.hunger + '%';
      happyBar.style.width = state.happy + '%';
    }

    function setFace() {
      if (state.sleeping) return;
      if (state.hunger === 0 || state.happy < 20) body.textContent = '😿';
      else body.textContent = state.happy > 50 ? '🐶' : '🐕';
    }

    function animate(cls, duration, done) {
      body.classList.remove('happy-wiggle', 'eating', 'jump', 'peek');
      void body.offsetWidth; // перезапуск анимации
      body.classList.add(cls);
      setTimeout(() => {
        body.classList.remove(cls);
        done && done();
      }, duration);
    }

    /* ---------- СОН ---------- */

    let dreamTimer = null;

    function sleep() {
      state.sleeping = true;
      state.sitting = state.lying = false;
      state.atBowl = false;
      pet.style.transform = '';
      body.classList.remove('sitting', 'lying');
      body.classList.add('sleeping');
      body.textContent = '😴';
      zzz.classList.add('show');
      say(random(phrases.asleep));
      // через 6 секунд начинают сниться кролики
      dreamTimer = setTimeout(() => dream.classList.add('show'), 3000);
    }

    function wake() {
      if (!state.sleeping) return;
      state.sleeping = false;
      clearTimeout(dreamTimer);
      dream.classList.remove('show');
      zzz.classList.remove('show');
      body.classList.remove('sleeping');
      setFace();
      say(random(phrases.wake));
      state.happy = Math.max(0, state.happy - 5); // разбудили — слегка расстроен
      updateBars();
    }

    function resetIdle() {
      state.lastActive = Date.now();
      if (state.sleeping) wake();
    }

    // следим за активностью: любое движение мыши, клик или клавиша бодрят и сбрасывают таймер
    ['mousemove', 'click', 'keydown', 'touchstart'].forEach(ev =>
      document.addEventListener(ev, resetIdle, { passive: true })
    );

    // каждые 4 секунды проверяем время и показатели
    setInterval(() => {
      if (!state.sleeping && Date.now() - state.lastActive > IDLE_TIMEOUT) sleep();
    }, 1000);

    setInterval(() => {
      if (state.sleeping) return; // во сне показатели не тратятся
      state.hunger = Math.max(0, state.hunger - 1);
      state.happy = Math.max(0, state.happy - 1);
      updateBars();
      setFace();
      if (state.hunger < 25 && Math.random() < .3) say(random(phrases.hungry));
      // выученное поведение: голоден и знает, где миска — идёт сам
      if (state.learned && state.hunger < 40 && !state.busy && !state.atBowl) goToBowl();
    }, 4000);

    /* ---------- МИСКА И ОБУЧЕНИЕ ---------- */

    function goToBowl() {
      state.atBowl = true;
      pet.style.transform = 'translateX(80px)';
      say('Сам иду к миске!');
      setTimeout(() => {
        if (state.atBowl && !state.busy && !state.sleeping) {
          animate('eating', 1300, () => {
            state.hunger = Math.min(100, state.hunger + 25);
            updateBars();
            setFace();
            say(random(phrases.fedLearned));
            setTimeout(() => {
              if (!state.busy && !state.sleeping) {
                pet.style.transform = '';
                state.atBowl = false;
              }
            }, 4000);
          });
        }
      }, 2500);
    }

    /* ---------- ДЕЙСТВИЯ ---------- */

    function feed() {
      if (state.busy) return;
      state.busy = true;
      state.sitting = state.lying = false;
      body.classList.remove('sitting', 'lying');
      setFace();
      animate('eating', 1300, () => {
        state.hunger = Math.min(100, state.hunger + 30);
        state.happy = Math.min(100, state.happy + 5);
        state.meals++;
        if (state.meals >= 5 && !state.learned) {
          state.learned = true;
          say('Кажется, я запомнил, где миска! 🥣');
        } else {
          say(random(phrases.fed));
        }
        updateBars();
        setFace();
        state.busy = false;
      });
    }

    function petAction() {
      if (state.busy) return;
      state.busy = true;
      state.lying = false;
      body.classList.remove('lying');
      state.happy = Math.min(100, state.happy + 15);
      updateBars();
      heart.style.left = (60 + Math.random() * 100) + 'px';
      heart.classList.remove('pop');
      void heart.offsetWidth;
      heart.classList.add('pop');
      animate('happy-wiggle', 900, () => {
        say(random(phrases.petted));
        state.busy = false;
      });
    }

    function sit() {
      if (state.busy) return;
      state.lying = false;
      body.classList.remove('lying');
      state.sitting = !state.sitting;
      body.classList.toggle('sitting', state.sitting);
      say(state.sitting ? random(phrases.sat) : 'Встаём!');
      state.happy = Math.min(100, state.happy + 3);
      updateBars();
    }

    function lie() {
      if (state.busy) return;
      state.sitting = false;
      body.classList.remove('sitting');
      state.lying = !state.lying;
      body.classList.toggle('lying', state.lying);
      say(state.lying ? random(phrases.lie) : 'Поднимаюсь!');
    }

    function jump() {
      if (state.busy) return;
      state.busy = true;
      state.sitting = state.lying = false;
      body.classList.remove('sitting', 'lying');
      animate('jump', 550, () => {
        say(random(phrases.jumped));
        state.happy = Math.min(100, state.happy + 8);
        updateBars();
        state.busy = false;
      });
    }

    function givePaw() {
      if (state.busy) return;
      state.busy = true;
      paw.classList.remove('show');
      void paw.offsetWidth;
      paw.classList.add('show');
      say(random(phrases.paw));
      state.happy = Math.min(100, state.happy + 6);
      updateBars();
      setTimeout(() => state.busy = false, 1200);
    }

    function scold() {
      if (state.busy) return;
      state.busy = true;
      state.happy = Math.max(0, state.happy - 15);
      updateBars();
      setFace();
      say(random(phrases.fu));
      setTimeout(() => state.busy = false, 1200);
    }

    function walk() {
      if (state.busy) return;
      state.busy = true;
      state.sitting = state.lying = false;
      body.classList.remove('sitting', 'lying');
      animate('jump', 550, () => animate('jump', 550, () => {
        say(random(phrases.walk));
        state.happy = Math.min(100, state.happy + 12);
        updateBars();
        state.busy = false;
      }));
    }

    /* ---------- ТЕКСТОВЫЕ КОМАНДЫ ---------- */

    const commands = [
      { words: ['сидеть'], run: sit },
      { words: ['лежать'], run: lie },
      { words: ['прыгать', 'прыгни'], run: jump },
      { words: ['дай лапу', 'лапу'], run: givePaw },
      { words: ['фу', 'нельзя'], run: scold },
      { words: ['кушать', 'есть', 'еда'], run: feed },
      { words: ['гулять', 'гулять-гулять'], run: walk }
    ];

    function runCommand(text) {
      const cmd = text.trim().toLowerCase();
      if (!cmd) return;
      const found = commands.find(c => c.words.some(w => cmd.includes(w)));
      if (found) found.run();
      else say(random(phrases.confused));
    }

    const input = document.getElementById('command');
    const sayBtn = document.getElementById('say-btn');
    function submitCommand() {
      runCommand(input.value);
      input.value = '';
      input.focus();
    }
    sayBtn.addEventListener('click', submitCommand);
    input.addEventListener('keydown', e => { if (e.key === 'Enter') submitCommand() });

    /* ---------- НАВЕДЕНИЕ КУРСОРА ---------- */

    let hoverCooldown = 0;
    body.addEventListener('mouseenter', () => {
      if (state.busy || state.sleeping) return;
      const now = Date.now();
      if (now - hoverCooldown < 6000) return; // не чаще раза в 6 секунд
      hoverCooldown = now;
      animate('peek', 500);
      if (Math.random() < .5) say(random(phrases.neutral));
      state.happy = Math.min(100, state.happy + 2);
      updateBars();
    });
    /* ---------- ПОГЛАЖИВАНИЕ ДВИЖЕНИЕМ МЫШИ ---------- */
    let lastX = null, lastDir = 0, lastStrokeTime = 0, strokeHappy = 0;

    pet.addEventListener('pointermove', e => {
      if (state.busy || state.sleeping) return;

      const r = pet.getBoundingClientRect();
      const inside = e.clientX >= r.left && e.clientX <= r.right &&
        e.clientY >= r.top && e.clientY <= r.bottom;
      if (!inside) { lastX = null; return; }

      const x = e.clientX;
      if (lastX !== null) {
        const dx = x - lastX;
        const dir = Math.sign(dx);
        const now = performance.now();
        // смена направления движения = одно поглаживание
        if (dir !== 0 && dir !== lastDir && Math.abs(dx) > 4 && now - lastStrokeTime > 200) {
          lastDir = dir;
          lastStrokeTime = now;
          strokeHappy++;
          state.happy = Math.min(100, state.happy + 3);
          updateBars();
          heart.style.left = (40 + Math.random() * 160) + 'px';
          heart.classList.remove('pop');
          void heart.offsetWidth;
          heart.classList.add('pop');
          if (strokeHappy >= 5) {
            strokeHappy = 0;
            animate('happy-wiggle', 900, () => say(random(phrases.petted)));
          }
        } else if (dir !== 0 && lastDir === 0) {
          lastDir = dir;
        }
      }
      lastX = x;
    });
    pet.addEventListener('pointerleave', () => { lastX = null; lastDir = 0; });

    /* ---------- КЛИК ПО ПИТОМЦУ ---------- */
    body.addEventListener('click', () => {
      if (state.sleeping) { wake(); return; }
      petAction();
    });

    /* ---------- КНОПКИ ---------- */
    document.querySelectorAll('.buttons button').forEach(btn => {
      btn.addEventListener('click', () => {
        if (state.sleeping) { wake(); return; }
        ({ feed, pet: petAction, sit, jump })[btn.dataset.action]();
      });
    });

    updateBars();
    setTimeout(() => say('Привет! Погладь меня 🐾'), 600);
  </script>
</body>

</html>
