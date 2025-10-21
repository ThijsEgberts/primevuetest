<?php

namespace App\repositories;

use App\Models\MenuItem;
use Illuminate\Support\Facades\Log;

class MenuItemRepository implements RepositoryInterface
{

    /**
     * Computes a formatted tree of all menu items
     *
     * @return array tree of menuitems in an array of objects
     */
    public function getTree(): array
    {
        //fetch the models and hide timestamps
        $all = $this->all()->makeHidden(['created_at', 'updated_at', 'deleted_at']);

        $groupedByParent = $all->mapToGroups(function ($item) {
            return [$item['parent_id'] => $item];
        })->sortDesc();

        //sort the groups by the left-neighbour-id
        $sortedGroups = $groupedByParent->map(function ($item) {
            $firstChild = $item->where('left_neighbour_id', 0);
            $sortedChildren = collect($firstChild);
            for ($i = 1; $i < $item->count(); $i++) {
                $sortedChildren = $sortedChildren->concat($item->where('left_neighbour_id', $sortedChildren[$i - 1]->id));
            }

            //remove the now unnecessary attributes and add a children attribute
            $sortedChildren->map(function (MenuItem $item) {
                $item->makeHidden(['parent_id', 'left_neighbour_id']);
                if ($item->web_page_id == null) {
                    $item->makeHidden(['web_page_id']);
                }

            });

            return $sortedChildren;
        });

//        Log::debug($sortedGroups->toPrettyJson());

        $tree = collect($sortedGroups[""]); //start constructing the tree
        $sortedGroups = $sortedGroups->except(""); //remove all base-level nodes from the tree
        foreach ($sortedGroups as $key => $group) {
            //TODO make search function that works recursively
            $parent = $tree->firstOrFail(function ($value) use ($key) {
                return $value->id == $key;
            });

            $parent['children'] = $group;
        }
        Log::debug($tree->toPrettyJson());

        return  $tree->toArray();
    }

    public function create(array $data)
    {
        $menuItem = new MenuItem($data);
        $menuItem->save();
        return $menuItem;
    }

    public function update($id, array $data)
    {
        $menuItem = $this->find($id);
        $menuItem->update($data);
        return $menuItem;
    }

    public function delete($id)
    {
        $menuItem = $this->find($id);
        $menuItem->delete();
    }

    public function find($id, $columns = array('*'))
    {
        return $this->findBy('id', $id, $columns)->first();
    }

    public function findBy($field, $value, $columns = array('*'))
    {
        return MenuItem::where($field, '=', $value)->get($columns);
    }

    public function findOneBy($field, $value, $columns = array('*'))
    {
        return $this->findBy($field, $value, $columns)->first();
    }

    public function all()
    {
        return MenuItem::all();
    }
}
