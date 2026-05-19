@extends('layouts.app')

@section('content')
    <!-- Info Tanggal -->
    <div class="mb-5">
        <h2 class="text-2xl font-bold text-stone-900 dark:text-white">{{ $dateDisplay }}</h2>
        <p id="taskCount" class="text-sm text-stone-500 dark:text-stone-400 mt-1">
            @php
                $total = $tasks->count();
                $completed = $tasks->where('completed', true)->count();
                echo $total === 0 ? 'Tidak ada task' : "$completed dari $total selesai";
            @endphp
        </p>
    </div>

    <!-- Tab Tanggal -->
    <div class="mb-8">
        <div class="flex gap-2 overflow-x-auto scrollbar-hide py-2 -mx-4 px-4">
            @foreach ($dates as $date)
                @php
                    $isToday = $date->isToday();
                    $isActive = $date->format('Y-m-d') === $selectedDate;
                    $dateStr = $date->format('Y-m-d');
                    $count = $taskCounts[$dateStr] ?? 0;
                @endphp

                <a href="/?date={{ $dateStr }}"
                   class="date-tab flex flex-col items-center gap-1 px-3 py-2.5 rounded-2xl cursor-pointer whitespace-nowrap {{ $isActive ? 'active' : '' }} {{ $isToday && !$isActive ? 'is-today' : '' }}">
                    <span class="text-[11px] font-semibold uppercase tracking-wider opacity-70">
                        {{ $date->isoFormat('ddd') }}
                    </span>
                    <span class="text-lg font-bold leading-none">
                        {{ $date->format('d') }}
                    </span>
                    @if ($count > 0)
                        <span class="w-1.5 h-1.5 rounded-full {{ $isActive ? 'bg-white' : 'bg-amber-500' }} mt-0.5"></span>
                    @else
                        <span class="w-1.5 h-1.5 mt-0.5"></span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    <!-- Task List -->
    <div id="taskList" class="space-y-3 max-h-[calc(100vh-320px)] overflow-y-auto pr-1 pb-24">
        @forelse ($tasks as $task)
            <div id="task-{{ $task->id }}" 
                 class="task-card bg-white dark:bg-stone-800 rounded-2xl p-4 shadow-sm border border-stone-100 dark:border-stone-700/50 hover:shadow-md transition-all duration-200 priority-border-{{ $task->priority }}"
                 data-task-title="{{ $task->title }}"
                 data-task-description="{{ $task->description }}"
                 data-task-date="{{ $task->date->format('Y-m-d') }}"
                 data-task-priority="{{ $task->priority }}">

                <div class="flex items-start gap-3">
                    <!-- Checkbox -->
                    <button onclick="toggleTask({{ $task->id }})" class="task-checkbox mt-0.5 w-6 h-6 rounded-lg border-2 {{ $task->completed ? 'bg-amber-500 border-amber-500' : 'border-stone-300 dark:border-stone-600' }} flex items-center justify-center shrink-0 transition-all duration-200 hover:border-amber-400">
                        @if ($task->completed)
                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    </button>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <h3 class="task-title font-semibold text-stone-800 dark:text-stone-100 {{ $task->completed ? 'line-through opacity-50' : '' }}">
                            {{ $task->title }}
                        </h3>
                        @if ($task->description)
                            <p class="text-sm text-stone-500 dark:text-stone-400 mt-1 line-clamp-2 {{ $task->completed ? 'line-through opacity-40' : '' }}">
                                {{ $task->description }}
                            </p>
                        @endif
                        <!-- Priority Badge -->
                        <span class="inline-block mt-2 text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md
                            {{ $task->priority === 'high' ? 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400' : '' }}
                            {{ $task->priority === 'medium' ? 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400' : '' }}
                            {{ $task->priority === 'low' ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400' : '' }}">
                            {{ $task->priority === 'high' ? 'Tinggi' : ($task->priority === 'medium' ? 'Sedang' : 'Rendah') }}
                        </span>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-1 shrink-0">
                        <button onclick="openEditModal({{ $task->id }})" class="p-2 rounded-xl text-stone-400 hover:text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-900/20 transition-all" title="Edit">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button onclick="deleteTask({{ $task->id }})" class="p-2 rounded-xl text-stone-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-all" title="Hapus">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="flex flex-col items-center justify-center py-20 text-stone-400 dark:text-stone-500">
                <div class="w-24 h-24 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center mb-5">
                    <svg class="w-12 h-12 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-1">Tidak ada task</h3>
                <p class="text-sm">Klik tombol + untuk menambah task baru</p>
            </div>
        @endforelse
    </div>

    <!-- Floating Action Button (FAB) -->
    <button onclick="openAddModal()" class="fab-pulse fixed bottom-8 right-8 w-14 h-14 bg-gradient-to-br from-amber-400 to-orange-500 text-white rounded-2xl shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition-transform duration-200 z-30" title="Tambah Task">
        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
    </button>
@endsection

@section('modal')
    <!-- Modal Tambah/Edit Task -->
    <div id="taskModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div class="modal-backdrop absolute inset-0 bg-black/50 glass"></div>

        <!-- Modal Content -->
        <div class="modal-content relative bg-white dark:bg-stone-800 rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <!-- Header Modal -->
            <div class="px-6 pt-6 pb-4 border-b border-stone-100 dark:border-stone-700">
                <div class="flex items-center justify-between">
                    <h2 id="modalTitle" class="text-xl font-bold text-stone-900 dark:text-white">Tambah Task Baru</h2>
                    <button onclick="closeModal()" class="p-2 rounded-xl hover:bg-stone-100 dark:hover:bg-stone-700 transition-colors text-stone-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Form -->
            <form id="taskForm" method="POST" action="/tasks" data-store-url="/tasks">
                @csrf
                <div class="px-6 py-5 space-y-5">
                    <!-- Title -->
                    <div>
                        <label for="taskTitle" class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Judul Task</label>
                        <input type="text" id="taskTitle" name="title" required placeholder="Apa yang ingin kamu kerjakan?"
                               class="w-full px-4 py-3 rounded-xl border border-stone-200 dark:border-stone-600 bg-stone-50 dark:bg-stone-700/50 text-stone-800 dark:text-stone-100 placeholder-stone-400 dark:placeholder-stone-500 focus:border-amber-400 transition-colors">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="taskDescription" class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Deskripsi <span class="font-normal text-stone-400">(opsional)</span></label>
                        <textarea id="taskDescription" name="description" rows="3" placeholder="Tambahkan catatan..."
                                  class="w-full px-4 py-3 rounded-xl border border-stone-200 dark:border-stone-600 bg-stone-50 dark:bg-stone-700/50 text-stone-800 dark:text-stone-100 placeholder-stone-400 dark:placeholder-stone-500 focus:border-amber-400 transition-colors resize-none"></textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="taskDate" class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-2">Tanggal</label>
                        <input type="date" id="taskDate" name="date" required
                               class="w-full px-4 py-3 rounded-xl border border-stone-200 dark:border-stone-600 bg-stone-50 dark:bg-stone-700/50 text-stone-800 dark:text-stone-100 focus:border-amber-400 transition-colors">
                        @error('date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 dark:text-stone-300 mb-3">Prioritas</label>
                        <div class="flex gap-3">
                            <!-- Low -->
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="priority" value="low" id="priorityLow" class="hidden peer">
                                <div class="peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 peer-checked:text-emerald-700 dark:peer-checked:text-emerald-400 border-2 border-stone-200 dark:border-stone-600 rounded-xl py-2.5 text-center text-sm font-semibold transition-all text-stone-500 dark:text-stone-400 hover:border-stone-300">
                                    Rendah
                                </div>
                            </label>
                            <!-- Medium -->
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="priority" value="medium" id="priorityMedium" class="hidden peer" checked>
                                <div class="peer-checked:border-amber-500 peer-checked:bg-amber-50 dark:peer-checked:bg-amber-900/20 peer-checked:text-amber-700 dark:peer-checked:text-amber-400 border-2 border-stone-200 dark:border-stone-600 rounded-xl py-2.5 text-center text-sm font-semibold transition-all text-stone-500 dark:text-stone-400 hover:border-stone-300">
                                    Sedang
                                </div>
                            </label>
                            <!-- High -->
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="priority" value="high" id="priorityHigh" class="hidden peer">
                                <div class="peer-checked:border-red-500 peer-checked:bg-red-50 dark:peer-checked:bg-red-900/20 peer-checked:text-red-700 dark:peer-checked:text-red-400 border-2 border-stone-200 dark:border-stone-600 rounded-xl py-2.5 text-center text-sm font-semibold transition-all text-stone-500 dark:text-stone-400 hover:border-stone-300">
                                    Tinggi
                                </div>
                            </label>
                        </div>
                        @error('priority')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="px-6 pb-6">
                    <button type="submit" id="submitBtn" class="w-full py-3.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-bold rounded-xl shadow-lg shadow-amber-500/25 hover:shadow-amber-500/40 transition-all duration-200 active:scale-[0.98]">
                        Simpan Task
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Kirim variabel PHP ke JS
        window.selectedDate = '{{ $selectedDate }}';

        // Tampilkan flash message sebagai toast
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                showToast('{{ session('success') }}', 'success');
            });
        @endif
    </script>
@endsection