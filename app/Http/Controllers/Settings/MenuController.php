<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuGroup;
use Yajra\DataTables\DataTables;

class MenuController extends Controller
{

    public static function index()
    {
        return view('settings.menu.index');
    }

    public static function loadData(){
        $response = Menu::query()
            ->leftJoin('menu_groups as g', 'menus.group_id', '=', 'g.id')
            // ->where('level', '<', 4)
            ->where('menus.is_active', true)
            ->whereNull(['menus.deleted_at'])
            ->orderByRaw('g.sort ASC NULLS LAST')
            ->orderBy('menus.level')
            ->orderBy('menus.sort')
            ->select('menus.*', 'g.name as group_name')
            ->get()
            // ->mapWithKeys(function ($menu) {
            //     $prefix = str_repeat('　', $menu->level - 1);
            //     return [$menu->id => $prefix . $menu->name . ' [Level ' . $menu->level . ']'];
            // })
            ;

        return DataTables::of($response)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    return '
                        <div class="d-flex justify-content-center gap-1">
                            <button class="btn btn-info btn-sm btn-act btn-edit"
                                data-id="' . $row->id . '"
                                title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-danger btn-sm btn-act btn-delete"
                                data-id="' . $row->id . '"
                                data-name="' . e($row->name) . '"
                                data-children="' . $row->descendants->count() . '"
                                title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>';
                })
                ->editColumn('name', function ($row) {
                    if($row->level == '2'){
                        return '&nbsp;&nbsp;<i class="fa-solid fa-arrow-turn-up" style="transform: rotate(90deg);"></i> '.$row->name;
                    }else if($row->level == '3'){
                        return '&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa-solid fa-arrow-turn-up" style="transform: rotate(90deg);"></i> '.$row->name;
                    }else if($row->level == '4'){
                        return '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa-solid fa-arrow-turn-up" style="transform: rotate(90deg);"></i> '.$row->name;
                    }else {
                        return "".$row->name;
                    }
                })
                ->editColumn('level', function ($row) {
                    
                    return '<span class="lvl-badge lvl-'.$row->level.'">Level ' . $row->level.'</span>';
                })
                ->addColumn('status', function ($row) {
                    return $row->is_active
                        ? '<span class="status-pill bg-success-subtle text-success border border-success-subtle">Aktif</span>'
                        : '<span class="status-pill bg-secondary-subtle text-secondary border">Nonaktif</span>';
                })
                ->rawColumns(['action', 'name', 'level', 'status'])
                ->make(true);
    }

    public static function addModal()
    {
        $data['Group'] = MenuGroup::query()
            ->whereNull(['deleted_at'])
            ->orderBy('sort')
            ->get()
            ->toArray()
            ;

        return view('settings.menu.add', compact('data'));
    }

    public static function editModal()
    {
        return view('settings.menu.edit');
    }
}