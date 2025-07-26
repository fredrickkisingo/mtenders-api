<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyAttachment;
use App\Models\Company;
use File;
use Illuminate\Http\Response;

class CompanyAttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return int
     */
    public function store(Request $request): int
    {
        $request->validate([
            'company_id' => 'required',
            'attachment' => 'required',
            'document_type' => 'required|in:cr12,certificate_of_incorporation,company_kra_pin,director_id,director_kra_pin'
        ]);

        $company = Company::findOrFail($request->company_id);
        $this->authorize('update', $company);
        $path = $request->file('attachment')->store('uploads/companies/attachments', 'public');

        CompanyAttachment::create([
            'company_id' => $request->company_id,
            'name' => $request->document_type,
            'path' => $path
        ]);

        return 1;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(CompanyAttachment $company_attachment)
    {
        $company = Company::findOrFail($company_attachment->company_id);
        $this->authorize('update', $company);

        $company_attachment->delete();

        return 1;
    }
}
