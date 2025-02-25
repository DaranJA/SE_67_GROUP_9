@if(Auth::check())
<a href="{{ route('login.logout') }}">Logout</a>
@else
    <a href="{{ route('login.form_login') }}">Login</a>
@endif
<h1>Hello user main</h1>