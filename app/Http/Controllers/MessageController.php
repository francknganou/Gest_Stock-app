<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;

class MessageController extends Controller
{
    //
    public function index(Request $req)
    {
        $box = $req->get('box','inbox');

        if ($req->isMethod('post')) {
            // actions groupées (optionnel)
            $ids = $req->input('ids', []);
            if ($req->input('action') === 'delete') {
                \App\Models\Message::whereIn('id',$ids)->delete();
            } elseif ($req->input('action') === 'read') {
                \App\Models\Message::whereIn('id',$ids)->update(['lu'=>true]);
            }
            return redirect()->route('messages.index',['box'=>$box]);
        }

        $query = Message::query();
        if ($box === 'sent') {
            $query->where('expediteur_id', auth()->id());
        } else {
            $query->where('destinataire_id', auth()->id());
        }

        $messages = $query->latest()->paginate(15);
        return view('messages.index', compact('messages'));
    }


    public function create()
    {
        $this->authorize('create', Message::class);

        $me = auth()->user();
        $userId = auth()->id();
        // Règles de destinataires selon rôle
        $query = User::query()->where('id', '!=', $me->id);

        if ($me->isEmploye()) {
            // employé → peut écrire à admin + employés
            $query->whereIn('role', ['admin','employe']);
        } elseif ($me->isComptable()) {
            // comptable → admin uniquement (et autres comptables si tu veux)
            $query->whereIn('role', ['admin']); // ajouter 'comptable' si souhaité
        } else {
            // admin → tout le monde
        }

        $destinataires = User::query()
            ->whereIn('role', ['employe','comptable'])
            ->where('id', '!=', $userId)
            ->orderBy('name')
            ->get(['id','name','role']);

        $users = $query->orderBy('name')->get(['id','name','role']);
        return view('messages.create', compact('destinataires'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Message::class);
        $data = $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject'     => 'nullable|string|max:255',
            'body'        => 'required|string',
        ]);
        $data['sender_id'] = auth()->id();
        Message::create($data);

        $message = new Message();
        $message->expediteur_id   = auth()->id();
        $message->destinataire_id = $data['destinataire_id'];
        $message->sujet           = $data['sujet'];
        $message->contenu         = $data['contenu'];
        $message->save();

        return redirect()->route('messages.index', ['box'=>'sent'])
            ->with('success','Message envoyé.');
    }

    public function show(Message $message)
    {
        $this->authorize('view', $message);

        if (auth()->id() === $message->destinataire_id && is_null($message->read_at)) {
            $message->update(['lu_at' => now()]);
        }
        return view('messages.show', compact('message'));
    }

    public function destroy(Message $message)
    {
        $this->authorize('delete', $message);
        $message->delete();
        return back()->with('success','Message supprimé.');
    }
}
