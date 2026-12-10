<script>
    (function () {
        var totalActiveUsers = {{ (int) ($totalActiveUsers ?? 0) }};
        var priorityLabels = {
            low: 'Baja',
            normal: 'Normal',
            high: 'Alta',
            urgent: 'Urgente'
        };

        function escapeHtml(text) {
            return String(text || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function updateTypePreview() {
            var $sel = $('.nf-type-option.selected');
            var color = $sel.data('color') || '#1976d2';
            var icon = $sel.data('icon') || 'notifications';
            var label = $sel.data('label') || 'Informativa';
            var prio = $('#nf_priority').val() || 'normal';

            $('#preview-header').css('background', color);
            $('#preview-icon').text(icon);
            $('#preview-type-badge').text(label + ' · Prioridad ' + (priorityLabels[prio] || 'Normal'));
        }

        function updateTextPreview() {
            var title = ($('#nf_title').val() || '').trim();
            var msg = ($('#nf_message').val() || '').trim();
            var actLabel = ($('#nf_action_label').val() || '').trim();

            $('#preview-title').text(title || 'Título de la notificación');
            $('#preview-body').html(
                msg
                    ? escapeHtml(msg).replace(/\n/g, '<br>')
                    : 'Aquí verás cómo aparecerá tu mensaje al usuario cuando inicie sesión o ingrese al panel de administración.'
            );

            if (actLabel) {
                $('#preview-action-text').text(actLabel);
                $('#preview-action-btn').show();
            } else {
                $('#preview-action-btn').hide();
            }

            if ($('#nf_require_confirm').is(':checked')) {
                $('#preview-later-btn').hide();
            } else {
                $('#preview-later-btn').show();
            }
        }

        function updateReachSummary() {
            var mode = $('#nf_target_type').val();
            var text = '';
            if (mode === 'all') {
                text = 'Masivo: ' + totalActiveUsers + ' usuario(s) activo(s) de todos los roles.';
            } else if (mode === 'roles') {
                var checkedRoles = $('.nf-role-checkbox:checked');
                var roleCount = checkedRoles.length;
                if (roleCount === 0) {
                    text = 'Ningún rol seleccionado aún.';
                } else {
                    var sumUsers = 0;
                    checkedRoles.each(function () {
                        sumUsers += parseInt($(this).data('count') || 0, 10);
                    });
                    text = roleCount + ' rol(es) seleccionado(s) (~' + sumUsers + ' asignación(es) por rol).';
                }
            } else {
                var selUsers = $('.nf-user-checkbox:checked').length;
                $('#nf-selected-users-badge').text(selUsers + ' sel.');
                text = selUsers === 0
                    ? 'Ningún usuario específico seleccionado aún.'
                    : selUsers + ' usuario(s) / agente(s) específico(s) seleccionado(s).';
            }
            $('#preview-reach-summary').text(text);
        }

        function filterUsers() {
            var q = ($('#nf-user-search').val() || '').toLowerCase().trim();
            var roleFilter = $('#nf-user-role-filter').val() || '';

            $('#nf-user-list .nf-user-row').each(function () {
                var $row = $(this);
                var haystack = String($row.data('search') || '');
                var rolesStr = String($row.data('roles') || '');
                var rolesArr = rolesStr ? rolesStr.split(',') : [];

                var matchesText = !q || haystack.indexOf(q) !== -1;
                var matchesRole = !roleFilter || rolesArr.indexOf(String(roleFilter)) !== -1;

                $row.toggle(matchesText && matchesRole);
            });
        }

        $(document).ready(function () {
            // Selector de tipo
            $('.nf-type-option').on('click', function () {
                $('.nf-type-option').removeClass('selected');
                $(this).addClass('selected');
                $('#nf_type').val($(this).data('type'));
                updateTypePreview();
            });

            // Selector de modo destinatarios
            $('.nf-target-card').on('click', function () {
                var target = $(this).data('target');
                $('.nf-target-card').removeClass('selected');
                $(this).addClass('selected');
                $('#nf_target_type').val(target);

                $('#panel-target-all').toggle(target === 'all');
                $('#panel-target-roles').toggle(target === 'roles');
                $('#panel-target-users').toggle(target === 'users');
                updateReachSummary();
            });

            // Controles de roles
            $('#btn-select-all-roles').on('click', function () {
                $('.nf-role-checkbox').prop('checked', true);
                updateReachSummary();
            });
            $('#btn-clear-roles').on('click', function () {
                $('.nf-role-checkbox').prop('checked', false);
                updateReachSummary();
            });
            $('.nf-role-checkbox').on('change', updateReachSummary);

            // Controles de usuarios específicos
            $('#nf-user-search').on('input', filterUsers);
            $('#nf-user-role-filter').on('change', filterUsers);
            $('#btn-select-visible-users').on('click', function () {
                $('#nf-user-list .nf-user-row:visible .nf-user-checkbox').prop('checked', true);
                updateReachSummary();
            });
            $('#btn-clear-users').on('click', function () {
                $('.nf-user-checkbox').prop('checked', false);
                updateReachSummary();
            });
            $('.nf-user-checkbox').on('change', updateReachSummary);

            // Vista previa en vivo
            $('#nf_title, #nf_message, #nf_action_label').on('input', updateTextPreview);
            $('#nf_priority').on('change', updateTypePreview);
            $('#nf_require_confirm').on('change', updateTextPreview);

            // Validación amistosa antes de enviar
            $('#notification-form').on('submit', function (e) {
                var mode = $('#nf_target_type').val();
                if (mode === 'roles' && $('.nf-role-checkbox:checked').length === 0) {
                    e.preventDefault();
                    Swal.fire('Selecciona al menos un rol', 'Debes marcar al menos un rol destinatario.', 'warning');
                    return false;
                }
                if (mode === 'users' && $('.nf-user-checkbox:checked').length === 0) {
                    e.preventDefault();
                    Swal.fire('Selecciona destinatarios', 'Debes seleccionar al menos un usuario o agente específico.', 'warning');
                    return false;
                }
            });

            updateTypePreview();
            updateTextPreview();
            updateReachSummary();
        });
    })();
</script>
