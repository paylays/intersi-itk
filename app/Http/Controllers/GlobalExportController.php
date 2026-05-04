<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ExportFactory;
use Exception;

class GlobalExportController extends Controller
{
    public function __invoke(Request $request, string $type)
    {
        try {
            $handler = ExportFactory::make($type);
            return $handler->download($request->all());
        } catch (Exception $e) {
            abort(404, $e->getMessage());
        }
    }
}
