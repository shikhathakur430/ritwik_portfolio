/* ==========================================================================
   RITWIK SACHDEVA — ADMIN API CLIENT & HELPERS
   Connects authenticated /admin/ frontend to PHP + MySQL (ritwik_porfolio).
   ========================================================================== */

window.AdminApi = (function () {
  function getBoot() {
    return window.ADMIN_BOOT || { csrfToken: '', user: {}, counts: {}, previewDraftKey: 'rs_admin_preview_draft_v1' };
  }

  function resolveUrl(path) {
    const p = String(path || '').trim();
    if (!p) return '../assets/images/project-creative.jpg';
    if (/^(https?:\/\/|data:|blob:|\.\.\/|\/)/i.test(p)) return p;
    return '../' + p;
  }

  function normalizeStorePath(path) {
    const p = String(path || '').trim();
    if (p.startsWith('../')) return p.slice(3);
    return p;
  }

  async function request(url, options) {
    const res = await fetch(url, options);
    if (res.status === 401) {
      window.location.href = 'login.php';
      throw new Error('Session expired.');
    }
    const text = await res.text();
    let data = null;
    try {
      data = text ? JSON.parse(text) : {};
    } catch (e) {
      throw new Error('Unexpected server response.');
    }
    if (!res.ok || (data && data.ok === false)) {
      throw new Error((data && data.message) || 'Request failed.');
    }
    return data;
  }

  function get(url, params) {
    let finalUrl = url;
    if (params && typeof params === 'object') {
      const qs = new URLSearchParams();
      Object.keys(params).forEach((k) => {
        if (params[k] !== undefined && params[k] !== null && params[k] !== '') {
          qs.set(k, String(params[k]));
        }
      });
      const str = qs.toString();
      if (str) finalUrl += (url.includes('?') ? '&' : '?') + str;
    }
    return request(finalUrl, { method: 'GET', credentials: 'same-origin' });
  }

  function post(url, body) {
    const boot = getBoot();
    const payload = Object.assign({}, body || {}, { csrf_token: boot.csrfToken });
    return request(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': boot.csrfToken
      },
      body: JSON.stringify(payload)
    });
  }

  function upload(url, formData) {
    const boot = getBoot();
    formData.set('csrf_token', boot.csrfToken);
    return request(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'X-CSRF-Token': boot.csrfToken
      },
      body: formData
    });
  }

  function slugify(str) {
    return String(str || '')
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
  }

  function today() {
    return new Date().toISOString().slice(0, 10);
  }

  function setPreviewDraft(payload) {
    try {
      sessionStorage.setItem(getBoot().previewDraftKey || 'rs_admin_preview_draft_v1', JSON.stringify(payload));
    } catch (e) {}
  }

  function getPreviewDraft() {
    try {
      const raw = sessionStorage.getItem(getBoot().previewDraftKey || 'rs_admin_preview_draft_v1');
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  return {
    getBoot,
    resolveUrl,
    normalizeStorePath,
    get,
    post,
    upload,
    slugify,
    today,
    setPreviewDraft,
    getPreviewDraft
  };
})();
