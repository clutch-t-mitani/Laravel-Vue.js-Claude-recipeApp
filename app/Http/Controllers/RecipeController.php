<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UseCases\Recipe\IndexUseCase;
use App\UseCases\Recipe\ShowUseCase;

class RecipeController extends Controller
{
    public function apiIndex(Request $request, IndexUseCase $indexUseCase)
    {
        $page = $request->query('page', 1);
        $perPage = $request->query('per_page', 12);

        $result = $indexUseCase->execute($page, $perPage);
        return response()->json($result);
    }

    public function show(int $id, ShowUseCase $showUseCase)
    {
        $result = $showUseCase->execute($id);
        return response()->json($result);
    }
}
