<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use OpenApi\Annotations as OA;

class UserController extends Controller
{
    
    /**
     * List users
     *
     * @OA\Get(
     *   path="/api/users",
     *   tags={"Users"},
     *   summary="Get all users",
     *   @OA\Response(
     *     response=200,
     *     description="OK"
     *   )
     * )
    */

    public function index()
    {
    return User::all();
    }
    public function store(Request $request)
    {
    return User::create($request->all());
    }
}
