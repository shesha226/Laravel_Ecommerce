<?php


namespace App\Repositories\Interface;

use Illuminate\Http\Request;

interface CategoryRepositoryInterface
{
    public function all();
    public function store(Request $request);
    public function find($id);
    public function update(Request $request, $id);
    public function delete($id);
    public function search($search = null);
}
