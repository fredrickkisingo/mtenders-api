<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Models\Signature;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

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

        return Signature::all();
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

        $path = 'uploads' . DIRECTORY_SEPARATOR . 'signatures' . DIRECTORY_SEPARATOR;
        $file = $request->signature;
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();

        // Ensure directory exists
        if (!File::exists(public_path($path))) {
            File::makeDirectory(public_path($path), 0755, true);
        }

        // Save the file
        File::put($fullPath . $filename, file_get_contents($request->signature->getRealPath()));

        // Create signature record
        $signature = Signature::create([
            'title' => $request->title,
            'path' => $path . $filename,
            'type' => $request->type
        ]);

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
            if (File::exists(public_path($signature->path))) {
                File::delete(public_path($signature->path));
            }

            $path = 'uploads' . DIRECTORY_SEPARATOR . 'signatures' . DIRECTORY_SEPARATOR;
            $file = $request->signature;
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();

            // Ensure directory exists
            $fullPath = public_path($path);
            if (!File::exists($fullPath)) {
                File::makeDirectory($fullPath, 0755, true);
            } else {
                // Make sure the directory is writable by the web server but not by everyone
                chmod($fullPath, 0755);
            }

            // Save the new file
            File::put($fullPath . $filename, file_get_contents($request->signature->getRealPath()));

            $data['path'] = $path . $filename;
        }

        $signature->update($data);

        return $signature;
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
        if (File::exists(public_path($signature->path))) {
            File::delete(public_path($signature->path));
        }

        $signature->delete();

        return 1;
    }
}
