<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{ 

    public function index(Request $request){
        $user = $request->user();

        $tickets = Ticket::query()
            ->when(! $user->is_admin, fn ($query) => $query->where('creator_id', $user->id))
            ->get();

        return TicketResource::collection($tickets);
    }

    public function store(StoreTicketRequest $request){
        $validated = $request->safe();

        $arguments = array_merge($validated->except('categories'), [
            'creator_id' => $request->user()->id,
            'assignee_id' => null,
            'status_id' => 1,
        ]);

        $ticket = Ticket::create($arguments);

        $ticket->categories()->sync($validated->only('categories')['categories']);
        
        return new TicketResource($ticket);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket){
        $validated = $request->safe();

        $ticket->update($validated->except('categories'));

        if ($validated->has('categories')) {
            $ticket->categories()->sync($validated->input('categories'));
        }

        return new TicketResource($ticket->fresh([ 'category_ids', 'assignee_id', 'status_id']));
    }

    public function assign(Request $request, Ticket $ticket){
        $validated = $request->validate([
            'assignee_id' => 'number|required|exists:users,id'
        ]);

        $ticket->update($validated);

        return new TicketResource($ticket->fresh(['assignee_id']));
    }

    public function updateStatus(Request $request, Ticket $ticket){
        $validated = $request->validate([
            'status_id' => 'number|required|exists:statuses,id'
        ]);

        $ticket->update($validated);

        return new TicketResource($ticket->fresh(['status_id']));
    }


    public function show(Ticket $ticket) {
        return new TicketResource($ticket);
    }

    public function destroy(Ticket $ticket) {
        $ticket->delete();
        return response()->noContent();
    }
}