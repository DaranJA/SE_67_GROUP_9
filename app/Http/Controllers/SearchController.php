<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudioModel;
use App\Models\StudioKitchenModel;
use Illuminate\Support\Facades\DB;
class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->query('query');

        if (!$query) {
            return response()->json([]);
        }

        // ค้นหาในสตูดิโอและห้องครัว
        $studios = StudioModel::where('name', 'LIKE', "%$query%")
                    ->orWhere('location', 'LIKE', "%$query%")
                    ->select('idtable1 as id', 'name', DB::raw("'studio' as type"))
                    ->get();

        $kitchens = StudioKitchenModel::where('roomname', 'LIKE', "%$query%")
                    ->orWhere('location', 'LIKE', "%$query%")
                    ->select('idStudio_Kitchen as id', 'roomname as name', DB::raw("'kitchen' as type"))
                    ->get();

        // รวมผลลัพธ์
        $results = $studios->merge($kitchens)->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'type' => $item->type,
                'url' => $item->type == 'studio' ? route('studiodetail', $item->id) : route('studio.edit', $item->id)
            ];
        });

        return response()->json($results);
    }
}