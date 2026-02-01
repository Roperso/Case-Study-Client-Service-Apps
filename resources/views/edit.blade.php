@extends('layout')

@section('content')
<form action="/update/{{ $d['id'] }}" method="post">
    <input name="name" value="{{ $d['employee_name'] }}"><br>
    <input name="age" value="{{ $d['employee_age'] }}"><br>
    <input name="salary" value="{{ $d['employee_salary'] }}"><br>
    <button type="submit">Save Edit</button>
</form>
@endsection
