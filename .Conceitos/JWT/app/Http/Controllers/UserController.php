<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Support\Facades\Request;

class UserController
{
    private UserService $userService;
    public function __construct(
        UserService $userService
    ) {
        $this->userService = $userService;
    }


    public function show(int $id)
    {
        return response()->json(
            $this->userService->getById($id)
        );
    }

    public function update(int $id, Request $request)
    {
        return response()->json(
            $this->userService->update($id, $request->all())
        );
    }

    public function destroy(int $id)
    {
        $this->userService->delete($id);

        return response()->json([
            'message' => 'Usuário deletado'
        ]);
    }
}
