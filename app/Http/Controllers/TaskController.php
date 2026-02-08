<?php

namespace App\Http\Controllers;

use App\Models\Task; // Importe o Model!
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // LISTAR (Index)
    public function index(Request $request) {
        $query = Task::query();

        // Sistema de Busca
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Paginação (5 por página) e Ordenação
        $tasks = $query->orderBy('id', 'desc')->paginate(5);
        
        return view('index', ['tasks' => $tasks]);
    }

    // CRIAR OU ATUALIZAR (Store)
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|max:255',
            'category' => 'required'
        ]);

        Task::create([
            'name' => $request->input('name'),
            'category' => $request->input('category')
        ]);

        return redirect()->route('home');
    }

    // MARCAR COMO FEITO (Toggle)
    public function toggle($id) {
        $task = Task::find($id);
        $task->status = !$task->status;
        $task->save();
        return back();
    }

    // DELETAR
    public function destroy($id) {
        Task::destroy($id);
        return back();
    }
}