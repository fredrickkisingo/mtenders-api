<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Response;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Company::class);

        return Company::filter()->get()->map(function($company) {
            return $company->parse();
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
     * This method has been deprecated as we no longer use company resolution.
     * Company documents are now handled through CompanyAttachmentsController.
     *
     * @deprecated
     */
    public function resolution()
    {
        return response()->json(['error' => 'This endpoint is deprecated. Please use the company attachments API to manage company documents.'], 410);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', Company::class);

        $request->validate([
            'name' => 'required|max:191',
            'email' => 'required|email|max:191',
            'phone_number' => 'required',
            'postal_address' => 'required',
            'physical_address' => 'required',
            'crp' => 'required|unique:companies',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        $company = Company::create($data);



        return $company;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $company = Company::where('unique_id', $id)->firstOrFail();
        $this->authorize('view', $company);

        return $company->fullInfo();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Company $company)
    {
        $this->authorize('update', $company);

        $request->validate([
            'name' => 'required|max:191',
            'email' => 'required|email|max:191',
            'phone_number' => 'required',
            'postal_address' => 'required',
            'physical_address' => 'required',
            'crp' => 'required'
        ]);

        $company->update($request->all());

        return 1;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);

        $company->delete();

        return 1;
    }
}
