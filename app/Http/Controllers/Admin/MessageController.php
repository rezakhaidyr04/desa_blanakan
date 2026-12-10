<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReplyMessage;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::latest();
        
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $messages = $query->paginate(15);
        $unreadCount = Message::unread()->count();
        
        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(Message $message)
    {
        if ($message->status === 'unread') {
            $message->markAsRead();
        }
        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, Message $message)
    {
        $validated = $request->validate([
            'reply' => 'required|string|min:10|max:5000',
        ]);

        $message->markAsReplied($validated['reply']);

        try {
            Mail::to($message->email)->send(new ReplyMessage($message));

            return redirect()->route('admin.messages.show', $message)
                ->with('success', 'Balasan berhasil disimpan dan dikirim ke email pengirim!');
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email balasan pesan kontak.', [
                'message_id' => $message->id,
                'email' => $message->email,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('admin.messages.show', $message)
                ->with('error', 'Balasan tersimpan di sistem, namun email gagal dikirim. Periksa konfigurasi SMTP.');
        }
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil dihapus!');
    }
}
