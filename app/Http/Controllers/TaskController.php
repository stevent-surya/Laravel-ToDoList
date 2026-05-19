<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TaskController extends Controller
{
    /**
     * Menampilkan halaman utama dengan task berdasarkan tanggal
     */
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        // Validasi format tanggal
        try {
            $selectedCarbon = Carbon::parse($selectedDate);
        } catch (\Exception $e) {
            $selectedCarbon = now();
            $selectedDate = now()->format('Y-m-d');
        }

        // Ambil task untuk tanggal terpilih
        $tasks = Task::where('date', $selectedDate)
            ->orderBy('completed', 'asc')
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderBy('created_at', 'desc')
            ->get();

        // Generate tanggal untuk tab (14 hari sebelum tanggal terpilih sampai 21 hari sesudah)
        $startDate = $selectedCarbon->copy()->subDays(14);
        $dates = collect();
        for ($i = 0; $i < 36; $i++) {
            $dates->push($startDate->copy()->addDays($i));
        }

        // Hitung jumlah task per tanggal (untuk badge di tab)
        $taskCounts = Task::whereBetween('date', [
                $startDate->format('Y-m-d'),
                $startDate->copy()->addDays(35)->format('Y-m-d')
            ])
            ->selectRaw('date, count(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        // Format tanggal untuk header
        $dateDisplay = $selectedCarbon->isoFormat('dddd, D MMMM Y');

        return view('tasks.index', compact(
            'tasks',
            'dates',
            'taskCounts',
            'selectedDate',
            'dateDisplay'
        ));
    }

    /**
     * Menyimpan task baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'date'        => 'required|date',
            'priority'    => 'required|in:low,medium,high',
        ]);

        Task::create($validated);

        return redirect('/?date=' . $validated['date'])
            ->with('success', 'Task berhasil ditambahkan!');
    }

    /**
     * Mengupdate task (toggle complete / edit)
     */
    public function update(Request $request, Task $task)
    {
        // Toggle complete via AJAX
        if ($request->has('toggle_complete')) {
            $task->update(['completed' => !$task->completed]);

            return response()->json([
                'success'   => true,
                'completed' => $task->completed,
            ]);
        }

        // Edit task via form
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'date'        => 'required|date',
            'priority'    => 'required|in:low,medium,high',
        ]);

        $task->update($validated);

        return redirect('/?date=' . $validated['date'])
            ->with('success', 'Task berhasil diperbarui!');
    }

    /**
     * Menghapus task via AJAX
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'success' => true,
        ]);
    }
}