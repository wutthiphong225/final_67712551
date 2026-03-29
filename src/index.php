<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/jquery-confirm@3.3.4/dist/jquery-confirm.min.css" rel="stylesheet">
    <style>
      :root {
        --base-bg: #f4f8ff;
        --panel-bg: #ffffff;
        --primary: #0057ff;
        --primary-2: #00a3ff;
        --ink: #11284b;
        --muted: #5b6f92;
      }
      body {
        font-family: 'Kanit', sans-serif;
        background:
          radial-gradient(900px 420px at -10% -10%, rgba(0, 163, 255, 0.18), transparent 65%),
          radial-gradient(1000px 500px at 110% 0%, rgba(0, 87, 255, 0.16), transparent 60%),
          var(--base-bg);
        color: var(--ink);
      }
      .app-shell { max-width: 1180px; }
      .hero {
        border: 0;
        border-radius: 24px;
        padding: 1.5rem;
        color: #ffffff;
        background: linear-gradient(125deg, #0042cc, #0089e6 56%, #00b0ef);
        box-shadow: 0 18px 40px rgba(3, 29, 73, 0.28);
      }
      .hero-badge {
        display: inline-flex;
        gap: 8px;
        align-items: center;
        border-radius: 999px;
        font-size: .9rem;
        padding: 6px 12px;
        background: rgba(255, 255, 255, 0.18);
      }
      .glass-panel {
        border: 0;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(6px);
        box-shadow: 0 10px 30px rgba(17, 40, 75, 0.12);
      }
      .notice-wrap {
        position: sticky;
        top: 14px;
        z-index: 1040;
      }
      .notice-wrap .alert {
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(17, 40, 75, 0.14);
      }
      .stat-card {
        border: 1px solid #e2ecff;
        border-radius: 16px;
        background: var(--panel-bg);
        padding: 1rem;
        height: 100%;
      }
      .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef4ff;
        color: #0057ff;
      }
      .stat-label { color: var(--muted); font-size: .9rem; }
      .stat-value { font-size: 1.45rem; font-weight: 600; line-height: 1.1; }
      .toolbar {
        border: 1px solid #e2ecff;
        border-radius: 16px;
        padding: 12px;
        background: #fbfdff;
      }
      .table-wrap {
        border: 1px solid #e2ecff;
        border-radius: 16px;
        overflow: hidden;
        background: #ffffff;
      }
      .table thead th {
        border-bottom: 1px solid #d8e6ff;
        background: #f3f8ff;
        color: #36507a;
        font-weight: 600;
        white-space: nowrap;
      }
      .table tbody td { vertical-align: middle; }
      .member-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 6px 10px;
        font-weight: 500;
        color: #0d47a1;
        background: #e6f1ff;
      }
      .faculty-tag {
        display: inline-block;
        max-width: 310px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        color: #37517b;
      }
      .btn-cta {
        color: #fff;
        border: 0;
        background: linear-gradient(120deg, var(--primary), var(--primary-2));
        box-shadow: 0 10px 24px rgba(0, 87, 255, 0.26);
      }
      .btn-cta:hover { color: #fff; filter: brightness(1.06); }
      .empty-state {
        padding: 2.2rem 1rem;
        text-align: center;
        color: #5f7499;
      }
      .empty-state i {
        display: inline-flex;
        width: 58px;
        height: 58px;
        border-radius: 16px;
        align-items: center;
        justify-content: center;
        background: #edf3ff;
        color: #4774cf;
        font-size: 1.4rem;
        margin-bottom: 10px;
      }
      .app-anim { animation: enterUp .45s ease both; }
      @keyframes enterUp {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
      }
      @media (max-width: 992px) { .faculty-tag { max-width: 200px; } }
    </style>
  </head>
  <body>
    <main class="container app-shell py-4 py-lg-5">
      <section class="hero mb-4 app-anim">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
          <div>
            <span class="hero-badge mb-3"><i class="bi bi-layers"></i>ICT24467 Final Exam</span>
            <h1 class="h2 fw-semibold mb-2">Member Management System</h1>
            <p class="mb-0 opacity-75">Manage members with AJAX and live data from MySQL</p>
          </div>
          <button class="btn btn-light px-4" id="btnAdd"><i class="bi bi-person-plus me-2"></i>Add Member</button>
        </div>
      </section>

      <div id="noticeWrap" class="notice-wrap mb-3"></div>

      <section class="glass-panel p-3 p-lg-4 app-anim" style="animation-delay:.08s;">
        <div class="row g-3 mb-3">
          <div class="col-md-4"><div class="stat-card"><div class="d-flex align-items-center justify-content-between mb-2"><div class="stat-label">Total Members</div><span class="stat-icon"><i class="bi bi-people"></i></span></div><div class="stat-value" id="statCount">0</div></div></div>
          <div class="col-md-4"><div class="stat-card"><div class="d-flex align-items-center justify-content-between mb-2"><div class="stat-label">Faculties</div><span class="stat-icon"><i class="bi bi-building"></i></span></div><div class="stat-value" id="statFaculties">0</div></div></div>
          <div class="col-md-4"><div class="stat-card"><div class="d-flex align-items-center justify-content-between mb-2"><div class="stat-label">Last Updated</div><span class="stat-icon"><i class="bi bi-clock-history"></i></span></div><div class="stat-value fs-6" id="statUpdated">-</div></div></div>
        </div>

        <div class="toolbar mb-3">
          <div class="row g-2 align-items-center">
            <div class="col-lg-8">
              <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" class="form-control" id="search" placeholder="Search member_id / fullname / faculty">
              </div>
            </div>
            <div class="col-lg-4 text-lg-end">
              <button class="btn btn-outline-secondary" id="btnRefresh"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
            </div>
          </div>
        </div>

        <div class="table-wrap">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th style="width:80px;">ID</th>
                  <th style="width:180px;">Member ID</th>
                  <th>Full Name</th>
                  <th>Faculty</th>
                  <th style="width:220px;">Created At</th>
                  <th style="width:190px;" class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody id="rows">
                <tr><td colspan="6" class="text-muted p-4">Loading data...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>

    <div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:18px;">
          <form id="memberForm">
            <div class="modal-header border-0 pb-0">
              <h5 class="modal-title" id="memberModalTitle">Add Member</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
              <input type="hidden" id="id" name="id">
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label" for="member_id">Member ID</label>
                  <input class="form-control" id="member_id" name="member_id" required maxlength="20" placeholder="41970334">
                </div>
                <div class="col-md-8">
                  <label class="form-label" for="fullname">Full Name</label>
                  <input class="form-control" id="fullname" name="fullname" required maxlength="150" placeholder="Full name">
                </div>
                <div class="col-12">
                  <label class="form-label" for="faculty">Faculty</label>
                  <input class="form-control" id="faculty" name="faculty" required maxlength="100" placeholder="Faculty">
                </div>
              </div>
              <div class="alert alert-danger mt-3 d-none" id="formError"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-cta px-4" id="btnSave">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-confirm@3.3.4/dist/jquery-confirm.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const apiUrl = 'action/member_action.php';
      const rowsEl = document.getElementById('rows');
      const searchEl = document.getElementById('search');
      const btnAdd = document.getElementById('btnAdd');
      const btnRefresh = document.getElementById('btnRefresh');
      const btnSave = document.getElementById('btnSave');
      const noticeWrap = document.getElementById('noticeWrap');

      const statCount = document.getElementById('statCount');
      const statFaculties = document.getElementById('statFaculties');
      const statUpdated = document.getElementById('statUpdated');

      const modalEl = document.getElementById('memberModal');
      const bsModal = new bootstrap.Modal(modalEl);
      const formEl = document.getElementById('memberForm');
      const formErrorEl = document.getElementById('formError');
      const modalTitleEl = document.getElementById('memberModalTitle');

      let cache = [];
      let searchTimer = null;
      let noticeTimer = null;

      function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
      }

      function showNotice(type, message) {
        if (noticeTimer) {
          clearTimeout(noticeTimer);
          noticeTimer = null;
        }

        const map = {
          success: { cls: 'alert-success', icon: 'bi-check-circle' },
          error: { cls: 'alert-danger', icon: 'bi-exclamation-octagon' },
          info: { cls: 'alert-primary', icon: 'bi-info-circle' }
        };
        const style = map[type] || map.info;

        noticeWrap.innerHTML = `
          <div class="alert ${style.cls} d-flex align-items-center gap-2 mb-0" role="alert">
            <i class="bi ${style.icon}"></i>
            <div>${escapeHtml(message)}</div>
          </div>
        `;

        noticeTimer = setTimeout(() => {
          noticeWrap.innerHTML = '';
        }, 3500);
      }

      function fmtDate(value) {
        if (!value) return '-';
        const date = new Date(String(value).replace(' ', 'T'));
        return Number.isNaN(date.getTime()) ? value : date.toLocaleString('th-TH');
      }

      function setStats(list) {
        statCount.textContent = String(list.length);
        const uniqueFaculties = new Set(list.map((member) => (member.faculty || '').trim()).filter(Boolean));
        statFaculties.textContent = String(uniqueFaculties.size);
        statUpdated.textContent = list.length ? fmtDate(list[0].created_at) : '-';
      }

      function emptyRow(text) {
        rowsEl.innerHTML = `
          <tr>
            <td colspan="6" class="empty-state">
              <i class="bi bi-people"></i>
              <div class="fw-semibold mb-1">${escapeHtml(text)}</div>
              <div class="small">Try adding members or changing the search text</div>
            </td>
          </tr>
        `;
      }

      function render(list) {
        if (!list.length) {
          emptyRow('No members found');
          return;
        }

        rowsEl.innerHTML = list.map((member) => `
          <tr>
            <td>${escapeHtml(member.id)}</td>
            <td><span class="member-pill"><i class="bi bi-person-vcard"></i>${escapeHtml(member.member_id)}</span></td>
            <td class="fw-semibold">${escapeHtml(member.fullname)}</td>
            <td><span class="faculty-tag" title="${escapeHtml(member.faculty)}">${escapeHtml(member.faculty)}</span></td>
            <td class="text-muted small">${escapeHtml(fmtDate(member.created_at))}</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary me-2" data-action="edit" data-id="${escapeHtml(member.id)}">Edit</button>
              <button class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${escapeHtml(member.id)}">Delete</button>
            </td>
          </tr>
        `).join('');
      }

      function filterAndRender() {
        const query = searchEl.value.trim().toLowerCase();
        if (!query) {
          render(cache);
          return;
        }

        const filtered = cache.filter((member) => {
          const haystack = `${member.member_id || ''} ${member.fullname || ''} ${member.faculty || ''}`.toLowerCase();
          return haystack.includes(query);
        });

        render(filtered);
      }

      async function api(action, method = 'GET', payload = null) {
        const response = await fetch(`${apiUrl}?action=${encodeURIComponent(action)}`, {
          method,
          headers: payload ? { 'Content-Type': 'application/json' } : {},
          body: payload ? JSON.stringify(payload) : null
        });

        const data = await response.json().catch(() => null);
        if (!response.ok || !data || !data.ok) {
          throw new Error((data && data.message) ? data.message : `Request failed (${response.status})`);
        }

        return data;
      }

      async function load() {
        rowsEl.innerHTML = '<tr><td colspan="6" class="text-muted p-4">Loading data...</td></tr>';

        try {
          const data = await api('fetch');
          cache = Array.isArray(data.data) ? data.data : [];
          setStats(cache);
          filterAndRender();
        } catch (error) {
          rowsEl.innerHTML = `<tr><td colspan="6" class="text-danger p-4">Error: ${escapeHtml(error.message)}</td></tr>`;
          setStats([]);
          showNotice('error', `Load failed: ${error.message}`);
        }
      }

      function resetFormError() {
        formErrorEl.classList.add('d-none');
        formErrorEl.textContent = '';
      }

      function openAdd() {
        modalTitleEl.textContent = 'Add Member';
        formEl.reset();
        document.getElementById('id').value = '';
        resetFormError();
        bsModal.show();
      }

      async function fillEdit(id) {
        const response = await fetch(`${apiUrl}?action=get_single&id=${encodeURIComponent(id)}`);
        const data = await response.json().catch(() => null);
        if (!response.ok || !data || !data.ok) {
          throw new Error((data && data.message) ? data.message : `Request failed (${response.status})`);
        }

        const member = data.data;
        document.getElementById('id').value = member.id;
        document.getElementById('member_id').value = member.member_id || '';
        document.getElementById('fullname').value = member.fullname || '';
        document.getElementById('faculty').value = member.faculty || '';
        modalTitleEl.textContent = 'Edit Member';
        resetFormError();
        bsModal.show();
      }

      btnAdd.addEventListener('click', openAdd);
      btnRefresh.addEventListener('click', load);

      searchEl.addEventListener('input', () => {
        if (searchTimer) clearTimeout(searchTimer);
        searchTimer = setTimeout(filterAndRender, 120);
      });

      rowsEl.addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const action = button.getAttribute('data-action');
        const id = button.getAttribute('data-id');
        if (!id) return;

        if (action === 'edit') {
          try {
            await fillEdit(id);
          } catch (error) {
            showNotice('error', `Cannot load this member: ${error.message}`);
          }
          return;
        }

        if (action === 'delete') {
          const doDelete = async () => {
            try {
              await api('delete', 'POST', { id: Number(id) });
              await load();
              showNotice('success', 'Member deleted successfully');
            } catch (error) {
              showNotice('error', `Delete failed: ${error.message}`);
            }
          };

          if (window.jQuery && jQuery.confirm) {
            jQuery.confirm({
              title: 'Confirm Delete',
              content: 'Do you want to delete this member?',
              type: 'red',
              buttons: {
                cancel: { text: 'Cancel' },
                confirm: { text: 'Delete', btnClass: 'btn-red', action: doDelete }
              }
            });
            return;
          }

          if (confirm('Do you want to delete this member?')) {
            doDelete();
          }
        }
      });

      formEl.addEventListener('submit', async (event) => {
        event.preventDefault();
        resetFormError();
        btnSave.disabled = true;

        const payload = {
          id: document.getElementById('id').value ? Number(document.getElementById('id').value) : undefined,
          member_id: document.getElementById('member_id').value.trim(),
          fullname: document.getElementById('fullname').value.trim(),
          faculty: document.getElementById('faculty').value.trim()
        };

        const isEdit = Boolean(payload.id);

        try {
          await api(isEdit ? 'update' : 'insert', 'POST', payload);
          bsModal.hide();
          await load();
          showNotice('success', isEdit ? 'Member updated successfully' : 'Member added successfully');
        } catch (error) {
          formErrorEl.textContent = error.message;
          formErrorEl.classList.remove('d-none');
          showNotice('error', `${isEdit ? 'Update' : 'Insert'} failed: ${error.message}`);
        } finally {
          btnSave.disabled = false;
        }
      });

      load();
    </script>
  </body>
</html>
