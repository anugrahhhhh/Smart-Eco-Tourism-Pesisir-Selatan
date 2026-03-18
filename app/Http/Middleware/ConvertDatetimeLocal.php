<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ConvertDatetimeLocal
{
    public function handle(Request $request, Closure $next)
    {
        $dateFields = ['start_date', 'end_date'];
        
        foreach ($dateFields as $field) {
            if ($request->has($field) && $request->input($field)) {
                $value = $request->input($field);
                $request->merge([
                    $field => str_replace('T', ' ', $value)
                ]);
            }
        }

        return $next($request);
    }
}
