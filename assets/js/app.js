/**
 * Observatório Orionis — Interações e Validações em Vanilla JS
 */

document.addEventListener('DOMContentLoaded', () => {
    initSidebarToggle();
    initDeleteModal();
    initImagePreviewModal();
    initFileUploadPreviews();
    initFormValidations();
    initPdfExportSpinner();
    initAutoDismissAlerts();
});

/**
 * Controla a abertura e fechamento da sidebar responsiva no mobile.
 */
function initSidebarToggle() {
    const sidebar = document.getElementById('appSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const closeBtn = document.getElementById('sidebarCloseBtn');

    if (!sidebar || !backdrop) return;

    const closeSidebar = () => {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
        document.body.style.overflow = '';
    };

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.add('open');
            backdrop.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    backdrop.addEventListener('click', closeSidebar);
}

/**
 * Configura o modal reutilizável de confirmação de exclusão.
 */
function initDeleteModal() {
    const modalEl = document.getElementById('deleteConfirmModal');
    if (!modalEl) return;

    const form = document.getElementById('deleteConfirmForm');
    const nameSpan = document.getElementById('deleteItemName');
    const bsModal = new bootstrap.Modal(modalEl);

    document.querySelectorAll('[data-delete-url]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const url = btn.getAttribute('data-delete-url');
            const name = btn.getAttribute('data-delete-name') || 'este registro';

            if (form && url) {
                form.setAttribute('action', url);
            }
            if (nameSpan) {
                nameSpan.textContent = name;
            }
            bsModal.show();
        });
    });
}

/**
 * Abre imagens de registros de observação em modal ampliado.
 */
function initImagePreviewModal() {
    const modalEl = document.getElementById('imagePreviewModal');
    if (!modalEl) return;

    const imgEl = document.getElementById('imagePreviewTarget');
    const titleEl = document.getElementById('imagePreviewTitle');
    const bsModal = new bootstrap.Modal(modalEl);

    document.querySelectorAll('[data-preview-image]').forEach((el) => {
        el.addEventListener('click', () => {
            const src = el.getAttribute('data-preview-image');
            const title = el.getAttribute('data-preview-title') || 'Imagem da Observação';
            if (imgEl && src) {
                imgEl.setAttribute('src', src);
            }
            if (titleEl) {
                titleEl.textContent = title;
            }
            bsModal.show();
        });
    });
}

/**
 * Exibe pré-visualização instantânea ao selecionar foto/imagem no formulário.
 */
function initFileUploadPreviews() {
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const targetId = input.getAttribute('data-preview-target');
            const target = document.getElementById(targetId);
            const file = input.files && input.files[0];
            if (!file) return;

            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
                showClientToast('A imagem selecionada excede o limite de 5 MB.', 'danger');
                input.value = '';
                return;
            }

            if (target && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    target.src = e.target.result;
                    target.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    });
}

/**
 * Validação client-side padronizada com feedback Bootstrap e regras de intervalo de datas.
 */
function initFormValidations() {
    document.querySelectorAll('form.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            // Valida intervalo de datas se houver data_inicio e data_fim no formulário
            const startInput = form.querySelector('input[name="data_inicio"]');
            const endInput = form.querySelector('input[name="data_fim"]');
            if (startInput && endInput && startInput.value && endInput.value) {
                if (startInput.value > endInput.value) {
                    event.preventDefault();
                    event.stopPropagation();
                    showClientToast('A data inicial não pode ser posterior à data final.', 'warning');
                    return;
                }
            }

            // Valida confirmação de senha se aplicável
            const passInput = form.querySelector('input[name="nova_senha"]');
            const confirmInput = form.querySelector('input[name="confirmar_senha"]');
            if (passInput && confirmInput && passInput.value !== '') {
                if (passInput.value !== confirmInput.value) {
                    confirmInput.setCustomValidity('As senhas não conferem.');
                } else {
                    confirmInput.setCustomValidity('');
                }
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        });
    });
}

/**
 * Gerencia o spinner de carregamento durante a geração e download do PDF via fetch().
 */
function initPdfExportSpinner() {
    const btn = document.getElementById('btnGerarPdf');
    if (!btn) return;

    btn.addEventListener('click', async (event) => {
        event.preventDefault();

        const pdfUrl = btn.getAttribute('data-pdf-url');
        if (!pdfUrl) return;

        const defaultContent = btn.querySelector('.pdf-btn-default');
        const loadingContent = btn.querySelector('.pdf-btn-loading');

        btn.disabled = true;
        if (defaultContent) defaultContent.classList.add('d-none');
        if (loadingContent) loadingContent.classList.remove('d-none');

        try {
            const response = await fetch(pdfUrl, { credentials: 'same-origin' });
            if (!response.ok) {
                throw new Error('Falha ao gerar o relatório em PDF.');
            }

            const contentType = response.headers.get('Content-Type') || '';
            if (!contentType.includes('application/pdf')) {
                throw new Error('O servidor retornou uma resposta inesperada ao gerar o PDF.');
            }

            const blob = await response.blob();
            const disposition = response.headers.get('Content-Disposition') || '';
            const match = disposition.match(/filename="?([^"]+)"?/i);
            const filename = match ? match[1] : `diario_observacoes_${new Date().toISOString().slice(0, 10)}.pdf`;

            const blobUrl = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(blobUrl);

            showClientToast('Diário de Observações em PDF gerado com sucesso!', 'success');
        } catch (err) {
            showClientToast(err.message || 'Erro ao gerar o PDF.', 'danger');
        } finally {
            btn.disabled = false;
            if (defaultContent) defaultContent.classList.remove('d-none');
            if (loadingContent) loadingContent.classList.add('d-none');
        }
    });
}

/**
 * Fecha alertas flash informativos automaticamente após alguns segundos.
 */
function initAutoDismissAlerts() {
    document.querySelectorAll('.flash-container .alert').forEach((alertEl) => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
            if (bsAlert) bsAlert.close();
        }, 6500);
    });
}

/**
 * Exibe um toast dinâmico Dark Space no canto inferior direito.
 */
function showClientToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const iconMap = {
        success: 'bi-check-circle-fill text-success',
        danger: 'bi-exclamation-octagon-fill text-danger',
        warning: 'bi-exclamation-triangle-fill text-warning',
        info: 'bi-info-circle-fill text-info',
    };

    const toastEl = document.createElement('div');
    toastEl.className = 'toast align-items-center border-0 show mb-2';
    toastEl.style.backgroundColor = '#141A26';
    toastEl.style.border = '1px solid #1E293B';
    toastEl.style.color = '#F8FAFC';
    toastEl.setAttribute('role', 'alert');

    toastEl.innerHTML = `
        <div class="d-flex align-items-center p-3 gap-2">
            <i class="bi ${iconMap[type] || iconMap.info} fs-5"></i>
            <div class="toast-body p-0 flex-grow-1 small"></div>
            <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Fechar"></button>
        </div>
    `;
    toastEl.querySelector('.toast-body').textContent = message;

    container.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 4500 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}
