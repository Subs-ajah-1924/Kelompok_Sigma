// Kanban Drag & Drop
document.addEventListener('DOMContentLoaded', () => {
    const kanbanBoard = document.getElementById('kanban-board');
    if (!kanbanBoard) return;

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
            
            // Remove empty state if exists
            const emptyState = column.querySelector('.kanban-empty');
            if (emptyState) {
                emptyState.remove();
            }

            // Move card visually
            column.appendChild(draggedElement);

            // Update counts
            updateColumnCounts();

            // Show old empty state if needed
            if (oldColumn && oldColumn.querySelectorAll('.kanban-card').length === 0) {
                oldColumn.innerHTML = '<div class="kanban-empty rounded-xl border border-dashed border-outline-variant p-6 text-center text-on-surface-variant font-body-sm text-body-sm">Tidak ada tugas.</div>';
            }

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
                    updateColumnCounts();
                }
            }
        });
    });

    function updateColumnCounts() {
        document.querySelectorAll('.kanban-column').forEach(column => {
            const count = column.querySelectorAll('.kanban-card').length;
            const countBadge = column.parentElement.querySelector('.kanban-count');
            if (countBadge) {
                countBadge.textContent = count;
            }
        });
    }
});
