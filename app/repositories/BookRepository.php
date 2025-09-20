<?php

namespace App\repositories;

use App\Models\Book;

class BookRepository implements RepositoryInterface
{
    public function create(array $data): Book
    {
        $book = new Book($data);
        $book->save();

        return $book;
    }

    public function update($id, array $data): Book
    {
        $book = $this->find($id);
        $book->update($data);
        return $book;
    }

    public function delete($id): void
    {
        $book = $this->find($id);
        $book->delete();
    }

    public function find($id, $columns = array('*')): ?Book
    {
        return $this->findBy('id', $id, $columns)->first();
    }

    public function findBy($field, $value, $columns = array('*')): \Illuminate\Database\Eloquent\Collection|array
    {
        return Book::where($field, '=', $value)->get($columns);
    }

    public function findOneBy($field, $value, $columns = array('*')): ?Book
    {
        return $this->findBy($field, $value, $columns)->first();
    }

    public function all(): \Illuminate\Database\Eloquent\Collection|array
{
        return Book::all();
    }
}
