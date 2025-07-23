<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Models\Signature;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SignaturesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Database\Eloquent\Collection|Signature[]
     */
    public function index()
    {
        $this->authorize('viewAny', Signature::class);

        $signatures = Signature::all();

        // Add file URL to each signature
        foreach ($signatures as $signature) {
            $signature->file_url = url("/api/v1/dashboard/signatures/{$signature->id}/file");
        }

        return $signatures;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     * @throws AuthorizationException
     */
    public function store(Request $request)
    {
        $this->authorize('create', Signature::class);

        $request->validate([
            'title' => 'required',
            'signature' => 'required|image',
            'type' => 'required|in:signature1,signature2'
        ]);

        // Store the file in a private location (not publicly accessible)
        $path = $request->file('signature')->store('uploads/signatures', 'local');

        // Create a signature record
        $signature = Signature::create([
            'title' => $request->title,
            'path' => $path,
            'type' => $request->type
        ]);

        // Add file URL to the signature
        $signature->file_url = Storage::url($signature->path);

        return $signature;
    }

    /**
     * Display the specified resource.
     *
     * @param Signature $signature
     * @return Signature
     * @throws AuthorizationException
     */
    public function show(Signature $signature)
    {
        $this->authorize('view', $signature);

        // Add the file URL to the signature model
        $signature->file_url = url("/api/v1/dashboard/signatures/{$signature->id}/file");

        return $signature;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param Signature $signature
     * @return Signature
     * @throws AuthorizationException
     */
    public function update(Request $request, Signature $signature): Signature
    {
        $this->authorize('update', $signature);

        $request->validate([
            'title' => 'required',
            'type' => 'required|in:signature1,signature2'
        ]);

        $data = [
            'title' => $request->title,
            'type' => $request->type
        ];

        // If a new signature file is provided
        if ($request->hasFile('signature')) {
            $request->validate([
                'signature' => 'image'
            ]);

            // Delete old file if it exists
            if (Storage::disk('public')->exists($signature->path)) {
                Storage::disk('public')->delete($signature->path);
            }

            // Store the new file in the public disk
            $path = $request->file('signature')->store('uploads/signatures', 'local');
            $data['path'] = $path;
        }

        $signature->update($data);


        return $signature->refresh();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Signature $signature
     * @return Response
     */
    public function destroy(Signature $signature)
    {
        $this->authorize('delete', $signature);

        // Delete the file
        if (Storage::disk('local')->exists($signature->path)) {
            Storage::disk('local')->delete($signature->path);
        }

        $signature->delete();

        return 1;
    }

    /**
     * Serve the signature file securely
     *
     * @param Signature $signature
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     * @throws AuthorizationException
     */
    public function serveFile(Signature $sig)
    {
        $path = storage_path('app/' . $sig->path); // Full path
        if (!file_exists($path)) {
            abort(404, 'File not found');
        }
        return response()->file($path);
    }
}
