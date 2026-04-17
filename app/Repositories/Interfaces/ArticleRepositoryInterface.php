<?php

namespace App\Repositories\Interfaces;

interface ArticleRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($article, array $data);
    public function delete($article);
}
