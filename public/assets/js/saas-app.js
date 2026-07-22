// SaaS Application JS Interactions & Custom File Upload Handler
document.addEventListener('DOMContentLoaded', () => {
    // Animate metric HP/EXP bars
    setTimeout(() => {
        const metricBars = document.querySelectorAll('.metric-bar-fill');
        metricBars.forEach(bar => {
            const targetFill = bar.getAttribute('data-fill') || '100%';
            bar.style.width = targetFill;
        });
    }, 150);

    // Import Modal Elements
    const btnOpen = document.getElementById('btnOpenImportModal');
    const btnClose = document.getElementById('btnCloseImportModal');
    const btnCancel = document.getElementById('btnCancelImport');
    const modalBackdrop = document.getElementById('importModalBackdrop');

    const openModal = () => modalBackdrop?.classList.add('open');
    const closeModal = () => modalBackdrop?.classList.remove('open');

    if (btnOpen) btnOpen.addEventListener('click', openModal);
    if (btnClose) btnClose.addEventListener('click', closeModal);
    if (btnCancel) btnCancel.addEventListener('click', closeModal);

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalBackdrop?.classList.contains('open')) {
            closeModal();
        }
    });

    // Dual Import Mode Tabs (File Upload vs Text Paste)
    const tabFileUpload = document.getElementById('tabFileUpload');
    const tabTextPaste = document.getElementById('tabTextPaste');
    const modeFileUpload = document.getElementById('modeFileUpload');
    const modeTextPaste = document.getElementById('modeTextPaste');

    if (tabFileUpload && tabTextPaste) {
        tabFileUpload.addEventListener('click', () => {
            tabFileUpload.className = 'saas-btn saas-btn-primary';
            tabTextPaste.className = 'saas-btn saas-btn-secondary';
            modeFileUpload.style.display = 'block';
            modeTextPaste.style.display = 'none';
        });

        tabTextPaste.addEventListener('click', () => {
            tabTextPaste.className = 'saas-btn saas-btn-primary';
            tabFileUpload.className = 'saas-btn saas-btn-secondary';
            modeFileUpload.style.display = 'none';
            modeTextPaste.style.display = 'block';
        });
    }

    // Custom File Dropzone Interactivity & Drag & Drop
    const jsonFileInput = document.getElementById('jsonFileInput');
    const dropzoneContainer = document.getElementById('dropzoneContainer');
    const fileSelectedInfo = document.getElementById('fileSelectedInfo');

    const updateFileInfo = (file) => {
        if (file) {
            const sizeKb = (file.size / 1024).toFixed(1);
            if (fileSelectedInfo) {
                fileSelectedInfo.innerHTML = `<strong style="color: var(--pk-green-hp);">✓ ARQUIVO SELECIONADO:</strong> ${file.name} (${sizeKb} KB)`;
            }
            dropzoneContainer?.classList.add('has-file');
        } else {
            if (fileSelectedInfo) {
                fileSelectedInfo.innerHTML = `Arraste e solte o arquivo .json aqui ou clique para procurar no seu computador`;
            }
            dropzoneContainer?.classList.remove('has-file');
        }
    };

    if (jsonFileInput) {
        jsonFileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            updateFileInfo(file);
        });
    }

    if (dropzoneContainer) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzoneContainer.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzoneContainer.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzoneContainer.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzoneContainer.classList.remove('dragover');
            }, false);
        });

        dropzoneContainer.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0 && jsonFileInput) {
                jsonFileInput.files = files;
                updateFileInfo(files[0]);
            }
        });
    }

    // AJAX Form Import Handler with Idempotency Notice
    const importForm = document.getElementById('importForm');
    const importAlertBox = document.getElementById('importAlertBox');
    const btnSubmitImport = document.getElementById('btnSubmitImport');

    if (importForm) {
        importForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(importForm);

            if (btnSubmitImport) btnSubmitImport.disabled = true;
            if (importAlertBox) {
                importAlertBox.style.display = 'none';
                importAlertBox.className = '';
            }

            try {
                const response = await fetch('/HuntAnalyzer/public/api/import.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (importAlertBox) {
                    importAlertBox.style.display = 'block';
                    importAlertBox.innerText = data.message || 'Processamento concluído.';

                    if (response.ok && data.success) {
                        importAlertBox.style.background = 'rgba(34, 197, 94, 0.2)';
                        importAlertBox.style.border = '1px solid var(--pk-green-hp)';
                        importAlertBox.style.color = 'var(--pk-green-hp)';
                        setTimeout(() => {
                            window.location.reload();
                        }, 1200);
                    } else if (response.status === 409 || data.duplicate) {
                        // IDEMPOTENCY WARNING: Duplicate Hunt detected
                        importAlertBox.style.background = 'rgba(251, 191, 36, 0.2)';
                        importAlertBox.style.border = '1px solid var(--pk-yellow-gold)';
                        importAlertBox.style.color = 'var(--pk-yellow-gold)';
                    } else {
                        importAlertBox.style.background = 'rgba(244, 63, 94, 0.2)';
                        importAlertBox.style.border = '1px solid var(--pk-red-waste)';
                        importAlertBox.style.color = 'var(--pk-red-waste)';
                    }
                }
            } catch (err) {
                if (importAlertBox) {
                    importAlertBox.style.display = 'block';
                    importAlertBox.style.background = 'rgba(244, 63, 94, 0.2)';
                    importAlertBox.style.border = '1px solid var(--pk-red-waste)';
                    importAlertBox.style.color = 'var(--pk-red-waste)';
                    importAlertBox.innerText = 'Erro ao se comunicar com o servidor: ' + err.message;
                }
            } finally {
                if (btnSubmitImport) btnSubmitImport.disabled = false;
            }
        });
    }

    // Real-time Loot Search Filter
    const searchInput = document.getElementById('lootSearchInput');
    const lootRows = document.querySelectorAll('.loot-row');

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            lootRows.forEach(row => {
                const nameEl = row.querySelector('.item-name');
                if (nameEl) {
                    const text = nameEl.textContent.toLowerCase();
                    row.style.display = text.includes(query) ? '' : 'none';
                }
            });
        });
    }

    console.log("HuntAnalyzer 2D C-Gear Dropzone Upload initialized.");
});
