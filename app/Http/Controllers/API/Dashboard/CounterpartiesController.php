<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Counterparty;

class CounterpartiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Counterparty::class);

        return Counterparty::get(['name', 'unique_id', 'physical_address', 'postal_address', 'category', 'id']);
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
        $this->authorize('create', Counterparty::class);

        $request->validate([
            'name' => 'required',
            'physical_address' => 'required', 
            'postal_address' => 'required', 
            'category' => 'required'
        ]);

        Counterparty::create($request->all());

        return 1;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Counterparty $counterparty)
    {
        $this->authorize('view', Counterparty::class);

        return $counterparty;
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
    public function update(Request $request, Counterparty $counterparty)
    {
        $this->authorize('update', $counterparty);

        $request->validate([
            'name' => 'required',
            'physical_address' => 'required', 
            'postal_address' => 'required', 
            'category' => 'required'
        ]);

        $counterparty->update($request->all());

        return 1;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Counterparty $counterparty)
    {
        $this->authorize('delete', $counterparty);

        $counterparty->delete();

        return 1;
    }
}
