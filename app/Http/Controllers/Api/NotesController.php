<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotesCollection;
use App\Http\Resources\NotesResource;
use App\Models\Notes;
use Illuminate\Http\Request;

class NotesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new NotesCollection (NotesResource::collection(Notes::all()));
   //     $notes = Notes::all();
//
   //     return response()->json([
   //         'success'=> true,
   //     ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'desc' => 'required|string',
        'user_id' => 'integer'
    ]);

    $notes = Notes::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Data member berhasil ditambahkan',
        'data' => $notes
    ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $notes = Notes::find($id);

        if (!$notes) {
            return response()->json ([
                'success' => false,
                'message' => 'Notes Tidak Di Temukan'
            ],404);
        }

        return response()->json([
            'success' => true,
            'data' => $notes
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $notes = notes::find($id);

        if (!$notes) {
            return response ()->json([
                'sucess' => false,
                'message' =>'Notes tidak Di temukan'
            ],404);
        }

        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'desc' => 'required|string',
        'user_id' => 'integer'   
    ]);

    $notes->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Notes Berhasil Di Update',
        'data' => $notes
    ]);
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $notes= Notes::find($id);

        if(!$notes) {
            return response()->json ([
                'success' => false,
                'message' => 'Notes Tidak Di Temukan'
            ],404);
        }

        $notes->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Menghapus Notes'
        ]);
    }
}
