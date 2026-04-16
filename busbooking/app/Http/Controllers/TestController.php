<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    function welcome()
    {
        return view('welcome');
    }

    function addition()
    {
        $a = 1;
        $b = 2;
        return $a + $b;
    }

    function addition2()
    {
        $a = 1;
        $b = 2;
        $result = $a + $b;
        // return view('welcome.test', [
        //     'result' => $a + $b
        // ]);

        return view('welcome.test', compact('result'));
    }

    function utilisateur(Request $request)
    {
        $datas = [
            'nom' => $request->name,
            'lastname' => $request->lastname,
            'age' => $request->age,
            'email' => $request->email
        ];
        $datas = $request->all();

        return view('utilisateur', compact('datas'));
    }

    function utilisateur2($id, $name)
    {
        return "L'utilisateur avec l'id <b> $id --> $name</b>";
    }

    function redirectUser()
    {
        return to_route('usr');
    }

    function redirectUser2()
    {
        return to_route('usr2', [
            'id' => 1,
            'name' => 'John'
        ]);
    }

}
