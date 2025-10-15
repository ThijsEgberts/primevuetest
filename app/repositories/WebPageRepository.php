<?php

namespace App\repositories;

use App\Models\WebPage;

class WebPageRepository implements RepositoryInterface
{

    public function create(array $data)
    {
        $webPage = new WebPage($data);
        $webPage->save();

        return $webPage;
    }

    public function update($id, array $data)
    {
        $webPage = $this->find($id);
        $webPage->update($data);
        return $webPage;
    }

    public function delete($id)
    {
        $webPage = $this->find($id);
        $webPage->delete();
    }

    public function find($id, $columns = array('*'))
    {
        return $this->findBy('id', $id, $columns)->first();
    }

    public function findBy($field, $value, $columns = array('*'))
    {
        return WebPage::where($field, '=', $value)->get($columns);
    }

    public function findOneBy($field, $value, $columns = array('*'))
    {
        return $this->findBy($field, $value, $columns)->first();
    }

    public function all()
    {
        return WebPage::all();
    }
}
