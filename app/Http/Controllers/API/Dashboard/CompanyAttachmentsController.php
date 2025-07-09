<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyAttachment;
use App\Models\Company;
use File;

class CompanyAttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        $request->validate([
            'company_id' => 'required',
            'attachment' => 'required'
        ]);

        $company = Company::findOrFail($request->company_id);
        $this->authorize('update', $company);

        $path = 'uploads/companies/attachments/';
        $file = $request->attachment;
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();

        File::put(public_path($path . $filename), file_get_contents($request->attachment->getRealPath()));

        CompanyAttachment::create([
            'company_id' => $request->company_id,
            'name' => 'attachment',
            'path' => $path . $filename,
        ]);

        return 1;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CompanyAttachment $company_attachment)
    {
        $company = Company::findOrFail($company_attachment->company_id);
        $this->authorize('update', $company);

        $company_attachment->delete();

        return 1;
    }
}
