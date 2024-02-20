<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Str;

class DynamicReportController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => 'Dynamic Viewer for ' . $organization->name],
        ];

        // $mainTable = 'bank_accounts';
        // $modules = [
        //     'bank_transactions'
        // ];

        // // $mainTable = $request->input('mainTable');
        // // $modules = $request->input('modules', []);
        // // $joinType = $request->input('joinType', 'left');

        // if ($mainTable && !Schema::hasTable($mainTable)) {
        //     return response()->json(['error' => 'Main table does not exist'], 404);
        // }

        // // Construct the SQL query
        // $query = DB::table($mainTable);
        // $mainTableIdColumn = 'id';
        // foreach ($modules as $module) {
        //     if (!Schema::hasTable($module)) {
        //         return response()->json(['error' => 'Table ' . $module . ' does not exist'], 404);
        //     }

        //     $moduleIdColumn = Str::singular($mainTable) . '_id';
        //     if (!Schema::hasColumn($module, $moduleIdColumn)) {
        //         return response()->json(['error' => 'Table ' . $module . ' does not have the required column'], 404);
        //     }
        //     // left outer join
        //     $query->leftJoin($module, function($join) use ($mainTable, $module, $mainTableIdColumn, $moduleIdColumn) {
        //         $join->on($mainTable . '.id', '=', $module . '.' . $moduleIdColumn);
        //     });
        // }

        // $results = $query->get();
        // $headers = !empty($results[0]) ? array_keys((array) $results[0]) : [];

        // if ($request->ajax()) {
        //     return view($this->getReturnPath('table', 1), compact('receipts'));
        // }

        $results = null;
        $headers = null;

        return view('reports.dynamic.index',
            compact('breadcrumbs', 'organization', 'results', 'headers')
        );
    }

    public function fetch(Request $request)
    {
        $tableName = decrypt($request->input('table'));

        if (!Schema::hasTable($tableName)) {
            return response()->json(['error' => 'Table does not exist'], 404);
        }

        $columns = Schema::getColumnListing($tableName);
        $filteredColumns = array_filter($columns, function($column) {
            return $column !== 'id' && $column !== 'deleted_at';
        });

        $formattedColumns = [];
        foreach ($filteredColumns as $column) {
            $formattedColumns[encrypt($column)] = snakeToWords($column);
        }

        return response()->json(['columns' => $formattedColumns]);
    }
}
