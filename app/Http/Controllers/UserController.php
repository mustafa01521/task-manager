<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function index()
    {
        $users = [
            ['id' => 1, 'name' => "ahmad"],
            ['id' => 2, 'name' => "omar"],
            ['id' => 3, 'name' => "khaled"]

        ];
        //     foreach($users as $user)
        // {
        // echo $user['id'].',' .$user['name']."";
        // }
        return response()->json(["name" => "mohammed"]);
    }
    public function CheckUser($id)
    {
        if ($id > 10) {

            return response()->json(['message' => 'Access Denied. ID exceeds the allowed limt '],403);
        } else {
            return response()->json(['message' => 'Welcome your ID is valid ']);
        }
    }
}
