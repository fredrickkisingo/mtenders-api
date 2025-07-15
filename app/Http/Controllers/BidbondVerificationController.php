<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bidbond;

class BidbondVerificationController extends Controller
{
    /**
     * Verify the authenticity of a bidbond
     *
     * @param string $unique_id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function verify($unique_id)
    {
        // Find the bidbond by unique_id
        $bidbond = Bidbond::where('unique_id', $unique_id)->first();

        if (!$bidbond) {
            return view('bidbond-verification', [
                'verified' => false,
                'message' => 'This bidbond could not be verified. It may not exist or may have been revoked.'
            ]);
        }

        // Get related data
        $tender = $bidbond->tender;
        $company = $tender->company;
        $counterparty = $tender->counterparty;

        return view('bidbond-verification', [
            'verified' => true,
            'bidbond' => $bidbond,
            'tender' => $tender,
            'company' => $company,
            'counterparty' => $counterparty,
            'issue_date' => $bidbond->created_at->format('jS F Y'),
            'status' => $bidbond->status,
            'paid' => $bidbond->paid ? 'Yes' : 'No'
        ]);
    }
}
