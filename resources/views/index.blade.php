@extends('layout')

@section('content')
<a href="/create">Tambah Data</a>
<table border="1">
<tr>
    <th>Nama</th><th>Umur</th><th>Gaji</th><th>Aksi</th>
</tr>
@foreach($data as $d)
<tr>
    <td>{{ $d['employee_name'] }}</td>
    <td>{{ $d['employee_age'] }}</td>
    <td>{{ $d['employee_salary'] }}</td>
    <td>
        <a href="/show/{{ $d['id'] }}">View</a> |
        <a href="/edit/{{ $d['id'] }}">Edit</a> |
        <a href="/delete/{{ $d['id'] }}"
           onclick="return confirm('Yakin ingin menghapus?')">Delete</a>
    </td>
</tr>
@endforeach
</table>
@endsection
