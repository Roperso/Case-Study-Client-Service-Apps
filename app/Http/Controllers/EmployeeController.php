<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmployeeController extends Controller
{
    private $api = "https://dummy.restapiexample.com/api/v1";

    // LIST
    public function index()
    {
        $res = Http::get($this->api.'/employees');
        return view('index', ['data' => $res['data']]);
    }

    // FORM CREATE
    public function create()
    {
        return view('create');
    }

    // STORE
    public function store(Request $r)
    {
        Http::post($this->api.'/create', [
            'name'   => $r->name,
            'salary' => $r->salary,
            'age'    => $r->age
        ]);
        return redirect('/');
    }

    // DETAIL
    public function show($id)
    {
        $res = Http::get($this->api.'/employee/'.$id);
        return view('show', ['d' => $res['data']]);
    }

    // FORM EDIT
    public function edit($id)
    {
        $res = Http::get($this->api.'/employee/'.$id);
        return view('edit', ['d' => $res['data']]);
    }

    // UPDATE
    public function update(Request $r, $id)
    {
        Http::put($this->api.'/update/'.$id, [
            'name'   => $r->name,
            'salary' => $r->salary,
            'age'    => $r->age
        ]);
        return redirect('/');
    }

    // DELETE
    public function destroy($id)
    {
        Http::delete($this->api.'/delete/'.$id);
        return redirect('/');
    }
}
