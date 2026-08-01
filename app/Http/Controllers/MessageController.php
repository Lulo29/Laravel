<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Exchange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MessageApiController extends Controller
{
    // Récupérer l'historique des discussions pour un échange spécifique
    public function getChatRoom($exchangeId)
    {
        $messages = Message::where('exchange_id', $exchangeId)
            ->with(['sender:id,firstName,lastName'])
            ->oldest()
            ->get();

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    // Envoyer un message contenant optionnellement un fichier (Cours, Exercice)
    public function sendMessage(Request $request)
    {
        $request->validate([
            'exchange_id' => 'required|exists:exchanges,id',
            'sender_id'   => 'required|exists:users,id',
            'content'     => 'required|string',
            'file'        => 'nullable|file|mimes:pdf,zip,png,jpg,docx|max:10240', // Max 10Mo
        ]);

        $filePath = null;
        $fileName = null;

        // Si le composant React envoie un fichier d'apprentissage
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            // Stocke le document dans le dossier sécurisé storage/app/public/lessons
            $filePath = $file->store('lessons', 'public');
        }

        $message = Message::create([
            'exchange_id' => $request->exchange_id,
            'sender_id'   => $request->sender_id,
            'content'     => $request->content,
            'file_path'   => $filePath,
            'file_name'   => $fileName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message et support de cours envoyés !',
            'data'    => $message->load('sender:id,firstName,lastName')
        ], 201);
    }
}
