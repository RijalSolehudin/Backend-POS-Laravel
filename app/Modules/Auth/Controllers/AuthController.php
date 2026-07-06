<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\DTOs\AuthDTO;
use App\Modules\Auth\DTOs\RegisterDTO;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Auth\UseCases\RegisterUser;
use Illuminate\Http\Request;
use Exception;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function index()
    {
        return response()->json($this->authService->getAllAuths());
    }

    public function show($id)
    {
        $auth = $this->authService->getAuthById($id);

        if (!$auth) {
            return response()->json(['message' => 'Auth not found'], 404);
        }

        return response()->json($auth);
    }

    public function register(Request $request, RegisterUser $registerUser)
    {
        try {
            return $registerUser->execute(RegisterDTO::fromRequest($request));
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        $authDTO = new AuthDTO($request->all());
        $auth = $this->authService->updateAuth($id, $authDTO);

        if (!$auth) {
            return response()->json(['message' => 'Auth not found'], 404);
        }

        return response()->json($auth);
    }

    public function destroy($id)
    {
        $deleted = $this->authService->deleteAuth($id);

        if (!$deleted) {
            return response()->json(['message' => 'Auth not found'], 404);
        }

        return response()->json(['message' => 'Auth deleted successfully']);
    }

}
