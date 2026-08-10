<?php
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientRemark;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with('latestRemark');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('company', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clients = $query->latest()->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'nullable|email',
            'company'       => 'nullable|string|max:255',
            'source'        => 'nullable|string',
            'service'       => 'nullable|string|max:255',
            'status'        => 'required|string',
            'follow_up_date'=> 'nullable|date',
            'remark'        => 'nullable|string',
        ]);

        $client = Client::create($request->except('remark'));

        if ($request->filled('remark')) {
            ClientRemark::create([
                'client_id' => $client->id,
                'remark'    => $request->remark,
            ]);
        }

        return redirect('/clients')->with('success', 'Client added successfully!');
    }

    public function edit(Client $client)
    {
        $client->load('clientRemarks');
        return view('clients.form', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'nullable|email',
            'company'       => 'nullable|string|max:255',
            'source'        => 'nullable|string',
            'service'       => 'nullable|string|max:255',
            'status'        => 'required|string',
            'follow_up_date'=> 'nullable|date',
            'remark'        => 'nullable|string',
        ]);

        $client->update($request->except('remark'));

        // Only save remark if something new was typed
        if ($request->filled('remark')) {
            ClientRemark::create([
                'client_id' => $client->id,
                'remark'    => $request->remark,
            ]);
        }

        return redirect('/clients')->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect('/clients')->with('success', 'Client deleted.');
    }
}