<?php

namespace App\Http\Controllers;

use App\Plan;
use Illuminate\Http\Request;

require_once app_path() . '/Ext/conekta/Conekta.php';
\Conekta\Conekta::setApiKey("key_5iyDktsrCFd3KMrkZTrfWQ");
\Conekta\Conekta::setApiVersion("2.0.0");
\Conekta\Conekta::setLocale('es');

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function cleanString($string)
    {
        $string = strtolower($string);
        $string = str_replace(' ', '-', $string);
        return preg_replace('/[^A-Za-z0-9\-]/', '', $string);
    }

    public function index()
    {
        $plans = Plan::where('status', '=', 1)->orderBy('id', 'asc')->get();
        return response()->json([
            'plans' => $plans,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data  = $request->all();
        $exist = Plan::where('name', '=', $data['name'])->where('status', '=', 1)->first();
        if (!$exist) {
            $amount  = $data['amount'] * 100;
            $id_plan = $this->cleanString($data['name']);
            $plan_ck = \Conekta\Plan::create(array(
                'id'                => $id_plan,
                'name'              => $data['name'],
                'amount'            => $amount,
                'currency'          => $data['currency'],
                'interval'          => $data['interval'],
                'frequency'         => $data['frequency'],
                'trial_period_days' => $data['trial_period_days'],
            ));
            $plan          = new Plan($data);
            $plan->id_plan = $id_plan;
            $plan->amount  = $amount;
            $plan->save();
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['status' => 401]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Plan  $plan
     * @return \Illuminate\Http\Response
     */
    public function show(Plan $plan)
    {
        return response()->json(['plan' => $plan]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Plan  $plan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Plan $plan)
    {
        $data  = $request->all();
        $exist = Plan::where([['name', '=', $data['name']], ['id', '!=', $data['id']], ['status', '=', 1]])->first();
        if (!$exist) {
            $plan    = Plan::where('id', '=', $data['id'])->first();
            $amount  = $data['amount'] * 100;
            $plan_ck = \Conekta\Plan::find($plan->id_plan);
            $plan_ck->update(
                array(
                    'name'   => $data['name'],
                    'amount' => $amount,
                )
            );
            $plan->name   = $data['name'];
            $plan->amount = $amount;
            $plan->limit  = $data['limit'];
            $plan->save();
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['status' => 401]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Plan  $plan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Plan $plan)
    {
        $plan_ck = \Conekta\Plan::find($plan->id_plan);
        $plan_ck->delete();
        $plan->status = 0;
        $plan->save();
        return response()->json(['status' => 200]);
    }
}
