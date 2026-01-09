<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\HobbyRepositories as HobbyRepository;

class HobbyController extends Controller
{
    public function __construct(
        protected HobbyRepository $hobbyRepository
    ){}

    public function index()
    {
        $hobbies = $this->hobbyRepository->getAllHobbies();
        return response()->json([
            'message' => 'List of hobbies',
            'hobbies' => $hobbies
        ], 200);
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'description']);
        $hobby = $this->hobbyRepository->create($data);
        return response()->json([
            'message' => 'Hobby created successfully',
            'hobby' => $hobby
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'description']);
        $hobby = $this->hobbyRepository->update($id, $data);
        return response()->json([
            'message' => 'Hobby updated successfully',
            'hobby' => $hobby
        ], 200);
    }

    public function destroy($id)
    {
        $this->hobbyRepository->delete($id);
        return response()->json([
            'message' => 'Hobby deleted successfully'
        ], 200);
    }
}
