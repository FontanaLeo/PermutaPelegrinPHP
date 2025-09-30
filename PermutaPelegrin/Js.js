$(document).ready(function() {
            // 1. Lógica para MARCAR/DESMARCAR TAREFA (AJAX)
            $(document).on('click', '.btn-toggle', function() {
                const button = $(this);
                const taskId = button.data('id');
                // O status que será enviado é o inverso do status atual do item de lista
                const newStatus = button.data('status');
                const listItem = button.closest('.list-group-item');

                $.ajax({
                    url: 'api.php', // Ponto de acesso à API
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'toggle_status',
                        id: taskId,
                        status: newStatus
                    }),
                    success: function(response) {
                        if (response.success) {
                            // Atualiza a aparência na interface
                            if (newStatus == '1') {
                                listItem.addClass('todo-concluida');
                                button.removeClass('btn-outline-secondary').addClass('btn-success').text('Concluída');
                                button.data('status', '0'); // Novo status para desmarcar
                            } else {
                                listItem.removeClass('todo-concluida');
                                button.removeClass('btn-success').addClass('btn-outline-secondary').text('Marcar');
                                button.data('status', '1'); // Novo status para marcar
                            }
                            // Opcional: Reordenar a lista após a atualização
                            reorderList();
                        } else {
                            alert('Erro ao atualizar status: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Erro na comunicação com o servidor.');
                    }
                });
            });

            // 2. Lógica para EXCLUIR TAREFA (AJAX)
            $(document).on('click', '.btn-excluir', function() {
                if (!confirm('Tem certeza que deseja excluir esta tarefa?')) {
                    return;
                }

                const button = $(this);
                const taskId = button.data('id');
                const listItem = button.closest('.list-group-item');

                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        action: 'delete_task',
                        id: taskId
                    }),
                    success: function(response) {
                        if (response.success) {
                            // Remove o item da lista
                            listItem.fadeOut(300, function() {
                                $(this).remove();
                            });
                        } else {
                            alert('Erro ao excluir tarefa: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Erro na comunicação com o servidor.');
                    }
                });
            });
            
            // Função para reordenar a lista (simula a ordem do PHP, concluídas por último)
            function reorderList() {
                const $list = $('#lista-tarefas');
                const $items = $list.children('li');

                $items.sort(function(a, b) {
                    const aConcluida = $(a).hasClass('todo-concluida');
                    const bConcluida = $(b).hasClass('todo-concluida');

                    if (aConcluida === bConcluida) {
                        return 0; // Mantém a ordem se ambos tiverem o mesmo status
                    }
                    if (aConcluida && !bConcluida) {
                        return 1; // Coloca 'a' (concluída) depois de 'b' (pendente)
                    }
                    if (!aConcluida && bConcluida) {
                        return -1; // Coloca 'a' (pendente) antes de 'b' (concluída)
                    }
                }).appendTo($list);
            }
    });