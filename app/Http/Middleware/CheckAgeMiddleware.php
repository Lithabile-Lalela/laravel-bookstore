<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAgeMiddleware {
    public function handle(Request $request, Closure $next) {
        
        $age = (int) $request->input('age');

        if ($age < 18) {
            return redirect('/')->with('error', 'You must be 18 or older to view this page.');
        }

        return redirect('/restricted?granted=true');
    }
}