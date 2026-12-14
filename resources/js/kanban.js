// Kanban Drag & Drop
document.addEventListener('DOMContentLoaded', () => {
    const kanbanBoard = document.getElementById('kanban-board');
    if (!kanbanBoard) return;

    const searchInput = document.querySelector('[data-kanban-search]');
    const difficultyOptions = [...document.querySelectorAll('[data-difficulty-option]')];
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filterMenu = document.querySelector('[data-filter-menu]');
    let selectedDifficulty = '';

    function filterCards() {
        const searchTerm = (searchInput?.value || '').trim().toLocaleLowerCase();

        document.querySelectorAll('.kanban-column').forEach(column => {
            const cards = [...column.querySelectorAll('.kanban-card')];

            cards.forEach(card => {
                const matchesSearch = (card.dataset.searchText || '').toLocaleLowerCase().includes(searchTerm);
                const matchesDifficulty = !selectedDifficulty || card.dataset.difficulty === selectedDifficulty;
                card.classList.toggle('hidden', !matchesSearch || !matchesDifficulty);
            });

            const visibleCards = cards.filter(card => !card.classList.contains('hidden'));
            const filterEmptyState = column.querySelector('.kanban-filter-empty');
            const emptyState = column.querySelector('[data-empty-state]');

            if (filterEmptyState) {
                filterEmptyState.classList.toggle('hidden', cards.length === 0 || visibleCards.length > 0);
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', cards.length > 0);
            }
        });

        updateColumnCounts();
    }

    function updateCardProgress(card, status) {
        const progress = status === 'done' ? 100 : status === 'in_progress' ? 60 : 0;
        const progressLabel = card.querySelector('[data-progress-label]');
        const progressBar = card.querySelector('[data-progress-bar]');

        card.dataset.progress = String(progress);
        if (progressLabel) {
            progressLabel.textContent = `${progress}%`;
        }
        if (progressBar) {
            progressBar.style.width = `${progress}%`;
        }
    }

    searchInput?.addEventListener('input', filterCards);

    difficultyOptions.forEach(option => {
        option.addEventListener('click', () => {
            selectedDifficulty = option.dataset.difficultyOption || '';

            difficultyOptions.forEach(difficultyOption => {
                const isSelected = difficultyOption === option;
                difficultyOption.setAttribute('aria-pressed', String(isSelected));
                difficultyOption.classList.toggle('bg-primary-container/20', isSelected);
                difficultyOption.classList.toggle('font-semibold', isSelected);
                difficultyOption.classList.toggle('text-primary', isSelected);
                difficultyOption.classList.toggle('text-on-surface', !isSelected);
            });

            filterCards();
            filterMenu.hidden = true;
            filterToggle?.setAttribute('aria-expanded', 'false');
        });
    });

    filterToggle?.addEventListener('click', () => {
        const isExpanded = filterToggle.getAttribute('aria-expanded') === 'true';
        filterToggle.setAttribute('aria-expanded', String(!isExpanded));
        if (filterMenu) {
            filterMenu.hidden = isExpanded;
        }
    });

    document.addEventListener('click', event => {
        if (!filterMenu || filterMenu.hidden || event.target.closest('[data-filter-toggle], [data-filter-menu]')) {
            return;
        }

        filterMenu.hidden = true;
        filterToggle?.setAttribute('aria-expanded', 'false');
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && filterMenu && !filterMenu.hidden) {
            filterMenu.hidden = true;
            filterToggle?.setAttribute('aria-expanded', 'false');
            filterToggle?.focus();
        }
    });

    let draggedElement = null;
    let draggedTaskId = null;

    // Make cards draggable
    document.querySelectorAll('.kanban-card').forEach(card => {
        card.setAttribute('draggable', 'true');
        
        card.addEventListener('dragstart', (e) => {
            draggedElement = card;
            draggedTaskId = card.dataset.taskId;
            card.classList.add('opacity-50', 'cursor-grabbing');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/html', card.innerHTML);
        });

        card.addEventListener('dragend', () => {
            card.classList.remove('opacity-50', 'cursor-grabbing');
            draggedElement = null;
            draggedTaskId = null;
        });
    });

    // Make columns droppable
    document.querySelectorAll('.kanban-column').forEach(column => {
        column.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            column.classList.add('bg-primary/5', 'border-2', 'border-dashed', 'border-primary');
        });

        column.addEventListener('dragleave', (e) => {
            if (e.target === column) {
                column.classList.remove('bg-primary/5', 'border-2', 'border-dashed', 'border-primary');
            }
        });

        column.addEventListener('drop', async (e) => {
            e.preventDefault();
            column.classList.remove('bg-primary/5', 'border-2', 'border-dashed', 'border-primary');

            if (!draggedElement || !draggedTaskId) return;

            const newStatus = column.dataset.status;
            const oldColumn = draggedElement.closest('.kanban-column');
            const oldStatus = oldColumn?.dataset.status;
            
            // Remove empty state if exists
            const emptyState = column.querySelector('[data-empty-state]');
            if (emptyState) {
                emptyState.remove();
            }

            // Move card visually
            column.appendChild(draggedElement);
            updateCardProgress(draggedElement, newStatus);

            // Update counts
            updateColumnCounts();

            // Show old empty state if needed
            if (oldColumn && oldColumn.querySelectorAll('.kanban-card').length === 0) {
                let oldEmptyState = oldColumn.querySelector('[data-empty-state]');
                if (!oldEmptyState) {
                    oldEmptyState = document.createElement('div');
                    oldEmptyState.className = 'kanban-empty rounded-xl border border-dashed border-outline-variant/80 bg-surface-container-lowest/60 px-4 py-8 text-center font-body-sm text-body-sm text-on-surface-variant';
                    oldEmptyState.dataset.emptyState = '';
                    oldEmptyState.textContent = 'Tidak ada tugas di kolom ini.';
                    oldColumn.insertBefore(oldEmptyState, oldColumn.querySelector('.kanban-filter-empty'));
                }
                oldEmptyState.classList.remove('hidden');
            }

            filterCards();

            // Update status on server
            try {
                const response = await fetch(`/tasks/${draggedTaskId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                if (response.ok) {
                    const data = await response.json();
                    window.showToast(data.message || 'Status tugas berhasil diubah', 'success');
                    
                    // Update select dropdown
                    const select = draggedElement.querySelector('select[name="status"]');
                    if (select) {
                        select.value = newStatus;
                    }
                } else {
                    throw new Error('Failed to update status');
                }
            } catch (error) {
                console.error('Error updating task status:', error);
                window.showToast('Gagal mengubah status tugas', 'error');
                
                // Revert on error
                if (oldColumn) {
                    oldColumn.appendChild(draggedElement);
                    updateCardProgress(draggedElement, oldStatus);
                    filterCards();
                }
            }
        });
    });

    function updateColumnCounts() {
        document.querySelectorAll('.kanban-column').forEach(column => {
            const count = [...column.querySelectorAll('.kanban-card')].filter(card => !card.classList.contains('hidden')).length;
            const countBadge = column.parentElement.querySelector('.kanban-count');
            if (countBadge) {
                countBadge.textContent = count;
            }
        });
    }
});
