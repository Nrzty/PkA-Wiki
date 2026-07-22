<!-- Modal de Importação Idempotente com Custom File Dropzone -->
<div id="importModalBackdrop" class="saas-modal-backdrop">
    <div class="saas-modal" style="max-width: 650px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="20" height="20" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <h3 style="font-size: 15px; font-weight: 700; color: var(--saas-text-heading); font-family: var(--font-pixel-heading);">
                    IMPORTAR NOVA SESSÃO DE HUNT
                </h3>
            </div>
            <button id="btnCloseImportModal" style="background: none; border: none; color: var(--saas-text-muted); cursor: pointer; font-size: 24px;">
                &times;
            </button>
        </div>

        <!-- Mode Selector Tabs (Upload vs Text Paste) -->
        <div style="display: flex; gap: 8px; margin-bottom: 16px; border-bottom: 1px solid var(--pk-border-color); padding-bottom: 8px;">
            <button type="button" id="tabFileUpload" class="saas-btn saas-btn-primary" style="font-size: 10px; padding: 6px 12px;">
                📁 Arquivo JSON (.json)
            </button>
            <button type="button" id="tabTextPaste" class="saas-btn saas-btn-secondary" style="font-size: 10px; padding: 6px 12px;">
                📝 Copiar e Colar Texto
            </button>
        </div>

        <form id="importForm" enctype="multipart/form-data">
            <!-- Mode 1: Custom 2D File Dropzone -->
            <div id="modeFileUpload" style="display: block;">
                <!-- Native File Input (Hidden) -->
                <input type="file" id="jsonFileInput" name="json_file" accept=".json" style="display: none;">

                <!-- Styled Dropzone Label Trigger -->
                <label for="jsonFileInput" class="pk-file-dropzone" id="dropzoneContainer">
                    <svg width="32" height="32" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>

                    <div class="saas-btn saas-btn-secondary pk-file-dropzone-btn">
                        📁 SELECIONAR ARQUIVO .JSON
                    </div>

                    <div id="fileSelectedInfo" style="font-size: 11px; color: var(--pk-text-muted); font-family: var(--font-pixel-body);">
                        Arraste e solte o arquivo .json aqui ou clique para procurar no seu computador
                    </div>
                </label>
            </div>

            <!-- Mode 2: Text Paste -->
            <div id="modeTextPaste" style="display: none;">
                <label style="display: block; font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-text-muted); margin-bottom: 6px;">
                    COLE O CONTEÚDO BRUTO DO JSON:
                </label>
                <textarea id="rawContentInput" name="raw_content" class="saas-textarea" placeholder="Cole aqui o conteúdo do arquivo JSON da hunt..."></textarea>
            </div>

            <!-- Alert Notice Container -->
            <div id="importAlertBox" style="display: none; margin-bottom: 16px; padding: 10px 14px; border-radius: 4px; font-size: 12px; font-family: var(--font-pixel-body);"></div>

            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" id="btnCancelImport" class="saas-btn saas-btn-secondary">
                    Cancelar
                </button>
                <button type="submit" id="btnSubmitImport" class="saas-btn saas-btn-primary">
                    Processar e Salvar
                </button>
            </div>
        </form>
    </div>
</div>
