(function () {
    const board = document.querySelector('[data-pm-kanban]');

    if (!board) {
        return;
    }

    let draggedCard = null;

    function csrf() {
        const param = document.querySelector('meta[name="csrf-param"]');
        const token = document.querySelector('meta[name="csrf-token"]');

        return {
            param: param ? param.content : '_csrf',
            token: token ? token.content : '',
        };
    }

    board.addEventListener('dragstart', function (event) {
        const card = event.target.closest('.pm-kanban-card');

        if (!card) {
            return;
        }

        draggedCard = card;
        card.classList.add('pm-dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', card.dataset.taskId);
    });

    board.addEventListener('dragend', function () {
        if (draggedCard) {
            draggedCard.classList.remove('pm-dragging');
        }

        document.querySelectorAll('.pm-drag-over').forEach(function (column) {
            column.classList.remove('pm-drag-over');
        });

        draggedCard = null;
    });

    board.addEventListener('dragover', function (event) {
        const column = event.target.closest('.pm-kanban-column');

        if (!column || !draggedCard) {
            return;
        }

        event.preventDefault();
        column.classList.add('pm-drag-over');
    });

    board.addEventListener('dragleave', function (event) {
        const column = event.target.closest('.pm-kanban-column');

        if (column && !column.contains(event.relatedTarget)) {
            column.classList.remove('pm-drag-over');
        }
    });

    board.addEventListener('drop', function (event) {
        const column = event.target.closest('.pm-kanban-column');

        if (!column || !draggedCard) {
            return;
        }

        event.preventDefault();
        column.classList.remove('pm-drag-over');

        const status = column.dataset.status;
        const zone = column.querySelector('.pm-kanban-dropzone');
        const currentColumn = draggedCard.closest('.pm-kanban-column');

        if (!status || !zone || currentColumn === column) {
            return;
        }

        zone.appendChild(draggedCard);

        const security = csrf();
        const formData = new FormData();
        formData.append('status', status);

        if (security.token) {
            formData.append(security.param, security.token);
        }

        fetch(draggedCard.dataset.updateUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('Status update failed');
            }

            return response.json();
        }).then(function () {
            updateCounts(board);
        }).catch(function () {
            currentColumn.querySelector('.pm-kanban-dropzone').appendChild(draggedCard);
            updateCounts(board);
            window.alert('Could not update task status.');
        });
    });

    function updateCounts(root) {
        root.querySelectorAll('.pm-kanban-column').forEach(function (column) {
            const counter = column.querySelector('.pm-kanban-column-head span');
            const count = column.querySelectorAll('.pm-kanban-card').length;

            if (counter) {
                counter.textContent = String(count);
            }
        });
    }
})();
