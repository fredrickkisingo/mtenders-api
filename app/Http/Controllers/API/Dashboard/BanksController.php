<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;

use App\InsuranceCompany;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Bank;

class BanksController extends Controller
{

    public function generateUniqueId()
    {
        $id = Str::random(5);

        if(Bank::where('unique_id', $id)->exists()) {
            return $this->generateUniqueId();
        }

        return 'B' . strtoupper($id);
    }

    public function  getBanksAndCompanies(): \Illuminate\Http\JsonResponse
    {

        return response()->json([
            'banks'=>Bank::select('id','name')->get(),
            'companies'=>InsuranceCompany::select('id','name')->get()
        ]);

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Bank::get()->map(function($bank) {
            return $bank->parse();
        });
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $bank = new Bank;
        $bank->name = $request->name;
        $bank->email_address = $request->email_address;
        $bank->unique_id = $this->generateUniqueId();
        $bank->postal_address = $request->postal_address;
        $bank->physical_address = $request->physical_address;
        $bank->save();

        return $bank;


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //show  a single bank
        $bank = Bank::where('unique_id', $id)->firstOrFail();

        return $bank;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return Bank::find($id)->parse();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $bank = Bank::find($id);
        $bank->name = $request->name;
        $bank->email_address = $request->email_address;
        $bank->postal_address = $request->postal_address;
        $bank->physical_address = $request->physical_address;

        $bank->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bank = Bank::find($id);
        $bank->delete();
    }
}
