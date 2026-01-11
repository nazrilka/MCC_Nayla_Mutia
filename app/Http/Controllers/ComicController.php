<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ComicController extends Controller
{
    // // Guest: tidak melihat comic apa pun
public function index($status)
        {
        $userId = Auth::id(); // null kalau guest

        if ($userId === null) {
            $comics = collect();
        } else {
            $comics = Comic::where('status', $status)
                ->where('user_id', $userId)
                ->get();
        }

        return view('comics.index', compact('comics', 'status'));
    }

public function create(Request $request) //method create yang baru aja aku ubah
    {
        if (Auth::id() === null) {
            return redirect('/login')
                ->with('error', 'You have to login first');
        }

        $status = $request->query('status');
        return view('comics.create', compact('status'));
    }

public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $posterPath = null;

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        Comic::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'author' => $request->author,
            'status' => $request->status, // dari halaman
            'poster' => $posterPath,
        ]);

        return redirect('/' . $request->status);
    }

public function destroy(Comic $comic)
    {
        $this->authorizeOwner($comic); //agar tidak ada user lain yang bisa akses komik user lain
        if ($comic->poster) {
            Storage::disk('public')->delete($comic->poster);
        }

        $comic->delete();

        return back();
    }

public function edit(Comic $comic)
    {
         $this->authorizeOwner($comic); //agar tidak ada user lain yang bisa akses komik user lain
        return view('comics.edit', compact('comic'));
    }

public function update(Request $request, Comic $comic)
    {
        $this->authorizeOwner($comic); //agar tidak ada user lain yang bisa akses komik user lain

        $request->validate([
            'title' => 'required',
            'poster' => 'nullable|image',
        ]);

        if ($request->hasFile('poster')) {
            if ($comic->poster) {
                Storage::disk('public')->delete($comic->poster);
            }

            $comic->poster = $request->file('poster')->store('posters', 'public');
        }

        $comic->update([
            'title' => $request->title,
            'author' => $request->author,
            'poster' => $comic->poster,
        ]);

        return redirect('/' . $comic->status);
    }

public function markAsFinished(Comic $comic)
    {
        $comic->update([
            'status' => 'finished'
        ]);

        return redirect('/finished');
    }

public function markAsOngoing(Comic $comic)
    {
        $comic->update([
            'status' => 'ongoing'
        ]);

        return redirect('/ongoing');
    }

public function updateChapter(Request $request, Comic $comic)
    {
        $request->validate([
            'current_chapter' => 'required|integer|min:0',
        ]);

        $comic->update([
            'current_chapter' => $request->current_chapter,
        ]);

        return back();
    }

private function authorizeOwner(Comic $comic) //security agar user lain tidak bisa akses CRUD komik user lain
    {
        if ($comic->user_id !== auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }


}