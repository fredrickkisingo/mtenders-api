<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use App\Models\BondTemplate;
use App\Models\Signature;
use Illuminate\View\View;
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

        // Check if content is a JSON string and extract the actual content
        $content = $request->content;
        if (is_string($content) && $this->isJson($content)) {
            $contentObj = json_decode($content, true);
            if (isset($contentObj['content'])) {
                $content = $contentObj['content'];
            }
        }

		$this->generateTemplate($content, $template->unique_id, $template->type);

		return $template;
    }

    protected function generateTemplate($content, $name, $type): void
    {
		$content = str_replace("@extends('layouts.bidbond')", "", $content);
		$content = str_replace("@section('content')", "", $content);
		$content = str_replace("@endsection", "", $content);


		// Create the Blade template content with proper formatting
        $bidbond_content = "@extends('layouts.bond-templates') @section('content')" . $content . "@endsection";

		$template_dir = resource_path() . '/views/' . $type . '_templates';
		$bidbond_file_path = $template_dir . '/' . $name . '.blade.php';

//		// Ensure the directory exists
		if (!File::exists($template_dir)) {
			File::makeDirectory($template_dir, 0755, true);
		}

		File::put($bidbond_file_path, $bidbond_content);
	}

    /**
     * Display the specified resource.
     *
     * @param BondTemplate $bond_template
     * @return Application|Factory|View
     */
    public function show(BondTemplate $bond_template)
    {
        $data = array_flip(BondTemplate::PARAMS);

        // Get signatures
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        // Generate verification URL for QR code
        $verificationUrl = url("/verify-template/{$bond_template->unique_id}");

        // Use QuickChart API to generate QR code
        $qrCodeUrl = "https://quickchart.io/qr?text=" . urlencode($verificationUrl) . "&size=150&margin=4";

        // Add signature and QR code data to the view
        $data['signature1'] = $signature1 ? $signature1->file_url : '';
        $data['signature1_name'] = $signature1 ? $signature1->title : '';
        $data['signature1_title'] = $signature1 ? $signature1->title : '';
        $data['signature2'] = $signature2 ? $signature2->file_url : '';
        $data['signature2_name'] = $signature2 ? $signature2->title : '';
        $data['signature2_title'] = $signature2 ? $signature2->title : '';
        $data['qr_code_url'] = $qrCodeUrl;

		return view($bond_template->type . '_templates/' . $bond_template->unique_id)->with($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param BondTemplate $bond_template
     * @return BondTemplate
     * @throws AuthorizationException
     */
    public function edit(BondTemplate $bond_template)
    {
        $this->authorize('update', $bond_template);

        return $bond_template;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param BondTemplate $bond_template
     * @return int
     * @throws AuthorizationException
     */
    public function update(Request $request, BondTemplate $bond_template)
    {
        $this->authorize('update', $bond_template);

        $request->validate([
			'name' => 'required',
            'content' => 'required',
            'type' => 'required'
		]);

		$bond_template->update($request->all());

        // Check if content is a JSON string and extract the actual content
        $content = $request->content;
        if (is_string($content) && $this->isJson($content)) {
            $contentObj = json_decode($content, true);
            if (isset($contentObj['content'])) {
                $content = $contentObj['content'];
            }
        }

		$this->generateTemplate($content, $bond_template->unique_id, $bond_template->type);

		return 1;
    }

    /**
     * Check if a string is valid JSON
     *
     * @param string $string
     * @return bool
     */
    protected function isJson($string) {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(BondTemplate $bond_template)
    {
        $bond_template->delete();

        return 1;
    }
}
