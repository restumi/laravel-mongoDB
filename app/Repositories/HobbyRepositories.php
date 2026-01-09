<?php

namespace App\Repositories;

use App\HobbyRepositoryInterfaces;
use App\Models\Hobby;

class HobbyRepositories implements HobbyRepositoryInterfaces
{
    public function getAllHobbies()
    {
        return Hobby::all();
    }

    public function create(array $data)
    {
        return Hobby::create($data);
    }

    public function update(string $id, array $data)
    {
        $hobby = Hobby::findOrFail($id);
        $hobby->update($data);
        return $hobby;
    }

    public function delete(string $id)
    {
        $hobby = Hobby::findOrFail($id);
        $hobby->delete();
        return true;
    }
}
