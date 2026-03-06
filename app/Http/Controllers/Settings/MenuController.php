<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuGroup;
use Carbon\Carbon;
use Flasher\Laravel\Facade\Flasher;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class MenuController extends Controller
{

    public static function index()
    {
        return view('settings.menu.index');
    }

    public static function loadData(){
        // $response = Menu::query()
        //     ->leftJoin('menu_groups as g', 'menus.group_id', '=', 'g.id')
        //     // ->where('level', '<', 4)
        //     ->where('menus.is_active', true)
        //     ->whereNull(['menus.deleted_at'])
        //     ->orderByRaw('g.sort ASC NULLS LAST')
        //     ->orderBy('menus.level')
        //     ->orderBy('menus.sort')
        //     ->select('menus.*', 'g.name as group_name')
        //     ->get()
        //     // ->mapWithKeys(function ($menu) {
        //     //     $prefix = str_repeat('　', $menu->level - 1);
        //     //     return [$menu->id => $prefix . $menu->name . ' [Level ' . $menu->level . ']'];
        //     // })
        //     ;
        $response = Menu::treeList();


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

    public static function editModal(Request $request)
    {
        return view('settings.menu.edit');
    }

    public function getParentMenu(Request $request){
        $result = Menu::getParentMenu($request->group_id, $request->level);

        return response()->json($result, 200);
    }

    function process_insert(Request $request){
        
        if ($request->ajax()) {
            
            DB::beginTransaction();
            try {

                $data = [
                    'name'              => $request->name,
                    'group_id'          => $request->group_id,
                    'url'               => '/' . $request->url,
                    'parent_id'         => $request->parent_id,
                    'level'             => $request->level,
                    'sort'              => $request->sort,
                    'icon'              => $request->icon,
                    'is_active'         => $request->is_active,
                    'created_at'        => Carbon::now(),
                    'updated_at'        => Carbon::now(),
                ];
                
                $user_access = Menu::create($data);

                DB::commit();

                flash()->success('Data berhasil disimpan!');
                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Menu berhasil ditambahkan'
                ], 200);

            } catch (\Throwable $th) {
                DB::rollBack();
                throw $th;
            }
        }
    }
}