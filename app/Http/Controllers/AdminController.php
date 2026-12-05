<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgentRequest;
use App\Models\AgentModel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ])['q'] ?? null;

        $agents = AgentModel::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('Dashboard.Admin', [
            'agents' => $agents,
            'total' => AgentModel::count(),
            // Replace these placeholders when WhatsApp statistics are connected.
            'stats' => [
                'groups' => 108,
                'pending' => 14,
                'traffic' => 1284,
                'avg' => '3.4m',
            ],
        ]);
    }

    public function store(AgentRequest $request)
    {
        $data = $request->validated();

        AgentModel::create($data);

        return redirect()->route('agents.index')->with('status', 'Agent created');
    }

    public function update(AgentRequest $request, AgentModel $agent)
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $agent->update($data);

        return redirect()->route('agents.index')->with('status', 'Changes saved');
    }

    public function destroy(AgentModel $agent)
    {
        $agent->delete();

        return redirect()->route('agents.index')->with('status', 'Agent deleted');
    }
}
