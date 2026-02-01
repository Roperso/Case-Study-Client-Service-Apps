@extends('layout')

@section('content')
<form action="/store" method="post">
    <input name="name" placeholder="Nama"><br>
    <input name="age" placeholder="Umur"><br>
    <input name="salary" placeholder="Gaji"><br>
    <button type="submit">Submit</button>
</form>
@endsection
