/* ==========================================================================
   RITWIK SACHDEVA — ADMIN SHELL, NAVIGATION, RTE & UI HELPERS (PHP + MySQL)
   ========================================================================== */

window.AdminUI = (function () {
  const ICONS = {
    dashboard: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>',
    file: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
    plus: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>',
    edit: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
    tag: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
    briefcase: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
    image: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
    search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
    link: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
    mail: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    eye: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
    calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    trash: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
    user: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    settings: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
    logout: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
    external: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>',
    rteHeading: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4v16"/><path d="M18 4v16"/><path d="M6 12h12"/></svg>',
    rteSubheading: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5v14"/><path d="M13 5v14"/><path d="M4 12h9"/><path d="M17 10a2.5 2.5 0 0 1 4 2c0 1.4-1.5 2-2.5 2 1.2 0 2.5.8 2.5 2.2A2.5 2.5 0 0 1 17 18"/></svg>',
    rteParagraph: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 4v16"/><path d="M17 4v16"/><path d="M19 4H9.5a4.5 4.5 0 0 0 0 9H13"/></svg>',
    rteBold: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg>',
    rteItalic: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg>',
    rteUnderline: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4v7a6 6 0 0 0 12 0V4"/><line x1="4" y1="20" x2="20" y2="20"/></svg>',
    rteUl: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4.5" cy="6" r="1" fill="currentColor"/><circle cx="4.5" cy="12" r="1" fill="currentColor"/><circle cx="4.5" cy="18" r="1" fill="currentColor"/></svg>',
    rteOl: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>',
    rteTable: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="10" y1="4" x2="10" y2="20"/><line x1="16" y1="4" x2="16" y2="20"/></svg>',
    rteUndo: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13"/></svg>',
    rteRedo: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"/></svg>'
  };

  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function statusBadge(status) {
    const s = String(status || 'Draft');
    const norm = s.toLowerCase().replace(/[^a-z]/g, '');
    let cls = 'status-draft';
    if (norm === 'published' || norm === 'resolved' || norm === 'converted' || norm === 'active') cls = 'status-published';
    else if (norm === 'scheduled' || norm === 'new' || norm === 'qualified') cls = 'status-scheduled';
    else if (norm === 'closed' || norm === 'trash') cls = 'status-trash';
    return `<span class="status-pill ${cls}">${esc(s)}</span>`;
  }

  function ensureToastStack() {
    let stack = document.getElementById('admin-toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'admin-toast-stack';
      stack.className = 'toast-stack';
      document.body.appendChild(stack);
    }
    return stack;
  }

  function toast(message, kind) {
    const stack = ensureToastStack();
    const item = document.createElement('div');
    item.className = 'admin-toast' + (kind === 'error' ? ' is-error' : kind === 'warn' ? ' is-warn' : '');
    item.textContent = message;
    stack.appendChild(item);
    window.setTimeout(() => item.remove(), 3400);
  }

  function ensureModal() {
    let backdrop = document.getElementById('admin-modal-backdrop');
    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.id = 'admin-modal-backdrop';
      backdrop.className = 'admin-modal-backdrop';
      backdrop.innerHTML = `
        <div class="admin-modal" role="dialog" aria-modal="true" aria-labelledby="admin-modal-title">
          <div class="admin-modal-head">
            <h3 id="admin-modal-title"></h3>
            <button type="button" class="btn btn-secondary btn-sm" id="admin-modal-close">Close</button>
          </div>
          <div id="admin-modal-body"></div>
          <div id="admin-modal-footer" class="btn-group" style="margin-top:16px;justify-content:flex-end;"></div>
        </div>
      `;
      document.body.appendChild(backdrop);
      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal();
      });
      document.getElementById('admin-modal-close').addEventListener('click', closeModal);
    }
    return backdrop;
  }

  function openModal(title, bodyHtml, footerHtml) {
    const backdrop = ensureModal();
    document.getElementById('admin-modal-title').textContent = title;
    document.getElementById('admin-modal-body').innerHTML = bodyHtml;
    document.getElementById('admin-modal-footer').innerHTML = footerHtml || '';
    backdrop.classList.add('is-open');
  }

  function closeModal() {
    const backdrop = document.getElementById('admin-modal-backdrop');
    if (backdrop) backdrop.classList.remove('is-open');
  }

  function confirmAction(title, message, confirmLabel, onConfirm) {
    openModal(
      title,
      `<p style="margin:0;color:var(--ad-text-muted);">${esc(message)}</p>`,
      `<button type="button" class="btn btn-secondary btn-sm" id="modal-cancel-btn">Cancel</button>
       <button type="button" class="btn btn-danger btn-sm" id="modal-confirm-btn">${esc(confirmLabel || 'Confirm')}</button>`
    );
    document.getElementById('modal-cancel-btn').addEventListener('click', closeModal);
    document.getElementById('modal-confirm-btn').addEventListener('click', () => {
      closeModal();
      if (typeof onConfirm === 'function') onConfirm();
    });
  }

  async function openMediaPicker(onSelect) {
    openModal('Select Image from Media Library', '<p style="color:var(--ad-text-muted);">Loading media library...</p>', '');
    try {
      const data = await window.AdminApi.get('api/media.php');
      const media = data.items || [];
      const cards = media.map((m) => `
        <button type="button" class="media-card" data-media-pick="${esc(m.file_path)}" data-media-alt="${esc(m.alt_text || m.filename)}" style="text-align:left;cursor:pointer;">
          <div class="media-thumb-box"><img src="${esc(window.AdminApi.resolveUrl(m.file_path))}" alt="${esc(m.alt_text || m.filename)}"></div>
          <div class="media-card-body">
            <div class="media-filename">${esc(m.original_name || m.filename)}</div>
            <div class="media-meta">${esc(m.file_ext)}${m.width ? ` • ${m.width}x${m.height}` : ''}</div>
          </div>
        </button>
      `).join('');

      openModal(
        'Select Image from Media Library',
        `<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;">${cards || '<p>No images in Media Library yet.</p>'}</div>`,
        `<button type="button" class="btn btn-secondary btn-sm" id="picker-cancel-btn">Cancel</button>`
      );
      document.getElementById('picker-cancel-btn').addEventListener('click', closeModal);
      document.querySelectorAll('[data-media-pick]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const url = btn.getAttribute('data-media-pick');
          const alt = btn.getAttribute('data-media-alt');
          closeModal();
          if (typeof onSelect === 'function') onSelect(url, alt);
        });
      });
    } catch (err) {
      closeModal();
      toast(err.message || 'Could not load media library.', 'error');
    }
  }

  function initRichEditor(mountEl, initialHtml, small) {
    if (!mountEl) return null;
    mountEl.innerHTML = `
      <div class="rte-wrap">
        <div class="rte-toolbar" role="toolbar" aria-label="Formatting toolbar">
          <button type="button" class="rte-btn" data-cmd="formatBlock" data-val="H2" data-tooltip="Heading" title="Heading" aria-label="Heading">${ICONS.rteHeading}</button>
          <button type="button" class="rte-btn" data-cmd="formatBlock" data-val="H3" data-tooltip="Subheading" title="Subheading" aria-label="Subheading">${ICONS.rteSubheading}</button>
          <button type="button" class="rte-btn" data-cmd="formatBlock" data-val="P" data-tooltip="Paragraph" title="Paragraph" aria-label="Paragraph">${ICONS.rteParagraph}</button>
          <span class="rte-divider" aria-hidden="true"></span>
          <button type="button" class="rte-btn" data-cmd="bold" data-tooltip="Bold" title="Bold" aria-label="Bold">${ICONS.rteBold}</button>
          <button type="button" class="rte-btn" data-cmd="italic" data-tooltip="Italic" title="Italic" aria-label="Italic">${ICONS.rteItalic}</button>
          <button type="button" class="rte-btn" data-cmd="underline" data-tooltip="Underline" title="Underline" aria-label="Underline">${ICONS.rteUnderline}</button>
          <span class="rte-divider" aria-hidden="true"></span>
          <button type="button" class="rte-btn" data-cmd="insertUnorderedList" data-tooltip="Bullet List" title="Bullet List" aria-label="Bullet List">${ICONS.rteUl}</button>
          <button type="button" class="rte-btn" data-cmd="insertOrderedList" data-tooltip="Numbered List" title="Numbered List" aria-label="Numbered List">${ICONS.rteOl}</button>
          <span class="rte-divider" aria-hidden="true"></span>
          <button type="button" class="rte-btn" data-action="link" data-tooltip="Insert Link" title="Insert Link" aria-label="Insert Link">${ICONS.link}</button>
          <button type="button" class="rte-btn" data-action="image" data-tooltip="Insert Image" title="Insert Image" aria-label="Insert Image">${ICONS.image}</button>
          <button type="button" class="rte-btn" data-action="table" data-tooltip="Insert Table" title="Insert Table" aria-label="Insert Table">${ICONS.rteTable}</button>
          <span class="rte-divider" aria-hidden="true"></span>
          <button type="button" class="rte-btn" data-cmd="undo" data-tooltip="Undo" title="Undo" aria-label="Undo">${ICONS.rteUndo}</button>
          <button type="button" class="rte-btn" data-cmd="redo" data-tooltip="Redo" title="Redo" aria-label="Redo">${ICONS.rteRedo}</button>
        </div>
        <div class="rte-editor ${small ? 'rte-sm' : ''}" contenteditable="true"></div>
      </div>
    `;
    const editor = mountEl.querySelector('.rte-editor');
    editor.innerHTML = initialHtml || '<p></p>';
    let savedRange = null;

    const saveSelection = () => {
      const sel = window.getSelection();
      if (sel && sel.rangeCount > 0 && editor.contains(sel.anchorNode)) {
        savedRange = sel.getRangeAt(0).cloneRange();
      }
    };

    const restoreSelection = () => {
      editor.focus();
      if (savedRange) {
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(savedRange);
      }
    };

    editor.addEventListener('mouseup', saveSelection);
    editor.addEventListener('keyup', saveSelection);

    mountEl.querySelectorAll('.rte-btn').forEach((btn) => {
      btn.addEventListener('mousedown', (e) => {
        saveSelection();
        e.preventDefault();
      });
      btn.addEventListener('click', () => {
        const cmd = btn.getAttribute('data-cmd');
        const val = btn.getAttribute('data-val');
        const action = btn.getAttribute('data-action');
        if (cmd) {
          editor.focus();
          document.execCommand(cmd, false, val || null);
        } else if (action === 'link') {
          openModal(
            'Insert Link',
            `<div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="rte-link-url">URL *</label>
              <input type="url" id="rte-link-url" class="form-control" value="https://" placeholder="https://ritwiksachdeva.in/...">
            </div>`,
            `<button type="button" class="btn btn-secondary btn-sm" id="rte-link-cancel">Cancel</button>
             <button type="button" class="btn btn-primary btn-sm" id="rte-link-confirm">Insert Link</button>`
          );
          document.getElementById('rte-link-cancel').addEventListener('click', closeModal);
          document.getElementById('rte-link-confirm').addEventListener('click', () => {
            const href = document.getElementById('rte-link-url').value.trim();
            if (!href) { toast('Please enter a valid URL.', 'error'); return; }
            closeModal();
            restoreSelection();
            document.execCommand('createLink', false, href);
          });
        } else if (action === 'image') {
          openMediaPicker((url, alt) => {
            restoreSelection();
            const imgSrc = window.AdminApi.normalizeStorePath(url);
            document.execCommand('insertHTML', false, `<img src="${esc(imgSrc)}" alt="${esc(alt)}">`);
          });
        } else if (action === 'table') {
          openModal(
            'Insert Table',
            `<div class="grid-2">
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="rte-table-rows">Number of rows *</label>
                <input type="number" id="rte-table-rows" class="form-control" min="1" max="20" value="3" required>
              </div>
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="rte-table-cols">Number of columns *</label>
                <input type="number" id="rte-table-cols" class="form-control" min="1" max="10" value="3" required>
              </div>
            </div>`,
            `<button type="button" class="btn btn-secondary btn-sm" id="rte-tbl-cancel">Cancel</button>
             <button type="button" class="btn btn-primary btn-sm" id="rte-tbl-insert">Insert Table</button>`
          );
          document.getElementById('rte-tbl-cancel').addEventListener('click', closeModal);
          document.getElementById('rte-tbl-insert').addEventListener('click', () => {
            const rows = parseInt(document.getElementById('rte-table-rows').value, 10);
            const cols = parseInt(document.getElementById('rte-table-cols').value, 10);
            if (!rows || rows < 1 || rows > 20 || !cols || cols < 1 || cols > 10) {
              toast('Enter rows (1-20) and columns (1-10).', 'error');
              return;
            }
            let headCells = '';
            for (let c = 1; c <= cols; c++) headCells += `<th>Header ${c}</th>`;
            let bodyRows = '';
            for (let r = 1; r <= rows; r++) {
              let rowCells = '';
              for (let c = 1; c <= cols; c++) rowCells += `<td>Cell ${r}.${c}</td>`;
              bodyRows += `<tr>${rowCells}</tr>`;
            }
            const tableHtml = `<table><thead><tr>${headCells}</tr></thead><tbody>${bodyRows}</tbody></table><p></p>`;
            closeModal();
            restoreSelection();
            document.execCommand('insertHTML', false, tableHtml);
            toast(`Inserted ${rows} x ${cols} editable table.`);
          });
        }
      });
    });

    return {
      getHtml: () => editor.innerHTML,
      setHtml: (html) => { editor.innerHTML = html || '<p></p>'; }
    };
  }

  function initFaqBuilder(listEl, addBtnEl, initialFaqs) {
    let faqs = Array.isArray(initialFaqs) ? JSON.parse(JSON.stringify(initialFaqs)) : [];

    function render() {
      if (!faqs.length) {
        listEl.innerHTML = '<p style="font-size:0.84rem;color:var(--ad-text-muted);margin:0;">No FAQs added yet. Click "+ Add FAQ" to include a question and answer.</p>';
        return;
      }
      listEl.innerHTML = faqs.map((faq, idx) => `
        <div class="faq-builder-item" data-faq-index="${idx}">
          <div class="faq-builder-head">
            <span>FAQ #${idx + 1}</span>
            <button type="button" class="btn btn-danger btn-sm" data-faq-remove="${idx}">Remove</button>
          </div>
          <div class="form-group" style="margin-bottom:8px;">
            <input type="text" class="form-control" placeholder="Question" value="${esc(faq.q)}" data-faq-q="${idx}">
          </div>
          <textarea class="form-textarea" style="min-height:66px;" placeholder="Answer" data-faq-a="${idx}">${esc(faq.a)}</textarea>
        </div>
      `).join('');

      listEl.querySelectorAll('[data-faq-q]').forEach((inp) => {
        inp.addEventListener('input', () => { faqs[Number(inp.getAttribute('data-faq-q'))].q = inp.value; });
      });
      listEl.querySelectorAll('[data-faq-a]').forEach((ta) => {
        ta.addEventListener('input', () => { faqs[Number(ta.getAttribute('data-faq-a'))].a = ta.value; });
      });
      listEl.querySelectorAll('[data-faq-remove]').forEach((btn) => {
        btn.addEventListener('click', () => { faqs.splice(Number(btn.getAttribute('data-faq-remove')), 1); render(); });
      });
    }

    if (addBtnEl) {
      addBtnEl.addEventListener('click', () => { faqs.push({ q: '', a: '' }); render(); });
    }
    render();
    return {
      getFaqs: () => faqs.filter((f) => f.q.trim() || f.a.trim()),
      setFaqs: (next) => { faqs = JSON.parse(JSON.stringify(next || [])); render(); }
    };
  }

  function renderShell(pageKey, pageTitle, pageSubtitle) {
    const mount = document.getElementById('admin-app');
    if (!mount) return;
    const innerContent = mount.innerHTML;

    const boot = window.AdminApi.getBoot();
    const user = boot.user || {};
    const counts = boot.counts || {};
    const enquiriesCount = Number(counts.newEnquiries || 0);
    const trashCount = Number(counts.trash || 0);
    const activeNavKey = pageKey === 'edit-blog' ? 'blogs' : (pageKey === 'edit-case-study' ? 'case-studies' : pageKey);

    const navGroups = [
      {
        label: 'Overview',
        items: [
          { key: 'dashboard', href: 'dashboard.php', label: 'Dashboard', icon: 'dashboard' }
        ]
      },
      {
        label: 'Blog Management',
        items: [
          { key: 'blogs', href: 'blogs.php', label: 'All Blogs', icon: 'file' },
          { key: 'add-blog', href: 'add-blog.php', label: 'Add New Blog', icon: 'plus' },
          { key: 'blog-categories', href: 'blog-categories.php', label: 'Blog Categories', icon: 'tag' }
        ]
      },
      {
        label: 'Case Studies',
        items: [
          { key: 'case-studies', href: 'case-studies.php', label: 'All Case Studies', icon: 'briefcase' },
          { key: 'add-case-study', href: 'add-case-study.php', label: 'Add New Case Study', icon: 'plus' },
          { key: 'edit-case-study', href: 'edit-case-study.php', label: 'Edit Case Study', icon: 'edit' }
        ]
      },
      {
        label: 'Growth & Assets',
        items: [
          { key: 'media-library', href: 'media-library.php', label: 'Media Library', icon: 'image' },
          { key: 'seo-management', href: 'seo-management.php', label: 'SEO Management', icon: 'search' },
          { key: 'internal-linking', href: 'internal-linking.php', label: 'Internal Linking', icon: 'link' }
        ]
      },
      {
        label: 'Operations',
        items: [
          { key: 'enquiries', href: 'enquiries.php', label: 'Enquiries', icon: 'mail', badge: enquiriesCount },
          { key: 'content-preview', href: 'content-preview.php', label: 'Content Preview', icon: 'eye' },
          { key: 'scheduled-content', href: 'scheduled-content.php', label: 'Scheduled Content', icon: 'calendar' },
          { key: 'trash', href: 'trash.php', label: 'Recently Deleted', icon: 'trash', badge: trashCount }
        ]
      },
      {
        label: 'System & Account',
        items: [
          { key: 'profile-settings', href: 'profile-settings.php', label: 'Profile Settings', icon: 'user' },
          { key: 'general-settings', href: 'general-settings.php', label: 'General Settings', icon: 'settings' }
        ]
      }
    ];

    const navHtml = navGroups.map((g) => `
      <div class="sidebar-group-label">${esc(g.label)}</div>
      ${g.items.map((item) => `
        <a href="${esc(item.href)}" class="sidebar-link ${item.key === activeNavKey ? 'is-active' : ''}">
          ${ICONS[item.icon] || ''}
          <span>${esc(item.label)}</span>
          ${typeof item.badge === 'number' && item.badge > 0 ? `<span class="sidebar-badge">${item.badge}</span>` : ''}
        </a>
      `).join('')}
    `).join('');

    const fullName = user.full_name || 'Admin';
    const firstName = fullName.split(' ')[0] || 'Admin';
    const avatarUrl = window.AdminApi.resolveUrl(user.avatar_path || 'assets/images/about-developer.jpg');

    mount.innerHTML = `
      <div class="admin-shell">
        <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin Navigation">
          <a href="dashboard.php" class="sidebar-brand">
            <span class="sidebar-mark" aria-hidden="true">RS</span>
            <div>
              <div class="sidebar-brand-title">Ritwik Sachdeva</div>
              <div class="sidebar-brand-sub">CMS Workspace (MySQL)</div>
            </div>
          </a>
          <nav class="sidebar-nav">${navHtml}</nav>
          <div class="sidebar-footer" style="flex-direction:column;gap:8px;">
            <a href="../index.php" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="width:100%;background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.16);color:#FFF9F3;">
              ${ICONS.external}
              <span>View Public Site</span>
            </a>
            <form method="post" action="logout.php" style="width:100%;">
              <input type="hidden" name="csrf_token" value="${esc(boot.csrfToken)}">
              <button type="submit" class="btn btn-secondary btn-sm" style="width:100%;background:rgba(179,58,58,0.18);border-color:rgba(235,133,133,0.35);color:#FFF9F3;">
                ${ICONS.logout}
                <span>Sign Out</span>
              </button>
            </form>
          </div>
        </aside>

        <div class="admin-main">
          <header class="admin-topbar">
            <div class="topbar-left">
              <button type="button" class="topbar-menu-btn" id="topbar-menu-btn" aria-label="Open admin navigation">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
              </button>
              <div class="topbar-title-wrap">
                <h1>${esc(pageTitle)}</h1>
                <div class="topbar-subtitle">${esc(pageSubtitle)}</div>
              </div>
            </div>
            <div class="topbar-right">
              <span class="demo-pill" style="background:var(--ad-success-bg);color:var(--ad-success);border-color:rgba(36,107,79,0.28);">MySQL Connected</span>
              <a href="profile-settings.php" class="topbar-profile" title="Profile Settings">
                <img src="${esc(avatarUrl)}" alt="${esc(fullName)}" class="topbar-avatar">
                <span class="topbar-profile-name">${esc(firstName)}</span>
              </a>
            </div>
          </header>

          <main class="admin-content" id="admin-page-content">${innerContent}</main>

          <footer class="admin-footer-note">
            <span>Ritwik Sachdeva CMS &bull; Local MySQL (<code>ritwik_porfolio</code>)</span>
            <span>Authenticated PHP Session Workspace</span>
          </footer>
        </div>
      </div>
    `;

    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const menuBtn = document.getElementById('topbar-menu-btn');

    const closeDrawer = () => {
      sidebar.classList.remove('is-open');
      backdrop.classList.remove('is-open');
    };
    if (menuBtn) {
      menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('is-open');
        backdrop.classList.toggle('is-open');
      });
    }
    if (backdrop) backdrop.addEventListener('click', closeDrawer);
  }

  return {
    ICONS,
    esc,
    statusBadge,
    toast,
    openModal,
    closeModal,
    confirmAction,
    openMediaPicker,
    initRichEditor,
    initFaqBuilder,
    renderShell
  };
})();
