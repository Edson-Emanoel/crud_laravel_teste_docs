@extends('layout')

@section('content')
    <h1 class="text-3xl font-bold text-white mb-8 flex items-center gap-2">
        🚀 Gerenciador de Tarefas
    </h1>

    <!-- FORMULÁRIO DE CADASTRO -->
    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 mb-8 shadow-xl">
        <form action="{{ route('task.store') }}" method="POST" class="flex flex-col md:flex-row gap-4">
            @csrf
            
            <input type="text" name="name" placeholder="O que precisa ser feito?" required
                   class="flex-1 bg-slate-900 border border-slate-600 rounded-lg p-3 text-white focus:outline-none focus:border-red-500 placeholder-slate-500">
            
            <select name="category" class="bg-slate-900 border border-slate-600 rounded-lg p-3 text-white focus:outline-none focus:border-red-500">
                <option value="Trabalho">💼 Trabalho</option>
                <option value="Pessoal">🏠 Pessoal</option>
                <option value="Estudo">📚 Estudo</option>
            </select>

            <button class="bg-red-600 hover:bg-red-500 text-white px-6 py-3 rounded-lg font-bold transition">
                Adicionar
            </button>
        </form>
    </div>

    <!-- FILTRO DE BUSCA -->
    <form method="GET" class="mb-6">
        <input type="text" name="search" placeholder="🔍 Pesquisar tarefas..." value="{{ request()->search }}"
               class="w-full bg-transparent border-b border-slate-700 p-2 text-slate-300 focus:outline-none focus:border-red-500 transition">
    </form>

    <!-- LISTA DE TAREFAS -->
    <div class="space-y-3">
        @foreach($tasks as $task)
        <div class="flex items-center justify-between p-4 bg-slate-800 rounded-lg border border-slate-700 hover:border-slate-600 transition group">
            
            <div class="flex items-center gap-4">
                <!-- Checkbox (Toggle) -->
                <form action="{{ route('task.toggle', $task->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition 
                                   {{ $task->status ? 'bg-emerald-500 border-emerald-500' : 'border-slate-500 hover:border-white' }}">
                        @if($task->status) 
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        @endif
                    </button>
                </form>

                <div>
                    <p class="font-medium {{ $task->status ? 'line-through text-slate-500' : 'text-white' }}">
                        {{ $task->name }}
                    </p>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-slate-700 text-slate-400 uppercase tracking-wide">
                        {{ $task->category }}
                    </span>
                </div>
            </div>

            <!-- Botão Excluir -->
            <form action="{{ route('task.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Tem certeza?')">
                @csrf @method('DELETE')
                <button class="text-slate-500 hover:text-red-400 opacity-0 group-hover:opacity-100 transition p-2" title="Excluir">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </form>
        </div>
        @endforeach

        @if($tasks->isEmpty())
            <div class="text-center py-10 text-slate-500">
                <p>Nenhuma tarefa encontrada...</p>
            </div>
        @endif
    </div>

    <!-- PAGINAÇÃO -->
    <div class="mt-6">
        <p class="text-2xl">
            {{ $tasks->links() }}
        </p>
        <!-- Nota: Para estilizar a paginação do Laravel com Tailwind, rode: php artisan vendor:publish --tag=laravel-pagination -->
    </div>
@endsection