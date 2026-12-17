<!doctype html>
<html lang="uk">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Сторінка • Журнал читання</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f6f3eb;color:#193e35;font:16px/1.5 system-ui,sans-serif}
main{width:min(960px,92%);margin:36px auto}
header,section>div{display:flex;align-items:center;justify-content:space-between}
header{border-bottom:1px solid #bdc7b9;padding-bottom:16px;font-weight:700}
small{font:600 12px system-ui;letter-spacing:1.5px;text-transform:uppercase}
h1,h2{font:normal clamp(36px,6vw,62px) Georgia,serif;letter-spacing:-.035em;margin:32px 0 18px}
h2{font-size:30px;margin:0}
form{background:#16463b;color:white;border-radius:18px;padding:28px;display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:16px;align-items:start}
label{font-size:14px;min-width:0}
input,button{border:none;border-radius:8px;font:inherit;height:48px;padding:0 14px}
input{width:100%;display:block;margin-top:8px;background:#fffef8;color:#183b30;font-size:16px}
button{margin-top:29px;background:#ffbd80;color:#38230e;cursor:pointer;font-weight:bold}
button:hover{background:#ffd1a6}
em{display:block;color:#ffd8b6;font-style:normal;margin-top:6px}
aside{border-left:4px solid #c56431;background:#ffe8ce;padding:18px;margin-top:18px;overflow-wrap:anywhere}
section{margin-top:40px}
table{width:100%;border-collapse:collapse;margin-top:18px;font-variant-numeric:tabular-nums}
th,td{text-align:right;padding:14px 6px;border-bottom:1px solid #d4d9ce}
th{color:#50675c;font-size:13px}
:first-child:is(th,td){text-align:left;width:46%;overflow-wrap:anywhere}
td:last-child{font-weight:bold}
.empty{text-align:center;border:1px dashed #b9c4b7;border-radius:14px;padding:40px 12px;color:#51695d}
@media(max-width:760px){form{grid-template-columns:1fr 1fr;padding:18px}label:first-child,button{grid-column:1/-1}button{margin:0}th,td{font-size:12px;padding:12px 3px}h2{font-size:24px}small{font-size:10px}main{margin-top:18px}}
</style>
</head>
<body>
<main>
<header>
    <svg width="38" height="32" viewBox="0 0 38 32" aria-hidden="true">
        <path fill="#cd6436" d="M2 3 Q12 2 18 8V30Q12 24 2 25Z"/>
        <path fill="#16463b" d="M36 3 Q26 2 20 8V30Q26 24 36 25Z"/>
    </svg>
    <small>Читацький щоденник</small>
</header>
<h1>Журнал читання</h1>
{{-- надсилаємо дані на той самий маршрут методом POST --}}
<form method="post" action="{{ route('reading') }}">
    {{-- додаємо прихований токен для захисту від підробки запитів --}}
    @csrf
    {{-- після помилки old повертає введене значення, а директива error показує повідомлення --}}
    <label>Назва книги
        <input name="title" value="{{ old('title') }}" placeholder="Наприклад, Тигролови" maxlength="120" required>
        @error('title') <em>{{ $message }}</em> @enderror
    </label>
    <label>Сторінок
        <input type="number" name="pages" value="{{ old('pages') }}" placeholder="30" min="1" max="5000" required>
        @error('pages') <em>{{ $message }}</em> @enderror
    </label>
    <label>Хвилин
        <input type="number" name="minutes" value="{{ old('minutes') }}" placeholder="45" min="1" max="1440" required>
        @error('minutes') <em>{{ $message }}</em> @enderror
    </label>
    <button>Додати запис</button>
</form>
{{-- після перенаправлення показуємо результат із сесії --}}
@if ($result = session('result'))
    <aside role="status">Запис «{{ $result['title'] }}» збережено. Ваша швидкість читання —
        <strong>{{ str_replace('.', ',', $result['speed']) }} стор./год</strong>.
    </aside>
@endif
<section>
    <div><h2>Останні записи</h2><small>{{ $entries->count() }} / 10</small></div>
    {{-- якщо записів ще немає, показуємо підказку --}}
    @if ($entries->isEmpty())
        <p class="empty">Додайте перший запис, щоб дізнатися свою швидкість читання.</p>
    @else
        <table>
            <thead><tr><th>Книга</th><th>Сторінок</th><th>Хвилин</th><th>Стор./год</th></tr></thead>
            <tbody>
            {{-- для кожного запису з колекції створюємо рядок таблиці --}}
            @foreach ($entries as $entry)
                <tr>
                    <td>{{ $entry->title }}</td>
                    <td>{{ $entry->pages }}</td>
                    <td>{{ $entry->minutes }}</td>
                    <td>{{ str_replace('.', ',', $entry->speed) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</section>
</main>
</body>
</html>
