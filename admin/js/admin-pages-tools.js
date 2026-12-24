/* ==========================================================================
   RITWIK SACHDEVA — ADMIN PAGE CONTROLLERS (PART 2: MEDIA, SEO, LINKS, ENQUIRIES,
   PREVIEW, SCHEDULE, TRASH, SETTINGS & BOOTSTRAP)
   Backed by PHP + MySQL via AdminApi.
   ========================================================================== */

window.AdminPages = window.AdminPages || {};

(function () {
  const { esc, statusBadge, toast, confirmAction, openModal, closeModal, renderShell } = window.AdminUI;
  const Api = window.AdminApi;

  function formatBytes(bytes) {
    const b = Number(bytes || 0);
    if (!b) return '-';
    if (b < 1024) return b + ' B';
    return Math.round(b / 1024) + ' KB';
  }

  /* ---------- 10. MEDIA LIBRARY ---------- */
  window.AdminPages['media-library'] = async function () {
    const mount = document.getElementById('admin-page-content');
    const state = { q: '', type: 'All' };

    mount.innerHTML = `
      <div class="upload-dropzone">
        <h2 style="font-size:1.05rem;margin-bottom:6px;">Upload Images to Server Media Library</h2>
        <p style="font-size:0.84rem;color:var(--ad-text-muted);margin:0 0 12px;">
          Allowed formats: JPG, JPEG, PNG, WEBP, GIF (max 5 MB). Saved under <code>uploads/media/</code> and tracked in MySQL.
        </p>
        <div class="btn-group" style="justify-content:center;">
          <label class="btn btn-primary btn-sm" style="margin:0;">
            Select &amp; Upload Image(s)
            <input type="file" id="media-upload-input" accept="image/jpeg,image/png,image/webp,image/gif" multiple hidden>
          </label>
        </div>
      </div>

      <div class="panel-card">
        <div class="table-toolbar">
          <div class="toolbar-filters">
            <input type="search" id="media-search" class="form-control" placeholder="Search filename or alt text...">
            <select id="media-type-filter" class="form-select">
              <option value="All">All File Types</option>
              <option value="JPG">JPG / JPEG</option>
              <option value="PNG">PNG</option>
              <option value="WEBP">WEBP</option>
              <option value="GIF">GIF</option>
              <option value="SVG">SVG</option>
            </select>
          </div>
          <span id="media-count-label" style="font-size:0.84rem;color:var(--ad-text-muted);"></span>
        </div>
        <div class="media-grid" id="media-gallery"></div>
      </div>
    `;

    async function render() {
      const grid = document.getElementById('media-gallery');
      try {
        const res = await Api.get('api/media.php', { q: state.q, type: state.type });
        const list = res.items || [];
        document.getElementById('media-count-label').textContent = `${list.length} item(s)`;

        grid.innerHTML = list.map((m) => `
          <div class="media-card">
            <div class="media-thumb-box" data-media-view="${esc(m.id)}">
              <img src="${esc(Api.resolveUrl(m.file_path))}" alt="${esc(m.alt_text || m.filename)}">
            </div>
            <div class="media-card-body">
              <div class="media-filename">${esc(m.original_name || m.filename)}</div>
              <div class="media-meta">${esc(m.file_ext)}${m.width ? ` &bull; ${m.width}x${m.height}` : ''} &bull; ${formatBytes(m.file_size_bytes)}</div>
              <div class="media-meta" style="margin-bottom:8px;">Alt: ${esc(m.alt_text || 'None set')}</div>
              <div class="btn-group" style="margin-top:auto;">
                <button type="button" class="btn btn-secondary btn-sm" data-media-view="${esc(m.id)}">Preview / Edit</button>
                <button type="button" class="btn btn-danger btn-sm" data-media-del="${esc(m.id)}">Delete</button>
              </div>
            </div>
          </div>
        `).join('') || '<p style="color:var(--ad-text-muted);">No matching images in Media Library.</p>';

        grid.querySelectorAll('[data-media-view]').forEach((el) => {
          el.addEventListener('click', () => {
            const id = el.getAttribute('data-media-view');
            const item = list.find((m) => String(m.id) === id);
            if (!item) return;
            openModal(
              `Image Details: ${item.original_name || item.filename}`,
              `<img src="${esc(Api.resolveUrl(item.file_path))}" alt="${esc(item.alt_text || '')}" style="width:100%;max-height:260px;object-fit:contain;border-radius:10px;background:var(--ad-surface-alt);margin-bottom:14px;">
               <div class="grid-2" style="margin-bottom:12px;font-size:0.84rem;">
                 <div><strong>Type:</strong> ${esc(item.file_ext)} (${esc(item.mime_type)})</div>
                 <div><strong>Size:</strong> ${formatBytes(item.file_size_bytes)}</div>
                 <div><strong>Dimensions:</strong> ${item.width ? `${item.width} x ${item.height}` : 'Vector / Unknown'}</div>
                 <div><strong>Path:</strong> <code>${esc(item.file_path)}</code></div>
               </div>
               <div class="form-group">
                 <label class="form-label" for="modal-media-alt">Alt Text</label>
                 <input type="text" id="modal-media-alt" class="form-control" value="${esc(item.alt_text || '')}">
               </div>
               <div class="form-group" style="margin-bottom:0;">
                 <label class="form-label" for="modal-media-replace">Replace Image File (Optional)</label>
                 <input type="file" id="modal-media-replace" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
               </div>`,
              `<button type="button" class="btn btn-secondary btn-sm" id="mm-cancel">Close</button>
               <button type="button" class="btn btn-primary btn-sm" id="mm-save">Save Changes</button>`
            );
            document.getElementById('mm-cancel').addEventListener('click', closeModal);
            document.getElementById('mm-save').addEventListener('click', async () => {
              const altVal = document.getElementById('modal-media-alt').value.trim();
              const replaceInput = document.getElementById('modal-media-replace');
              const replaceFile = replaceInput.files && replaceInput.files[0];
              try {
                await Api.post('api/media.php', { action: 'update_alt', id: Number(item.id), alt_text: altVal });
                if (replaceFile) {
                  const fd = new FormData();
                  fd.set('action', 'replace');
                  fd.set('id', String(item.id));
                  fd.set('image', replaceFile);
                  await Api.upload('api/media.php', fd);
                }
                closeModal();
                toast(replaceFile ? 'Image replaced and alt text updated.' : 'Image alt text updated.');
                render();
              } catch (err) {
                toast(err.message, 'error');
              }
            });
          });
        });

        grid.querySelectorAll('[data-media-del]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-media-del');
            const item = list.find((m) => String(m.id) === id);
            if (!item) return;
            confirmAction('Move Image to Trash', `Move "${item.original_name || item.filename}" to Trash? Unused check runs automatically.`, 'Move to Trash', async () => {
              try {
                await Api.post('api/media.php', { action: 'soft_delete', id: Number(id) });
                toast('Image moved to Trash.');
                render();
              } catch (err) {
                toast(err.message, 'error');
              }
            });
          });
        });
      } catch (err) {
        grid.innerHTML = `<p style="color:var(--ad-danger);">${esc(err.message)}</p>`;
      }
    }

    document.getElementById('media-upload-input').addEventListener('change', async (e) => {
      const files = Array.from(e.target.files || []);
      if (!files.length) return;
      for (const file of files) {
        const fd = new FormData();
        fd.set('action', 'upload');
        fd.set('image', file);
        try {
          await Api.upload('api/media.php', fd);
          toast(`Uploaded "${file.name}".`);
        } catch (err) {
          toast(`${file.name}: ${err.message}`, 'error');
        }
      }
      e.target.value = '';
      render();
    });

    let t = null;
    document.getElementById('media-search').addEventListener('input', (e) => {
      state.q = e.target.value.trim();
      clearTimeout(t);
      t = setTimeout(render, 200);
    });
    document.getElementById('media-type-filter').addEventListener('change', (e) => { state.type = e.target.value; render(); });
    render();
  };

  /* ---------- 11. SEO MANAGEMENT ---------- */
  window.AdminPages['seo-management'] = async function () {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading SEO records...</p></div>';

    let blogs = [];
    let cases = [];
    try {
      const res = await Api.get('api/seo.php');
      blogs = res.blogs || [];
      cases = res.case_studies || [];
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
      return;
    }

    const entries = [
      ...blogs.map((b) => ({ kind: 'blog', id: String(b.id), label: `[Blog] ${b.title}`, rec: b })),
      ...cases.map((c) => ({ kind: 'case-study', id: String(c.id), label: `[Case Study] ${c.title}`, rec: c }))
    ];

    if (!entries.length) {
      mount.innerHTML = '<div class="panel-card"><p>No blogs or case studies available.</p></div>';
      return;
    }

    let selectedKey = `${entries[0].kind}:${entries[0].id}`;

    mount.innerHTML = `
      <div class="panel-card" style="margin-bottom:20px;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="seo-entry-select">Select Blog or Case Study to Optimize</label>
          <select id="seo-entry-select" class="form-select">
            ${entries.map((en) => `<option value="${esc(en.kind + ':' + en.id)}">${esc(en.label)}</option>`).join('')}
          </select>
        </div>
      </div>

      <div class="editor-layout">
        <form id="seo-form" class="panel-card" novalidate>
          <h2 class="panel-title" style="margin-bottom:14px;">Search &amp; Open Graph Metadata</h2>
          <div class="form-group">
            <label class="form-label" for="seo-title">SEO Title</label>
            <input type="text" id="seo-title" class="form-control">
            <div class="form-hint"><span>Target: 50-60 characters</span><span id="cnt-seo-title">0 / 60</span></div>
          </div>
          <div class="form-group">
            <label class="form-label" for="seo-meta-desc">Meta Description</label>
            <textarea id="seo-meta-desc" class="form-textarea"></textarea>
            <div class="form-hint"><span>Target: 120-160 characters</span><span id="cnt-seo-desc">0 / 160</span></div>
          </div>
          <div class="grid-2">
            <div class="form-group"><label class="form-label" for="seo-kw">Focus Keyword</label><input type="text" id="seo-kw" class="form-control"></div>
            <div class="form-group"><label class="form-label" for="seo-slug">URL Slug</label><input type="text" id="seo-slug" class="form-control"></div>
          </div>
          <div class="grid-2">
            <div class="form-group"><label class="form-label" for="seo-canon">Canonical URL</label><input type="url" id="seo-canon" class="form-control"></div>
            <div class="form-group"><label class="form-label" for="seo-alt">Image Alt Text</label><input type="text" id="seo-alt" class="form-control"></div>
          </div>
          <hr style="border:none;border-top:1px solid var(--ad-border);margin:16px 0;">
          <div class="form-group"><label class="form-label" for="og-title">Open Graph Title</label><input type="text" id="og-title" class="form-control"></div>
          <div class="form-group"><label class="form-label" for="og-desc">Open Graph Description</label><textarea id="og-desc" class="form-textarea"></textarea></div>
          <div class="form-group"><label class="form-label" for="og-img">Open Graph Image URL</label><input type="text" id="og-img" class="form-control"></div>
          <button type="submit" id="seo-save-btn" class="btn btn-primary">Save SEO Metadata</button>
        </form>

        <div>
          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:12px;">Google Search Result Preview</h2>
            <div class="serp-preview">
              <div class="serp-url" id="serp-url">https://ritwiksachdeva.in/</div>
              <div class="serp-title" id="serp-title">Sample SEO Title</div>
              <div class="serp-desc" id="serp-desc">Sample meta description snippet...</div>
            </div>
          </div>
          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:12px;">On-Page SEO Checklist</h2>
            <ul class="checklist-list" id="seo-checklist"></ul>
          </div>
        </div>
      </div>
    `;

    function getSelectedEntry() {
      const [kind, id] = selectedKey.split(':');
      return entries.find((e) => e.kind === kind && e.id === id);
    }

    function refreshPreview() {
      const title = document.getElementById('seo-title').value.trim();
      const desc = document.getElementById('seo-meta-desc').value.trim();
      const kw = document.getElementById('seo-kw').value.trim().toLowerCase();
      const slug = document.getElementById('seo-slug').value.trim();
      const canon = document.getElementById('seo-canon').value.trim();
      const alt = document.getElementById('seo-alt').value.trim();

      document.getElementById('cnt-seo-title').textContent = `${title.length} / 60 chars`;
      document.getElementById('cnt-seo-desc').textContent = `${desc.length} / 160 chars`;
      document.getElementById('serp-url').textContent = `https://ritwiksachdeva.in/${slug || 'page-slug'}/`;
      document.getElementById('serp-title').textContent = title || 'Untitled Page | Ritwik Sachdeva';
      document.getElementById('serp-desc').textContent = desc || 'Add a meta description to preview how this page appears in Google search results.';

      const checks = [
        { ok: title.length >= 35 && title.length <= 65, text: `SEO title length (${title.length} chars; ideal 50-60)` },
        { ok: desc.length >= 110 && desc.length <= 165, text: `Meta description length (${desc.length} chars; ideal 120-160)` },
        { ok: Boolean(kw && title.toLowerCase().includes(kw)), text: 'Focus keyword appears in SEO title' },
        { ok: Boolean(kw && desc.toLowerCase().includes(kw)), text: 'Focus keyword appears in Meta description' },
        { ok: Boolean(slug), text: 'Clean URL slug is set' },
        { ok: Boolean(canon), text: 'Canonical URL specified' },
        { ok: Boolean(alt), text: 'Featured image alt text provided' }
      ];
      document.getElementById('seo-checklist').innerHTML = checks.map((c) => `
        <li class="checklist-item">
          <span class="check-dot ${c.ok ? 'ok' : 'warn'}"></span>
          <span>${esc(c.text)}</span>
        </li>
      `).join('');
    }

    function loadFields() {
      const en = getSelectedEntry();
      if (!en) return;
      const rec = en.rec;
      document.getElementById('seo-title').value = rec.seo_title || rec.title || '';
      document.getElementById('seo-meta-desc').value = rec.meta_description || rec.short_description || '';
      document.getElementById('seo-kw').value = rec.focus_keyword || '';
      document.getElementById('seo-slug').value = rec.slug || '';
      document.getElementById('seo-canon').value = rec.canonical_url || `https://ritwiksachdeva.in/${rec.slug}/`;
      document.getElementById('seo-alt').value = rec.image_alt || '';
      document.getElementById('og-title').value = rec.og_title || rec.seo_title || rec.title || '';
      document.getElementById('og-desc').value = rec.og_description || rec.meta_description || '';
      document.getElementById('og-img').value = rec.og_image || rec.featured_image || '';
      refreshPreview();
    }

    document.getElementById('seo-entry-select').addEventListener('change', (e) => {
      selectedKey = e.target.value;
      loadFields();
    });
    ['seo-title', 'seo-meta-desc', 'seo-kw', 'seo-slug', 'seo-canon', 'seo-alt'].forEach((id) => {
      document.getElementById(id).addEventListener('input', refreshPreview);
    });

    document.getElementById('seo-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const en = getSelectedEntry();
      if (!en) return;
      const payload = {
        kind: en.kind,
        id: Number(en.id),
        seo_title: document.getElementById('seo-title').value.trim(),
        meta_description: document.getElementById('seo-meta-desc').value.trim(),
        focus_keyword: document.getElementById('seo-kw').value.trim(),
        slug: document.getElementById('seo-slug').value.trim(),
        canonical_url: document.getElementById('seo-canon').value.trim(),
        image_alt: document.getElementById('seo-alt').value.trim(),
        og_title: document.getElementById('og-title').value.trim(),
        og_description: document.getElementById('og-desc').value.trim(),
        og_image: document.getElementById('og-img').value.trim()
      };
      try {
        await Api.post('api/seo.php', payload);
        Object.assign(en.rec, payload);
        toast('SEO metadata saved to MySQL.');
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    loadFields();
  };

  /* ---------- 12. INTERNAL LINKING MANAGER ---------- */
  window.AdminPages['internal-linking'] = async function () {
    const mount = document.getElementById('admin-page-content');
    const state = { q: '', sourceType: 'All' };
    const pageChoices = [
      'index.php', 'blogs.php', 'case-studies.php',
      'seo-expert-in-delhi.php', 'ppc-expert-in-delhi.php',
      'performance-marketing-consultant-in-delhi.php', 'social-media-strategy.php',
      'smo-services-in-delhi.php', 'e-commerce-management-services-in-delhi.php',
      'freelance-graphic-designer-in-delhi.php', 'video-editing-services-in-delhi.php',
      'website-designer-in-delhi.php', 'meta-ads-case-study-for-education.php',
      'digital-marketing-case-study-for-ngo.php'
    ];

    mount.innerHTML = `
      <div class="panel-card">
        <div class="panel-header">
          <h2 class="panel-title">Internal Linking Manager</h2>
          <button type="button" id="add-link-btn" class="btn btn-primary btn-sm">+ Add Internal Link</button>
        </div>
        <div class="table-toolbar">
          <div class="toolbar-filters">
            <input type="search" id="lnk-search" class="form-control" placeholder="Search source, target, anchor text...">
            <select id="lnk-type-filter" class="form-select">
              <option value="All">All Source Types</option>
              <option value="Blog">Blog</option>
              <option value="Case Study">Case Study</option>
              <option value="Service Page">Service Page</option>
              <option value="Homepage">Homepage</option>
            </select>
          </div>
        </div>
        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr><th>Source Type</th><th>Source Content</th><th>Target Page</th><th>Link / Anchor Text</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody id="lnk-tbody"></tbody>
          </table>
        </div>
      </div>
    `;

    function openLinkForm(existing) {
      const types = ['Blog', 'Case Study', 'Service Page', 'Homepage'];
      const optionsHtml = pageChoices.map((p) => `<option value="${esc(p)}">${esc(p)}</option>`).join('');
      openModal(
        existing ? 'Edit Internal Link' : 'Add Internal Link',
        `<form id="lnk-modal-form">
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label" for="lf-stype">Source Type</label>
              <select id="lf-stype" class="form-select">${types.map((t) => `<option ${existing && existing.source_type === t ? 'selected' : ''}>${t}</option>`).join('')}</select>
            </div>
            <div class="form-group">
              <label class="form-label" for="lf-ttype">Target Type</label>
              <select id="lf-ttype" class="form-select">${types.map((t) => `<option ${existing && existing.target_type === t ? 'selected' : ''}>${t}</option>`).join('')}</select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="lf-source">Source Content Page *</label>
            <input type="text" id="lf-source" list="lnk-page-list" class="form-control" value="${esc(existing ? existing.source_page : '')}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="lf-target">Target Page *</label>
            <input type="text" id="lf-target" list="lnk-page-list" class="form-control" value="${esc(existing ? existing.target_page : '')}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="lf-anchor">Link / Anchor Text *</label>
            <input type="text" id="lf-anchor" class="form-control" value="${esc(existing ? existing.anchor_text : '')}" required>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="lf-status">Status</label>
            <select id="lf-status" class="form-select">
              <option value="Active" ${existing && existing.status === 'Active' ? 'selected' : ''}>Active</option>
              <option value="Suggested" ${existing && existing.status === 'Suggested' ? 'selected' : ''}>Suggested</option>
            </select>
          </div>
          <datalist id="lnk-page-list">${optionsHtml}</datalist>
        </form>`,
        `<button type="button" class="btn btn-secondary btn-sm" id="lm-cancel">Cancel</button>
         <button type="button" class="btn btn-primary btn-sm" id="lm-save">Save Link</button>`
      );
      document.getElementById('lm-cancel').addEventListener('click', closeModal);
      document.getElementById('lm-save').addEventListener('click', async () => {
        const source_page = document.getElementById('lf-source').value.trim();
        const target_page = document.getElementById('lf-target').value.trim();
        const anchor_text = document.getElementById('lf-anchor').value.trim();
        if (!source_page || !target_page || !anchor_text) {
          toast('Source, Target, and Anchor Text are required.', 'error');
          return;
        }
        try {
          await Api.post('api/links.php', {
            action: 'save',
            id: existing ? Number(existing.id) : 0,
            source_type: document.getElementById('lf-stype').value,
            target_type: document.getElementById('lf-ttype').value,
            source_page,
            target_page,
            anchor_text,
            status: document.getElementById('lf-status').value
          });
          closeModal();
          toast('Internal link saved to MySQL.');
          render();
        } catch (err) {
          toast(err.message, 'error');
        }
      });
    }

    async function render() {
      const tbody = document.getElementById('lnk-tbody');
      try {
        const res = await Api.get('api/links.php', { q: state.q, source_type: state.sourceType });
        const list = res.items || [];
        tbody.innerHTML = list.map((l) => `
          <tr>
            <td><span class="status-pill" style="background:var(--ad-accent-soft);color:var(--ad-accent);">${esc(l.source_type)}</span></td>
            <td style="font-size:0.84rem;">${esc(l.source_page)}</td>
            <td style="font-size:0.84rem;"><strong>${esc(l.target_type)}:</strong> ${esc(l.target_page)}</td>
            <td><strong>"${esc(l.anchor_text)}"</strong></td>
            <td>${statusBadge(l.status)}</td>
            <td>
              <div class="btn-group">
                <button type="button" class="btn btn-secondary btn-sm" data-lnk-edit="${esc(l.id)}">Edit</button>
                <button type="button" class="btn btn-danger btn-sm" data-lnk-del="${esc(l.id)}">Remove</button>
              </div>
            </td>
          </tr>
        `).join('') || '<tr><td colspan="6" style="text-align:center;padding:24px;">No internal links found.</td></tr>';

        tbody.querySelectorAll('[data-lnk-edit]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const item = list.find((l) => String(l.id) === btn.getAttribute('data-lnk-edit'));
            if (item) openLinkForm(item);
          });
        });

        tbody.querySelectorAll('[data-lnk-del]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const id = Number(btn.getAttribute('data-lnk-del'));
            confirmAction('Remove Internal Link', 'Remove this link mapping from MySQL?', 'Remove', async () => {
              try {
                await Api.post('api/links.php', { action: 'delete', id });
                toast('Internal link removed.');
                render();
              } catch (err) {
                toast(err.message, 'error');
              }
            });
          });
        });
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" style="color:var(--ad-danger);padding:20px;">${esc(err.message)}</td></tr>`;
      }
    }

    document.getElementById('add-link-btn').addEventListener('click', () => openLinkForm(null));
    let t = null;
    document.getElementById('lnk-search').addEventListener('input', (e) => {
      state.q = e.target.value.trim();
      clearTimeout(t);
      t = setTimeout(render, 200);
    });
    document.getElementById('lnk-type-filter').addEventListener('change', (e) => { state.sourceType = e.target.value; render(); });
    render();
  };

  /* ---------- 13. ENQUIRIES & LEADS MANAGEMENT ---------- */
  window.AdminPages.enquiries = async function () {
    const mount = document.getElementById('admin-page-content');
    const state = { q: '', status: 'All', source: 'All', date: '' };
    const leadStatuses = ['New', 'Contacted', 'Qualified', 'Converted', 'Closed'];

    mount.innerHTML = `
      <div class="panel-card">
        <div class="panel-header">
          <h2 class="panel-title">Enquiries &amp; Leads (MySQL)</h2>
          <a href="api/enquiries.php?export=csv" id="enq-export-btn" class="btn btn-primary btn-sm">Export CSV</a>
        </div>
        <div class="table-toolbar">
          <div class="toolbar-filters">
            <input type="search" id="enq-search" class="form-control" placeholder="Search name, email, phone, message...">
            <select id="enq-status-filter" class="form-select">
              <option value="All">All Statuses</option>
              ${leadStatuses.map((s) => `<option value="${s}">${s}</option>`).join('')}
            </select>
            <select id="enq-source-filter" class="form-select">
              <option value="All">All Sources</option>
            </select>
            <input type="date" id="enq-date-filter" class="form-control" title="Filter by submission date">
            <button type="button" id="enq-date-clear" class="btn btn-secondary btn-sm">Clear Date</button>
          </div>
          <span id="enq-summary" style="font-size:0.84rem;color:var(--ad-text-muted);"></span>
        </div>
        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr><th>Name &amp; Contact</th><th>Message</th><th>Source</th><th>Submitted</th><th>Lead Status</th><th>Actions</th></tr>
            </thead>
            <tbody id="enq-tbody"></tbody>
          </table>
        </div>
      </div>
    `;

    function buildExportUrl() {
      const qs = new URLSearchParams({ export: 'csv', q: state.q, status: state.status, source: state.source, date: state.date });
      return 'api/enquiries.php?' + qs.toString();
    }

    async function render() {
      document.getElementById('enq-export-btn').href = buildExportUrl();
      const tbody = document.getElementById('enq-tbody');
      try {
        const res = await Api.get('api/enquiries.php', { q: state.q, status: state.status, source: state.source, date: state.date });
        const list = res.items || [];
        const sources = res.sources || [];
        const srcSel = document.getElementById('enq-source-filter');
        srcSel.innerHTML = '<option value="All">All Sources</option>' +
          sources.map((src) => `<option value="${esc(src)}" ${state.source === src ? 'selected' : ''}>${esc(src)}</option>`).join('');

        document.getElementById('enq-summary').textContent = `${list.length} matching lead(s)`;

        tbody.innerHTML = list.map((e) => {
          const msg = e.message || '';
          const metaLine = [e.service, e.website_type, e.budget].filter(Boolean).join(' • ');
          return `
            <tr>
              <td>
                <div class="table-title-main">${esc(e.name)}</div>
                <div class="table-title-sub">${esc(e.email)}${e.phone ? ' &bull; ' + esc(e.phone) : ''}</div>
                ${metaLine ? `<div class="table-title-sub">${esc(metaLine)}</div>` : ''}
              </td>
              <td style="max-width:250px;font-size:0.84rem;color:var(--ad-text-muted);">${esc(msg.slice(0, 82))}${msg.length > 82 ? '...' : ''}</td>
              <td><span class="status-pill" style="background:var(--ad-accent-soft);color:var(--ad-accent);">${esc(e.source_form)}</span></td>
              <td style="white-space:nowrap;font-size:0.83rem;">${esc(String(e.created_at || '').slice(0, 16))}</td>
              <td>
                <select class="form-select enq-status-sel" data-enq-id="${esc(e.id)}" style="min-width:128px;padding:6px 8px;font-size:0.82rem;">
                  ${leadStatuses.map((s) => `<option value="${s}" ${e.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                  ${e.status === 'Resolved' ? '<option value="Resolved" selected>Resolved</option>' : ''}
                </select>
              </td>
              <td>
                <div class="btn-group">
                  <button type="button" class="btn btn-secondary btn-sm" data-enq-view="${esc(e.id)}">View</button>
                  <button type="button" class="btn btn-danger btn-sm" data-enq-del="${esc(e.id)}">Delete</button>
                </div>
              </td>
            </tr>
          `;
        }).join('') || '<tr><td colspan="6" style="text-align:center;padding:24px;">No enquiries found in database.</td></tr>';

        tbody.querySelectorAll('.enq-status-sel').forEach((sel) => {
          sel.addEventListener('change', async () => {
            const id = Number(sel.getAttribute('data-enq-id'));
            try {
              const r = await Api.post('api/enquiries.php', { action: 'status', id, status: sel.value });
              toast(r.message);
            } catch (err) {
              toast(err.message, 'error');
              render();
            }
          });
        });

        tbody.querySelectorAll('[data-enq-view]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const item = list.find((e) => String(e.id) === btn.getAttribute('data-enq-view'));
            if (!item) return;
            openModal(
              `Enquiry from ${item.name}`,
              `<p style="margin:0 0 8px;"><strong>Email:</strong> ${esc(item.email)}<br><strong>Phone:</strong> ${esc(item.phone || '-')}<br><strong>Source:</strong> ${esc(item.source_form)} (${esc(item.page_url || '-')})<br><strong>Submitted:</strong> ${esc(item.created_at)} &bull; <strong>Status:</strong> ${esc(item.status)}</p>
               ${item.service ? `<p style="margin:0 0 6px;"><strong>Service:</strong> ${esc(item.service)}</p>` : ''}
               ${item.website_type ? `<p style="margin:0 0 6px;"><strong>Focus:</strong> ${esc(item.website_type)}</p>` : ''}
               ${item.budget ? `<p style="margin:0 0 6px;"><strong>Budget:</strong> ${esc(item.budget)}</p>` : ''}
               <div style="padding:12px;border-radius:8px;background:var(--ad-surface-alt);line-height:1.6;">${esc(item.message || 'No message body provided.')}</div>`,
              `<button type="button" class="btn btn-secondary btn-sm" id="eq-close">Close</button>`
            );
            document.getElementById('eq-close').addEventListener('click', closeModal);
          });
        });

        tbody.querySelectorAll('[data-enq-del]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const id = Number(btn.getAttribute('data-enq-del'));
            const item = list.find((e) => Number(e.id) === id);
            if (!item) return;
            confirmAction('Delete Enquiry', `Permanently delete enquiry from "${item.name}"?`, 'Delete', async () => {
              try {
                await Api.post('api/enquiries.php', { action: 'delete', id });
                toast('Enquiry deleted.');
                render();
              } catch (err) {
                toast(err.message, 'error');
              }
            });
          });
        });
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" style="color:var(--ad-danger);padding:20px;">${esc(err.message)}</td></tr>`;
      }
    }

    let t = null;
    document.getElementById('enq-search').addEventListener('input', (e) => {
      state.q = e.target.value.trim();
      clearTimeout(t);
      t = setTimeout(render, 200);
    });
    document.getElementById('enq-status-filter').addEventListener('change', (e) => { state.status = e.target.value; render(); });
    document.getElementById('enq-source-filter').addEventListener('change', (e) => { state.source = e.target.value; render(); });
    document.getElementById('enq-date-filter').addEventListener('change', (e) => { state.date = e.target.value; render(); });
    document.getElementById('enq-date-clear').addEventListener('click', () => {
      state.date = '';
      document.getElementById('enq-date-filter').value = '';
      render();
    });
    render();
  };

  /* ---------- 14. CONTENT PREVIEW ---------- */
  window.AdminPages['content-preview'] = async function () {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading preview records...</p></div>';

    const params = new URLSearchParams(window.location.search);
    const useDraft = params.get('draft') === '1' ? Api.getPreviewDraft() : null;

    let blogs = [];
    let cases = [];
    try {
      const [bRes, cRes] = await Promise.all([
        Api.get('api/blogs.php', { per_page: 50 }),
        Api.get('api/case_studies.php')
      ]);
      blogs = bRes.items || [];
      cases = cRes.items || [];
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
      return;
    }

    const options = [
      ...blogs.map((b) => ({ type: 'blog', id: String(b.id), label: `[Blog] ${b.title}` })),
      ...cases.map((c) => ({ type: 'case-study', id: String(c.id), label: `[Case Study] ${c.title}` }))
    ];
    let initialVal = options.length ? `${options[0].type}:${options[0].id}` : '';
    if (params.get('type') && params.get('id')) {
      initialVal = `${params.get('type')}:${params.get('id')}`;
    }

    mount.innerHTML = `
      <div class="demo-notice-box">
        <strong>Preview Before Publishing:</strong> Read-only preview using the public website's styling. Saving or publishing happens only from the editor.
      </div>
      <div class="panel-card" style="margin-bottom:20px;">
        <div class="table-toolbar" style="margin-bottom:0;">
          <div class="toolbar-filters">
            <select id="pv-selector" class="form-select" style="min-width:300px;">
              ${useDraft ? `<option value="draft:current" selected>[Unsaved Draft] ${esc(useDraft.item.title)}</option>` : ''}
              ${options.map((o) => `<option value="${esc(o.type + ':' + o.id)}" ${!useDraft && initialVal === (o.type + ':' + o.id) ? 'selected' : ''}>${esc(o.label)}</option>`).join('')}
            </select>
          </div>
          <div class="btn-group">
            <button type="button" id="pv-desktop-btn" class="btn btn-primary btn-sm">Desktop View</button>
            <button type="button" id="pv-mobile-btn" class="btn btn-secondary btn-sm">Mobile View</button>
          </div>
        </div>
      </div>

      <div class="preview-viewport-wrap">
        <div class="preview-device-frame" id="pv-frame">
          <div class="preview-public-header">
            <span>Ritwik Sachdeva</span>
            <span style="font-size:0.78rem;color:#B28B62;">Public Site Preview</span>
          </div>
          <article class="preview-article-body" id="pv-article"></article>
        </div>
      </div>
    `;

    async function renderArticle(val) {
      const targetEl = document.getElementById('pv-article');
      let type = 'blog';
      let item = null;

      if (val === 'draft:current' && useDraft) {
        type = useDraft.type;
        item = useDraft.item;
      } else if (val) {
        const parts = val.split(':');
        type = parts[0];
        const id = Number(parts[1]);
        try {
          if (type === 'case-study') {
            item = (await Api.get('api/case_studies.php', { id })).case_study;
          } else {
            item = (await Api.get('api/blogs.php', { id })).blog;
          }
        } catch (err) {
          targetEl.innerHTML = `<p style="color:#B33A3A;">${esc(err.message)}</p>`;
          return;
        }
      }

      if (!item) {
        targetEl.innerHTML = '<p>Select a blog or case study to preview.</p>';
        return;
      }

      const faqsHtml = (item.faqs || []).length ? `
        <h2>${esc(item.faq_heading || 'Frequently Asked Questions')}</h2>
        ${item.faqs.map((f) => `
          <div class="preview-faq-box">
            <div style="font-weight:700;color:#252B2A;margin-bottom:4px;">${esc(f.q)}</div>
            <div style="font-size:0.92rem;color:#4E5856;">${esc(f.a)}</div>
          </div>
        `).join('')}
      ` : '';

      const imgSrc = Api.resolveUrl(item.featured_image);
      if (type === 'case-study') {
        targetEl.innerHTML = `
          <span style="display:inline-block;padding:5px 12px;border-radius:999px;background:rgba(49,91,85,0.1);color:#315B55;font-size:0.82rem;font-weight:600;margin-bottom:12px;">Case Study &bull; ${esc(item.industry || 'Client Work')}</span>
          <h1>${esc(item.title)}</h1>
          ${item.lead_intro_html || ''}
          <h2>Project Overview</h2>${item.overview_html || ''}
          <h2>The Challenge</h2>${item.challenge_html || ''}
          <h2>Our Approach</h2>${item.approach_html || ''}
          <h2>What We Implemented</h2>${item.implemented_html || ''}
          <h2>Results</h2>${item.results_html || ''}
          <h2>Key Takeaways</h2>${item.takeaways_html || ''}
          ${faqsHtml}
          ${item.cta_heading ? `<h2>${esc(item.cta_heading)}</h2><p>${esc(item.cta_text || '')}</p><span style="display:inline-block;padding:9px 18px;border-radius:999px;background:#315B55;color:#FFF9F3;font-weight:600;font-size:0.9rem;">${esc(item.cta_btn_text || 'Contact Us')}</span>` : ''}
        `;
      } else {
        const hasFigureInContent = (item.content_html || '').includes('blog-featured-figure');
        targetEl.innerHTML = `
          <span style="display:inline-block;padding:5px 12px;border-radius:999px;background:rgba(49,91,85,0.1);color:#315B55;font-size:0.82rem;font-weight:600;margin-bottom:12px;">${esc(item.category_name || item.category || 'Blog')} &bull; ${esc(item.publish_date || '')}</span>
          <h1>${esc(item.title)}</h1>
          ${!hasFigureInContent && item.featured_image ? `<img src="${esc(imgSrc)}" alt="${esc(item.image_alt || '')}" class="preview-featured-img">` : ''}
          ${item.content_html || ''}
          ${faqsHtml}
          ${item.after_faq_html || ''}
        `;
      }
      targetEl.querySelectorAll('img').forEach((img) => {
        const rawSrc = img.getAttribute('src') || '';
        if (rawSrc && !/^(https?:\/\/|data:|blob:|\.\.\/|\/)/i.test(rawSrc)) {
          img.setAttribute('src', '../' + rawSrc);
        }
      });
    }

    const sel = document.getElementById('pv-selector');
    sel.addEventListener('change', (e) => renderArticle(e.target.value));
    const frame = document.getElementById('pv-frame');
    const deskBtn = document.getElementById('pv-desktop-btn');
    const mobBtn = document.getElementById('pv-mobile-btn');
    deskBtn.addEventListener('click', () => {
      frame.classList.remove('is-mobile');
      deskBtn.className = 'btn btn-primary btn-sm';
      mobBtn.className = 'btn btn-secondary btn-sm';
    });
    mobBtn.addEventListener('click', () => {
      frame.classList.add('is-mobile');
      mobBtn.className = 'btn btn-primary btn-sm';
      deskBtn.className = 'btn btn-secondary btn-sm';
    });

    renderArticle(sel.value);
  };

  /* ---------- 15. SCHEDULED CONTENT ---------- */
  window.AdminPages['scheduled-content'] = async function () {
    const mount = document.getElementById('admin-page-content');
    let calDate = new Date();

    mount.innerHTML = `
      <div class="panel-card" style="margin-bottom:20px;">
        <h2 class="panel-title" style="margin-bottom:14px;">Schedule / Update Content Publish Date &amp; Status</h2>
        <form id="sched-form" class="grid-3" style="align-items:end;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="sch-item">Blog / Case Study</label>
            <select id="sch-item" class="form-select"></select>
          </div>
          <div class="grid-2" style="gap:10px;">
            <div class="form-group" style="margin-bottom:0;"><label class="form-label" for="sch-date">Publish Date</label><input type="date" id="sch-date" class="form-control"></div>
            <div class="form-group" style="margin-bottom:0;"><label class="form-label" for="sch-time">Publish Time</label><input type="time" id="sch-time" class="form-control" value="10:00"></div>
          </div>
          <div class="input-row">
            <select id="sch-status" class="form-select">
              <option value="Scheduled">Scheduled</option>
              <option value="Draft">Draft</option>
              <option value="Published">Published</option>
            </select>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>

      <div class="panel-card" style="margin-bottom:20px;">
        <div class="panel-header">
          <h2 class="panel-title">Content Calendar (<span id="cal-month-label"></span>)</h2>
          <div class="btn-group">
            <button type="button" id="cal-prev" class="btn btn-secondary btn-sm">&larr; Prev Month</button>
            <button type="button" id="cal-next" class="btn btn-secondary btn-sm">Next Month &rarr;</button>
          </div>
        </div>
        <div class="calendar-grid" id="sched-calendar"></div>
      </div>

      <div class="panel-card">
        <h2 class="panel-title" style="margin-bottom:14px;">Scheduled &amp; Draft Queue</h2>
        <div class="table-wrap">
          <table class="admin-table">
            <thead><tr><th>Type</th><th>Title</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="sched-tbody"></tbody>
          </table>
        </div>
      </div>
    `;

    let allItems = [];
    async function loadAndRender() {
      const res = await Api.get('api/schedule.php');
      allItems = res.items || [];
      const sel = document.getElementById('sch-item');
      sel.innerHTML = allItems.map((i) => `<option value="${esc(i.kind + ':' + i.id)}">[${i.kind === 'blog' ? 'Blog' : 'Case Study'}] ${esc(i.title)}</option>`).join('');
      const chosen = allItems[0];
      if (chosen) {
        document.getElementById('sch-date').value = chosen.publish_date || Api.today();
        document.getElementById('sch-time').value = chosen.publish_time || '10:00';
        document.getElementById('sch-status').value = chosen.status || 'Scheduled';
      }
      renderCalendarAndQueue();
    }

    function renderCalendarAndQueue() {
      const year = calDate.getFullYear();
      const month = calDate.getMonth();
      document.getElementById('cal-month-label').textContent = calDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
      const firstDay = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();
      const heads = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map((d) => `<div class="cal-head">${d}</div>`).join('');
      let cells = '';
      for (let i = 0; i < firstDay; i++) cells += '<div class="cal-cell is-muted"></div>';
      for (let day = 1; day <= daysInMonth; day++) {
        const iso = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dayItems = allItems.filter((it) => it.publish_date === iso);
        cells += `
          <div class="cal-cell">
            <span class="cal-day-num">${day}</span>
            ${dayItems.map((it) => `<a href="${it.kind === 'blog' ? 'edit-blog.php' : 'edit-case-study.php'}?id=${encodeURIComponent(it.id)}" class="cal-chip ${it.status === 'Scheduled' ? 'is-scheduled' : ''}" title="${esc(it.title)} (${esc(it.status)})">${esc(it.title)}</a>`).join('')}
          </div>
        `;
      }
      document.getElementById('sched-calendar').innerHTML = heads + cells;

      const queue = allItems.filter((i) => i.status === 'Scheduled' || i.status === 'Draft');
      document.getElementById('sched-tbody').innerHTML = queue.map((q) => `
        <tr>
          <td>${q.kind === 'blog' ? 'Blog' : 'Case Study'}</td>
          <td class="table-title-main">${esc(q.title)}</td>
          <td>${esc(q.publish_date || '')}</td>
          <td>${esc(q.publish_time || '')}</td>
          <td>${statusBadge(q.status)}</td>
          <td>
            <div class="btn-group">
              <a href="${q.kind === 'blog' ? 'edit-blog.php' : 'edit-case-study.php'}?id=${encodeURIComponent(q.id)}" class="btn btn-secondary btn-sm">Edit</a>
              <a href="content-preview.php?type=${esc(q.kind)}&id=${encodeURIComponent(q.id)}" class="btn btn-secondary btn-sm">Preview</a>
            </div>
          </td>
        </tr>
      `).join('') || '<tr><td colspan="6" style="text-align:center;padding:24px;">No scheduled or draft items.</td></tr>';
    }

    document.getElementById('sch-item').addEventListener('change', (e) => {
      const [kind, id] = e.target.value.split(':');
      const rec = allItems.find((x) => x.kind === kind && String(x.id) === id);
      if (rec) {
        document.getElementById('sch-date').value = rec.publish_date || Api.today();
        document.getElementById('sch-time').value = rec.publish_time || '10:00';
        document.getElementById('sch-status').value = rec.status || 'Scheduled';
      }
    });

    document.getElementById('sched-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const [kind, id] = document.getElementById('sch-item').value.split(':');
      try {
        const res = await Api.post('api/schedule.php', {
          kind,
          id: Number(id),
          publish_date: document.getElementById('sch-date').value || Api.today(),
          publish_time: document.getElementById('sch-time').value || '10:00',
          status: document.getElementById('sch-status').value
        });
        toast(res.message);
        await loadAndRender();
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    document.getElementById('cal-prev').addEventListener('click', () => { calDate = new Date(calDate.getFullYear(), calDate.getMonth() - 1, 1); renderCalendarAndQueue(); });
    document.getElementById('cal-next').addEventListener('click', () => { calDate = new Date(calDate.getFullYear(), calDate.getMonth() + 1, 1); renderCalendarAndQueue(); });
    loadAndRender();
  };

  /* ---------- 16. RECENTLY DELETED / TRASH ---------- */
  window.AdminPages.trash = async function () {
    const mount = document.getElementById('admin-page-content');
    const state = { filter: 'All' };

    mount.innerHTML = `
      <div class="panel-card">
        <div class="panel-header">
          <h2 class="panel-title">Recently Deleted / Trash</h2>
          <button type="button" id="empty-trash-btn" class="btn btn-danger btn-sm">Empty Trash</button>
        </div>
        <div class="table-toolbar">
          <div class="btn-group">
            <button type="button" class="btn btn-primary btn-sm" data-tr-tab="All">All Deleted</button>
            <button type="button" class="btn btn-secondary btn-sm" data-tr-tab="Blog">Deleted Blogs</button>
            <button type="button" class="btn btn-secondary btn-sm" data-tr-tab="Case Study">Deleted Case Studies</button>
            <button type="button" class="btn btn-secondary btn-sm" data-tr-tab="Media">Deleted Media</button>
          </div>
        </div>
        <div class="table-wrap">
          <table class="admin-table">
            <thead><tr><th>Type</th><th>Item Title</th><th>Deleted On</th><th>Actions</th></tr></thead>
            <tbody id="trash-tbody"></tbody>
          </table>
        </div>
      </div>
    `;

    let trashItems = [];
    async function render(reload) {
      if (reload) {
        const res = await Api.get('api/trash.php');
        trashItems = res.items || [];
      }
      const list = state.filter === 'All' ? trashItems : trashItems.filter((t) => t.item_type === state.filter);
      const tbody = document.getElementById('trash-tbody');

      tbody.innerHTML = list.map((t) => `
        <tr>
          <td><span class="status-pill status-trash">${esc(t.item_type)}</span></td>
          <td class="table-title-main">${esc(t.title)}</td>
          <td>${esc(t.deleted_at)}</td>
          <td>
            <div class="btn-group">
              <button type="button" class="btn btn-secondary btn-sm" data-tr-restore="${esc(t.item_type + ':' + t.id)}">Restore</button>
              <button type="button" class="btn btn-danger btn-sm" data-tr-perm="${esc(t.item_type + ':' + t.id)}" data-tr-title="${esc(t.title)}">Permanently Delete</button>
            </div>
          </td>
        </tr>
      `).join('') || '<tr><td colspan="4" style="text-align:center;padding:24px;">Trash is empty for this filter.</td></tr>';

      tbody.querySelectorAll('[data-tr-restore]').forEach((btn) => {
        btn.addEventListener('click', async () => {
          const [itemType, id] = btn.getAttribute('data-tr-restore').split(':');
          try {
            const res = await Api.post('api/trash.php', { action: 'restore', item_type: itemType, id: Number(id) });
            toast(res.message);
            await render(true);
          } catch (err) {
            toast(err.message, 'error');
          }
        });
      });

      tbody.querySelectorAll('[data-tr-perm]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const [itemType, id] = btn.getAttribute('data-tr-perm').split(':');
          const title = btn.getAttribute('data-tr-title') || 'this item';
          confirmAction('Permanently Delete Item', `Permanently delete "${title}" from MySQL? This cannot be undone.`, 'Delete Forever', async () => {
            try {
              const res = await Api.post('api/trash.php', { action: 'permanent_delete', item_type: itemType, id: Number(id) });
              toast(res.message);
              await render(true);
            } catch (err) {
              toast(err.message, 'error');
            }
          });
        });
      });
    }

    document.querySelectorAll('[data-tr-tab]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.filter = btn.getAttribute('data-tr-tab');
        document.querySelectorAll('[data-tr-tab]').forEach((b) => {
          b.className = b === btn ? 'btn btn-primary btn-sm' : 'btn btn-secondary btn-sm';
        });
        render(false);
      });
    });

    document.getElementById('empty-trash-btn').addEventListener('click', () => {
      if (!trashItems.length) { toast('Trash is already empty.'); return; }
      confirmAction('Empty Trash', 'Permanently delete all items currently in Trash from MySQL?', 'Empty Trash', async () => {
        try {
          await Api.post('api/trash.php', { action: 'empty' });
          toast('Trash emptied.');
          await render(true);
        } catch (err) {
          toast(err.message, 'error');
        }
      });
    });

    await render(true);
  };

  /* ---------- 17. PROFILE SETTINGS ---------- */
  window.AdminPages['profile-settings'] = async function () {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading profile...</p></div>';

    let p = {};
    try {
      const res = await Api.get('api/settings.php');
      p = res.profile || {};
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
      return;
    }

    mount.innerHTML = `
      <div class="grid-2">
        <form id="profile-form" class="panel-card" novalidate>
          <h2 class="panel-title" style="margin-bottom:14px;">Admin Profile</h2>
          <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
            <img id="pf-avatar-preview" src="${esc(Api.resolveUrl(p.avatar_path))}" alt="${esc(p.full_name || 'Admin')}" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:2px solid var(--ad-accent);">
            <div>
              <label class="btn btn-secondary btn-sm" style="margin:0;">
                Upload Profile Image
                <input type="file" id="pf-avatar-file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
              </label>
              <div style="font-size:0.76rem;color:var(--ad-text-muted);margin-top:4px;">Saved in uploads/media/</div>
            </div>
          </div>
          <div class="form-group"><label class="form-label" for="pf-name">Full Name *</label><input type="text" id="pf-name" class="form-control" value="${esc(p.full_name || '')}" required></div>
          <div class="form-group"><label class="form-label" for="pf-email">Email *</label><input type="email" id="pf-email" class="form-control" value="${esc(p.email || '')}" required></div>
          <div class="form-group"><label class="form-label" for="pf-role">Role Title</label><input type="text" id="pf-role" class="form-control" value="${esc(p.role_title || '')}"></div>
          <div class="form-group"><label class="form-label" for="pf-bio">Bio</label><textarea id="pf-bio" class="form-textarea">${esc(p.bio || '')}</textarea></div>
          <button type="submit" class="btn btn-primary">Save Profile</button>
        </form>

        <div>
          <form id="pw-form" class="panel-card" style="margin-bottom:20px;" novalidate>
            <h2 class="panel-title" style="margin-bottom:14px;">Change Password</h2>
            <div class="form-group"><label class="form-label" for="pw-cur">Current Password</label><input type="password" id="pw-cur" class="form-control" required></div>
            <div class="form-group"><label class="form-label" for="pw-new">New Password (min 8 characters)</label><input type="password" id="pw-new" class="form-control" required></div>
            <div class="form-group"><label class="form-label" for="pw-conf">Confirm New Password</label><input type="password" id="pw-conf" class="form-control" required></div>
            <button type="submit" class="btn btn-secondary">Update Password</button>
          </form>

          <form id="pref-form" class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">Dashboard Preferences</h2>
            <div class="form-group">
              <label class="form-label" for="pref-rows">Blog Table Rows Per Page</label>
              <select id="pref-rows" class="form-select">
                <option value="5" ${Number(p.rows_per_page) === 5 ? 'selected' : ''}>5 rows</option>
                <option value="10" ${Number(p.rows_per_page) === 10 ? 'selected' : ''}>10 rows</option>
                <option value="20" ${Number(p.rows_per_page) === 20 ? 'selected' : ''}>20 rows</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Preferences</button>
          </form>
        </div>
      </div>
    `;

    let nextAvatar = p.avatar_path || 'assets/images/about-developer.jpg';
    document.getElementById('pf-avatar-file').addEventListener('change', async (e) => {
      const f = e.target.files && e.target.files[0];
      if (!f) return;
      const fd = new FormData();
      fd.set('action', 'upload');
      fd.set('image', f);
      fd.set('alt_text', 'Admin profile avatar');
      try {
        const upRes = await Api.upload('api/media.php', fd);
        nextAvatar = upRes.file_path;
        document.getElementById('pf-avatar-preview').src = Api.resolveUrl(nextAvatar);
        toast('Avatar uploaded. Click "Save Profile" to apply.');
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    document.getElementById('profile-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await Api.post('api/settings.php', {
          section: 'profile',
          full_name: document.getElementById('pf-name').value.trim(),
          email: document.getElementById('pf-email').value.trim(),
          role_title: document.getElementById('pf-role').value.trim(),
          bio: document.getElementById('pf-bio').value.trim(),
          avatar_path: nextAvatar
        });
        toast(res.message);
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    document.getElementById('pw-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await Api.post('api/settings.php', {
          section: 'password',
          current_password: document.getElementById('pw-cur').value,
          new_password: document.getElementById('pw-new').value,
          confirm_password: document.getElementById('pw-conf').value
        });
        e.target.reset();
        toast(res.message);
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    document.getElementById('pref-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await Api.post('api/settings.php', {
          section: 'preferences',
          rows_per_page: Number(document.getElementById('pref-rows').value) || 10
        });
        toast(res.message);
      } catch (err) {
        toast(err.message, 'error');
      }
    });
  };

  /* ---------- 18. GENERAL SETTINGS ---------- */
  window.AdminPages['general-settings'] = async function () {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading site settings...</p></div>';

    let s = {};
    try {
      const res = await Api.get('api/settings.php');
      s = res.settings || {};
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
      return;
    }

    mount.innerHTML = `
      <div class="grid-2">
        <form id="gen-form" class="panel-card" novalidate>
          <h2 class="panel-title" style="margin-bottom:14px;">General Website Details</h2>
          <div class="form-group"><label class="form-label" for="gs-title">Site Name *</label><input type="text" id="gs-title" class="form-control" value="${esc(s.site_title || 'Ritwik Sachdeva')}" required></div>
          <div class="form-group"><label class="form-label" for="gs-tag">Tagline</label><input type="text" id="gs-tag" class="form-control" value="${esc(s.tagline || '')}"></div>
          <div class="grid-2">
            <div class="form-group"><label class="form-label" for="gs-email">Contact Email</label><input type="email" id="gs-email" class="form-control" value="${esc(s.contact_email || '')}"></div>
            <div class="form-group"><label class="form-label" for="gs-phone">Phone Number</label><input type="text" id="gs-phone" class="form-control" value="${esc(s.phone || '')}"></div>
          </div>
          <div class="grid-2">
            <div class="form-group"><label class="form-label" for="gs-loc">Location</label><input type="text" id="gs-loc" class="form-control" value="${esc(s.location || '')}"></div>
            <div class="form-group"><label class="form-label" for="gs-sep">SEO Title Separator</label><input type="text" id="gs-sep" class="form-control" value="${esc(s.seo_separator || '|')}"></div>
          </div>
          <button type="submit" class="btn btn-primary">Save General Settings</button>
        </form>

        <div class="panel-card">
          <h2 class="panel-title" style="margin-bottom:14px;">Social Profile Links</h2>
          <div class="form-group"><label class="form-label" for="gs-ig">Instagram URL</label><input type="url" id="gs-ig" class="form-control" value="${esc(s.instagram_url || '')}"></div>
          <div class="form-group"><label class="form-label" for="gs-li">LinkedIn URL</label><input type="url" id="gs-li" class="form-control" value="${esc(s.linkedin_url || '')}"></div>
          <div class="form-group"><label class="form-label" for="gs-fb">Facebook URL</label><input type="url" id="gs-fb" class="form-control" value="${esc(s.facebook_url || '')}"></div>
        </div>
      </div>
    `;

    document.getElementById('gen-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const res = await Api.post('api/settings.php', {
          section: 'general',
          site_title: document.getElementById('gs-title').value.trim(),
          tagline: document.getElementById('gs-tag').value.trim(),
          contact_email: document.getElementById('gs-email').value.trim(),
          phone: document.getElementById('gs-phone').value.trim(),
          location: document.getElementById('gs-loc').value.trim(),
          seo_separator: document.getElementById('gs-sep').value.trim() || '|',
          instagram_url: document.getElementById('gs-ig').value.trim(),
          linkedin_url: document.getElementById('gs-li').value.trim(),
          facebook_url: document.getElementById('gs-fb').value.trim()
        });
        toast(res.message);
      } catch (err) {
        toast(err.message, 'error');
      }
    });
  };

  /* ---------- BOOTSTRAP ---------- */
  document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const pageKey = body.getAttribute('data-admin-page');
    const title = body.getAttribute('data-page-title') || 'Admin Panel';
    const subtitle = body.getAttribute('data-page-subtitle') || '';

    renderShell(pageKey, title, subtitle);
    if (pageKey && typeof window.AdminPages[pageKey] === 'function') {
      window.AdminPages[pageKey]();
    }
  });
})();
