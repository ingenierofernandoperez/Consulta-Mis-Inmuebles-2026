@php
    $__cmiModalItems = collect();
    if (auth()->check() && \App\Models\SystemNotification::tablesReady()) {
        $__cmiModalRecipients = \App\Models\SystemNotification::pendingModalForUser(auth()->user());
        foreach ($__cmiModalRecipients as $__rec) {
            if (!$__rec->notification) continue;
            $__n = $__rec->notification;
            $__tm = $__n->typeMeta();
            $__pm = $__n->priorityMeta();
            $__cmiModalItems->push([
                'id' => $__n->id,
                'title' => $__n->title,
                'message' => $__n->message,
                'type_label' => $__tm['label'],
                'type_color' => $__tm['color'],
                'type_bg' => $__tm['bg'],
                'icon' => $__n->resolvedIcon(),
                'priority' => $__n->priority,
                'priority_label' => $__pm['label'],
                'sender' => optional($__n->sender)->fullname ?: 'Administración',
                'date' => $__n->created_at ? $__n->created_at->format('d/m/Y h:i A') : '',
                'action_label' => $__n->action_label,
                'action_url' => $__n->action_url,
                'require_confirm' => (bool) $__n->require_read_confirmation,
                'read_url' => route('backoffice.notification.read', $__n->id),
                'show_url' => route('backoffice.notification.show', $__n->id),
            ]);
        }
    }
@endphp

<script>
    window.cmiUpdateNotificationBadges = function (count) {
        var c = parseInt(count || 0, 10);
        var els = document.querySelectorAll('.cmi-notif-unread-badge');
        for (var i = 0; i < els.length; i++) {
            els[i].textContent = c;
            els[i].style.display = c > 0 ? '' : 'none';
        }
    };
</script>

@if($__cmiModalItems->isNotEmpty())
<style>
    .cmi-nm-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.66);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 100050;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
        font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }
    .cmi-nm-overlay.open {
        opacity: 1;
        visibility: visible;
    }
    .cmi-nm-dialog {
        width: 100%;
        max-width: 580px;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
        transform: translateY(18px) scale(0.97);
        transition: transform 0.25s ease;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }
    .cmi-nm-overlay.open .cmi-nm-dialog {
        transform: translateY(0) scale(1);
    }
    .cmi-nm-header {
        padding: 20px 24px;
        color: #ffffff;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
    }
    .cmi-nm-header-left {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        min-width: 0;
    }
    .cmi-nm-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.22);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 24px;
    }
    .cmi-nm-counter {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        border-radius: 99px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .cmi-nm-meta {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        opacity: 0.92;
        font-weight: 700;
    }
    .cmi-nm-title {
        margin: 4px 0 0 0;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.3;
        color: #ffffff !important;
        word-break: break-word;
    }
    .cmi-nm-sender {
        font-size: 12px;
        opacity: 0.88;
        margin-top: 5px;
    }
    .cmi-nm-body {
        padding: 22px 24px;
        overflow-y: auto;
        color: #1e293b;
        font-size: 14.5px;
        line-height: 1.65;
        background: #ffffff;
    }
    .cmi-nm-message-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px 18px;
        color: #1e293b;
        word-break: break-word;
    }
    .cmi-nm-action-wrap {
        margin-top: 14px;
    }
    .cmi-nm-action-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        color: #ffffff !important;
        transition: opacity 0.15s ease;
    }
    .cmi-nm-action-link:hover { opacity: 0.9; }
    .cmi-nm-ack-box {
        margin-top: 16px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        user-select: none;
    }
    .cmi-nm-ack-box input[type="checkbox"] {
        position: static !important;
        opacity: 1 !important;
        pointer-events: auto !important;
        width: 18px;
        height: 18px;
        margin: 0 !important;
        accent-color: #2e7d32;
        cursor: pointer;
        flex-shrink: 0;
    }
    .cmi-nm-ack-box span {
        font-size: 13px;
        font-weight: 600;
        color: #166534;
    }
    .cmi-nm-footer {
        padding: 14px 24px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .cmi-nm-nav {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .cmi-nm-btn {
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .cmi-nm-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
    .cmi-nm-btn-primary {
        background: #6EB04F;
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(110, 176, 79, 0.32);
    }
    .cmi-nm-btn-primary:hover:not(:disabled) {
        background: #5a963e;
        transform: translateY(-1px);
    }
    .cmi-nm-btn-ghost {
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .cmi-nm-btn-ghost:hover:not(:disabled) {
        background: #f1f5f9;
    }
</style>

<div id="cmi-login-notifications-modal"
     class="cmi-nm-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cmi-nm-title"
     data-items="{{ base64_encode(json_encode($__cmiModalItems->values()->all(), JSON_UNESCAPED_UNICODE)) }}"
     data-dismiss-url="{{ route('backoffice.notification.dismiss_modal') }}"
     data-csrf="{{ csrf_token() }}">
    <div class="cmi-nm-dialog">
        <div class="cmi-nm-header" id="cmi-nm-header">
            <div class="cmi-nm-header-left">
                <div class="cmi-nm-icon-box" id="cmi-nm-icon">🔔</div>
                <div style="min-width: 0;">
                    <div class="cmi-nm-meta" id="cmi-nm-meta"></div>
                    <h4 class="cmi-nm-title" id="cmi-nm-title"></h4>
                    <div class="cmi-nm-sender" id="cmi-nm-sender"></div>
                </div>
            </div>
            <div class="cmi-nm-counter" id="cmi-nm-counter">1 de 1</div>
        </div>

        <div class="cmi-nm-body">
            <div class="cmi-nm-message-box" id="cmi-nm-message"></div>

            <div class="cmi-nm-action-wrap" id="cmi-nm-action-wrap" style="display:none;">
                <a href="#" target="_blank" rel="noopener noreferrer" class="cmi-nm-action-link" id="cmi-nm-action-link">
                    <span id="cmi-nm-action-label"></span> ↗
                </a>
            </div>

            <label class="cmi-nm-ack-box" id="cmi-nm-ack-box">
                <input type="checkbox" id="cmi-nm-ack-check">
                <span>Confirmo que he leído y entendido esta notificación</span>
            </label>
        </div>

        <div class="cmi-nm-footer">
            <div class="cmi-nm-nav" id="cmi-nm-nav">
                <button type="button" class="cmi-nm-btn cmi-nm-btn-ghost" id="cmi-nm-prev">← Anterior</button>
                <button type="button" class="cmi-nm-btn cmi-nm-btn-ghost" id="cmi-nm-next">Siguiente →</button>
            </div>
            <div style="display: flex; align-items: center; gap: 8px; margin-left: auto;">
                <button type="button" class="cmi-nm-btn cmi-nm-btn-ghost" id="cmi-nm-later" style="display:none;">
                    Recordar luego
                </button>
                <button type="button" class="cmi-nm-btn cmi-nm-btn-primary" id="cmi-nm-confirm">
                    ✓ Confirmar lectura
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var overlay = document.getElementById('cmi-login-notifications-modal');
        if (!overlay) return;

        if (overlay.parentNode !== document.body) {
            document.body.appendChild(overlay);
        }

        var items = [];
        try {
            var b64 = overlay.getAttribute('data-items') || '';
            var bin = atob(b64);
            var bytes = new Uint8Array(bin.length);
            for (var i = 0; i < bin.length; i++) {
                bytes[i] = bin.charCodeAt(i);
            }
            var jsonStr = (typeof TextDecoder !== 'undefined')
                ? new TextDecoder('utf-8').decode(bytes)
                : decodeURIComponent(escape(bin));
            items = JSON.parse(jsonStr);
        } catch (e) {
            return;
        }

        if (!Array.isArray(items) || items.length === 0) return;

        var csrf = overlay.getAttribute('data-csrf') || '';
        var dismissUrl = overlay.getAttribute('data-dismiss-url') || '';
        var currentIndex = 0;

        var headerEl = document.getElementById('cmi-nm-header');
        var iconEl = document.getElementById('cmi-nm-icon');
        var metaEl = document.getElementById('cmi-nm-meta');
        var titleEl = document.getElementById('cmi-nm-title');
        var senderEl = document.getElementById('cmi-nm-sender');
        var counterEl = document.getElementById('cmi-nm-counter');
        var messageEl = document.getElementById('cmi-nm-message');
        var actionWrap = document.getElementById('cmi-nm-action-wrap');
        var actionLink = document.getElementById('cmi-nm-action-link');
        var actionLabel = document.getElementById('cmi-nm-action-label');
        var ackBox = document.getElementById('cmi-nm-ack-box');
        var ackCheck = document.getElementById('cmi-nm-ack-check');
        var navWrap = document.getElementById('cmi-nm-nav');
        var prevBtn = document.getElementById('cmi-nm-prev');
        var nextBtn = document.getElementById('cmi-nm-next');
        var laterBtn = document.getElementById('cmi-nm-later');
        var confirmBtn = document.getElementById('cmi-nm-confirm');

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        var emojiFallback = {
            info: 'ℹ️',
            campaign: '📢',
            check_circle: '✅',
            warning: '⚠️',
            priority_high: '🚨',
            notifications: '🔔'
        };

        function hasMaterialIcons() {
            return !!document.querySelector('link[href*="Material+Icons"]');
        }

        function renderCurrent() {
            if (items.length === 0) {
                closeModal();
                return;
            }
            if (currentIndex >= items.length) {
                currentIndex = items.length - 1;
            }
            var item = items[currentIndex];

            headerEl.style.background = 'linear-gradient(135deg, ' + item.type_color + ', #1e293b)';
            if (hasMaterialIcons()) {
                iconEl.innerHTML = '<i class="material-icons" style="color:#fff;font-size:26px;">' + escapeHtml(item.icon) + '</i>';
            } else {
                iconEl.textContent = emojiFallback[item.icon] || '🔔';
            }

            metaEl.textContent = item.type_label + ' · Prioridad ' + item.priority_label + (item.require_confirm ? ' · Lectura obligatoria' : '');
            titleEl.textContent = item.title;
            senderEl.textContent = 'De: ' + item.sender + (item.date ? ' · ' + item.date : '');
            counterEl.textContent = (currentIndex + 1) + ' de ' + items.length;
            messageEl.innerHTML = escapeHtml(item.message).replace(/\n/g, '<br>');

            if (item.action_url) {
                actionLink.setAttribute('href', item.action_url);
                actionLink.style.background = item.type_color;
                actionLabel.textContent = item.action_label || 'Abrir enlace';
                actionWrap.style.display = 'block';
            } else {
                actionWrap.style.display = 'none';
            }

            navWrap.style.display = items.length > 1 ? 'flex' : 'none';
            prevBtn.disabled = currentIndex === 0;
            nextBtn.disabled = currentIndex === items.length - 1;

            if (item.require_confirm) {
                ackBox.style.display = 'flex';
                ackCheck.checked = false;
                confirmBtn.disabled = true;
                laterBtn.style.display = 'none';
            } else {
                ackBox.style.display = 'none';
                ackCheck.checked = true;
                confirmBtn.disabled = false;
                laterBtn.style.display = 'inline-flex';
            }

            confirmBtn.innerHTML = '✓ Confirmar lectura';
        }

        function openModal() {
            renderCurrent();
            overlay.classList.add('open');
        }

        function closeModal() {
            overlay.classList.remove('open');
        }

        ackCheck.addEventListener('change', function () {
            confirmBtn.disabled = !ackCheck.checked;
        });

        prevBtn.addEventListener('click', function () {
            if (currentIndex > 0) {
                currentIndex--;
                renderCurrent();
            }
        });

        nextBtn.addEventListener('click', function () {
            if (currentIndex < items.length - 1) {
                currentIndex++;
                renderCurrent();
            }
        });

        confirmBtn.addEventListener('click', function () {
            var item = items[currentIndex];
            if (!item) return;

            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Confirmando...';

            fetch(item.read_url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(function (r) { return r.json(); })
            .then(function (resp) {
                if (resp && resp.success) {
                    if (typeof window.cmiUpdateNotificationBadges === 'function') {
                        window.cmiUpdateNotificationBadges(resp.unread_count);
                    }
                    // Actualiza tarjeta del dashboard si está presente
                    var dashRow = document.getElementById('dash-notif-item-' + item.id);
                    if (dashRow) {
                        dashRow.classList.remove('unread');
                        dashRow.classList.add('read');
                        var btn = dashRow.querySelector('.btn-dash-confirm-read');
                        if (btn) btn.remove();
                        var st = dashRow.querySelector('.dash-notif-status');
                        if (st) {
                            st.style.background = '#dcfce7';
                            st.style.color = '#15803d';
                            st.textContent = '✓ Confirmada';
                        }
                    }

                    items.splice(currentIndex, 1);
                    if (items.length === 0) {
                        closeModal();
                    } else {
                        if (currentIndex >= items.length) currentIndex = items.length - 1;
                        renderCurrent();
                    }
                } else {
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = '✓ Confirmar lectura';
                }
            })
            .catch(function () {
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = '✓ Confirmar lectura';
            });
        });

        laterBtn.addEventListener('click', function () {
            fetch(dismissUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            }).finally(function () {
                closeModal();
            });
        });

        // Permite abrir manualmente desde el Dashboard si el usuario hace clic en "Ver pendientes en modal"
        window.cmiOpenLoginNotificationsModal = function () {
            if (items.length > 0) openModal();
        };

        setTimeout(openModal, 450);
    })();
</script>
@endif
