<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\InsuranceCompany;

class InsuranceCompaniesController extends Controller
{

    public function generateUniqueId()
    {
        $id = Str::random(5);

        if(InsuranceCompany::where('unique_id', $id)->exists()) {
            return $this->generateUniqueId();
        }

        return 'I' . strtoupper($id);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return InsuranceCompany::get()->map(function($insuranceCompany) {
            return $insuranceCompany->parse();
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
        $insuranceCompany = new InsuranceCompany;
        $insuranceCompany->name = $request->name;
        $insuranceCompany->email_address = $request->email_address;
        $insuranceCompany->physical_address = $request->physical_address;
        $insuranceCompany->postal_address = $request->postal_address;
        $insuranceCompany->unique_id = $this->generateUniqueId();
        $insuranceCompany->save();

        return $insuranceCompany;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //show a single insurance company
        $insuranceCompany = InsuranceCompany::where('unique_id', $id)->firstOrFail();

        return $insuranceCompany;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return InsuranceCompany::find($id)->parse();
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
        $insuranceCompany = InsuranceCompany::where('unique_id',$id)->first();
        $insuranceCompany->name = $request->name;
        $insuranceCompany->email_address = $request->email_address;
        $insuranceCompany->physical_address = $request->physical_address;
        $insuranceCompany->postal_address = $request->postal_address;
        $insuranceCompany->save();

        return $insuranceCompany;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $insuranceCompany = InsuranceCompany::find($id);
        $insuranceCompany->delete();
    }
}
