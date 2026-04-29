<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<h1>لوحة تحكم مهندس الصيانة</h1>
<p>أهلاً بك يا {{ auth()->user()->name }}</p>
<a href="/logout">تسجيل خروج</a>