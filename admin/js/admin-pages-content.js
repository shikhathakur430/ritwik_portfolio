/* ==========================================================================
   RITWIK SACHDEVA — ADMIN PAGE CONTROLLERS (PART 1: DASHBOARD, BLOGS, CASE STUDIES)
   Backed by PHP + MySQL via AdminApi.
   ========================================================================== */

window.AdminPages = window.AdminPages || {};

(function () {
  const { esc, statusBadge, toast, confirmAction, openMediaPicker, initRichEditor, initFaqBuilder } = window.AdminUI;
  const Api = window.AdminApi;

  /* ---------- 2. DASHBOARD ---------- */
  window.AdminPages.dashboard = async function () {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading live database metrics...</p></div>';

    try {
      const data = await Api.get('api/dashboard.php');
      const s = data.stats || {};
      const recentBlogs = data.recent_blogs || [];
      const recentCases = data.recent_cases || [];
      const recentEnq   = data.recent_enquiries || [];
      const recentUpd   = data.recent_updated || [];

      mount.innerHTML = `
        <section class="kpi-grid">
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Total Blogs</span><span class="kpi-icon">${window.AdminUI.ICONS.file}</span></div>
            <div class="kpi-value">${s.blogs_total ?? 0}</div>
            <div class="kpi-meta">${s.blogs_published ?? 0} Published &bull; ${s.blogs_draft ?? 0} Drafts</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Published Blogs</span><span class="kpi-icon">${window.AdminUI.ICONS.eye}</span></div>
            <div class="kpi-value">${s.blogs_published ?? 0}</div>
            <div class="kpi-meta">Live on public website</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Draft Blogs</span><span class="kpi-icon">${window.AdminUI.ICONS.edit}</span></div>
            <div class="kpi-value">${s.blogs_draft ?? 0}</div>
            <div class="kpi-meta">Unpublished drafts</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Total Case Studies</span><span class="kpi-icon">${window.AdminUI.ICONS.briefcase}</span></div>
            <div class="kpi-value">${s.cs_total ?? 0}</div>
            <div class="kpi-meta">${s.cs_published ?? 0} Published &bull; ${s.cs_draft ?? 0} Drafts</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Published Case Studies</span><span class="kpi-icon">${window.AdminUI.ICONS.briefcase}</span></div>
            <div class="kpi-value">${s.cs_published ?? 0}</div>
            <div class="kpi-meta">Live client showcases</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Total Enquiries</span><span class="kpi-icon">${window.AdminUI.ICONS.mail}</span></div>
            <div class="kpi-value">${s.enquiries_total ?? 0}</div>
            <div class="kpi-meta">Saved leads in MySQL</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">New Enquiries</span><span class="kpi-icon">${window.AdminUI.ICONS.mail}</span></div>
            <div class="kpi-value">${s.enquiries_new ?? 0}</div>
            <div class="kpi-meta">Awaiting follow-up</div>
          </div>
          <div class="kpi-card">
            <div class="kpi-top"><span class="kpi-label">Media Library Files</span><span class="kpi-icon">${window.AdminUI.ICONS.image}</span></div>
            <div class="kpi-value">${s.media_total ?? 0}</div>
            <div class="kpi-meta">Active media assets</div>
          </div>
        </section>

        <div class="panel-card" style="margin-bottom:20px;">
          <div class="panel-header">
            <h2 class="panel-title">Quick Actions</h2>
          </div>
          <div class="btn-group">
            <a href="add-blog.php" class="btn btn-primary">+ Add New Blog</a>
            <a href="add-case-study.php" class="btn btn-bronze">+ Add New Case Study</a>
            <a href="media-library.php" class="btn btn-secondary">Media Library</a>
            <a href="seo-management.php" class="btn btn-secondary">SEO Management</a>
            <a href="content-preview.php" class="btn btn-secondary">Content Preview</a>
            <a href="enquiries.php" class="btn btn-secondary">View Enquiries</a>
            <a href="scheduled-content.php" class="btn btn-secondary">Scheduled Calendar</a>
          </div>
        </div>

        <div class="grid-2" style="margin-bottom:20px;">
          <div class="panel-card">
            <div class="panel-header">
              <h2 class="panel-title">Recent Blog Activity</h2>
              <a href="blogs.php" class="btn btn-secondary btn-sm">All Blogs</a>
            </div>
            <div class="table-wrap">
              <table class="admin-table">
                <thead><tr><th>Title</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                  ${recentBlogs.map((b) => `
                    <tr>
                      <td><div class="table-title-main">${esc(b.title)}</div><div class="table-title-sub">${esc(b.category || 'Uncategorized')}</div></td>
                      <td>${esc(b.publish_date || '')}</td>
                      <td>${statusBadge(b.status)}</td>
                      <td><a href="edit-blog.php?id=${encodeURIComponent(b.id)}" class="btn btn-secondary btn-sm">Edit</a></td>
                    </tr>
                  `).join('') || '<tr><td colspan="4" style="text-align:center;padding:18px;">No blogs yet.</td></tr>'}
                </tbody>
              </table>
            </div>
          </div>

          <div class="panel-card">
            <div class="panel-header">
              <h2 class="panel-title">Recent Case Studies</h2>
              <a href="case-studies.php" class="btn btn-secondary btn-sm">All Case Studies</a>
            </div>
            <div class="table-wrap">
              <table class="admin-table">
                <thead><tr><th>Case Study</th><th>Industry</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                  ${recentCases.map((c) => `
                    <tr>
                      <td><div class="table-title-main">${esc(c.title)}</div><div class="table-title-sub">${esc(c.key_results || '')}</div></td>
                      <td>${esc(c.industry || '')}</td>
                      <td>${statusBadge(c.status)}</td>
                      <td><a href="edit-case-study.php?id=${encodeURIComponent(c.id)}" class="btn btn-secondary btn-sm">Edit</a></td>
                    </tr>
                  `).join('') || '<tr><td colspan="4" style="text-align:center;padding:18px;">No case studies yet.</td></tr>'}
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="grid-2">
          <div class="panel-card">
            <div class="panel-header">
              <h2 class="panel-title">Recent Enquiries</h2>
              <a href="enquiries.php" class="btn btn-secondary btn-sm">All Enquiries</a>
            </div>
            <div class="table-wrap">
              <table class="admin-table">
                <thead><tr><th>Lead</th><th>Source</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                  ${recentEnq.map((e) => `
                    <tr>
                      <td><div class="table-title-main">${esc(e.name)}</div><div class="table-title-sub">${esc(e.email)}</div></td>
                      <td>${esc(e.source_form)}</td>
                      <td>${statusBadge(e.status)}</td>
                      <td>${esc(String(e.created_at || '').slice(0, 10))}</td>
                    </tr>
                  `).join('') || '<tr><td colspan="4" style="text-align:center;padding:18px;">No enquiries yet.</td></tr>'}
                </tbody>
              </table>
            </div>
          </div>

          <div class="panel-card">
            <div class="panel-header">
              <h2 class="panel-title">Recently Updated Content</h2>
            </div>
            <div class="table-wrap">
              <table class="admin-table">
                <thead><tr><th>Type</th><th>Title</th><th>Updated</th><th>Status</th></tr></thead>
                <tbody>
                  ${recentUpd.map((item) => `
                    <tr>
                      <td><span class="status-pill" style="background:var(--ad-accent-soft);color:var(--ad-accent);">${esc(item.type)}</span></td>
                      <td><a href="${esc(item.href)}" class="table-title-main" style="text-decoration:underline;text-underline-offset:3px;">${esc(item.title)}</a></td>
                      <td>${esc(item.last_updated || '')}</td>
                      <td>${statusBadge(item.status)}</td>
                    </tr>
                  `).join('') || '<tr><td colspan="4" style="text-align:center;padding:18px;">No content updates yet.</td></tr>'}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      `;
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
    }
  };

  /* ---------- 3. ALL BLOGS ---------- */
  window.AdminPages.blogs = async function () {
    const boot = Api.getBoot();
    const state = {
      q: '',
      category: 'All',
      status: 'All',
      sort: 'date-desc',
      page: 1,
      perPage: Number((boot.user && boot.user.rows_per_page) || 10),
      selected: new Set()
    };

    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading blogs...</p></div>';

    let categories = [];
    try {
      const catRes = await Api.get('api/categories.php');
      categories = catRes.items || [];
    } catch (e) {}

    mount.innerHTML = `
      <div class="panel-card">
        <div class="panel-header">
          <h2 class="panel-title">All Blog Posts</h2>
          <a href="add-blog.php" class="btn btn-primary btn-sm">+ Add New Blog</a>
        </div>

        <div class="table-toolbar">
          <div class="toolbar-filters">
            <input type="search" id="blog-search" class="form-control" placeholder="Search title, slug, keyword...">
            <select id="blog-cat-filter" class="form-select">
              <option value="All">All Categories</option>
              ${categories.map((c) => `<option value="${esc(c.name)}">${esc(c.name)}</option>`).join('')}
            </select>
            <select id="blog-status-filter" class="form-select">
              <option value="All">All Statuses</option>
              <option value="Published">Published</option>
              <option value="Draft">Draft</option>
              <option value="Scheduled">Scheduled</option>
            </select>
            <select id="blog-sort" class="form-select">
              <option value="date-desc">Newest Publish Date</option>
              <option value="date-asc">Oldest Publish Date</option>
              <option value="updated-desc">Recently Updated</option>
              <option value="title-asc">Title A-Z</option>
            </select>
          </div>

          <div class="btn-group">
            <select id="bulk-action-select" class="form-select" style="width:auto;">
              <option value="">Bulk Actions...</option>
              <option value="publish">Set Published</option>
              <option value="draft">Set Draft</option>
              <option value="trash">Move to Trash</option>
            </select>
            <button type="button" id="bulk-apply-btn" class="btn btn-secondary btn-sm">Apply</button>
          </div>
        </div>

        <div class="table-wrap">
          <table class="admin-table blogs-table">
            <thead>
              <tr>
                <th style="width:40px;"><input type="checkbox" id="blog-select-all" aria-label="Select all visible blogs"></th>
                <th>Blog Title &amp; Image</th>
                <th>Category</th>
                <th>Publish Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="blogs-tbody"></tbody>
          </table>
        </div>

        <div class="pagination-bar" id="blogs-pagination"></div>
      </div>
    `;

    async function render() {
      const tbody = document.getElementById('blogs-tbody');
      try {
        const res = await Api.get('api/blogs.php', {
          q: state.q,
          category: state.category,
          status: state.status,
          sort: state.sort,
          page: state.page,
          per_page: state.perPage
        });
        const slice = res.items || [];
        const total = Number(res.total || 0);
        const totalPages = Number(res.total_pages || 1);
        state.page = Number(res.page || 1);
        const start = (state.page - 1) * state.perPage;

        if (!slice.length) {
          tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:28px;color:var(--ad-text-muted);">No matching blogs found.</td></tr>';
        } else {
          tbody.innerHTML = slice.map((b) => `
            <tr>
              <td><input type="checkbox" class="row-check" data-id="${esc(b.id)}" ${state.selected.has(String(b.id)) ? 'checked' : ''} aria-label="Select ${esc(b.title)}"></td>
              <td>
                <div class="table-title-cell">
                  <img src="${esc(Api.resolveUrl(b.featured_image))}" alt="${esc(b.image_alt || b.title)}" class="table-thumb">
                  <div>
                    <div class="table-title-main">${esc(b.title)}</div>
                    <div class="table-title-sub">/${esc(b.slug)}</div>
                  </div>
                </div>
              </td>
              <td>${esc(b.category || 'Uncategorized')}</td>
              <td>${esc(b.publish_date || '')}</td>
              <td>${statusBadge(b.status)}</td>
              <td>
                <div class="action-icon-group">
                  <a href="edit-blog.php?id=${encodeURIComponent(b.id)}" class="action-icon-btn" data-tooltip="Edit" title="Edit" aria-label="Edit ${esc(b.title)}">${window.AdminUI.ICONS.edit}</a>
                  <a href="content-preview.php?type=blog&id=${encodeURIComponent(b.id)}" class="action-icon-btn" data-tooltip="Preview" title="Preview" aria-label="Preview ${esc(b.title)}">${window.AdminUI.ICONS.eye}</a>
                  <button type="button" class="action-icon-btn is-danger" data-del-blog="${esc(b.id)}" data-del-title="${esc(b.title)}" data-tooltip="Delete" title="Delete" aria-label="Delete ${esc(b.title)}">${window.AdminUI.ICONS.trash}</button>
                </div>
              </td>
            </tr>
          `).join('');
        }

        document.getElementById('blogs-pagination').innerHTML = `
          <span>Showing ${total ? start + 1 : 0}-${Math.min(start + slice.length, total)} of ${total} blogs</span>
          <div class="btn-group">
            <button type="button" class="btn btn-secondary btn-sm" id="pg-prev" ${state.page <= 1 ? 'disabled' : ''}>Prev</button>
            <span>Page ${state.page} / ${totalPages}</span>
            <button type="button" class="btn btn-secondary btn-sm" id="pg-next" ${state.page >= totalPages ? 'disabled' : ''}>Next</button>
          </div>
        `;

        document.getElementById('pg-prev').onclick = () => { if (state.page > 1) { state.page--; render(); } };
        document.getElementById('pg-next').onclick = () => { if (state.page < totalPages) { state.page++; render(); } };

        tbody.querySelectorAll('.row-check').forEach((cb) => {
          cb.addEventListener('change', () => {
            const id = cb.getAttribute('data-id');
            if (cb.checked) state.selected.add(id); else state.selected.delete(id);
          });
        });

        tbody.querySelectorAll('[data-del-blog]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-del-blog');
            const title = btn.getAttribute('data-del-title') || 'this blog';
            confirmAction('Move Blog to Trash', `Move "${title}" to Recently Deleted?`, 'Move to Trash', async () => {
              try {
                await Api.post('api/blogs.php', { action: 'soft_delete', id: Number(id) });
                state.selected.delete(id);
                toast('Blog moved to Trash.');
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

    let searchTimer = null;
    document.getElementById('blog-search').addEventListener('input', (e) => {
      state.q = e.target.value.trim();
      state.page = 1;
      clearTimeout(searchTimer);
      searchTimer = setTimeout(render, 200);
    });
    document.getElementById('blog-cat-filter').addEventListener('change', (e) => { state.category = e.target.value; state.page = 1; render(); });
    document.getElementById('blog-status-filter').addEventListener('change', (e) => { state.status = e.target.value; state.page = 1; render(); });
    document.getElementById('blog-sort').addEventListener('change', (e) => { state.sort = e.target.value; render(); });

    document.getElementById('blog-select-all').addEventListener('change', (e) => {
      document.querySelectorAll('#blogs-tbody .row-check').forEach((cb) => {
        cb.checked = e.target.checked;
        const id = cb.getAttribute('data-id');
        if (e.target.checked) state.selected.add(id); else state.selected.delete(id);
      });
    });

    document.getElementById('bulk-apply-btn').addEventListener('click', async () => {
      const bulkAction = document.getElementById('bulk-action-select').value;
      if (!bulkAction) { toast('Choose a bulk action first.', 'warn'); return; }
      if (!state.selected.size) { toast('Select at least one blog row.', 'warn'); return; }
      try {
        const res = await Api.post('api/blogs.php', {
          action: 'bulk',
          bulk_action: bulkAction,
          ids: Array.from(state.selected).map(Number)
        });
        state.selected.clear();
        document.getElementById('blog-select-all').checked = false;
        toast(res.message || 'Bulk action applied.');
        render();
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    render();
  };

  /* ---------- 4 & 5. ADD / EDIT BLOG EDITOR ---------- */
  async function initBlogEditor(isEdit) {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading blog editor...</p></div>';

    const params = new URLSearchParams(window.location.search);
    const paramId = Number(params.get('id') || 0);

    let categories = [];
    let allBlogs = [];
    let current = {
      id: 0,
      title: '',
      slug: '',
      category_id: null,
      featured_image: 'assets/images/project-creative.jpg',
      image_alt: '',
      short_description: '',
      content_html: '<h2>Article Section Heading</h2><p>Start writing structured content here...</p>',
      faq_heading: 'FAQs',
      faqs: [],
      after_faq_html: '',
      seo_title: '',
      meta_description: '',
      focus_keyword: '',
      publish_date: Api.today(),
      publish_time: '10:00',
      status: 'Draft'
    };

    try {
      const catRes = await Api.get('api/categories.php');
      categories = catRes.items || [];
      if (categories.length) current.category_id = Number(categories[0].id);

      if (isEdit) {
        const listRes = await Api.get('api/blogs.php', { per_page: 50 });
        allBlogs = listRes.items || [];
        const targetId = paramId || (allBlogs[0] ? Number(allBlogs[0].id) : 0);
        if (!targetId) {
          mount.innerHTML = '<div class="panel-card"><p>No blogs found. <a href="add-blog.php" class="btn btn-primary btn-sm">Add New Blog</a></p></div>';
          return;
        }
        const detail = await Api.get('api/blogs.php', { id: targetId });
        current = detail.blog;
      }
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
      return;
    }

    mount.innerHTML = `
      ${isEdit ? `
        <div class="panel-card" style="margin-bottom:18px;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <strong style="font-size:0.86rem;">Editing Blog:</strong>
            <select id="edit-blog-switcher" class="form-select" style="width:auto;max-width:440px;">
              ${allBlogs.map((b) => `<option value="${esc(b.id)}" ${Number(b.id) === Number(current.id) ? 'selected' : ''}>${esc(b.title)} (${esc(b.status)})</option>`).join('')}
            </select>
          </div>
          <a href="blogs.php" class="btn btn-secondary btn-sm">&larr; Back to All Blogs</a>
        </div>
      ` : ''}

      <form id="blog-editor-form" class="editor-layout" novalidate>
        <div>
          <div class="panel-card">
            <div class="form-group">
              <label class="form-label" for="bf-title">Blog Title *</label>
              <input type="text" id="bf-title" class="form-control" value="${esc(current.title)}" placeholder="e.g. How to Audit Google Ads Wasted Spend" required>
            </div>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label" for="bf-slug">URL Slug *</label>
                <input type="text" id="bf-slug" class="form-control" value="${esc(current.slug)}" placeholder="how-to-audit-google-ads-wasted-spend" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="bf-category">Category</label>
                <select id="bf-category" class="form-select">
                  ${categories.map((c) => `<option value="${esc(c.id)}" ${Number(c.id) === Number(current.category_id) ? 'selected' : ''}>${esc(c.name)}</option>`).join('')}
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label" for="bf-desc">Short Description</label>
              <textarea id="bf-desc" class="form-textarea" placeholder="Concise excerpt used in listing cards...">${esc(current.short_description || '')}</textarea>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label">Main Content (Rich Text Editor)</label>
              <div id="bf-rte-mount"></div>
            </div>
          </div>

          <div class="panel-card">
            <div class="panel-header">
              <h2 class="panel-title">FAQ Section</h2>
              <button type="button" id="bf-add-faq" class="btn btn-secondary btn-sm">+ Add FAQ</button>
            </div>
            <div class="form-group">
              <label class="form-label" for="bf-faq-heading">FAQ Section Heading</label>
              <input type="text" id="bf-faq-heading" class="form-control" value="${esc(current.faq_heading || 'FAQs')}">
            </div>
            <div id="bf-faq-list"></div>
          </div>

          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">SEO Meta Settings</h2>
            <div class="form-group">
              <label class="form-label" for="bf-seo-title">SEO Title</label>
              <input type="text" id="bf-seo-title" class="form-control" value="${esc(current.seo_title || '')}">
              <div class="form-hint"><span>Recommended: 50-60 characters</span><span id="bf-seo-title-count">0 chars</span></div>
            </div>
            <div class="form-group">
              <label class="form-label" for="bf-meta-desc">Meta Description</label>
              <textarea id="bf-meta-desc" class="form-textarea">${esc(current.meta_description || '')}</textarea>
              <div class="form-hint"><span>Recommended: 120-160 characters</span><span id="bf-meta-desc-count">0 chars</span></div>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="bf-keyword">Focus Keyword</label>
              <input type="text" id="bf-keyword" class="form-control" value="${esc(current.focus_keyword || '')}">
            </div>
          </div>
        </div>

        <div>
          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">Publishing</h2>
            <div class="form-group">
              <label class="form-label" for="bf-status">Status</label>
              <select id="bf-status" class="form-select">
                <option value="Draft" ${current.status === 'Draft' ? 'selected' : ''}>Draft</option>
                <option value="Published" ${current.status === 'Published' ? 'selected' : ''}>Published</option>
                <option value="Scheduled" ${current.status === 'Scheduled' ? 'selected' : ''}>Scheduled</option>
              </select>
            </div>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label" for="bf-date">Publish Date</label>
                <input type="date" id="bf-date" class="form-control" value="${esc(current.publish_date || Api.today())}">
              </div>
              <div class="form-group">
                <label class="form-label" for="bf-time">Publish Time</label>
                <input type="time" id="bf-time" class="form-control" value="${esc((current.publish_time || '10:00').slice(0, 5))}">
              </div>
            </div>
            <div class="btn-group" style="flex-direction:column;align-items:stretch;">
              <button type="submit" id="bf-save-btn" class="btn btn-primary">${isEdit ? 'Update Blog' : 'Save Blog'}</button>
              <button type="button" id="bf-preview-btn" class="btn btn-secondary">Preview Before Publishing</button>
              ${isEdit && current.status === 'Published' ? `<a href="../blog.php?slug=${encodeURIComponent(current.slug)}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="text-align:center;">View Public Post &rarr;</a>` : ''}
            </div>
          </div>

          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">Featured Image</h2>
            <div style="border-radius:10px;overflow:hidden;border:1px solid var(--ad-border);margin-bottom:12px;background:var(--ad-surface-alt);">
              <img id="bf-img-preview" src="${esc(Api.resolveUrl(current.featured_image))}" alt="${esc(current.image_alt || 'Preview')}" style="width:100%;aspect-ratio:16/10;object-fit:cover;">
            </div>
            <div class="form-group">
              <label class="form-label" for="bf-img-url">Image Path / URL</label>
              <input type="text" id="bf-img-url" class="form-control" value="${esc(current.featured_image || '')}">
            </div>
            <div class="btn-group" style="margin-bottom:12px;">
              <button type="button" id="bf-pick-media" class="btn btn-secondary btn-sm">Choose from Media Library</button>
              <label class="btn btn-secondary btn-sm" style="margin:0;">
                Upload Image
                <input type="file" id="bf-local-file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
              </label>
            </div>
            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="bf-img-alt">Image Alt Text</label>
              <input type="text" id="bf-img-alt" class="form-control" value="${esc(current.image_alt || '')}">
            </div>
          </div>
        </div>
      </form>
    `;

    if (isEdit) {
      document.getElementById('edit-blog-switcher').addEventListener('change', (e) => {
        window.location.href = `edit-blog.php?id=${encodeURIComponent(e.target.value)}`;
      });
    }

    const rte = initRichEditor(document.getElementById('bf-rte-mount'), current.content_html, false);
    const faqCtrl = initFaqBuilder(document.getElementById('bf-faq-list'), document.getElementById('bf-add-faq'), current.faqs);

    const titleEl = document.getElementById('bf-title');
    const slugEl = document.getElementById('bf-slug');
    let slugEdited = isEdit && Boolean(current.slug);
    slugEl.addEventListener('input', () => { slugEdited = true; });
    titleEl.addEventListener('input', () => { if (!slugEdited) slugEl.value = Api.slugify(titleEl.value); });

    const seoTitleEl = document.getElementById('bf-seo-title');
    const metaDescEl = document.getElementById('bf-meta-desc');
    const syncCounts = () => {
      document.getElementById('bf-seo-title-count').textContent = `${seoTitleEl.value.length} chars`;
      document.getElementById('bf-meta-desc-count').textContent = `${metaDescEl.value.length} chars`;
    };
    seoTitleEl.addEventListener('input', syncCounts);
    metaDescEl.addEventListener('input', syncCounts);
    syncCounts();

    const imgUrlEl = document.getElementById('bf-img-url');
    const imgAltEl = document.getElementById('bf-img-alt');
    const imgPreviewEl = document.getElementById('bf-img-preview');
    imgUrlEl.addEventListener('input', () => { imgPreviewEl.src = Api.resolveUrl(imgUrlEl.value); });

    document.getElementById('bf-pick-media').addEventListener('click', () => {
      openMediaPicker((url, alt) => {
        imgUrlEl.value = Api.normalizeStorePath(url);
        imgPreviewEl.src = Api.resolveUrl(url);
        if (!imgAltEl.value.trim()) imgAltEl.value = alt;
      });
    });

    document.getElementById('bf-local-file').addEventListener('change', async (e) => {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      const fd = new FormData();
      fd.set('action', 'upload');
      fd.set('image', file);
      fd.set('alt_text', imgAltEl.value.trim());
      try {
        const upRes = await Api.upload('api/media.php', fd);
        imgUrlEl.value = upRes.file_path;
        imgPreviewEl.src = Api.resolveUrl(upRes.file_path);
        toast('Image uploaded to server and selected.');
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    function collectPayload() {
      const catSel = document.getElementById('bf-category');
      return {
        id: Number(current.id || 0),
        title: titleEl.value.trim(),
        slug: slugEl.value.trim() || Api.slugify(titleEl.value),
        category_id: catSel.value ? Number(catSel.value) : null,
        category: catSel.options[catSel.selectedIndex] ? catSel.options[catSel.selectedIndex].textContent : '',
        featured_image: Api.normalizeStorePath(imgUrlEl.value.trim()) || 'assets/images/project-creative.jpg',
        image_alt: imgAltEl.value.trim(),
        short_description: document.getElementById('bf-desc').value.trim(),
        content_html: rte.getHtml(),
        faq_heading: document.getElementById('bf-faq-heading').value.trim() || 'FAQs',
        faqs: faqCtrl.getFaqs(),
        after_faq_html: current.after_faq_html || '',
        seo_title: seoTitleEl.value.trim() || titleEl.value.trim(),
        meta_description: metaDescEl.value.trim(),
        focus_keyword: document.getElementById('bf-keyword').value.trim(),
        status: document.getElementById('bf-status').value,
        publish_date: document.getElementById('bf-date').value || Api.today(),
        publish_time: document.getElementById('bf-time').value || '10:00'
      };
    }

    document.getElementById('bf-preview-btn').addEventListener('click', () => {
      const draft = collectPayload();
      if (!draft.title) { toast('Enter a blog title to preview.', 'warn'); return; }
      Api.setPreviewDraft({ type: 'blog', item: draft });
      window.location.href = 'content-preview.php?draft=1';
    });

    document.getElementById('blog-editor-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = collectPayload();
      if (!data.title) { toast('Blog title is required.', 'error'); titleEl.focus(); return; }
      const saveBtn = document.getElementById('bf-save-btn');
      saveBtn.disabled = true;
      try {
        const res = await Api.post('api/blogs.php', data);
        toast(res.message || 'Blog saved to MySQL.');
        if (!isEdit && res.id) {
          window.setTimeout(() => { window.location.href = `edit-blog.php?id=${encodeURIComponent(res.id)}`; }, 450);
        } else {
          current.id = res.id || current.id;
          current.slug = res.slug || current.slug;
        }
      } catch (err) {
        toast(err.message, 'error');
      } finally {
        saveBtn.disabled = false;
      }
    });
  }

  window.AdminPages['add-blog'] = () => initBlogEditor(false);
  window.AdminPages['edit-blog'] = () => initBlogEditor(true);

  /* ---------- 6. BLOG CATEGORIES ---------- */
  window.AdminPages['blog-categories'] = async function () {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = `
      <div class="grid-2">
        <div class="panel-card">
          <h2 class="panel-title" style="margin-bottom:14px;" id="cat-form-heading">Add New Category</h2>
          <form id="cat-form" novalidate>
            <input type="hidden" id="cat-id">
            <div class="form-group">
              <label class="form-label" for="cat-name">Category Name *</label>
              <input type="text" id="cat-name" class="form-control" placeholder="e.g. Conversion Optimization" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="cat-slug">Slug</label>
              <input type="text" id="cat-slug" class="form-control" placeholder="conversion-optimization">
            </div>
            <div class="form-group">
              <label class="form-label" for="cat-desc">Description</label>
              <textarea id="cat-desc" class="form-textarea" placeholder="Short category summary..."></textarea>
            </div>
            <div class="btn-group">
              <button type="submit" class="btn btn-primary" id="cat-save-btn">Save Category</button>
              <button type="button" class="btn btn-secondary" id="cat-reset-btn" style="display:none;">Cancel Edit</button>
            </div>
          </form>
        </div>

        <div class="panel-card">
          <div class="panel-header">
            <h2 class="panel-title">Existing Categories</h2>
            <input type="search" id="cat-search" class="form-control" style="width:200px;" placeholder="Filter categories...">
          </div>
          <div class="table-wrap">
            <table class="admin-table">
              <thead><tr><th>Name &amp; Slug</th><th>Blogs</th><th>Actions</th></tr></thead>
              <tbody id="cat-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    `;

    const nameEl = document.getElementById('cat-name');
    const slugEl = document.getElementById('cat-slug');
    const descEl = document.getElementById('cat-desc');
    const idEl = document.getElementById('cat-id');
    const resetBtn = document.getElementById('cat-reset-btn');
    let search = '';
    let cachedCats = [];

    nameEl.addEventListener('input', () => {
      if (!idEl.value) slugEl.value = Api.slugify(nameEl.value);
    });

    function clearForm() {
      idEl.value = '';
      nameEl.value = '';
      slugEl.value = '';
      descEl.value = '';
      document.getElementById('cat-form-heading').textContent = 'Add New Category';
      resetBtn.style.display = 'none';
    }
    resetBtn.addEventListener('click', clearForm);

    async function render(reload) {
      if (reload) {
        const res = await Api.get('api/categories.php');
        cachedCats = res.items || [];
      }
      const cats = cachedCats.filter((c) => !search || c.name.toLowerCase().includes(search));
      const tbody = document.getElementById('cat-tbody');
      tbody.innerHTML = cats.map((c) => `
        <tr>
          <td>
            <div class="table-title-main">${esc(c.name)}</div>
            <div class="table-title-sub">/${esc(c.slug)} &mdash; ${esc(c.description || '')}</div>
          </td>
          <td><span class="status-pill status-published">${Number(c.blog_count || 0)}</span></td>
          <td>
            <div class="btn-group">
              <button type="button" class="btn btn-secondary btn-sm" data-cat-edit="${esc(c.id)}">Edit</button>
              <button type="button" class="btn btn-danger btn-sm" data-cat-del="${esc(c.id)}">Delete</button>
            </div>
          </td>
        </tr>
      `).join('') || '<tr><td colspan="3" style="text-align:center;padding:20px;">No matching categories.</td></tr>';

      tbody.querySelectorAll('[data-cat-edit]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const item = cachedCats.find((c) => String(c.id) === btn.getAttribute('data-cat-edit'));
          if (!item) return;
          idEl.value = item.id;
          nameEl.value = item.name;
          slugEl.value = item.slug;
          descEl.value = item.description || '';
          document.getElementById('cat-form-heading').textContent = `Edit: ${item.name}`;
          resetBtn.style.display = 'inline-flex';
        });
      });

      tbody.querySelectorAll('[data-cat-del]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const id = btn.getAttribute('data-cat-del');
          const item = cachedCats.find((c) => String(c.id) === id);
          if (!item) return;
          confirmAction('Delete Category', `Delete category "${item.name}"? Blogs in it will remain uncategorized.`, 'Delete', async () => {
            try {
              await Api.post('api/categories.php', { action: 'delete', id: Number(id) });
              toast('Category deleted.');
              await render(true);
            } catch (err) {
              toast(err.message, 'error');
            }
          });
        });
      });
    }

    document.getElementById('cat-search').addEventListener('input', (e) => {
      search = e.target.value.trim().toLowerCase();
      render(false);
    });

    document.getElementById('cat-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = nameEl.value.trim();
      if (!name) { toast('Category name is required.', 'error'); return; }
      try {
        await Api.post('api/categories.php', {
          action: 'save',
          id: Number(idEl.value || 0),
          name,
          slug: slugEl.value.trim() || Api.slugify(name),
          description: descEl.value.trim()
        });
        toast(`Category "${name}" saved.`);
        clearForm();
        await render(true);
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    await render(true);
  };

  /* ---------- 7. ALL CASE STUDIES ---------- */
  window.AdminPages['case-studies'] = async function () {
    const mount = document.getElementById('admin-page-content');
    const state = { q: '', industry: 'All', status: 'All' };

    mount.innerHTML = `
      <div class="panel-card">
        <div class="panel-header">
          <h2 class="panel-title">All Case Studies</h2>
          <a href="add-case-study.php" class="btn btn-primary btn-sm">+ Add New Case Study</a>
        </div>
        <div class="table-toolbar">
          <div class="toolbar-filters">
            <input type="search" id="cs-search" class="form-control" placeholder="Search title, service, results...">
            <select id="cs-industry-filter" class="form-select">
              <option value="All">All Industries</option>
            </select>
            <select id="cs-status-filter" class="form-select">
              <option value="All">All Statuses</option>
              <option value="Published">Published</option>
              <option value="Draft">Draft</option>
              <option value="Scheduled">Scheduled</option>
            </select>
          </div>
        </div>
        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Case Study Title</th>
                <th>Industry</th>
                <th>Service</th>
                <th>Key Results</th>
                <th>Publish Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="cs-tbody"></tbody>
          </table>
        </div>
      </div>
    `;

    async function render() {
      const tbody = document.getElementById('cs-tbody');
      try {
        const res = await Api.get('api/case_studies.php', {
          q: state.q,
          industry: state.industry,
          status: state.status
        });
        const list = res.items || [];
        const industries = res.industries || [];
        const indSel = document.getElementById('cs-industry-filter');
        indSel.innerHTML = '<option value="All">All Industries</option>' +
          industries.map((ind) => `<option value="${esc(ind)}" ${state.industry === ind ? 'selected' : ''}>${esc(ind)}</option>`).join('');

        tbody.innerHTML = list.map((c) => `
          <tr>
            <td>
              <div class="table-title-cell">
                <img src="${esc(Api.resolveUrl(c.featured_image))}" alt="${esc(c.image_alt || c.title)}" class="table-thumb">
                <div>
                  <div class="table-title-main">${esc(c.title)}</div>
                  <div class="table-title-sub">/${esc(c.slug)}</div>
                </div>
              </div>
            </td>
            <td>${esc(c.industry || '')}</td>
            <td>${esc(c.service || '')}</td>
            <td style="font-weight:600;color:var(--ad-accent);">${esc(c.key_results || '')}</td>
            <td>${esc(c.publish_date || '')}</td>
            <td>${statusBadge(c.status)}</td>
            <td>
              <div class="btn-group">
                <a href="edit-case-study.php?id=${encodeURIComponent(c.id)}" class="btn btn-secondary btn-sm">Edit</a>
                <a href="content-preview.php?type=case-study&id=${encodeURIComponent(c.id)}" class="btn btn-secondary btn-sm">Preview</a>
                <button type="button" class="btn btn-secondary btn-sm" data-dup-cs="${esc(c.id)}">Duplicate</button>
                <button type="button" class="btn btn-danger btn-sm" data-del-cs="${esc(c.id)}" data-del-title="${esc(c.title)}">Delete</button>
              </div>
            </td>
          </tr>
        `).join('') || '<tr><td colspan="7" style="text-align:center;padding:24px;">No case studies match your filters.</td></tr>';

        tbody.querySelectorAll('[data-dup-cs]').forEach((btn) => {
          btn.addEventListener('click', async () => {
            try {
              await Api.post('api/case_studies.php', { action: 'duplicate', id: Number(btn.getAttribute('data-dup-cs')) });
              toast('Case study duplicated as Draft.');
              render();
            } catch (err) {
              toast(err.message, 'error');
            }
          });
        });

        tbody.querySelectorAll('[data-del-cs]').forEach((btn) => {
          btn.addEventListener('click', () => {
            const id = Number(btn.getAttribute('data-del-cs'));
            const title = btn.getAttribute('data-del-title') || 'this case study';
            confirmAction('Move Case Study to Trash', `Move "${title}" to Recently Deleted?`, 'Move to Trash', async () => {
              try {
                await Api.post('api/case_studies.php', { action: 'soft_delete', id });
                toast('Case study moved to Trash.');
                render();
              } catch (err) {
                toast(err.message, 'error');
              }
            });
          });
        });
      } catch (err) {
        tbody.innerHTML = `<tr><td colspan="7" style="color:var(--ad-danger);padding:20px;">${esc(err.message)}</td></tr>`;
      }
    }

    let t = null;
    document.getElementById('cs-search').addEventListener('input', (e) => {
      state.q = e.target.value.trim();
      clearTimeout(t);
      t = setTimeout(render, 200);
    });
    document.getElementById('cs-industry-filter').addEventListener('change', (e) => { state.industry = e.target.value; render(); });
    document.getElementById('cs-status-filter').addEventListener('change', (e) => { state.status = e.target.value; render(); });

    render();
  };

  /* ---------- 8 & 9. ADD / EDIT CASE STUDY EDITOR ---------- */
  async function initCaseStudyEditor(isEdit) {
    const mount = document.getElementById('admin-page-content');
    mount.innerHTML = '<div class="panel-card"><p style="color:var(--ad-text-muted);margin:0;">Loading case study editor...</p></div>';

    const params = new URLSearchParams(window.location.search);
    const paramId = Number(params.get('id') || 0);
    let allItems = [];
    let current = {
      id: 0,
      title: '',
      slug: '',
      industry: '',
      service: '',
      key_results: '',
      meta_badge: '',
      featured_image: 'assets/images/project-business.jpg',
      image_alt: '',
      lead_intro_html: '<p>Brief summary paragraph introducing the client case study...</p>',
      overview_html: '<p>Industry, service scope, and primary goal...</p>',
      challenge_html: '<p>Describe the bottlenecks before the campaign...</p>',
      approach_html: '<p>Explain targeting, creative strategy, and execution framework...</p>',
      implemented_html: '<ul><li>Action item 1</li><li>Action item 2</li></ul>',
      results_html: '<p>Outline measurable outcomes...</p>',
      takeaways_html: '<p>Key lessons from the engagement...</p>',
      faqs: [],
      cta_heading: 'Want Similar Results for Your Business?',
      cta_text: 'Get in touch to review your current ad account and funnel.',
      cta_btn_text: 'Book a Consultation',
      cta_btn_url: 'contact.php',
      seo_title: '',
      meta_description: '',
      publish_date: Api.today(),
      publish_time: '10:00',
      status: 'Draft'
    };

    try {
      if (isEdit) {
        const listRes = await Api.get('api/case_studies.php');
        allItems = listRes.items || [];
        const targetId = paramId || (allItems[0] ? Number(allItems[0].id) : 0);
        if (!targetId) {
          mount.innerHTML = '<div class="panel-card"><p>No case studies found. <a href="add-case-study.php" class="btn btn-primary btn-sm">Add New Case Study</a></p></div>';
          return;
        }
        const detail = await Api.get('api/case_studies.php', { id: targetId });
        current = detail.case_study;
      }
    } catch (err) {
      mount.innerHTML = `<div class="panel-card"><p style="color:var(--ad-danger);margin:0;">${esc(err.message)}</p></div>`;
      return;
    }

    mount.innerHTML = `
      ${isEdit ? `
        <div class="panel-card" style="margin-bottom:18px;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <strong style="font-size:0.86rem;">Editing Case Study:</strong>
            <select id="edit-cs-switcher" class="form-select" style="width:auto;max-width:440px;">
              ${allItems.map((c) => `<option value="${esc(c.id)}" ${Number(c.id) === Number(current.id) ? 'selected' : ''}>${esc(c.title)} (${esc(c.status)})</option>`).join('')}
            </select>
          </div>
          <a href="case-studies.php" class="btn btn-secondary btn-sm">&larr; Back to All Case Studies</a>
        </div>
      ` : ''}

      <form id="cs-editor-form" class="editor-layout" novalidate>
        <div>
          <div class="panel-card">
            <div class="form-group">
              <label class="form-label" for="csf-title">Case Study Title *</label>
              <input type="text" id="csf-title" class="form-control" value="${esc(current.title)}" required>
            </div>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label" for="csf-industry">Industry *</label>
                <input type="text" id="csf-industry" class="form-control" value="${esc(current.industry || '')}" placeholder="e.g. Education & Coaching" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="csf-service">Service *</label>
                <input type="text" id="csf-service" class="form-control" value="${esc(current.service || '')}" placeholder="e.g. Meta Ads" required>
              </div>
            </div>
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label" for="csf-results-summary">Key Results Summary</label>
                <input type="text" id="csf-results-summary" class="form-control" value="${esc(current.key_results || '')}" placeholder="e.g. 338 Conversations • ₹12.26 CPL">
              </div>
              <div class="form-group">
                <label class="form-label" for="csf-slug">URL Slug *</label>
                <input type="text" id="csf-slug" class="form-control" value="${esc(current.slug)}" required>
              </div>
            </div>
          </div>

          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">Case Study Narrative (Rich Text Editors)</h2>
            <div class="form-group"><label class="form-label">Lead Intro / Key Figures Block</label><div id="rte-lead"></div></div>
            <div class="form-group"><label class="form-label">Project Overview</label><div id="rte-overview"></div></div>
            <div class="form-group"><label class="form-label">The Challenge</label><div id="rte-challenge"></div></div>
            <div class="form-group"><label class="form-label">Our Approach</label><div id="rte-approach"></div></div>
            <div class="form-group"><label class="form-label">What We Implemented</label><div id="rte-implemented"></div></div>
            <div class="form-group"><label class="form-label">Results</label><div id="rte-results"></div></div>
            <div class="form-group" style="margin-bottom:0;"><label class="form-label">Key Takeaways</label><div id="rte-takeaways"></div></div>
          </div>

          <div class="panel-card">
            <div class="panel-header">
              <h2 class="panel-title">FAQs</h2>
              <button type="button" id="csf-add-faq" class="btn btn-secondary btn-sm">+ Add FAQ</button>
            </div>
            <div id="csf-faq-list"></div>
          </div>

          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">CTA Section &amp; SEO</h2>
            <div class="form-group">
              <label class="form-label" for="csf-cta-head">CTA Heading</label>
              <input type="text" id="csf-cta-head" class="form-control" value="${esc(current.cta_heading || '')}">
            </div>
            <div class="form-group">
              <label class="form-label" for="csf-cta-text">CTA Copy</label>
              <textarea id="csf-cta-text" class="form-textarea">${esc(current.cta_text || '')}</textarea>
            </div>
            <div class="grid-2">
              <div class="form-group"><label class="form-label" for="csf-cta-btn">CTA Button Text</label><input type="text" id="csf-cta-btn" class="form-control" value="${esc(current.cta_btn_text || '')}"></div>
              <div class="form-group"><label class="form-label" for="csf-cta-url">CTA Button URL</label><input type="text" id="csf-cta-url" class="form-control" value="${esc(current.cta_btn_url || '')}"></div>
            </div>
            <div class="form-group"><label class="form-label" for="csf-seo-title">SEO Title</label><input type="text" id="csf-seo-title" class="form-control" value="${esc(current.seo_title || '')}"></div>
            <div class="form-group" style="margin-bottom:0;"><label class="form-label" for="csf-meta-desc">Meta Description</label><textarea id="csf-meta-desc" class="form-textarea">${esc(current.meta_description || '')}</textarea></div>
          </div>
        </div>

        <div>
          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">Publishing</h2>
            <div class="form-group">
              <label class="form-label" for="csf-status">Status</label>
              <select id="csf-status" class="form-select">
                <option value="Draft" ${current.status === 'Draft' ? 'selected' : ''}>Draft</option>
                <option value="Published" ${current.status === 'Published' ? 'selected' : ''}>Published</option>
                <option value="Scheduled" ${current.status === 'Scheduled' ? 'selected' : ''}>Scheduled</option>
              </select>
            </div>
            <div class="grid-2">
              <div class="form-group"><label class="form-label" for="csf-date">Publish Date</label><input type="date" id="csf-date" class="form-control" value="${esc(current.publish_date || Api.today())}"></div>
              <div class="form-group"><label class="form-label" for="csf-time">Publish Time</label><input type="time" id="csf-time" class="form-control" value="${esc((current.publish_time || '10:00').slice(0, 5))}"></div>
            </div>
            <div class="btn-group" style="flex-direction:column;align-items:stretch;">
              <button type="submit" id="csf-save-btn" class="btn btn-primary">${isEdit ? 'Update Case Study' : 'Save Case Study'}</button>
              <button type="button" id="csf-preview-btn" class="btn btn-secondary">Preview Before Publishing</button>
              ${isEdit && current.status === 'Published' ? `<a href="../case-study.php?slug=${encodeURIComponent(current.slug)}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="text-align:center;">View Public Case Study &rarr;</a>` : ''}
            </div>
          </div>

          <div class="panel-card">
            <h2 class="panel-title" style="margin-bottom:14px;">Featured Image</h2>
            <div style="border-radius:10px;overflow:hidden;border:1px solid var(--ad-border);margin-bottom:12px;">
              <img id="csf-img-preview" src="${esc(Api.resolveUrl(current.featured_image))}" alt="${esc(current.image_alt || 'Preview')}" style="width:100%;aspect-ratio:16/10;object-fit:cover;">
            </div>
            <div class="form-group"><label class="form-label" for="csf-img-url">Image Path / URL</label><input type="text" id="csf-img-url" class="form-control" value="${esc(current.featured_image || '')}"></div>
            <div class="btn-group" style="margin-bottom:12px;">
              <button type="button" id="csf-pick-media" class="btn btn-secondary btn-sm">Choose from Media Library</button>
              <label class="btn btn-secondary btn-sm" style="margin:0;">Upload Image<input type="file" id="csf-local-file" accept="image/jpeg,image/png,image/webp,image/gif" hidden></label>
            </div>
            <div class="form-group" style="margin-bottom:0;"><label class="form-label" for="csf-img-alt">Image Alt Text</label><input type="text" id="csf-img-alt" class="form-control" value="${esc(current.image_alt || '')}"></div>
          </div>
        </div>
      </form>
    `;

    if (isEdit) {
      document.getElementById('edit-cs-switcher').addEventListener('change', (e) => {
        window.location.href = `edit-case-study.php?id=${encodeURIComponent(e.target.value)}`;
      });
    }

    const rtes = {
      lead: initRichEditor(document.getElementById('rte-lead'), current.lead_intro_html, true),
      overview: initRichEditor(document.getElementById('rte-overview'), current.overview_html, true),
      challenge: initRichEditor(document.getElementById('rte-challenge'), current.challenge_html, true),
      approach: initRichEditor(document.getElementById('rte-approach'), current.approach_html, true),
      implemented: initRichEditor(document.getElementById('rte-implemented'), current.implemented_html, true),
      results: initRichEditor(document.getElementById('rte-results'), current.results_html, true),
      takeaways: initRichEditor(document.getElementById('rte-takeaways'), current.takeaways_html, true)
    };
    const faqCtrl = initFaqBuilder(document.getElementById('csf-faq-list'), document.getElementById('csf-add-faq'), current.faqs);

    const titleEl = document.getElementById('csf-title');
    const slugEl = document.getElementById('csf-slug');
    let slugEdited = isEdit && Boolean(current.slug);
    slugEl.addEventListener('input', () => { slugEdited = true; });
    titleEl.addEventListener('input', () => { if (!slugEdited) slugEl.value = Api.slugify(titleEl.value); });

    const imgUrlEl = document.getElementById('csf-img-url');
    const imgAltEl = document.getElementById('csf-img-alt');
    const imgPreviewEl = document.getElementById('csf-img-preview');
    imgUrlEl.addEventListener('input', () => { imgPreviewEl.src = Api.resolveUrl(imgUrlEl.value); });

    document.getElementById('csf-pick-media').addEventListener('click', () => {
      openMediaPicker((url, alt) => {
        imgUrlEl.value = Api.normalizeStorePath(url);
        imgPreviewEl.src = Api.resolveUrl(url);
        if (!imgAltEl.value.trim()) imgAltEl.value = alt;
      });
    });

    document.getElementById('csf-local-file').addEventListener('change', async (e) => {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      const fd = new FormData();
      fd.set('action', 'upload');
      fd.set('image', file);
      fd.set('alt_text', imgAltEl.value.trim());
      try {
        const upRes = await Api.upload('api/media.php', fd);
        imgUrlEl.value = upRes.file_path;
        imgPreviewEl.src = Api.resolveUrl(upRes.file_path);
        toast('Image uploaded to server and selected.');
      } catch (err) {
        toast(err.message, 'error');
      }
    });

    function collectPayload() {
      return {
        id: Number(current.id || 0),
        title: titleEl.value.trim(),
        slug: slugEl.value.trim() || Api.slugify(titleEl.value),
        industry: document.getElementById('csf-industry').value.trim(),
        service: document.getElementById('csf-service').value.trim(),
        key_results: document.getElementById('csf-results-summary').value.trim(),
        meta_badge: current.meta_badge || '',
        featured_image: Api.normalizeStorePath(imgUrlEl.value.trim()) || 'assets/images/project-business.jpg',
        image_alt: imgAltEl.value.trim(),
        lead_intro_html: rtes.lead.getHtml(),
        overview_html: rtes.overview.getHtml(),
        challenge_html: rtes.challenge.getHtml(),
        approach_html: rtes.approach.getHtml(),
        implemented_html: rtes.implemented.getHtml(),
        results_html: rtes.results.getHtml(),
        takeaways_html: rtes.takeaways.getHtml(),
        faqs: faqCtrl.getFaqs(),
        cta_heading: document.getElementById('csf-cta-head').value.trim(),
        cta_text: document.getElementById('csf-cta-text').value.trim(),
        cta_btn_text: document.getElementById('csf-cta-btn').value.trim(),
        cta_btn_url: document.getElementById('csf-cta-url').value.trim(),
        seo_title: document.getElementById('csf-seo-title').value.trim() || titleEl.value.trim(),
        meta_description: document.getElementById('csf-meta-desc').value.trim(),
        status: document.getElementById('csf-status').value,
        publish_date: document.getElementById('csf-date').value || Api.today(),
        publish_time: document.getElementById('csf-time').value || '10:00'
      };
    }

    document.getElementById('csf-preview-btn').addEventListener('click', () => {
      const draft = collectPayload();
      if (!draft.title) { toast('Enter a case study title to preview.', 'warn'); return; }
      Api.setPreviewDraft({ type: 'case-study', item: draft });
      window.location.href = 'content-preview.php?draft=1';
    });

    document.getElementById('cs-editor-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = collectPayload();
      if (!data.title) { toast('Case study title is required.', 'error'); titleEl.focus(); return; }
      const saveBtn = document.getElementById('csf-save-btn');
      saveBtn.disabled = true;
      try {
        const res = await Api.post('api/case_studies.php', data);
        toast(res.message || 'Case study saved to MySQL.');
        if (!isEdit && res.id) {
          window.setTimeout(() => { window.location.href = `edit-case-study.php?id=${encodeURIComponent(res.id)}`; }, 450);
        }
      } catch (err) {
        toast(err.message, 'error');
      } finally {
        saveBtn.disabled = false;
      }
    });
  }

  window.AdminPages['add-case-study'] = () => initCaseStudyEditor(false);
  window.AdminPages['edit-case-study'] = () => initCaseStudyEditor(true);
})();
