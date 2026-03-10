<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\UserPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::all();
        $userPlan = auth()->user()->current_plan;
        return view('painel.plans', compact('plans', 'userPlan'));
    }

    public function subscribe($id)
    {
        $user = auth()->user();
        $newPlan = Plan::findOrFail($id);
        $currentSubscription = UserPlan::where('user_id', $user->id)->where('status', 'active')->first();

        $isFreePlan = !$currentSubscription || $currentSubscription->plan->price === 0;

        if ($isFreePlan) {
            $expiresAt = Carbon::now()->addDays(7);
        } else {
            $expiresAt = Carbon::now();
        }

        UserPlan::updateOrCreate(
            ['user_id' => $user->id],
            [
                'plan_id' => $newPlan->id,
                'status' => 'active',
                'expires_at' => $expiresAt
            ]
        );

        return redirect()->route('plans.index')->with('success', 'Plano atualizado com sucesso!');
    }
}