<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BondTemplate;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\File;

class BondTemplatesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', BondTemplate::class);

        if($request->type) {
            return BondTemplate::where('type', $request->type)->get(['id', 'name', 'type']);
        }

        return BondTemplate::get(['id', 'name', 'type']);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', BondTemplate::class);

        return BondTemplate::PARAMS;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', BondTemplate::class);

        $request->validate([
			'name' => 'required',
            'content' => 'required',
            'type' => 'required'
		]);

		$template = BondTemplate::create($request->all());

		$this->generateTemplate($request->content, $template->unique_id);

		return $template;
    }
    
    protected function generateTemplate($content, $name)
	{
		str_replace("@extends('layouts.bidbond')", "", $content);
		str_replace("@section('content')", "", $content);
		str_replace( "@endsection", "", $content);
		$bidbond_content = "@extends('layouts.bond-templates') @section('content')" . $content . "@endsection";
		$bidbond_html = new Crawler($bidbond_content);

		$bidbond_file_path = resource_path() . '/views/bond_templates/' . $name . '.blade.php';

		File::put( $bidbond_file_path, $bidbond_html->html());
	}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(BondTemplate $bond_template)
    {
        $this->authorize('view', $bond_template);

        $data = array_flip(self::create());

		return view($bond_template->type . '_templates/' . $bond_template->unique_id)->with($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(BondTemplate $bond_template)
    {
        $this->authorize('update', BondTemplate::class);

        return $bond_template;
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
    public function destroy($id)
    {
        //
    }
}
