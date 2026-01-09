<?php

namespace App;

interface HobbyRepositoryInterfaces
{
    public function getAllHobbies();
    public function create(array $data);
    public function update(string $id, array $data);
    public function delete(string $id);
}
