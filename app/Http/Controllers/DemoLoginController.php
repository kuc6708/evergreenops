<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    public function __invoke(Request $request)
    {
        $demo = User::where('email', 'demo@evergreenops.test')->first();
        if (!$demo) {
            return redirect()->route('public.demo')->with('error', 'Demo account not set up yet.');
        }
        Auth::login($demo);
        session(['current_farm_id' => $demo->farms()->first()?->id]);
        return redirect()->route('dashboard');
    }
}
