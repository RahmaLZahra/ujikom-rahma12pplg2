<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FotoInteractionController extends Controller
{
    public function like(Foto $foto, Request $request)
    {
        $user = Auth::guard('user')->user();

        // Cegah double-like dari user yang sama pada foto yang sama
        $existing = Like::where('foto_id', $foto->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$existing) {
            Like::create([
                'foto_id' => $foto->id,
                'user_id' => $user->id,
            ]);
        }

        $likeCount = Like::where('foto_id', $foto->id)->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'likes' => $likeCount,
            ]);
        }

        return back();
    }

    public function comment(Foto $foto, Request $request)
    {
        $user = Auth::guard('user')->user();

        $validated = $request->validate([
            'comment_text' => ['required', 'string', 'max:1000'],
        ]);

        Comment::create([
            'foto_id' => $foto->id,
            'user_id' => $user->id,
            'comment_text' => $validated['comment_text'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dikirim.',
            ]);
        }

        return back();
    }
}
