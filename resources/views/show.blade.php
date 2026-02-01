@extends('layout')

@section('content')
<p>Nama  : {{ $d['employee_name'] }}</p>
<p>Umur  : {{ $d['employee_age'] }}</p>
<p>Gaji  : {{ $d['employee_salary'] }}</p>
<a href="/">Kembali</a>
@endsection
