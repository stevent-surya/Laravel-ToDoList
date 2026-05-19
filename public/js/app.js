/* ============================================
   Todo App — Custom JavaScript
   ============================================ */

// ==================== DARK MODE ====================

function toggleDarkMode() {
    const html = document.documentElement;
    const isDark = html.classList.toggle('dark');
    localStorage.setItem('darkMode', isDark);
    updateDarkModeIcon(isDark);
}

function updateDarkModeIcon(isDark) {
    const btn = document.getElementById('darkModeBtn');
    if (!btn) return;

    if (isDark) {
        btn.innerHTML = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>`;
    } else {
        btn.innerHTML = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>`;
    }
}

// ==================== MODAL ====================

function openAddModal() {
    const modal = document.getElementById('taskModal');
    const form = document.getElementById('taskForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');

    // Reset form
    form.reset();

    // Set ke mode tambah
    modalTitle.textContent = 'Tambah Task Baru';
    submitBtn.textContent = 'Simpan Task';

    // Hapus _method jika ada
    const methodField = document.getElementById('formMethod');
    if (methodField) methodField.remove();

    // Set action ke store
    form.action = form.dataset.storeUrl;

    // Set tanggal default
    document.getElementById('taskDate').value = window.selectedDate || new Date().toISOString().split('T')[0];

    // Default priority medium
    document.getElementById('priorityMedium').checked = true;

    // Tampilkan modal
    showModal(modal);

    // Focus ke input judul
    setTimeout(() => document.getElementById('taskTitle').focus(), 150);
}

function openEditModal(id) {
    const card = document.getElementById(`task-${id}`);
    if (!card) return;

    const modal = document.getElementById('taskModal');
    const form = document.getElementById('taskForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');

    // Isi form dari data attribute
    document.getElementById('taskTitle').value = card.dataset.taskTitle;
    document.getElementById('taskDescription').value = card.dataset.taskDescription;
    document.getElementById('taskDate').value = card.dataset.taskDate;

    // Set priority
    const priority = card.dataset.taskPriority;
    const radioBtn = document.querySelector(`input[name="priority"][value="${priority}"]`);
    if (radioBtn) radioBtn.checked = true;

    // Set ke mode edit
    modalTitle.textContent = 'Edit Task';
    submitBtn.textContent = 'Perbarui Task';

    // Tambah _method PUT
    let methodField = document.getElementById('formMethod');
    if (!methodField) {
        methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.id = 'formMethod';
        form.appendChild(methodField);
    }
    methodField.value = 'PUT';

    // Set action ke update
    form.action = `/tasks/${id}`;

    // Tampilkan modal
    showModal(modal);

    setTimeout(() => document.getElementById('taskTitle').focus(), 150);
}

function showModal(modal) {
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    const backdrop = modal.querySelector('.modal-backdrop');
    const content = modal.querySelector('.modal-content');

    if (backdrop) backdrop.classList.add('modal-backdrop-enter');
    if (content) content.classList.add('modal-enter');
}

function closeModal() {
    const modal = document.getElementById('taskModal');
    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

// ==================== TOGGLE TASK ====================

function toggleTask(id) {
    const token = document.querySelector('meta[name="csrf-token"]').content;

    fetch(`/tasks/${id}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ toggle_complete: true }),
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal toggle task');
        return res.json();
    })
    .then(data => {
        if (data.success) {
            const card = document.getElementById(`task-${id}`);
            const checkbox = card.querySelector('.task-checkbox');
            const titleEl = card.querySelector('.task-title');
            const completed = data.completed;

            // Update checkbox visual
            const checkSvg = `<svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;

            if (completed) {
                checkbox.classList
            .add('bg-amber-500', 'border-amber-500');
                checkbox.innerHTML = `<svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
                titleEl.classList.add('line-through', 'opacity-50');
            } else {
                checkbox.classList.remove('bg-amber-500', 'border-amber-500');
                checkbox.innerHTML = '';
                titleEl.classList.remove('line-through', 'opacity-50');
            }

            // Animasi pop pada checkbox
            checkbox.classList.add('check-animate');
            setTimeout(() => checkbox.classList.remove('check-animate'), 300);

            // Update counter di UI
            updateTaskCount();
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Gagal mengubah status task', 'error');
    });
}

// ==================== DELETE TASK ====================

function deleteTask(id) {
    if (!confirm('Yakin ingin menghapus task ini?')) return;

    const card = document.getElementById(`task-${id}`);
    const token = document.querySelector('meta[name="csrf-token"]').content;

    // Animasi hapus
    card.classList.add('task-removing');

    setTimeout(() => {
        fetch(`/tasks/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal menghapus');
            return res.json();
        })
        .then(data => {
            if (data.success) {
                card.remove();
                updateTaskCount();
                showToast('Task berhasil dihapus!', 'success');
            }
        })
        .catch(err => {
            console.error(err);
            card.classList.remove('task-removing');
            showToast('Gagal menghapus task', 'error');
        });
    }, 350); // Tunggu animasi selesai
}

// ==================== TOAST NOTIFICATION ====================

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');

    const bgColor = type === 'success' ? 'bg-emerald-500' : 'bg-red-500';
    const icon = type === 'success'
        ? `<svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`
        : `<svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;

    toast.className = `toast-enter ${bgColor} text-white px-5 py-3 rounded-xl shadow-lg mb-3 flex items-center gap-3 text-sm font-medium max-w-xs`;
    toast.innerHTML = `${icon}<span>${message}</span>`;

    container.appendChild(toast);

    // Auto hide setelah 3 detik
    setTimeout(() => {
        toast.classList.remove('toast-enter');
        toast.classList.add('toast-exit');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ==================== DATE NAVIGATION ====================

function navigateDate(date) {
    window.location.href = `/?date=${date}`;
}

function scrollToDateTab() {
    const activeTab = document.querySelector('.date-tab.active');
    if (activeTab) {
        activeTab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
    }
}

// ==================== UI UPDATES ====================

function updateTaskCount() {
    const totalCards = document.querySelectorAll('.task-card').length;
    const completedCards = document.querySelectorAll('.task-card .line-through').length;
    const countEl = document.getElementById('taskCount');
    
    if (countEl) {
        if (totalCards === 0) {
            countEl.textContent = 'Tidak ada task';
        } else {
            countEl.textContent = `${completedCards} dari ${totalCards} selesai`;
        }
    }
}

// ==================== INITIALIZATION ====================

document.addEventListener('DOMContentLoaded', function () {
    // Init Dark Mode
    const isDark = localStorage.getItem('darkMode') === 'true';
    if (isDark) {
        document.documentElement.classList.add('dark');
    }
    updateDarkModeIcon(isDark);

    // Scroll ke tab tanggal aktif
    scrollToDateTab();

    // Update task count on load
    updateTaskCount();

    // Tutup modal klik di luar
    const modal = document.getElementById('taskModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
    }

    // Keyboard shortcut: Escape untuk tutup modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });
});