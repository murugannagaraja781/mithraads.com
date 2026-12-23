/* ==========================================================
   MithraAds.com - Enterprise Classified Admin Engine (Phase 1)
   Modules: Dashboard Analytics, Users, Hybrid Ad Moderation,
   Dynamic Categories & Custom Fields, India Locations,
   Staff & RBAC Matrix, Security/2FA/Sessions & Audit Logs.
   ========================================================== */

(function initMithraEnterpriseAdmin() {
  const ENT = {
    currentRoute: 'dashboard:overview',
    dashFilter: { range: 'last_30', start: '', end: '', state_id: '', district_id: '', city_id: '' },
    dashData: null,
    statesCache: [],
    districtsCache: {},
    adsState: { view: 'all', page: 1, search: '', category: 'all', state_id: '', selectedIds: new Set(), rules: null },
    usersState: { segment: 'all', page: 1, search: '', state_id: '' },
    catsState: { mode: 'main', selectedCategoryId: '', categories: [], customFields: [] },
    locsState: { level: 'states', parent_id: '', search: '', states: [], items: [] },
    staffState: { mode: 'list', selectedRoleId: '', data: null, sessions: [] },
    auditState: { type: 'admin_activity', search: '', module: 'all', logs: [] }
  };

  /* -------------------- Shared Helpers -------------------- */
  function esc(val) {
    if (val === null || val === undefined) return '';
    return String(val)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function formatIst(utcStr) {
    if (!utcStr) return '—';
    try {
      let s = String(utcStr).trim();
      if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(s)) {
        s = s.replace(' ', 'T') + 'Z';
      }
      const d = new Date(s);
      if (isNaN(d.getTime())) return String(utcStr);
      return d.toLocaleString('en-IN', {
        timeZone: 'Asia/Kolkata',
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
      }) + ' IST';
    } catch (_) {
      return String(utcStr);
    }
  }

  function fmtInr(num) {
    return '₹' + Number(num || 0).toLocaleString('en-IN');
  }

  function toast(msg, type = 'success') {
    if (typeof window.showToast === 'function') {
      window.showToast(msg, type);
    } else {
      console.log(`[${type}] ${msg}`);
    }
  }

  async function entApi(endpoint, opts = {}) {
    const url = endpoint.startsWith('http') ? endpoint : `${API_BASE}/${endpoint}`;
    const res = await fetch(url, opts);
    const data = await res.json().catch(() => ({ success: false, message: `HTTP ${res.status}` }));
    if (!res.ok || data.success === false) {
      throw new Error(data.message || `Request failed (${res.status})`);
    }
    return data;
  }

  function entHasPerm(module, action = 'view') {
    const u = AppState.user;
    if (!u) return false;
    if (u.is_super_admin || (Array.isArray(u.permissions) && u.permissions.includes('all'))) return true;
    const key = `${module}.${action}`;
    if (u.permission_map && u.permission_map[key]) return true;
    if (Array.isArray(u.permissions) && u.permissions.includes(key)) return true;
    return false;
  }

  /* -------------------- Auth, 2FA, Sessions & RBAC UI -------------------- */
  let unauthorizedLock = false;
  window.enterpriseOnUnauthorized = function () {
    if (unauthorizedLock) return;
    unauthorizedLock = true;
    localStorage.removeItem('tk_admin_token');
    localStorage.removeItem('tk_admin_user');
    AppState.token = null;
    AppState.user = null;
    const lv = document.getElementById('loginView');
    const dv = document.getElementById('dashboardView');
    if (lv) lv.style.display = 'flex';
    if (dv) dv.style.display = 'none';
    toast('Admin session expired. Please sign in again.', 'error');
    setTimeout(() => { unauthorizedLock = false; }, 1500);
  };

  async function enterpriseHandleLogin(e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const usernameEl = document.getElementById('loginUsername');
    const passwordEl = document.getElementById('loginPassword');
    const totpEl = document.getElementById('loginTotpCode');
    const totpGroup = document.getElementById('loginTotpGroup');
    const btn = e.target.querySelector('button[type="submit"]');

    const username = usernameEl ? usernameEl.value.trim() : '';
    const password = passwordEl ? passwordEl.value : '';
    const totp_code = totpEl ? totpEl.value.trim() : '';

    if (btn) {
      btn.disabled = true;
      btn.dataset.orig = btn.innerHTML;
      btn.innerHTML = 'Verifying Credentials...';
    }

    try {
      const res = await fetch(`${API_BASE}/auth.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, password, totp_code })
      });
      const data = await res.json();

      if (data.requires_2fa) {
        if (totpGroup) totpGroup.style.display = 'block';
        if (totpEl) { totpEl.focus(); }
        toast(data.message || 'Enter your 6-digit 2FA authenticator code.', 'info');
        return;
      }

      if (!data.success || !data.token) {
        toast(data.message || 'Invalid credentials.', 'error');
        return;
      }

      AppState.token = data.token;
      AppState.user = data.user;
      localStorage.setItem('tk_admin_token', data.token);
      localStorage.setItem('tk_admin_user', JSON.stringify(data.user));
      if (totpGroup) totpGroup.style.display = 'none';
      if (totpEl) totpEl.value = '';

      toast(`Welcome back, ${data.user.name || data.user.username}!`);
      if (typeof window.showDashboardView === 'function') window.showDashboardView();
      if (typeof window.initRealtimeAdminStream === 'function') window.initRealtimeAdminStream();
      if (typeof window.loadDashboardData === 'function') window.loadDashboardData();
    } catch (err) {
      toast(err.message || 'Login request failed.', 'error');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = btn.dataset.orig || 'Sign In to Admin Portal';
      }
    }
  }

  const origInitAuthCheck = window.initAuthCheck;
  window.initAuthCheck = async function () {
    const token = localStorage.getItem('tk_admin_token');
    if (!token) {
      if (typeof origInitAuthCheck === 'function') origInitAuthCheck();
      return;
    }
    try {
      const res = await fetch(`${API_BASE}/auth.php?action=me`);
      const data = await res.json();
      if (data && data.authenticated && data.user) {
        AppState.token = token;
        AppState.user = data.user;
        localStorage.setItem('tk_admin_user', JSON.stringify(data.user));
        if (typeof window.showDashboardView === 'function') window.showDashboardView();
        if (typeof window.loadDashboardData === 'function') window.loadDashboardData();
      } else {
        window.enterpriseOnUnauthorized();
      }
    } catch (_) {
      if (typeof origInitAuthCheck === 'function') origInitAuthCheck();
    }
  };

  const origHandleLogout = window.handleLogout;
  window.handleLogout = async function () {
    try {
      await fetch(`${API_BASE}/auth.php?action=logout`, { method: 'POST' });
    } catch (_) {}
    if (typeof origHandleLogout === 'function') origHandleLogout();
  };

  const origShowDashboardView = window.showDashboardView;
  window.showDashboardView = function () {
    if (typeof origShowDashboardView === 'function') origShowDashboardView();
    applyEnterpriseUserHeader();
    applyEnterpriseRbacUi();
    loadStatesCache();
    navigateEnterprise('dashboard:overview');
  };

  function applyEnterpriseUserHeader() {
    const u = AppState.user || {};
    const nameEl = document.getElementById('entLoggedStaffName') || document.getElementById('adminNameDisplay');
    const roleEl = document.getElementById('entLoggedStaffRole') || document.getElementById('adminRoleDisplay');
    if (nameEl) nameEl.textContent = u.name || u.username || 'Administrator';
    if (roleEl) roleEl.textContent = `${u.role || 'Staff'} (${u.username || ''})`;
  }

  function applyEnterpriseRbacUi() {
    document.querySelectorAll('[data-req-perm]').forEach(el => {
      const spec = el.getAttribute('data-req-perm');
      if (!spec) return;
      const [mod, act = 'view'] = spec.split('.');
      const allowed = entHasPerm(mod, act);
      el.style.display = allowed ? '' : 'none';
      el.dataset.permHidden = allowed ? '0' : '1';
    });
  }

  /* -------------------- Sidebar Accordion & Routing -------------------- */
  window.toggleMobileSidebar = function (forceClose = false) {
    const sb = document.querySelector('.sidebar');
    const ov = document.getElementById('sidebarOverlay');
    if (!sb) return;
    if (forceClose) {
      sb.classList.remove('mobile-open');
      if (ov) ov.classList.remove('active');
    } else {
      const open = sb.classList.toggle('mobile-open');
      if (ov) ov.classList.toggle('active', open);
    }
  };

  window.toggleNavGroup = function (btn) {
    const grp = btn ? btn.closest('.nav-group') : null;
    if (!grp) return;
    grp.classList.toggle('open');
  };

  let allNavExpanded = false;
  window.toggleAllNavGroups = function () {
    allNavExpanded = !allNavExpanded;
    document.querySelectorAll('#enterpriseSidebarNav .nav-group').forEach(g => {
      g.classList.toggle('open', allNavExpanded);
    });
    const btn = document.getElementById('sidebarExpandAllBtn');
    if (btn) btn.textContent = allNavExpanded ? '▴ Fold' : '▾ All';
  };

  window.filterEnterpriseSidebar = function (rawQuery) {
    const q = (rawQuery || '').trim().toLowerCase();
    document.querySelectorAll('#enterpriseSidebarNav .nav-group').forEach(grp => {
      if (grp.dataset.permHidden === '1') return;
      const grpTitle = (grp.querySelector('.nav-group-header')?.textContent || '').toLowerCase();
      const subBtns = Array.from(grp.querySelectorAll('.nav-subitem'));
      let anyVisible = false;
      subBtns.forEach(b => {
        const match = !q || b.textContent.toLowerCase().includes(q) || grpTitle.includes(q);
        b.style.display = match ? '' : 'none';
        if (match) anyVisible = true;
      });
      grp.style.display = anyVisible ? '' : 'none';
      if (q && anyVisible) grp.classList.add('open');
    });
  };

  const ROUTE_TITLES = {
    'dashboard:overview': ['Enterprise Dashboard Overview', 'Real-time KPIs, Quick Access & Analytics Summary (IST Display / UTC Storage)'],
    'dashboard:live': ['Live Statistics', 'Real-time marketplace metrics and operational counters'],
    'dashboard:analytics': ['Business Analytics', 'User registrations, ad growth, revenue & staff productivity charts'],
    'dashboard:geo': ['Geographic Analytics', 'State-wise & district-wise marketplace distribution across India'],
    'dashboard:alerts': ['System Alerts & SLA Queue', 'Actionable warnings across approvals, tasks and security events'],
    'users:all': ['User Management — All Users', 'Manage customer & seller accounts, verification status & activity logs'],
    'users:active': ['Active Users', 'Customer & seller accounts currently active on MithraAds.com'],
    'users:inactive': ['Inactive Users', 'Dormant user accounts needing re-engagement'],
    'users:verified': ['Verified Users', 'Users with verified mobile number or email address'],
    'users:unverified': ['Unverified Users', 'Accounts pending phone or email verification'],
    'users:blocked': ['Blocked Users', 'Restricted accounts prevented from posting or messaging'],
    'users:suspended': ['Suspended Users', 'Temporarily suspended accounts under review'],
    'users:deleted': ['Deleted Users', 'Archived user records available for Super Admin restore'],
    'users:activity': ['User Activity History', 'Search customer activity timeline and posted listings by phone/email'],
    'ads:all': ['Advertisement Management', 'Hybrid auto-approval + manual moderation queue & bulk lifecycle tools'],
    'ads:pending': ['Pending Approvals Queue', 'Listings waiting for automated or human moderation decision'],
    'ads:auto_approved': ['Auto-Approved Ads', 'Low-risk listings cleared automatically by Hybrid Rules'],
    'ads:manual_review': ['High-Risk Manual Review Queue', 'Flagged listings held for moderator inspection'],
    'ads:active': ['Active Live Listings', 'Published advertisements currently visible on MithraAds.com'],
    'ads:rejected': ['Rejected Advertisements', 'Listings rejected with logged moderation reasons'],
    'ads:expired': ['Expired Advertisements', 'Listings past validity period awaiting renewal'],
    'ads:suspended': ['Suspended Advertisements', 'Temporarily hidden listings pending policy compliance'],
    'ads:featured': ['Featured Advertisements', 'Listings promoted with Featured spotlight badge'],
    'ads:premium': ['Premium Advertisements', 'Listings upgraded under Premium packages'],
    'ads:reported': ['Reported Advertisements', 'Community-flagged listings ordered by report count'],
    'ads:deleted': ['Deleted & Archived Ads', 'Soft-deleted listings available for restoration'],
    'ads:rules': ['Hybrid Moderation & Risk Engine', 'Configure automatic approval thresholds, prohibited keywords & posting limits'],
    'categories:main': ['Category Management & Hierarchy', 'Create categories, subcategories, icons, ordering & SEO fields'],
    'categories:fields': ['Dynamic Custom Fields Builder', 'Configure per-category form inputs synced live to Post Ad & search filters'],
    'categories:seo': ['Category Images & SEO Editor', 'Manage category thumbnails, slugs, meta titles & meta descriptions'],
    'locations:countries': ['India Location Taxonomy — Countries', 'Root country directory (India)'],
    'locations:states': ['India States & Union Territories', '36 States & UTs — click any row to drill down into districts'],
    'locations:districts': ['India Districts Directory', 'Manage districts by State & drill down to Cities'],
    'locations:cities': ['Cities & Towns Directory', 'Manage cities by District & drill down to Localities'],
    'locations:localities': ['Localities & PIN Codes', 'Manage neighborhood areas and postal PIN codes'],
    'locations:analytics': ['Location-wise Analytics', 'State & district coverage mapped to live ads and users'],
    'revenue:packages': ['Packages & Promotions Manager', 'Create and manage Featured, Premium & Dealer Pro listing plans'],
    'revenue:coupons': ['Discount Coupons Manager', 'Create and toggle promo codes for paid ads and packages'],
    'revenue:refunds': ['Refunds & Payment Claims', 'Review, approve or reject customer refund requests'],
    'staff:list': ['Staff Management & RBAC Matrix', 'Unlimited staff accounts, departments, designations, roles, permissions & 2FA'],
    'staff:add': ['Add New Staff Member', 'Provision role-based staff accounts assigned to departments & regions'],
    'staff:departments': ['Departments Directory', 'Manage organizational teams and moderation units'],
    'staff:designations': ['Designations Directory', 'Manage staff titles and hierarchy levels'],
    'staff:roles': ['Roles & Permissions Matrix', 'Fine-grained module × action RBAC access control'],
    'staff:tasks': ['Staff Tasks & SLA Queue', 'Assign operational tasks to staff and track completion'],
    'staff:performance': ['Staff Productivity & Reviews', 'Monitor approvals, rejections & completed tasks per staff'],
    'staff:security': ['2FA Authenticator & Active Sessions', 'Configure TOTP 2FA and inspect/revoke active admin sessions'],
    'support:tickets': ['Support Tickets & Complaints Desk', 'Manage reported users, complaints, ticket assignments & replies'],
    'support:faqs': ['Knowledge Base & FAQ Manager', 'Maintain buyer & seller help center articles'],
    'marketing:banners': ['Homepage & Ad Banners Manager', 'Upload and toggle promotional banners across placements'],
    'marketing:sponsored': ['Sponsored & Featured Listings', 'Promote high-visibility featured listings'],
    'marketing:campaigns': ['Push & Notification Campaign History', 'Track delivered bulk announcements'],
    'reports:export': ['Reports & CSV/Print Exporter', 'Download filtered CSV exports and printable business reports'],
    'fraud:center': ['Fraud Detection, Duplicates & Blocklists', 'Inspect duplicate ads, high-risk items, blocked phones and IPs'],
    'system:health': ['Server Health, Metrics & Database Backup', 'Live PHP/MySQL diagnostics, row counts & downloadable JSON snapshots'],
    'audit:admin_activity': ['Immutable Audit — Admin Activity', 'Read-only tamper-resistant record of administrative actions'],
    'audit:staff_activity': ['Immutable Audit — Staff Activity', 'Track moderator reviews, assignments & operational actions'],
    'audit:login_history': ['Immutable Audit — Login History', 'Inspect successful logins, failures & client IP/user-agents'],
    'audit:permission_changes': ['Immutable Audit — Permission Changes', 'Track RBAC matrix edits, custom roles & role assignments'],
    'audit:data_modifications': ['Immutable Audit — Data Modifications', 'Before/after JSON audit trail for critical data edits'],
    'audit:security_events': ['Immutable Audit — Security Events', '2FA changes, session revocations, fraud phone & IP blocks'],
    'seo:custom_code': ['Header, Footer & Custom Code Editor', 'Customize live Header, Footer, Meta tags, <head> and </body> code injections'],
    'seo:meta': ['Homepage SEO & Custom <head> Meta Code', 'Add verification tags, analytics pixels, custom CSS/JS and SEO overrides'],
    'seo:scripts': ['Body Scripts & Custom HTML', 'Inject custom header/footer wrappers and before-</body> widgets'],
    'seo:robots': ['Robots.txt, Sitemap & Static CMS', 'Manage crawler instructions, XML sitemap and static legal pages'],
    'tab:payments': ['Transactions & Payment Gateway', 'Inspect live Razorpay unlock payments and order statuses'],
    'tab:requirements': ['Buyer Requirements Board', 'Review direct buyer enquiries posted across India'],
    'tab:live-users': ['Live Active Users & Direct Chat', 'Monitor online visitors and send instant admin messages'],
    'tab:user-activities': ['Live User Activity Stream', 'Real-time log of buyer views, clicks, and enquiries'],
    'tab:calculator': ['Land Area & Price Calculator', 'Convert Cents, Kuzhi, Acres, Sq.Ft, Grounds & Maa accurately'],
    'tab:settings': ['Environment & Database Settings (.ENV)', 'Manage white-label branding, DB connection & Razorpay environment keys'],
    'tab:app-config': ['App Config, APK & Authentication', 'Manage OTP/Google login toggles and Android APK versioning']
  };

  function showOnlyPanel(panelId) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    const target = document.getElementById(panelId);
    if (target) target.classList.add('active');
  }

  const origSwitchTab = window.switchTab;
  window.switchTab = function (tabId) {
    if (tabId === 'overview') return navigateEnterprise('dashboard:overview');
    if (tabId === 'pending-ads') return navigateEnterprise('ads:pending');
    if (tabId === 'properties') return navigateEnterprise('ads:all');
    if (['payments', 'requirements', 'live-users', 'user-activities', 'calculator', 'app-config', 'settings'].includes(tabId)) {
      if (typeof origSwitchTab === 'function') origSwitchTab(tabId);
      return;
    }
    if (typeof origSwitchTab === 'function') origSwitchTab(tabId);
  };

  window.navigateEnterprise = function (route, btnEl = null) {
    ENT.currentRoute = route;
    window.toggleMobileSidebar(true);

    document.querySelectorAll('.nav-subitem').forEach(el => el.classList.remove('active'));
    if (btnEl) {
      btnEl.classList.add('active');
      const grp = btnEl.closest('.nav-group');
      if (grp) grp.classList.add('open');
    } else {
      const match = document.querySelector(`.nav-subitem[data-route="${route}"]`);
      if (match) {
        match.classList.add('active');
        const grp = match.closest('.nav-group');
        if (grp) grp.classList.add('open');
      }
    }

    const [section, sub = ''] = route.split(':');
    const titleEl = document.getElementById('topNavTitleDisplay');
    const subEl = document.getElementById('topNavSubtitleDisplay');
    const titleInfo = ROUTE_TITLES[route] || ROUTE_TITLES[`${section}:all`] || ROUTE_TITLES[`${section}:main`] || ROUTE_TITLES[`${section}:states`] || ROUTE_TITLES[`${section}:list`] || ROUTE_TITLES[`${section}:admin_activity`];
    if (titleEl && titleInfo) titleEl.textContent = titleInfo[0];
    if (subEl && titleInfo) subEl.textContent = titleInfo[1];

    if (section === 'tab') {
      if (typeof origSwitchTab === 'function') origSwitchTab(sub);
      return;
    }
    if (section === 'modal') {
      if (sub === 'broadcast' && typeof window.openAdminBroadcastModal === 'function') return window.openAdminBroadcastModal();
      if (sub === 'apk' && typeof window.openApkDownloadModal === 'function') return window.openApkDownloadModal();
      return;
    }

    if (section === 'dashboard') {
      showOnlyPanel('tab-ent-dashboard');
      return renderDashboardSection(sub || 'overview');
    }
    if (section === 'users') {
      showOnlyPanel('tab-ent-users');
      ENT.usersState.segment = sub || 'all';
      ENT.usersState.page = 1;
      return renderUsersSection();
    }
    if (section === 'ads') {
      showOnlyPanel('tab-ent-ads');
      if (sub === 'rules') return renderModerationRulesSection();
      ENT.adsState.view = sub || 'all';
      ENT.adsState.page = 1;
      ENT.adsState.selectedIds.clear();
      return renderAdsSection();
    }
    if (section === 'categories') {
      showOnlyPanel('tab-ent-categories');
      ENT.catsState.mode = sub || 'main';
      return renderCategoriesSection();
    }
    if (section === 'locations') {
      showOnlyPanel('tab-ent-locations');
      ENT.locsState.level = sub || 'states';
      return renderLocationsSection();
    }
    if (section === 'staff') {
      showOnlyPanel('tab-ent-staff');
      ENT.staffState.mode = sub || 'list';
      return renderStaffSection();
    }
    if (section === 'audit') {
      showOnlyPanel('tab-ent-audit');
      ENT.auditState.type = sub || 'admin_activity';
      return renderAuditSection();
    }
    if (section === 'seo') {
      showOnlyPanel('tab-ent-seo');
      return renderSeoCustomCodeSection(sub || 'custom_code');
    }
    if (section === 'revenue') {
      showOnlyPanel('tab-ent-revenue');
      return renderRevenueSection(sub || 'packages');
    }
    if (section === 'support') {
      showOnlyPanel('tab-ent-support');
      return renderSupportSection(sub || 'tickets');
    }
    if (section === 'marketing') {
      showOnlyPanel('tab-ent-marketing');
      return renderMarketingSection(sub || 'banners');
    }
    if (section === 'reports') {
      showOnlyPanel('tab-ent-reports');
      return renderReportsSection(sub || 'export');
    }
    if (section === 'fraud') {
      showOnlyPanel('tab-ent-fraud');
      return renderFraudSection();
    }
    if (section === 'system') {
      showOnlyPanel('tab-ent-system');
      return renderSystemHealthSection();
    }
  };

  async function loadStatesCache() {
    if (ENT.statesCache.length > 0) return ENT.statesCache;
    try {
      const data = await entApi('admin_locations.php?action=public_tree');
      ENT.statesCache = data.states || [];
    } catch (_) {}
    return ENT.statesCache;
  }

  async function loadDistrictsForState(stateId) {
    if (!stateId) return [];
    if (ENT.districtsCache[stateId]) return ENT.districtsCache[stateId];
    try {
      const data = await entApi(`admin_locations.php?action=public_tree&state_id=${encodeURIComponent(stateId)}`);
      ENT.districtsCache[stateId] = data.districts || [];
      return ENT.districtsCache[stateId];
    } catch (_) {
      return [];
    }
  }

  /* ==================== SECTION A: DASHBOARD ==================== */
  async function renderDashboardSection(mode = 'overview') {
    const root = document.getElementById('tab-ent-dashboard');
    if (!root) return;
    if (!entHasPerm('dashboard', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Your role does not include Dashboard view access.</p></div>`;
      return;
    }

    await loadStatesCache();
    const df = ENT.dashFilter;
    const statesOpts = ['<option value="">All India States/UTs</option>']
      .concat(ENT.statesCache.map(s => `<option value="${s.id}" ${String(df.state_id) === String(s.id) ? 'selected' : ''}>${esc(s.name)}</option>`))
      .join('');

    const districts = df.state_id ? await loadDistrictsForState(df.state_id) : [];
    const distOpts = ['<option value="">All Districts</option>']
      .concat(districts.map(d => `<option value="${d.id}" ${String(df.district_id) === String(d.id) ? 'selected' : ''}>${esc(d.name)}</option>`))
      .join('');

    const dateChips = [
      ['today', 'Today'], ['yesterday', 'Yesterday'], ['last_7', 'Last 7 Days'],
      ['last_30', 'Last 30 Days'], ['this_month', 'This Month'], ['last_month', 'Last Month'],
      ['this_year', 'This Year'], ['custom', 'Custom']
    ];

    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">
          ${dateChips.map(([k, lbl]) => `<button type="button" class="ent-chip ${df.range === k ? 'active' : ''}" onclick="entSetDashRange('${k}')">${lbl}</button>`).join('')}
        </div>
        <div class="ent-filters-row">
          ${df.range === 'custom' ? `
            <input type="date" class="ent-input" value="${esc(df.start)}" onchange="entUpdateDashFilter('start', this.value)">
            <input type="date" class="ent-input" value="${esc(df.end)}" onchange="entUpdateDashFilter('end', this.value)">
          ` : ''}
          <select class="ent-select" onchange="entUpdateDashFilter('state_id', this.value)">${statesOpts}</select>
          <select class="ent-select" onchange="entUpdateDashFilter('district_id', this.value)">${distOpts}</select>
          <button type="button" class="btn btn-primary btn-sm" onclick="entLoadDashboard()">Refresh</button>
        </div>
      </div>
      <div id="entDashBody"><div class="ent-panel" style="text-align:center;color:#94a3b8;">Loading enterprise analytics...</div></div>
    `;

    window.entLoadDashboard(mode);
  }

  window.entSetDashRange = function (r) {
    ENT.dashFilter.range = r;
    renderDashboardSection(ENT.currentRoute.split(':')[1] || 'overview');
  };

  window.entUpdateDashFilter = function (key, val) {
    ENT.dashFilter[key] = val;
    if (key === 'state_id') ENT.dashFilter.district_id = '';
    renderDashboardSection(ENT.currentRoute.split(':')[1] || 'overview');
  };

  window.entLoadDashboard = async function (mode = 'overview') {
    const body = document.getElementById('entDashBody');
    if (!body) return;
    const df = ENT.dashFilter;
    const qs = new URLSearchParams({
      range: df.range,
      start: df.start,
      end: df.end,
      state_id: df.state_id,
      district_id: df.district_id
    });

    try {
      const data = await entApi(`admin_dashboard.php?${qs.toString()}`);
      ENT.dashData = data;
      const { kpis, charts, alerts, filter } = data;

      const alertsHtml = (alerts && alerts.length) ? alerts.map(a => `
        <div class="ent-alert-banner ent-alert-${esc(a.severity || 'info')}">
          <div><strong>${a.severity === 'danger' ? 'CRITICAL' : 'NOTICE'}:</strong> ${esc(a.title)}</div>
          <button type="button" class="btn btn-sm btn-secondary" onclick="entHandleAlertNav('${esc(a.target_tab)}')">Open Queue</button>
        </div>
      `).join('') : `<div class="ent-alert-banner ent-alert-info"><div>All systems nominal. No SLA warnings.</div></div>`;

      if (mode === 'alerts') {
        body.innerHTML = `<div class="ent-panel"><h3>System Alerts & Operational SLA Queue</h3>${alertsHtml}</div>`;
        return;
      }

      const kpiCard = (label, val, route, accent = '#fff') => `
        <button type="button" class="ent-kpi-card" onclick="navigateEnterprise('${route}')">
          <div class="ent-kpi-label">${label}</div>
          <div class="ent-kpi-val" style="color:${accent};">${val}</div>
          <div class="ent-kpi-hint">View filtered records →</div>
        </button>
      `;

      const launchpadHtml = `
        <div class="ent-launchpad">
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('ads:pending')"><span class="ent-quick-tile-icon">⏳</span><span>Pending Queue (${kpis.ads.pending})</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('ads:all')"><span class="ent-quick-tile-icon">📦</span><span>All Listings (${kpis.ads.total})</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('users:all')"><span class="ent-quick-tile-icon">👥</span><span>Users (${kpis.users.total})</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('categories:main')"><span class="ent-quick-tile-icon">🏷️</span><span>Categories & Fields</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('revenue:packages')"><span class="ent-quick-tile-icon">💳</span><span>Revenue & Plans</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('support:tickets')"><span class="ent-quick-tile-icon">🎫</span><span>Support Tickets</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('seo:custom_code')"><span class="ent-quick-tile-icon">🎨</span><span>Header / Footer / Meta</span></button>
          <button type="button" class="ent-quick-tile" onclick="navigateEnterprise('fraud:center')"><span class="ent-quick-tile-icon">🛡️</span><span>Fraud Shield</span></button>
        </div>
      `;

      const kpiSectionsHtml = launchpadHtml + `
        <div class="ent-kpi-section">
          <div class="ent-kpi-heading">👥 User Statistics (${esc(filter.start_ist.slice(0, 10))} → ${esc(filter.end_ist.slice(0, 10))} IST)</div>
          <div class="ent-kpi-grid">
            ${kpiCard('Total Users', kpis.users.total, 'users:all', '#f8fafc')}
            ${kpiCard("Today's Registrations", kpis.users.today_registrations, 'users:all', '#34d399')}
            ${kpiCard("Yesterday's Regs", kpis.users.yesterday_registrations, 'users:all', '#60a5fa')}
            ${kpiCard('This Month Regs', kpis.users.this_month_registrations, 'users:all', '#a78bfa')}
            ${kpiCard('Active Users', kpis.users.active, 'users:active', '#34d399')}
            ${kpiCard('Inactive Users', kpis.users.inactive, 'users:inactive', '#fbbf24')}
            ${kpiCard('Blocked Users', kpis.users.blocked, 'users:blocked', '#f87171')}
          </div>
        </div>

        <div class="ent-kpi-section">
          <div class="ent-kpi-heading">📦 Advertisement Statistics & Hybrid Moderation</div>
          <div class="ent-kpi-grid">
            ${kpiCard('Total Ads', kpis.ads.total, 'ads:all', '#f8fafc')}
            ${kpiCard("Today's Ads", kpis.ads.today, 'ads:all', '#34d399')}
            ${kpiCard('Pending / Review', kpis.ads.pending, 'ads:pending', '#fbbf24')}
            ${kpiCard('Active Live Ads', kpis.ads.active, 'ads:active', '#10b981')}
            ${kpiCard('Auto-Approved', kpis.ads.auto_approved, 'ads:auto_approved', '#60a5fa')}
            ${kpiCard('Manually Approved', kpis.ads.manually_approved, 'ads:active', '#c4b5fd')}
            ${kpiCard('Rejected Ads', kpis.ads.rejected, 'ads:rejected', '#f87171')}
            ${kpiCard('Expired Ads', kpis.ads.expired, 'ads:expired', '#94a3b8')}
            ${kpiCard('Featured Ads', kpis.ads.featured, 'ads:featured', '#fbbf24')}
            ${kpiCard('Reported Ads', kpis.ads.reported, 'ads:reported', '#f87171')}
          </div>
        </div>

        <div class="ent-kpi-section">
          <div class="ent-kpi-heading">💳 Revenue & Operational Statistics</div>
          <div class="ent-kpi-grid">
            ${kpiCard('Total Revenue', fmtInr(kpis.revenue.total), 'tab:payments', '#34d399')}
            ${kpiCard("Today's Revenue", fmtInr(kpis.revenue.today), 'tab:payments', '#60a5fa')}
            ${kpiCard('Monthly Revenue', fmtInr(kpis.revenue.monthly), 'tab:payments', '#a78bfa')}
            ${kpiCard('Featured Revenue', fmtInr(kpis.revenue.featured), 'ads:featured', '#fbbf24')}
            ${kpiCard('Premium Revenue', fmtInr(kpis.revenue.premium), 'ads:premium', '#fbbf24')}
            ${kpiCard('Pending Payments', fmtInr(kpis.revenue.pending), 'tab:payments', '#f87171')}
            ${kpiCard('Unassigned Ads', kpis.operational.unassigned_ads, 'ads:manual_review', '#fbbf24')}
            ${kpiCard('Overdue Staff Tasks', kpis.operational.overdue_tasks, 'staff:tasks', '#f87171')}
            ${kpiCard('Active Staff', kpis.operational.active_staff, 'staff:list', '#34d399')}
          </div>
        </div>
      `;

      const barChart = (title, items, labelKey = 'label', valKey = 'c', color = '#10b981') => {
        const list = Array.isArray(items) && items.length ? items : [{ [labelKey]: 'No data in selected filter', [valKey]: 0 }];
        const max = Math.max(1, ...list.map(x => Number(x[valKey] || 0)));
        return `
          <div class="ent-chart-card">
            <div class="ent-chart-title"><span>${title}</span><span class="ent-badge ent-badge-slate">${list.length}</span></div>
            ${list.slice(0, 8).map(it => {
              const v = Number(it[valKey] || 0);
              const pct = Math.round((v / max) * 100);
              return `
                <div class="ent-bar-row">
                  <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#cbd5e1;" title="${esc(it[labelKey])}">${esc(it[labelKey] || 'Unknown')}</div>
                  <div class="ent-bar-track"><div class="ent-bar-fill" style="width:${pct}%;background:${color};"></div></div>
                  <div style="text-align:right;font-weight:700;color:#fff;">${v}</div>
                </div>
              `;
            }).join('')}
          </div>
        `;
      };

      const sparkChart = (title, items, xKey = 'd', yKey = 'c', stroke = '#10b981') => {
        const list = Array.isArray(items) ? items : [];
        const total = list.reduce((s, r) => s + Number(r[yKey] || 0), 0);
        if (list.length === 0) {
          return `<div class="ent-chart-card"><div class="ent-chart-title"><span>${title}</span><span class="ent-badge ent-badge-slate">0</span></div><div style="padding:26px 0;text-align:center;color:#64748b;font-size:12px;">No series entries in this date range</div></div>`;
        }
        const max = Math.max(1, ...list.map(x => Number(x[yKey] || 0)));
        const w = 320, h = 95, pad = 10;
        const pts = list.map((it, idx) => {
          const x = list.length === 1 ? w / 2 : pad + (idx / (list.length - 1)) * (w - pad * 2);
          const y = h - pad - (Number(it[yKey] || 0) / max) * (h - pad * 2);
          return `${x.toFixed(1)},${y.toFixed(1)}`;
        }).join(' ');
        return `
          <div class="ent-chart-card">
            <div class="ent-chart-title"><span>${title}</span><span class="ent-badge ent-badge-green">Total: ${total.toLocaleString('en-IN')}</span></div>
            <svg viewBox="0 0 ${w} ${h}" style="width:100%;height:96px;display:block;">
              <polyline fill="none" stroke="${stroke}" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" points="${pts}" />
            </svg>
            <div style="display:flex;justify-content:space-between;font-size:10.5px;color:#64748b;margin-top:4px;">
              <span>${esc(list[0][xKey])}</span>
              <span>Peak: ${max.toLocaleString('en-IN')}</span>
              <span>${esc(list[list.length - 1][xKey])}</span>
            </div>
          </div>
        `;
      };

      const chartsHtml = `
        <div class="ent-kpi-heading" style="margin-top:10px;">📊 Enterprise Analytics & Geo Charts</div>
        <div class="ent-charts-grid">
          ${sparkChart('Daily User Registrations', charts.daily_users, 'd', 'c', '#3b82f6')}
          ${sparkChart('Daily Ad Postings', charts.daily_ads, 'd', 'c', '#10b981')}
          ${sparkChart('Monthly Ad Growth', charts.monthly_ads, 'm', 'c', '#8b5cf6')}
          ${sparkChart('Revenue Growth Trend (₹)', charts.revenue_growth, 'd', 'c', '#f59e0b')}
          ${barChart('Category-wise Ads', charts.category_ads, 'label', 'c', 'linear-gradient(90deg,#10b981,#34d399)')}
          ${barChart('State-wise Ads (India)', charts.state_ads, 'label', 'c', 'linear-gradient(90deg,#3b82f6,#60a5fa)')}
          ${barChart('District-wise Ads', charts.district_ads, 'label', 'c', 'linear-gradient(90deg,#8b5cf6,#a78bfa)')}
          ${barChart('Staff Moderation Performance', charts.staff_performance, 'label', 'c', 'linear-gradient(90deg,#f59e0b,#fbbf24)')}
          ${barChart('Ad Approval Methods (Auto vs Manual)', charts.approval_trends, 'label', 'c', 'linear-gradient(90deg,#06b6d4,#22d3ee)')}
          ${barChart('Complaint Resolution (Phase 2)', charts.complaint_trends, 'label', 'c', 'linear-gradient(90deg,#ef4444,#f87171)')}
        </div>
      `;

      if (mode === 'geo') {
        body.innerHTML = `<div class="ent-charts-grid">${barChart('State-wise Ads (India)', charts.state_ads)}${barChart('District-wise Ads', charts.district_ads)}</div>`;
        return;
      }
      if (mode === 'analytics') {
        body.innerHTML = chartsHtml;
        return;
      }
      if (mode === 'live') {
        body.innerHTML = alertsHtml + kpiSectionsHtml;
        return;
      }

      body.innerHTML = alertsHtml + kpiSectionsHtml + chartsHtml;
    } catch (err) {
      body.innerHTML = `<div class="ent-alert-banner ent-alert-danger"><div>Failed to load dashboard analytics: ${esc(err.message)}</div></div>`;
    }
  };

  window.entHandleAlertNav = function (target) {
    if (target === 'ads-manual-review') return navigateEnterprise('ads:manual_review');
    if (target === 'staff-tasks') return navigateEnterprise('staff:tasks');
    if (target === 'audit-login') return navigateEnterprise('audit:login_history');
    return navigateEnterprise('ads:pending');
  };

  /* ==================== SECTION B: USER MANAGEMENT ==================== */
  async function renderUsersSection() {
    const root = document.getElementById('tab-ent-users');
    if (!root) return;
    if (!entHasPerm('users', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: users.view</p></div>`;
      return;
    }

    const st = ENT.usersState;
    const segments = [
      ['all', 'All Users'], ['active', 'Active'], ['inactive', 'Inactive'],
      ['verified', 'Verified'], ['unverified', 'Unverified'], ['blocked', 'Blocked'],
      ['suspended', 'Suspended'], ['deleted', 'Deleted'], ['activity', 'Activity History']
    ];

    if (st.segment === 'activity') {
      root.innerHTML = `
        <div class="ent-toolbar">
          <div class="ent-chip-group">${segments.map(([k, l]) => `<button class="ent-chip ${st.segment === k ? 'active' : ''}" onclick="entSetUserSegment('${k}')">${l}</button>`).join('')}</div>
        </div>
        <div class="ent-panel">
          <h3>User Activity Lookup</h3>
          <div class="ent-filters-row" style="margin-bottom:14px;">
            <input type="text" id="entUserActPhone" class="ent-input" placeholder="Phone number or email..." style="min-width:260px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="entSearchUserActivity()">Lookup Activity</button>
          </div>
          <div id="entUserActResults" style="color:#94a3b8;font-size:13px;">Enter a phone/email or click "Activity" on any user in the directory.</div>
        </div>
      `;
      return;
    }

    await loadStatesCache();
    const stateOpts = ['<option value="">All States</option>']
      .concat(ENT.statesCache.map(s => `<option value="${s.id}" ${String(st.state_id) === String(s.id) ? 'selected' : ''}>${esc(s.name)}</option>`))
      .join('');

    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">${segments.map(([k, l]) => `<button class="ent-chip ${st.segment === k ? 'active' : ''}" onclick="entSetUserSegment('${k}')">${l}</button>`).join('')}</div>
        <div class="ent-filters-row">
          <input type="text" class="ent-input" placeholder="Search name, phone, email..." value="${esc(st.search)}" onkeydown="if(event.key==='Enter'){ENT_API_SET_USER_SEARCH(this.value)}">
          <select class="ent-select" onchange="entSetUserStateFilter(this.value)">${stateOpts}</select>
          ${entHasPerm('users', 'create') ? `<button class="btn btn-gold btn-sm" onclick="entOpenCreateUserModal()">+ Add User</button>` : ''}
        </div>
      </div>
      <div id="entUsersTableContainer"><div class="ent-panel" style="color:#94a3b8;">Loading user directory...</div></div>
    `;
    window.ENT_API_SET_USER_SEARCH = (q) => { ENT.usersState.search = q.trim(); ENT.usersState.page = 1; entLoadUsers(); };
    entLoadUsers();
  }

  window.entSetUserSegment = function (seg) {
    ENT.usersState.segment = seg;
    ENT.usersState.page = 1;
    renderUsersSection();
  };
  window.entSetUserStateFilter = function (sid) {
    ENT.usersState.state_id = sid;
    ENT.usersState.page = 1;
    entLoadUsers();
  };

  async function entLoadUsers() {
    const box = document.getElementById('entUsersTableContainer');
    if (!box) return;
    const st = ENT.usersState;
    try {
      const qs = new URLSearchParams({ segment: st.segment, search: st.search, state_id: st.state_id, page: st.page, limit: 25 });
      const data = await entApi(`admin_users.php?${qs.toString()}`);
      const users = data.users || [];

      const badge = (s) => {
        const cls = s === 'active' ? 'green' : (s === 'blocked' || s === 'deleted' ? 'red' : (s === 'suspended' ? 'amber' : 'slate'));
        return `<span class="ent-badge ent-badge-${cls}">${esc(s)}</span>`;
      };

      box.innerHTML = `
        <div class="ent-table-card">
          <div class="ent-table-wrap">
            <table class="ent-table">
              <thead>
                <tr>
                  <th>User ID & Name</th>
                  <th>Contact</th>
                  <th>Verification</th>
                  <th>Location</th>
                  <th>Ads Posted</th>
                  <th>Status</th>
                  <th>Joined (IST)</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                ${users.length === 0 ? `<tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:24px;">No users match this filter.</td></tr>` : users.map(u => {
                  const verified = u.email_verified_at || u.phone_verified_at;
                  return `
                    <tr>
                      <td>
                        <div style="font-weight:700;color:#fff;">${esc(u.name)}</div>
                        <div style="font-size:11px;color:#64748b;">${esc(u.id)}</div>
                      </td>
                      <td>
                        <div>${esc(u.phone || '—')}</div>
                        <div style="font-size:11px;color:#94a3b8;">${esc(u.email || '')}</div>
                      </td>
                      <td>${verified ? '<span class="ent-badge ent-badge-green">Verified</span>' : '<span class="ent-badge ent-badge-amber">Unverified</span>'}</td>
                      <td>${esc([u.locality, u.city_name, u.state_name].filter(Boolean).join(', ') || '—')}</td>
                      <td><strong>${Number(u.ads_count || 0)}</strong></td>
                      <td>${badge(u.account_status)}</td>
                      <td style="font-size:11.5px;">${esc(formatIst(u.created_at))}</td>
                      <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                          <button class="btn btn-sm btn-secondary" onclick="entInspectUserActivity('${esc(u.id)}','${esc(u.phone || '')}','${esc(u.email || '')}')">Activity</button>
                          ${!verified && entHasPerm('users', 'edit') ? `<button class="btn btn-sm btn-primary" onclick="entUserAction('verify','${esc(u.id)}')">Verify</button>` : ''}
                          ${u.account_status !== 'blocked' && !u.deleted_at && entHasPerm('users', 'edit') ? `<button class="btn btn-sm btn-danger" onclick="entUserAction('update_status','${esc(u.id)}','blocked')">Block</button>` : ''}
                          ${u.account_status === 'blocked' && entHasPerm('users', 'edit') ? `<button class="btn btn-sm btn-primary" onclick="entUserAction('update_status','${esc(u.id)}','active')">Unblock</button>` : ''}
                          ${u.deleted_at && entHasPerm('users', 'restore') ? `<button class="btn btn-sm btn-primary" onclick="entUserAction('restore','${esc(u.id)}')">Restore</button>` : ''}
                          ${!u.deleted_at && entHasPerm('users', 'delete') ? `<button class="btn btn-sm btn-secondary" onclick="entUserAction('delete','${esc(u.id)}')">Archive</button>` : ''}
                        </div>
                      </td>
                    </tr>
                  `;
                }).join('')}
              </tbody>
            </table>
          </div>
          <div class="ent-pagination">
            <span>Showing page ${data.page} (${data.total} total users)</span>
            <div style="display:flex;gap:6px;">
              <button class="btn btn-sm btn-secondary" ${data.page <= 1 ? 'disabled' : ''} onclick="ENT_USER_PAGE(${data.page - 1})">Prev</button>
              <button class="btn btn-sm btn-secondary" ${data.page * data.limit >= data.total ? 'disabled' : ''} onclick="ENT_USER_PAGE(${data.page + 1})">Next</button>
            </div>
          </div>
        </div>
      `;
      window.ENT_USER_PAGE = (p) => { ENT.usersState.page = p; entLoadUsers(); };
    } catch (err) {
      box.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entUserAction = async function (action, userId, status = '') {
    try {
      await entApi(`admin_users.php?action=${action}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: userId, status })
      });
      toast('User updated cleanly.');
      entLoadUsers();
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entInspectUserActivity = async function (userId, phone, email) {
    ENT.usersState.segment = 'activity';
    await renderUsersSection();
    const box = document.getElementById('entUserActResults');
    if (!box) return;
    box.innerHTML = 'Loading user timeline...';
    try {
      const qs = new URLSearchParams({ action: 'activity', user_id: userId, phone, email });
      const data = await entApi(`admin_users.php?${qs.toString()}`);
      const acts = data.activities || [];
      const ads = data.ads || [];
      box.innerHTML = `
        <h4 style="color:#fff;margin-bottom:8px;">Submitted Ads (${ads.length})</h4>
        <div style="margin-bottom:16px;">${ads.length ? ads.map(a => `<div class="ent-list-item"><div><strong>${esc(a.title)}</strong> (${esc(a.propertyType)}) — ${fmtInr(a.price)}</div><span class="ent-badge ent-badge-blue">${esc(a.status)}</span></div>`).join('') : 'No ads found for this user.'}</div>
        <h4 style="color:#fff;margin-bottom:8px;">Recorded Activity Events (${acts.length})</h4>
        <div>${acts.length ? acts.map(x => `<div class="ent-list-item"><div><strong>${esc(x.action_type)}</strong> — ${esc(x.details || x.property_title || '')}</div><span style="font-size:11px;color:#94a3b8;">${esc(formatIst(x.created_at))}</span></div>`).join('') : 'No activity logs recorded yet.'}</div>
      `;
    } catch (err) {
      box.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  };

  window.entSearchUserActivity = function () {
    const val = (document.getElementById('entUserActPhone')?.value || '').trim();
    if (!val) return toast('Enter a phone number or email.', 'error');
    const isEmail = val.includes('@');
    window.entInspectUserActivity('', isEmail ? '' : val, isEmail ? val : '');
  };

  window.entOpenCreateUserModal = function () {
    entOpenModal({
      title: 'Create New User Account',
      submitLabel: 'Create User',
      fields: [
        { name: 'name', label: 'Full Name', placeholder: 'e.g. Rajesh Kumar', required: true },
        { name: 'phone', label: '10-digit Mobile Phone', placeholder: '9876543210' },
        { name: 'email', label: 'Email Address (optional)', type: 'email', placeholder: 'user@example.com' }
      ],
      onSubmit: async (vals) => {
        await entApi('admin_users.php?action=create', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(vals)
        });
        toast('User created cleanly.');
        entLoadUsers();
      }
    });
  };

  /* ==================== SECTION C: ADVERTISEMENTS & MODERATION ==================== */
  async function renderAdsSection() {
    const root = document.getElementById('tab-ent-ads');
    if (!root) return;
    if (!entHasPerm('ads', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: ads.view</p></div>`;
      return;
    }

    const st = ENT.adsState;
    const views = [
      ['all', 'All Ads'], ['pending', 'Pending'], ['auto_approved', 'Auto-Approved'],
      ['manual_review', 'Manual Review'], ['active', 'Active'], ['rejected', 'Rejected'],
      ['expired', 'Expired'], ['suspended', 'Suspended'], ['featured', 'Featured'],
      ['premium', 'Premium'], ['reported', 'Reported'], ['deleted', 'Deleted']
    ];

    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">
          ${views.map(([k, l]) => `<button class="ent-chip ${st.view === k ? 'active' : ''}" onclick="entSetAdView('${k}')">${l}</button>`).join('')}
          ${entHasPerm('ads', 'manage_settings') ? `<button class="ent-chip" style="border-color:#f59e0b;color:#fbbf24;" onclick="navigateEnterprise('ads:rules')">⚙ Hybrid Moderation Rules</button>` : ''}
        </div>
        <div class="ent-filters-row">
          <input type="text" class="ent-input" placeholder="Search title, seller, phone, ID..." value="${esc(st.search)}" onkeydown="if(event.key==='Enter'){ENT_AD_SEARCH(this.value)}">
          ${entHasPerm('ads', 'create') ? `<button class="btn btn-gold btn-sm" onclick="openAddPropertyModal()">+ Post Ad</button>` : ''}
        </div>
      </div>

      <div id="entAdBulkBar" class="ent-bulk-bar">
        <div><strong id="entAdBulkCount">0</strong> ads selected</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          ${entHasPerm('ads', 'approve') ? `<button class="btn btn-sm btn-primary" onclick="entBulkAdAction('bulk_approve')">Approve Selected</button>` : ''}
          ${entHasPerm('ads', 'reject') ? `<button class="btn btn-sm btn-danger" onclick="entBulkAdAction('bulk_reject')">Reject Selected</button>` : ''}
          ${entHasPerm('ads', 'assign') ? `<button class="btn btn-sm btn-secondary" onclick="entBulkAssign()">Assign to Staff</button>` : ''}
          ${entHasPerm('ads', 'edit') ? `<button class="btn btn-sm btn-secondary" onclick="entBulkExtend()">+30d Expiry</button>` : ''}
          ${entHasPerm('ads', 'delete') ? `<button class="btn btn-sm btn-danger" onclick="entBulkAdAction('soft_delete')">Archive Selected</button>` : ''}
        </div>
      </div>

      <div id="entAdsTableContainer"><div class="ent-panel" style="color:#94a3b8;">Loading advertisements...</div></div>
    `;

    window.ENT_AD_SEARCH = (q) => { ENT.adsState.search = q.trim(); ENT.adsState.page = 1; entLoadAds(); };
    entLoadAds();
  }

  window.entSetAdView = function (v) {
    ENT.adsState.view = v;
    ENT.adsState.page = 1;
    ENT.adsState.selectedIds.clear();
    renderAdsSection();
  };

  function updateBulkBar() {
    const bar = document.getElementById('entAdBulkBar');
    const cnt = document.getElementById('entAdBulkCount');
    const n = ENT.adsState.selectedIds.size;
    if (bar) bar.classList.toggle('active', n > 0);
    if (cnt) cnt.textContent = String(n);
  }

  async function entLoadAds() {
    const box = document.getElementById('entAdsTableContainer');
    if (!box) return;
    const st = ENT.adsState;
    try {
      const qs = new URLSearchParams({ view: st.view, search: st.search, category: st.category, state_id: st.state_id, page: st.page, limit: 25 });
      const data = await entApi(`admin_ads.php?${qs.toString()}`);
      const ads = data.ads || [];

      const modBadge = (a) => {
        const s = (a.status || '').toLowerCase();
        const cls = s === 'active' ? 'green' : (s === 'pending' ? 'amber' : (s === 'rejected' || s === 'deleted' ? 'red' : 'slate'));
        const meth = a.approval_method ? ` (${a.approval_method})` : '';
        return `<span class="ent-badge ent-badge-${cls}">${esc(s)}${esc(meth)}</span>`;
      };

      box.innerHTML = `
        <div class="ent-table-card">
          <div class="ent-table-wrap">
            <table class="ent-table">
              <thead>
                <tr>
                  <th><input type="checkbox" onchange="entToggleAllAds(this.checked)"></th>
                  <th>Advertisement</th>
                  <th>Category / Price</th>
                  <th>Seller</th>
                  <th>Moderation & Risk</th>
                  <th>Assigned Staff</th>
                  <th>Posted (IST)</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                ${ads.length === 0 ? `<tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:24px;">No ads in this queue.</td></tr>` : ads.map(a => `
                  <tr>
                    <td><input type="checkbox" class="ent-ad-chk" value="${esc(a.id)}" ${st.selectedIds.has(a.id) ? 'checked' : ''} onchange="entToggleAdSelect('${esc(a.id)}', this.checked)"></td>
                    <td>
                      <div style="font-weight:700;color:#fff;max-width:250px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${esc(a.title)}">${esc(a.title)}</div>
                      <div style="font-size:11px;color:#94a3b8;">${esc(a.location || a.city || '')} • Views: ${Number(a.views || 0)}</div>
                    </td>
                    <td>
                      <span class="ent-badge ent-badge-blue">${esc(a.propertyType || 'General')}</span>
                      <div style="font-weight:700;color:#fbbf24;margin-top:4px;">${fmtInr(a.price)}</div>
                    </td>
                    <td>
                      <div>${esc(a.sellerName || 'Direct Owner')}</div>
                      <div style="font-size:11px;color:#94a3b8;">${esc(a.sellerPhone || '')}</div>
                    </td>
                    <td>
                      ${modBadge(a)}
                      <div style="font-size:11px;color:${Number(a.risk_score || 0) >= 50 ? '#f87171' : '#94a3b8'};margin-top:3px;">Risk Score: ${Number(a.risk_score || 0)}</div>
                    </td>
                    <td style="font-size:12px;">${esc(a.assigned_staff_name || 'Unassigned')}</td>
                    <td style="font-size:11.5px;">${esc(formatIst(a.postedDate))}</td>
                    <td>
                      <div style="display:flex;gap:5px;flex-wrap:wrap;">
                        <button class="btn btn-sm btn-secondary" onclick="entInspectAdHistory('${esc(a.id)}')">Inspect</button>
                        ${a.status !== 'active' && !a.deleted_at && entHasPerm('ads', 'approve') ? `<button class="btn btn-sm btn-primary" onclick="entAdAction('approve','${esc(a.id)}')">Approve</button>` : ''}
                        ${a.status !== 'rejected' && !a.deleted_at && entHasPerm('ads', 'reject') ? `<button class="btn btn-sm btn-danger" onclick="entAdReject('${esc(a.id)}')">Reject</button>` : ''}
                        ${a.deleted_at && entHasPerm('ads', 'restore') ? `<button class="btn btn-sm btn-primary" onclick="entAdAction('restore','${esc(a.id)}')">Restore</button>` : ''}
                      </div>
                    </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
          <div class="ent-pagination">
            <span>Page ${data.page} (${data.total} ads)</span>
            <div style="display:flex;gap:6px;">
              <button class="btn btn-sm btn-secondary" ${data.page <= 1 ? 'disabled' : ''} onclick="ENT_AD_PAGE(${data.page - 1})">Prev</button>
              <button class="btn btn-sm btn-secondary" ${data.page * data.limit >= data.total ? 'disabled' : ''} onclick="ENT_AD_PAGE(${data.page + 1})">Next</button>
            </div>
          </div>
        </div>
      `;
      window.ENT_AD_PAGE = (p) => { ENT.adsState.page = p; entLoadAds(); };
      updateBulkBar();
    } catch (err) {
      box.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entToggleAdSelect = function (id, checked) {
    if (checked) ENT.adsState.selectedIds.add(id);
    else ENT.adsState.selectedIds.delete(id);
    updateBulkBar();
  };
  window.entToggleAllAds = function (checked) {
    document.querySelectorAll('.ent-ad-chk').forEach(chk => {
      chk.checked = checked;
      if (checked) ENT.adsState.selectedIds.add(chk.value);
      else ENT.adsState.selectedIds.delete(chk.value);
    });
    updateBulkBar();
  };

  window.entAdAction = async function (action, id, extra = {}) {
    try {
      const res = await entApi(`admin_ads.php?action=${action}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.assign({ id }, extra))
      });
      toast(res.message || 'Ad updated.');
      entLoadAds();
      if (typeof fetchProperties === 'function') fetchProperties(true);
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entAdReject = function (id) {
    entOpenModal({
      title: 'Reject Advertisement',
      submitLabel: 'Reject Listing',
      fields: [
        { name: 'reason', label: 'Mandatory Rejection Reason (logged & shown to seller)', type: 'textarea', required: true, placeholder: 'e.g. Prohibited keywords, duplicate listing, or missing real photo' }
      ],
      onSubmit: (vals) => window.entAdAction('reject', id, { reason: vals.reason.trim() })
    });
  };

  window.entBulkAdAction = async function (action) {
    const ids = Array.from(ENT.adsState.selectedIds);
    if (!ids.length) return;
    if (action === 'bulk_reject') {
      return entOpenModal({
        title: `Bulk Reject ${ids.length} Ad(s)`,
        submitLabel: 'Reject Selected Ads',
        fields: [
          { name: 'reason', label: 'Mandatory Rejection Reason', type: 'textarea', placeholder: 'e.g. Violates listing policy / duplicate', required: true }
        ],
        onSubmit: async (vals) => {
          const reason = (vals.reason || '').trim();
          if (!reason) throw new Error('Rejection reason required.');
          const res = await entApi('admin_ads.php?action=bulk_reject', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ids, reason })
          });
          toast(res.message);
          ENT.adsState.selectedIds.clear();
          entLoadAds();
        }
      });
    }
    try {
      const res = await entApi(`admin_ads.php?action=${action}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ids })
      });
      toast(res.message);
      ENT.adsState.selectedIds.clear();
      entLoadAds();
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entBulkAssign = async function () {
    const ids = Array.from(ENT.adsState.selectedIds);
    if (!ids.length) return;
    try {
      const sData = await entApi('admin_staff.php');
      const opts = (sData.staff || []).map(s => ({ value: s.id, label: `${s.full_name} (${s.role_name || s.id})` }));
      entOpenModal({
        title: `Assign ${ids.length} Ad(s) to Moderator`,
        submitLabel: 'Assign Staff',
        fields: [
          { name: 'staff_id', label: 'Select Staff Member', type: 'select', options: opts.length ? opts : ['staff_super_1'], value: opts[0]?.value || 'staff_super_1' }
        ],
        onSubmit: async (vals) => {
          const res = await entApi('admin_ads.php?action=bulk_assign', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ids, staff_id: String(vals.staff_id || '').trim() })
          });
          toast(res.message);
          ENT.adsState.selectedIds.clear();
          entLoadAds();
        }
      });
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entBulkExtend = function () {
    const ids = Array.from(ENT.adsState.selectedIds);
    if (!ids.length) return;
    entOpenModal({
      title: `Extend Expiry for ${ids.length} Ad(s)`,
      submitLabel: 'Extend Expiry',
      fields: [
        { name: 'days', label: 'Extend By (Days)', type: 'number', value: '30', required: true }
      ],
      onSubmit: async (vals) => {
        const days = parseInt(vals.days || '0', 10);
        if (!days || days < 1) throw new Error('Enter at least 1 day.');
        const res = await entApi('admin_ads.php?action=bulk_extend_expiry', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ ids, days })
        });
        toast(res.message);
        ENT.adsState.selectedIds.clear();
        entLoadAds();
      }
    });
  };

  window.entInspectAdHistory = async function (adId) {
    try {
      const data = await entApi(`admin_ads.php?action=inspect&id=${encodeURIComponent(adId)}`);
      const ad = data.ad;
      const bodyEl = document.getElementById('inspectModalBody');
      const footEl = document.getElementById('inspectModalFooter');
      if (bodyEl) {
        const dups = data.potential_duplicates || [];
        const hist = data.status_history || [];
        const mods = data.moderation_logs || [];
        bodyEl.innerHTML = `
          <div style="margin-bottom:14px;">
            <h3 style="color:#fff;">${esc(ad.title)}</h3>
            <div style="color:#94a3b8;font-size:12.5px;">ID: ${esc(ad.id)} • Category: ${esc(ad.propertyType)} • Price: ${fmtInr(ad.price)} • Risk Score: <strong>${ad.risk_score || 0}</strong></div>
            <p style="margin-top:8px;color:#cbd5e1;font-size:13px;">${esc(ad.description || '')}</p>
          </div>
          ${dups.length ? `<div class="ent-alert-banner ent-alert-danger"><strong>Duplicate Alert:</strong> ${dups.length} matching title/phone listing(s) found (${dups.map(d => esc(d.id)).join(', ')}).</div>` : ''}
          <h4 style="color:#fff;margin:10px 0 6px;">Moderation Logs (${mods.length})</h4>
          ${mods.map(m => `<div class="ent-list-item"><div><strong>${esc(m.decision)}</strong> (${esc(m.approval_method)}) — ${esc(m.reason || m.notes || '')}</div><span style="font-size:11px;color:#94a3b8;">${esc(m.moderator_name || m.moderator_id)} • ${esc(formatIst(m.created_at))}</span></div>`).join('') || '<div style="color:#64748b;font-size:12px;">No moderation entries yet.</div>'}
          <h4 style="color:#fff;margin:12px 0 6px;">Status Timeline (${hist.length})</h4>
          ${hist.map(h => `<div class="ent-list-item"><div>${esc(h.old_status || 'start')} → <strong>${esc(h.new_status)}</strong> (${esc(h.reason || '')})</div><span style="font-size:11px;color:#94a3b8;">${esc(formatIst(h.created_at))}</span></div>`).join('') || '<div style="color:#64748b;font-size:12px;">No status transitions recorded.</div>'}
        `;
      }
      if (footEl) {
        footEl.innerHTML = `
          <button type="button" class="btn btn-secondary" onclick="entAddAdNote('${esc(ad.id)}')">Add Moderator Note</button>
          ${entHasPerm('ads', 'approve') ? `<button type="button" class="btn btn-primary" onclick="closeModal('inspectPropertyModal');entAdAction('approve','${esc(ad.id)}')">Approve Live</button>` : ''}
          ${entHasPerm('ads', 'reject') ? `<button type="button" class="btn btn-danger" onclick="closeModal('inspectPropertyModal');entAdReject('${esc(ad.id)}')">Reject w/ Reason</button>` : ''}
          <button type="button" class="btn btn-secondary" onclick="closeModal('inspectPropertyModal')">Close</button>
        `;
      }
      const modal = document.getElementById('inspectPropertyModal');
      if (modal) modal.classList.add('active');
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entAddAdNote = function (id) {
    entOpenModal({
      title: `Add Moderator Note — ${id}`,
      submitLabel: 'Save Note',
      fields: [
        { name: 'note', label: 'Internal Moderation Note', type: 'textarea', placeholder: 'Record verification details or escalation notes...', required: true }
      ],
      onSubmit: async (vals) => {
        if (!vals.note?.trim()) throw new Error('Note cannot be empty.');
        await window.entAdAction('add_note', id, { note: vals.note.trim() });
      }
    });
  };

  async function renderModerationRulesSection() {
    const root = document.getElementById('tab-ent-ads');
    if (!root) return;
    try {
      const data = await entApi('admin_ads.php?action=get_rules');
      const r = data.rules || {};
      root.innerHTML = `
        <div class="ent-panel" style="max-width:780px;">
          <h3>Hybrid Automatic + Manual Moderation Rules <button class="btn btn-sm btn-secondary" onclick="navigateEnterprise('ads:all')">← Back to Ads</button></h3>
          <form onsubmit="entSaveModRules(event)" style="display:grid;gap:14px;">
            <label style="display:flex;align-items:center;gap:10px;font-size:13px;">
              <input type="checkbox" id="ruleHybridEnabled" ${r.hybrid_auto_approve_enabled === '1' ? 'checked' : ''}>
              <span>Enable Hybrid Auto-Approval for low-risk compliant ads (High-risk ALWAYS goes to manual review)</span>
            </label>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
              <div>
                <label class="form-label">Max Auto-Approve Risk Score</label>
                <input type="number" id="ruleMaxRisk" class="ent-input" style="width:100%;" value="${esc(r.auto_approve_max_risk_score || '25')}">
              </div>
              <div>
                <label class="form-label">Daily Posting Limit / User</label>
                <input type="number" id="ruleDailyLimit" class="ent-input" style="width:100%;" value="${esc(r.daily_free_ads_per_user || '5')}">
              </div>
              <div>
                <label class="form-label">Default Ad Expiry (Days)</label>
                <input type="number" id="ruleExpiryDays" class="ent-input" style="width:100%;" value="${esc(r.default_ad_expiry_days || '45')}">
              </div>
            </div>
            <label style="display:flex;align-items:center;gap:10px;font-size:13px;">
              <input type="checkbox" id="ruleReqImg" ${r.require_images_for_auto_approve === '1' ? 'checked' : ''}>
              <span>Require at least 1 uploaded image for Auto-Approval</span>
            </label>
            <label style="display:flex;align-items:center;gap:10px;font-size:13px;">
              <input type="checkbox" id="ruleDupCheck" ${r.flag_duplicate_titles === '1' ? 'checked' : ''}>
              <span>Route duplicate ad titles to Manual Review Queue</span>
            </label>
            <div>
              <label class="form-label">Prohibited / High-Risk Keywords (comma-separated)</label>
              <textarea id="ruleBadWords" class="ent-input" rows="3" style="width:100%;">${esc(r.prohibited_keywords || '')}</textarea>
            </div>
            <div><button type="submit" class="btn btn-gold">Save Hybrid Rules</button></div>
          </form>
        </div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entSaveModRules = async function (e) {
    e.preventDefault();
    try {
      await entApi('admin_ads.php?action=save_rules', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          hybrid_auto_approve_enabled: document.getElementById('ruleHybridEnabled').checked ? '1' : '0',
          auto_approve_max_risk_score: document.getElementById('ruleMaxRisk').value,
          daily_free_ads_per_user: document.getElementById('ruleDailyLimit').value,
          default_ad_expiry_days: document.getElementById('ruleExpiryDays').value,
          require_images_for_auto_approve: document.getElementById('ruleReqImg').checked ? '1' : '0',
          flag_duplicate_titles: document.getElementById('ruleDupCheck').checked ? '1' : '0',
          prohibited_keywords: document.getElementById('ruleBadWords').value
        })
      });
      toast('Hybrid moderation rules updated.');
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  /* ==================== SECTION D: CATEGORIES & CUSTOM FIELDS ==================== */
  async function renderCategoriesSection() {
    const root = document.getElementById('tab-ent-categories');
    if (!root) return;
    if (!entHasPerm('categories', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: categories.view</p></div>`;
      return;
    }

    try {
      const data = await entApi('admin_categories.php');
      ENT.catsState.categories = data.categories || [];
      ENT.catsState.customFields = data.custom_fields || [];
      if (!ENT.catsState.selectedCategoryId && ENT.catsState.categories.length) {
        ENT.catsState.selectedCategoryId = ENT.catsState.categories[0].id;
      }

      const mode = ENT.catsState.mode || 'main';
      const selId = ENT.catsState.selectedCategoryId;
      const cats = ENT.catsState.categories;
      const selCat = cats.find(c => c.id === selId) || cats[0];
      const fields = ENT.catsState.customFields.filter(f => !selCat || f.category_id === selCat.id);
      const parents = cats.filter(c => !c.parent_id);
      const subs = cats.filter(c => selCat && c.parent_id === selCat.id);
      const modeTabs = [['main', 'Main Categories & Tree'], ['fields', 'Dynamic Custom Fields Builder'], ['seo', 'Category Images & SEO']];

      const catToolbar = `
        <div class="ent-toolbar">
          <div class="ent-chip-group">${modeTabs.map(([k, l]) => `<button type="button" class="ent-chip ${mode === k ? 'active' : ''}" onclick="navigateEnterprise('categories:${k}')">${l}</button>`).join('')}</div>
          <div class="ent-filters-row">
            <select class="ent-select" onchange="entSelectCategory(this.value)">
              ${cats.map(c => `<option value="${esc(c.id)}" ${c.id === selId ? 'selected' : ''}>${c.parent_id ? '↳ ' : ''}${esc(c.icon || '')} ${esc(c.name)}</option>`).join('')}
            </select>
            ${entHasPerm('categories', 'create') ? `<button class="btn btn-gold btn-sm" onclick="entQuickNewCategory()">+ New Category</button>` : ''}
            ${selCat && entHasPerm('categories', 'create') ? `<button class="btn btn-primary btn-sm" onclick="entOpenCustomFieldPrompt('${esc(selCat.id)}')">+ Add Custom Field</button>` : ''}
          </div>
        </div>
      `;

      if (mode === 'fields') {
        const allFields = ENT.catsState.customFields || [];
        root.innerHTML = catToolbar + `
          <div class="ent-panel" style="margin-bottom:16px;">
            <h3>Custom Fields for "${esc(selCat ? selCat.name : '')}" (${fields.length})
              ${selCat && entHasPerm('categories', 'create') ? `<button class="btn btn-sm btn-gold" onclick="entOpenCustomFieldPrompt('${esc(selCat.id)}')">+ Add Custom Field</button>` : ''}
            </h3>
            <div class="ent-table-wrap">
              <table class="ent-table">
                <thead><tr><th>Label / Name</th><th>Input Type</th><th>Options</th><th>Search / Filter / Req</th><th>Order</th><th>Actions</th></tr></thead>
                <tbody>
                  ${fields.length === 0 ? `<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No custom fields defined for this category yet. Click "+ Add Custom Field" above.</td></tr>` : fields.map(f => `
                    <tr>
                      <td><strong>${esc(f.field_label)}</strong><div style="font-size:11px;color:#64748b;">${esc(f.field_name)}</div></td>
                      <td><span class="ent-badge ent-badge-purple">${esc(f.field_type)}</span></td>
                      <td style="font-size:11.5px;max-width:220px;">${esc(f.options_json || '[]')}</td>
                      <td style="font-size:11px;">${Number(f.is_required) ? '<span class="ent-badge ent-badge-amber">Required</span> ' : ''}${Number(f.is_searchable) ? 'Search ' : ''}${Number(f.is_filterable) ? 'Filter' : ''}</td>
                      <td>${f.display_order}</td>
                      <td><button class="btn btn-sm btn-danger" onclick="entDeleteCustomField('${esc(f.id)}')">Delete</button></td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
          <div class="ent-panel">
            <h3>All Active Custom Fields Across Categories (${allFields.length})</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px;">
              ${allFields.map(f => `<div class="ent-list-item" onclick="entSelectCategory('${esc(f.category_id)}')" style="cursor:pointer;"><div><strong>${esc(f.field_label)}</strong><div style="font-size:11px;color:#94a3b8;">Category: ${esc(f.category_id)} • ${esc(f.field_type)}</div></div><span class="ent-badge ent-badge-blue">Edit</span></div>`).join('') || '<div style="color:#94a3b8;">No custom fields configured yet.</div>'}
            </div>
          </div>
        `;
        return;
      }

      if (mode === 'seo' && selCat) {
        root.innerHTML = catToolbar + `
          <div class="ent-split-2">
            <div class="ent-panel">
              <h3>Edit Image & SEO Meta — ${esc(selCat.icon || '')} ${esc(selCat.name)}</h3>
              <form onsubmit="entSaveCategoryForm(event)" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <input type="hidden" id="catEditId" value="${esc(selCat.id)}">
                <input type="hidden" id="catEditParentId" value="${esc(selCat.parent_id || '')}">
                <input type="hidden" id="catEditName" value="${esc(selCat.name)}">
                <input type="hidden" id="catEditOrder" value="${esc(selCat.display_order || 1)}">
                <div><label class="form-label">URL Slug</label><input id="catEditSlug" class="ent-input" style="width:100%;" value="${esc(selCat.slug)}"></div>
                <div><label class="form-label">Icon (Emoji)</label><input id="catEditIcon" class="ent-input" style="width:100%;" value="${esc(selCat.icon || '')}"></div>
                <div style="grid-column:span 2;"><label class="form-label">Category Image Path / URL</label><input id="catEditImg" class="ent-input" style="width:100%;" value="${esc(selCat.image || '')}"></div>
                <div style="grid-column:span 2;"><label class="form-label">SEO Meta Title</label><input id="catEditSeoTitle" class="ent-input" style="width:100%;" value="${esc(selCat.seo_title || '')}" placeholder="e.g. Used Cars for Sale in Tenkasi | MithraAds.com"></div>
                <div style="grid-column:span 2;"><label class="form-label">SEO Meta Description</label><textarea id="catEditSeoDesc" class="ent-input" rows="3" style="width:100%;" placeholder="Search verified listings...">${esc(selCat.seo_description || '')}</textarea></div>
                <div style="grid-column:span 2;"><button type="submit" class="btn btn-gold btn-sm">Save Category Images & SEO</button></div>
              </form>
            </div>
            <div class="ent-panel">
              <h3>Current Preview</h3>
              ${selCat.image ? `<img src="../${esc(selCat.image.replace(/^\/+/, ''))}" onerror="this.style.display='none'" style="max-width:100%;max-height:180px;border-radius:12px;margin-bottom:12px;object-fit:cover;border:1px solid rgba(255,255,255,0.1);">` : '<div style="padding:28px;border:1px dashed rgba(255,255,255,0.15);border-radius:12px;text-align:center;color:#94a3b8;margin-bottom:12px;">No custom image set for this category.</div>'}
              <div style="font-size:12.5px;color:#60a5fa;font-weight:700;">${esc(selCat.seo_title || (selCat.name + ' Classifieds — MithraAds.com'))}</div>
              <div style="font-size:11.5px;color:#34d399;margin:2px 0;">https://mithraads.com/?category=${esc(selCat.id)}</div>
              <div style="font-size:12px;color:#cbd5e1;">${esc(selCat.seo_description || 'Browse verified local classifieds across India on MithraAds.com.')}</div>
            </div>
          </div>
        `;
        return;
      }

      root.innerHTML = catToolbar + `
        <div class="ent-split-2">
          <div class="ent-panel">
            <h3>Categories (${parents.length})
              ${entHasPerm('categories', 'create') ? `<button class="btn btn-sm btn-gold" onclick="entQuickNewCategory()">+ New</button>` : ''}
            </h3>
            <div style="max-height:540px;overflow-y:auto;">
              ${cats.map(c => `
                <div class="ent-list-item ${c.id === selId ? 'active' : ''}" onclick="entSelectCategory('${esc(c.id)}')">
                  <div style="min-width:0;">
                    <div style="font-weight:700;color:#fff;">${c.parent_id ? '↳ ' : ''}${esc(c.icon || '📁')} ${esc(c.name)}</div>
                    <div style="font-size:11px;color:#94a3b8;">Order: ${c.display_order} • Fields: ${c.fields_count || 0}</div>
                  </div>
                  <span class="ent-badge ${Number(c.is_active) === 1 ? 'ent-badge-green' : 'ent-badge-red'}">${Number(c.is_active) === 1 ? 'Active' : 'Off'}</span>
                </div>
              `).join('')}
            </div>
          </div>

          <div style="display:flex;flex-direction:column;gap:16px;">
            ${selCat ? `
              <div class="ent-panel">
                <h3>Edit Category: ${esc(selCat.name)}
                  <div style="display:flex;gap:6px;">
                    <button class="btn btn-sm btn-secondary" onclick="entToggleCategory('${esc(selCat.id)}', ${Number(selCat.is_active) === 1 ? 0 : 1})">${Number(selCat.is_active) === 1 ? 'Disable' : 'Enable'}</button>
                    <button class="btn btn-sm btn-gold" onclick="entQuickNewCategory('${esc(selCat.id)}')">+ Subcategory</button>
                  </div>
                </h3>
                <form onsubmit="entSaveCategoryForm(event)" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                  <input type="hidden" id="catEditId" value="${esc(selCat.id)}">
                  <input type="hidden" id="catEditParentId" value="${esc(selCat.parent_id || '')}">
                  <div><label class="form-label">Name (EN)</label><input id="catEditName" class="ent-input" style="width:100%;" value="${esc(selCat.name)}" required></div>
                  <div><label class="form-label">Slug</label><input id="catEditSlug" class="ent-input" style="width:100%;" value="${esc(selCat.slug)}"></div>
                  <div><label class="form-label">Icon (Emoji)</label><input id="catEditIcon" class="ent-input" style="width:100%;" value="${esc(selCat.icon || '')}"></div>
                  <div><label class="form-label">Display Order</label><input type="number" id="catEditOrder" class="ent-input" style="width:100%;" value="${esc(selCat.display_order || 1)}"></div>
                  <div style="grid-column:span 2;"><label class="form-label">Image Path / URL</label><input id="catEditImg" class="ent-input" style="width:100%;" value="${esc(selCat.image || '')}"></div>
                  <div><label class="form-label">SEO Meta Title</label><input id="catEditSeoTitle" class="ent-input" style="width:100%;" value="${esc(selCat.seo_title || '')}"></div>
                  <div><label class="form-label">SEO Meta Description</label><input id="catEditSeoDesc" class="ent-input" style="width:100%;" value="${esc(selCat.seo_description || '')}"></div>
                  <div style="grid-column:span 2;display:flex;gap:8px;align-items:center;">
                    <button type="submit" class="btn btn-primary btn-sm">Save Category Details</button>
                    <span style="font-size:11.5px;color:#94a3b8;">Subcategories: ${subs.map(s => esc(s.name)).join(', ') || 'None'}</span>
                  </div>
                </form>
              </div>

              <div class="ent-panel">
                <h3>Dynamic Custom Fields for "${esc(selCat.name)}" (${fields.length})
                  ${entHasPerm('categories', 'create') ? `<button class="btn btn-sm btn-primary" onclick="entOpenCustomFieldPrompt('${esc(selCat.id)}')">+ Add Custom Field</button>` : ''}
                </h3>
                <div class="ent-table-wrap">
                  <table class="ent-table">
                    <thead>
                      <tr><th>Label / Name</th><th>Type</th><th>Options</th><th>Flags</th><th>Order</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                      ${fields.length === 0 ? `<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No custom fields yet. Add fields to appear dynamically on the public Post Ad form.</td></tr>` : fields.map(f => `
                        <tr>
                          <td><strong>${esc(f.field_label)}</strong><div style="font-size:11px;color:#64748b;">${esc(f.field_name)}</div></td>
                          <td><span class="ent-badge ent-badge-purple">${esc(f.field_type)}</span></td>
                          <td style="font-size:11.5px;max-width:180px;">${esc(f.options_json || '[]')}</td>
                          <td style="font-size:11px;">${Number(f.is_required) ? 'Req ' : ''}${Number(f.is_searchable) ? 'Search ' : ''}${Number(f.is_filterable) ? 'Filter' : ''}</td>
                          <td>${f.display_order}</td>
                          <td><button class="btn btn-sm btn-danger" onclick="entDeleteCustomField('${esc(f.id)}')">Delete</button></td>
                        </tr>
                      `).join('')}
                    </tbody>
                  </table>
                </div>
              </div>
            ` : ''}
          </div>
        </div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entSelectCategory = function (id) {
    ENT.catsState.selectedCategoryId = id;
    renderCategoriesSection();
  };

  window.entSaveCategoryForm = async function (e) {
    e.preventDefault();
    try {
      await entApi('admin_categories.php?action=save_category', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          id: document.getElementById('catEditId').value,
          parent_id: document.getElementById('catEditParentId').value || null,
          name: document.getElementById('catEditName').value,
          slug: document.getElementById('catEditSlug').value,
          icon: document.getElementById('catEditIcon').value,
          display_order: document.getElementById('catEditOrder').value,
          image: document.getElementById('catEditImg').value,
          seo_title: document.getElementById('catEditSeoTitle').value,
          seo_description: document.getElementById('catEditSeoDesc').value
        })
      });
      toast('Category updated & synced with mithraads.com.');
      renderCategoriesSection();
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entQuickNewCategory = function (parentId = '') {
    entOpenModal({
      title: parentId ? `New Subcategory (${parentId})` : 'New Main Category',
      submitLabel: 'Create Category',
      fields: [
        { name: 'name', label: 'Category Name', placeholder: 'e.g. Electric Vehicles', required: true },
        { name: 'icon', label: 'Emoji Icon', value: '📦' }
      ],
      onSubmit: async (vals) => {
        const res = await entApi('admin_categories.php?action=save_category', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name: vals.name, parent_id: parentId || null, icon: vals.icon || '📦' })
        });
        toast('Category created.');
        ENT.catsState.selectedCategoryId = res.id || ENT.catsState.selectedCategoryId;
        renderCategoriesSection();
      }
    });
  };

  window.entToggleCategory = async function (id, isActive) {
    try {
      await entApi('admin_categories.php?action=toggle_category', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, is_active: isActive })
      });
      toast('Category status updated.');
      renderCategoriesSection();
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entOpenCustomFieldPrompt = function (catId) {
    entOpenModal({
      title: `Add Dynamic Custom Field (${catId})`,
      submitLabel: 'Save Custom Field',
      fields: [
        { name: 'field_label', label: 'Field Label (shown on Post Ad form)', type: 'text', required: true, placeholder: 'e.g. Fuel Type, Brand, KM Driven' },
        { name: 'field_type', label: 'Input Type', type: 'select', value: 'dropdown', options: ['dropdown', 'text', 'textarea', 'number', 'multi_select', 'radio', 'checkbox', 'date', 'range', 'boolean', 'image'] },
        { name: 'options', label: 'Dropdown / Multi / Radio Options (comma-separated)', type: 'text', placeholder: 'e.g. Petrol, Diesel, Electric' },
        { name: 'is_required', label: 'Required Field on Post Ad Form', type: 'checkbox' }
      ],
      onSubmit: async (vals) => {
        await entApi('admin_categories.php?action=save_custom_field', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            category_id: catId,
            field_label: vals.field_label,
            field_type: vals.field_type,
            options: vals.options,
            is_required: vals.is_required ? 1 : 0,
            is_searchable: 1,
            is_filterable: 1
          })
        });
        toast('Custom field created! Live on Post Ad form immediately.');
        renderCategoriesSection();
      }
    });
  };

  window.entDeleteCustomField = async function (id) {
    if (!confirm('Delete this custom field?')) return;
    try {
      await entApi('admin_categories.php?action=delete_custom_field', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
      });
      toast('Custom field deleted.');
      renderCategoriesSection();
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  /* ==================== SECTION E: INDIA LOCATIONS ==================== */
  async function renderLocationsSection() {
    const root = document.getElementById('tab-ent-locations');
    if (!root) return;
    if (!entHasPerm('locations', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: locations.view</p></div>`;
      return;
    }

    const st = ENT.locsState;
    const tabs = [
      ['countries', 'Countries'], ['states', 'States / UTs (36)'], ['districts', 'Districts'],
      ['cities', 'Cities'], ['localities', 'Localities / Areas'], ['analytics', 'Location Analytics']
    ];

    if (st.level === 'analytics') {
      try {
        const data = await entApi('admin_locations.php?action=analytics');
        root.innerHTML = `
          <div class="ent-toolbar"><div class="ent-chip-group">${tabs.map(([k, l]) => `<button class="ent-chip ${st.level === k ? 'active' : ''}" onclick="entSetLocLevel('${k}')">${l}</button>`).join('')}</div></div>
          <div class="ent-split-2">
            <div class="ent-panel"><h3>State-wise Listings & Users</h3>${(data.states || []).slice(0, 20).map(s => `<div class="ent-list-item"><div><strong>${esc(s.name)}</strong> (${esc(s.code)})</div><span>Ads: ${s.ads_count} • Users: ${s.users_count}</span></div>`).join('')}</div>
            <div class="ent-panel"><h3>District-wise Coverage</h3>${(data.districts || []).slice(0, 25).map(d => `<div class="ent-list-item"><div><strong>${esc(d.name)}</strong> (${esc(d.state_name)})</div><span>Cities: ${d.cities_count} • Ads: ${d.ads_count}</span></div>`).join('')}</div>
          </div>
        `;
      } catch (err) {
        root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
      }
      return;
    }

    try {
      const qs = new URLSearchParams({ level: st.level, parent_id: st.parent_id, search: st.search });
      const data = await entApi(`admin_locations.php?${qs.toString()}`);
      const states = data.states || [];
      const items = data.items || [];

      const stateOpts = ['<option value="">All States</option>']
        .concat(states.map(s => `<option value="${s.id}" ${String(st.parent_id) === String(s.id) ? 'selected' : ''}>${esc(s.name)}</option>`))
        .join('');

      root.innerHTML = `
        <div class="ent-toolbar">
          <div class="ent-chip-group">${tabs.map(([k, l]) => `<button class="ent-chip ${st.level === k ? 'active' : ''}" onclick="entSetLocLevel('${k}')">${l}</button>`).join('')}</div>
          <div class="ent-filters-row">
            ${st.level === 'districts' ? `<select class="ent-select" onchange="entSetLocParent(this.value)">${stateOpts}</select>` : ''}
            ${st.parent_id ? `<span class="ent-badge ent-badge-blue">Parent ID: ${esc(st.parent_id)}</span><button class="btn btn-sm btn-secondary" onclick="entSetLocParent('')">Show All</button>` : ''}
            <input type="text" class="ent-input" placeholder="Search ${esc(st.level)}..." value="${esc(st.search)}" onkeydown="if(event.key==='Enter'){ENT_LOC_SEARCH(this.value)}">
            ${st.level !== 'countries' && entHasPerm('locations', 'create') ? `<button class="btn btn-gold btn-sm" onclick="entAddLocation()">+ Add ${esc(st.level.slice(0, -1))}</button><button class="btn btn-secondary btn-sm" onclick="entBulkImportLocation()">Bulk Import</button>` : ''}
          </div>
        </div>
        <div class="ent-table-card">
          <div class="ent-table-wrap">
            <table class="ent-table">
              <thead><tr><th>ID</th><th>Name</th><th>Parent / Code</th><th>Children / PIN</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                ${items.length === 0 ? `<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No ${esc(st.level)} found. Select a parent or add items.</td></tr>` : items.map(it => {
                  const nextLvl = st.level === 'countries' ? 'states' : (st.level === 'states' ? 'districts' : (st.level === 'districts' ? 'cities' : (st.level === 'cities' ? 'localities' : '')));
                  const nextLabel = st.level === 'states' ? 'Districts' : (st.level === 'districts' ? 'Cities' : (st.level === 'cities' ? 'Localities' : 'States'));
                  return `
                  <tr>
                    <td>${it.id}</td>
                    <td><strong>${esc(it.name)}</strong></td>
                    <td>${esc(it.parent_name || it.iso_code || it.code || '—')}</td>
                    <td>${esc(it.postal_code || it.child_count || 0)}</td>
                    <td><span class="ent-badge ${Number(it.is_active) === 1 ? 'ent-badge-green' : 'ent-badge-red'}">${Number(it.is_active) === 1 ? 'Active' : 'Disabled'}</span></td>
                    <td>
                      <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        ${nextLvl ? `<button class="btn btn-sm btn-primary" onclick="entDrillLoc('${nextLvl}', '${it.id}')">${nextLabel} (${it.child_count || 0}) →</button>` : ''}
                        <button class="btn btn-sm btn-secondary" onclick="entToggleLocation('${esc(st.level)}', ${it.id}, ${Number(it.is_active) === 1 ? 0 : 1})">${Number(it.is_active) === 1 ? 'Disable' : 'Enable'}</button>
                      </div>
                    </td>
                  </tr>
                `;}).join('')}
              </tbody>
            </table>
          </div>
        </div>
      `;
      window.ENT_LOC_SEARCH = (q) => { ENT.locsState.search = q.trim(); renderLocationsSection(); };
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entSetLocLevel = function (lvl) { ENT.locsState.level = lvl; ENT.locsState.parent_id = ''; renderLocationsSection(); };
  window.entDrillLoc = function (lvl, pid) { ENT.locsState.level = lvl; ENT.locsState.parent_id = String(pid); ENT.locsState.search = ''; renderLocationsSection(); };
  window.entSetLocParent = function (pid) { ENT.locsState.parent_id = pid; renderLocationsSection(); };
  window.entToggleLocation = async function (level, id, isActive) {
    try {
      await entApi('admin_locations.php?action=toggle', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ level, id, is_active: isActive })
      });
      toast('Location status updated.');
      renderLocationsSection();
    } catch (err) { toast(err.message, 'error'); }
  };
  window.entAddLocation = function () {
    const level = ENT.locsState.level;
    const defaultParent = ENT.locsState.parent_id || (level === 'districts' ? '24' : '1');
    const fields = [];
    if (!ENT.locsState.parent_id && level !== 'states') {
      const pLbl = level === 'districts' ? 'State ID (e.g. 24 for Tamil Nadu)' : (level === 'cities' ? 'District ID (drill down from Districts first or enter ID)' : 'City ID (drill down from Cities first or enter ID)');
      fields.push({ name: 'parent_id', label: pLbl, value: String(defaultParent), required: true });
    }
    fields.push({ name: 'name', label: `${level.slice(0, -1).toUpperCase()} Name`, placeholder: 'Enter location name', required: true });
    if (level === 'states') fields.push({ name: 'code', label: 'State Code (2-3 letters)', placeholder: 'e.g. TN', required: true });
    if (level === 'localities') fields.push({ name: 'postal_code', label: 'Postal PIN Code (optional)', placeholder: 'e.g. 627811' });
    entOpenModal({
      title: `Add New Location (${level})`,
      submitLabel: 'Add Location',
      fields,
      onSubmit: async (vals) => {
        await entApi('admin_locations.php?action=save', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            level,
            parent_id: ENT.locsState.parent_id || vals.parent_id || 1,
            name: vals.name,
            code: vals.code || '',
            postal_code: vals.postal_code || ''
          })
        });
        toast('Location added.');
        renderLocationsSection();
      }
    });
  };
  window.entBulkImportLocation = function () {
    const level = ENT.locsState.level;
    const fields = [];
    if (!ENT.locsState.parent_id) {
      fields.push({ name: 'parent_id', label: `Parent ID for ${level}`, value: level === 'districts' ? '24' : '1', required: true });
    }
    fields.push({ name: 'lines', label: `Bulk ${level} Names (comma or newline separated)`, type: 'textarea', placeholder: 'Tenkasi\nCourtallam\nSurandai', required: true });
    entOpenModal({
      title: `Bulk Import ${level}`,
      submitLabel: 'Import Locations',
      fields,
      onSubmit: async (vals) => {
        const res = await entApi('admin_locations.php?action=import', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ level, parent_id: ENT.locsState.parent_id || vals.parent_id, lines: vals.lines })
        });
        toast(res.message);
        renderLocationsSection();
      }
    });
  };

  /* ==================== SECTION G: STAFF, RBAC MATRIX, TASKS, 2FA & SESSIONS ==================== */
  async function renderStaffSection() {
    const root = document.getElementById('tab-ent-staff');
    if (!root) return;
    const mode = ENT.staffState.mode;

    if (mode === 'security') {
      return renderSecurity2faAndSessions(root);
    }

    if (!entHasPerm('staff', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: staff.view</p></div>`;
      return;
    }

    try {
      const data = await entApi('admin_staff.php');
      ENT.staffState.data = data;
      const tabs = [
        ['list', 'All Staff'], ['add', '+ Add Staff'], ['departments', 'Departments'],
        ['designations', 'Designations'], ['roles', 'Roles & RBAC Matrix'],
        ['tasks', 'Staff Tasks'], ['performance', 'Performance'], ['security', '2FA & Active Sessions']
      ];

      const toolbar = `<div class="ent-toolbar"><div class="ent-chip-group">${tabs.map(([k, l]) => `<button class="ent-chip ${mode === k ? 'active' : ''}" onclick="entSetStaffMode('${k}')">${l}</button>`).join('')}</div></div>`;

      if (mode === 'add') {
        const depts = data.departments || [];
        const desigs = data.designations || [];
        const roles = data.roles || [];
        root.innerHTML = toolbar + `
          <div class="ent-panel" style="max-width:720px;">
            <h3>Create Staff Account</h3>
            <form onsubmit="entSaveStaffSubmit(event)" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div><label class="form-label">Username *</label><input id="stUser" class="ent-input" style="width:100%;" required></div>
              <div><label class="form-label">Full Name *</label><input id="stName" class="ent-input" style="width:100%;" required></div>
              <div><label class="form-label">Password (min 6 chars) *</label><input type="password" id="stPass" class="ent-input" style="width:100%;" required></div>
              <div><label class="form-label">Role *</label><select id="stRole" class="ent-select" style="width:100%;">${roles.map(r => `<option value="${esc(r.id)}">${esc(r.role_name)}</option>`).join('')}</select></div>
              <div><label class="form-label">Email</label><input id="stEmail" class="ent-input" style="width:100%;"></div>
              <div><label class="form-label">Phone</label><input id="stPhone" class="ent-input" style="width:100%;"></div>
              <div><label class="form-label">Department</label><select id="stDept" class="ent-select" style="width:100%;"><option value="">None</option>${depts.map(d => `<option value="${esc(d.id)}">${esc(d.name)}</option>`).join('')}</select></div>
              <div><label class="form-label">Designation</label><select id="stDesig" class="ent-select" style="width:100%;"><option value="">None</option>${desigs.map(d => `<option value="${esc(d.id)}">${esc(d.name)}</option>`).join('')}</select></div>
              <div style="grid-column:span 2;"><button type="submit" class="btn btn-gold">Create Staff Account</button></div>
            </form>
          </div>
        `;
        return;
      }

      if (mode === 'departments' || mode === 'designations') {
        const list = mode === 'departments' ? (data.departments || []) : (data.designations || []);
        const actionName = mode === 'departments' ? 'save_department' : 'save_designation';
        root.innerHTML = toolbar + `
          <div class="ent-panel">
            <h3>${mode === 'departments' ? 'Departments' : 'Designations'} <button class="btn btn-sm btn-gold" onclick="entNewDeptDesig('${actionName}')">+ Add</button></h3>
            ${list.map(x => `<div class="ent-list-item"><div><strong>${esc(x.name)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(x.description || '')}</div></div><span class="ent-badge ent-badge-blue">${x.staff_count || 0} staff</span></div>`).join('')}
          </div>
        `;
        return;
      }

      if (mode === 'roles') {
        const roles = data.roles || [];
        const perms = data.permissions || [];
        const rps = data.role_permissions || [];
        if (!ENT.staffState.selectedRoleId && roles.length) ENT.staffState.selectedRoleId = roles[1]?.id || roles[0].id;
        const selRoleId = ENT.staffState.selectedRoleId;
        const assignedSet = new Set(rps.filter(rp => rp.role_id === selRoleId).map(rp => rp.permission_id));

        const modules = [...new Set(perms.map(p => p.module_name))];
        const actions = ['view', 'create', 'edit', 'delete', 'approve', 'reject', 'assign', 'export', 'restore', 'manage_settings'];

        root.innerHTML = toolbar + `
          <div class="ent-split-2">
            <div class="ent-panel">
              <h3>Roles (${roles.length})
                ${entHasPerm('permissions', 'create') ? `<button class="btn btn-sm btn-gold" onclick="entCreateCustomRole()">+ Custom Role</button>` : ''}
              </h3>
              ${roles.map(r => `<div class="ent-list-item ${r.id === selRoleId ? 'active' : ''}" onclick="entSelectRole('${esc(r.id)}')"><div><strong>${esc(r.role_name)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(r.description || '')}</div></div><span class="ent-badge ent-badge-slate">${r.members_count || 0}</span></div>`).join('')}
            </div>
            <div class="ent-panel">
              <h3>Permissions Matrix
                ${selRoleId !== 'role_super_admin' && entHasPerm('permissions', 'manage_settings') ? `<button class="btn btn-sm btn-primary" onclick="entSaveRoleMatrix('${esc(selRoleId)}')">Save Matrix</button>` : ''}
              </h3>
              <div class="rbac-matrix-wrap">
                <table class="rbac-matrix">
                  <thead><tr><th>Module</th>${actions.map(a => `<th>${esc(a.replace('_', ' '))}</th>`).join('')}</tr></thead>
                  <tbody>
                    ${modules.map(m => `<tr><td>${esc(m)}</td>${actions.map(a => {
                      const p = perms.find(x => x.module_name === m && x.action_name === a);
                      if (!p) return `<td>—</td>`;
                      const checked = selRoleId === 'role_super_admin' || assignedSet.has(p.id);
                      return `<td><input type="checkbox" class="rbac-perm-chk" value="${esc(p.id)}" ${checked ? 'checked' : ''} ${selRoleId === 'role_super_admin' ? 'disabled' : ''}></td>`;
                    }).join('')}</tr>`).join('')}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        `;
        return;
      }

      if (mode === 'tasks') {
        const tasks = data.tasks || [];
        root.innerHTML = toolbar + `
          <div class="ent-panel">
            <h3>Staff Tasks & SLA Assignments <button class="btn btn-sm btn-gold" onclick="entCreateTaskPrompt()">+ Assign Task</button></h3>
            <div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Task</th><th>Assigned To</th><th>Priority</th><th>Status</th><th>Due</th><th>Action</th></tr></thead><tbody>
              ${tasks.length === 0 ? `<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No tasks created yet.</td></tr>` : tasks.map(t => `
                <tr>
                  <td><strong>${esc(t.title)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(t.description || '')}</div></td>
                  <td>${esc(t.assignee_name || t.assigned_to)}</td>
                  <td><span class="ent-badge ent-badge-amber">${esc(t.priority)}</span></td>
                  <td><span class="ent-badge ${t.status === 'completed' ? 'ent-badge-green' : 'ent-badge-blue'}">${esc(t.status)}</span></td>
                  <td>${esc(t.due_date || '—')}</td>
                  <td>${t.status !== 'completed' ? `<button class="btn btn-sm btn-primary" onclick="entCompleteTask('${esc(t.id)}')">Mark Done</button>` : 'Done'}</td>
                </tr>
              `).join('')}
            </tbody></table></div>
          </div>
        `;
        return;
      }

      if (mode === 'performance') {
        const perf = data.performance || [];
        root.innerHTML = toolbar + `
          <div class="ent-panel">
            <h3>Staff Moderation & Task Productivity</h3>
            <div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Staff Name</th><th>Code</th><th>Role</th><th>Ads Approved</th><th>Ads Rejected</th><th>Tasks Completed</th><th>Open Tasks</th></tr></thead><tbody>
              ${perf.map(p => `<tr><td><strong>${esc(p.full_name)}</strong></td><td>${esc(p.staff_code)}</td><td>${esc(p.role_name)}</td><td>${p.approvals || 0}</td><td>${p.rejections || 0}</td><td>${p.tasks_completed || 0}</td><td>${p.tasks_open || 0}</td></tr>`).join('')}
            </tbody></table></div>
          </div>
        `;
        return;
      }

      // Default: All Staff
      const staff = data.staff || [];
      root.innerHTML = toolbar + `
        <div class="ent-table-card">
          <div class="ent-table-wrap"><table class="ent-table">
            <thead><tr><th>Staff / Code</th><th>Role & Dept</th><th>Contact</th><th>2FA</th><th>Last Login (IST)</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              ${staff.map(s => `
                <tr>
                  <td><strong>${esc(s.full_name)}</strong> <span style="color:#64748b;">(${esc(s.username)})</span><div style="font-size:11px;color:#94a3b8;">${esc(s.staff_code)}</div></td>
                  <td><span class="ent-badge ent-badge-purple">${esc(s.role_name || 'Staff')}</span><div style="font-size:11px;color:#94a3b8;">${esc(s.department_name || '')} ${esc(s.designation_name ? '• ' + s.designation_name : '')}</div></td>
                  <td><div>${esc(s.email || '—')}</div><div style="font-size:11px;color:#94a3b8;">${esc(s.phone || '')}</div></td>
                  <td>${Number(s.two_factor_enabled) ? '<span class="ent-badge ent-badge-green">ON</span>' : '<span class="ent-badge ent-badge-slate">OFF</span>'}</td>
                  <td style="font-size:11.5px;">${esc(formatIst(s.last_login_at))}</td>
                  <td><span class="ent-badge ${s.status === 'active' ? 'ent-badge-green' : 'ent-badge-red'}">${esc(s.status)}</span></td>
                  <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                      ${entHasPerm('staff', 'edit') ? `<button class="btn btn-sm btn-primary" onclick="entOpenEditStaffModal('${esc(s.id)}')">Edit</button>` : ''}
                      <button class="btn btn-sm btn-secondary" onclick="entResetStaffPassword('${esc(s.id)}', '${esc(s.username)}')">Reset Pass</button>
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table></div>
        </div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entOpenEditStaffModal = function (id) {
    const d = ENT.staffState.data || {};
    const s = (d.staff || []).find(x => x.id === id);
    if (!s) return;
    const roleOpts = (d.roles || []).map(r => ({ value: r.id, label: r.role_name }));
    const deptOpts = [{ value: '', label: 'None' }].concat((d.departments || []).map(dp => ({ value: dp.id, label: dp.name })));
    const desigOpts = [{ value: '', label: 'None' }].concat((d.designations || []).map(dg => ({ value: dg.id, label: dg.name })));
    entOpenModal({
      title: `Edit Staff — ${s.full_name}`,
      submitLabel: 'Save Staff Changes',
      fields: [
        { name: 'full_name', label: 'Full Name', value: s.full_name, required: true },
        { name: 'email', label: 'Email Address', type: 'email', value: s.email || '' },
        { name: 'phone', label: 'Phone', value: s.phone || '' },
        { name: 'role_id', label: 'Role', type: 'select', options: roleOpts, value: s.role_id || 'role_moderator' },
        { name: 'department_id', label: 'Department', type: 'select', options: deptOpts, value: s.department_id || '' },
        { name: 'designation_id', label: 'Designation', type: 'select', options: desigOpts, value: s.designation_id || '' },
        { name: 'status', label: 'Account Status', type: 'select', options: ['active', 'inactive', 'suspended'], value: s.status || 'active' }
      ],
      onSubmit: async (vals) => {
        await entApi('admin_staff.php?action=save_staff', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(Object.assign({ id: s.id, username: s.username }, vals))
        });
        toast('Staff profile updated cleanly.');
        renderStaffSection();
      }
    });
  };

  window.entSetStaffMode = function (m) { ENT.staffState.mode = m; renderStaffSection(); };
  window.entSelectRole = function (rid) { ENT.staffState.selectedRoleId = rid; renderStaffSection(); };

  window.entSaveStaffSubmit = async function (e) {
    e.preventDefault();
    try {
      await entApi('admin_staff.php?action=save_staff', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          username: document.getElementById('stUser').value,
          full_name: document.getElementById('stName').value,
          password: document.getElementById('stPass').value,
          role_id: document.getElementById('stRole').value,
          email: document.getElementById('stEmail').value,
          phone: document.getElementById('stPhone').value,
          department_id: document.getElementById('stDept').value,
          designation_id: document.getElementById('stDesig').value
        })
      });
      toast('Staff account created.');
      ENT.staffState.mode = 'list';
      renderStaffSection();
    } catch (err) { toast(err.message, 'error'); }
  };

  window.entResetStaffPassword = function (id, uname) {
    entOpenModal({
      title: `Reset Password — ${uname}`,
      submitLabel: 'Reset Password',
      fields: [
        { name: 'password', label: 'New Password (min 6 chars)', type: 'password', placeholder: 'Enter strong password', required: true }
      ],
      onSubmit: async (vals) => {
        await entApi('admin_staff.php?action=reset_password', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ staff_id: id, password: vals.password })
        });
        toast('Password reset & sessions revoked.');
      }
    });
  };

  window.entNewDeptDesig = function (actionName) {
    entOpenModal({
      title: actionName.includes('dept') ? 'Add Department' : 'Add Designation',
      submitLabel: 'Save',
      fields: [
        { name: 'name', label: 'Name', placeholder: 'e.g. Trust & Safety', required: true }
      ],
      onSubmit: async (vals) => {
        await entApi(`admin_staff.php?action=${actionName}`, {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name: vals.name })
        });
        toast('Saved cleanly.');
        renderStaffSection();
      }
    });
  };

  window.entCreateCustomRole = function () {
    entOpenModal({
      title: 'Create Custom RBAC Role',
      submitLabel: 'Create Role',
      fields: [
        { name: 'role_name', label: 'Role Name', placeholder: 'e.g. Regional Manager', required: true },
        { name: 'description', label: 'Role Description', type: 'textarea', placeholder: 'Responsibilities and access boundaries' }
      ],
      onSubmit: async (vals) => {
        const res = await entApi('admin_staff.php?action=create_role', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(vals)
        });
        ENT.staffState.selectedRoleId = res.role_id;
        toast(res.message);
        renderStaffSection();
      }
    });
  };

  window.entSaveRoleMatrix = async function (roleId) {
    const perms = Array.from(document.querySelectorAll('.rbac-perm-chk:checked')).map(c => c.value);
    try {
      const res = await entApi('admin_staff.php?action=save_role_permissions', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ role_id: roleId, permissions: perms })
      });
      toast(res.message);
    } catch (err) { toast(err.message, 'error'); }
  };

  window.entCreateTaskPrompt = function () {
    const opts = (ENT.staffState.data?.staff || []).map(s => ({ value: s.id, label: `${s.full_name} (${s.id})` }));
    entOpenModal({
      title: 'Assign New Staff Task',
      submitLabel: 'Assign Task',
      fields: [
        { name: 'assigned_to', label: 'Assign To Staff', type: 'select', options: opts.length ? opts : ['staff_super_1'], value: opts[0]?.value || 'staff_super_1' },
        { name: 'title', label: 'Task Title', placeholder: 'e.g. Verify 25 pending vehicle ads', required: true },
        { name: 'priority', label: 'Priority', type: 'select', options: ['high', 'normal', 'urgent'], value: 'high' }
      ],
      onSubmit: async (vals) => {
        await entApi('admin_staff.php?action=create_task', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(vals)
        });
        toast('Task assigned.');
        renderStaffSection();
      }
    });
  };

  window.entCompleteTask = async function (id) {
    try {
      await entApi('admin_staff.php?action=update_task_status', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, status: 'completed' })
      });
      toast('Task completed.');
      renderStaffSection();
    } catch (err) { toast(err.message, 'error'); }
  };

  async function renderSecurity2faAndSessions(root) {
    const u = AppState.user || {};
    let sessionsHtml = '<div style="color:#94a3b8;">Only Super Admin / System managers can list all active sessions.</div>';
    if (entHasPerm('system_settings', 'manage_settings')) {
      try {
        const sData = await entApi('auth.php?action=sessions');
        sessionsHtml = `
          <div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Staff</th><th>IP Address</th><th>Last Seen (IST)</th><th>Expires (IST)</th><th>Status</th><th>Action</th></tr></thead><tbody>
            ${(sData.sessions || []).map(s => `
              <tr>
                <td><strong>${esc(s.full_name || s.username)}</strong><div style="font-size:10.5px;color:#64748b;">${esc((s.device_info || '').slice(0, 60))}</div></td>
                <td>${esc(s.ip_address)}</td>
                <td>${esc(formatIst(s.last_seen_at))}</td>
                <td>${esc(formatIst(s.expires_at))}</td>
                <td>${s.revoked_at ? '<span class="ent-badge ent-badge-red">Revoked</span>' : '<span class="ent-badge ent-badge-green">Active</span>'}</td>
                <td>${!s.revoked_at ? `<button class="btn btn-sm btn-danger" onclick="entRevokeSession('${esc(s.id)}')">Revoke</button>` : '—'}</td>
              </tr>
            `).join('')}
          </tbody></table></div>
        `;
      } catch (e) { sessionsHtml = `<div class="ent-alert-banner ent-alert-danger">${esc(e.message)}</div>`; }
    }

    root.innerHTML = `
      <div class="ent-panel" style="margin-bottom:16px;">
        <h3>Two-Factor Authentication (TOTP 2FA) for Your Account (${esc(u.username || '')})</h3>
        <p style="font-size:12.5px;color:#94a3b8;margin-bottom:12px;">Status: <strong>${u.two_factor_enabled ? 'ENABLED' : 'Disabled'}</strong></p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <button class="btn btn-primary btn-sm" onclick="entSetup2fa()">Setup / Generate Secret</button>
          ${u.two_factor_enabled ? `<button class="btn btn-danger btn-sm" onclick="entDisable2fa()">Disable 2FA</button>` : ''}
        </div>
        <div id="ent2faBox" style="margin-top:12px;"></div>
      </div>
      <div class="ent-panel"><h3>Active Admin Sessions & Revocation</h3>${sessionsHtml}</div>
    `;
  }

  window.entSetup2fa = async function () {
    try {
      const res = await entApi('auth.php?action=setup_2fa', { method: 'POST' });
      const box = document.getElementById('ent2faBox');
      if (box) {
        box.innerHTML = `
          <div style="background:rgba(16,185,129,0.1);border:1px solid #10b981;padding:12px;border-radius:10px;font-size:12.5px;">
            <div><strong>Secret Key (Google Authenticator / Authy):</strong> <code>${esc(res.secret)}</code></div>
            <div style="margin-top:8px;display:flex;gap:8px;align-items:center;">
              <input id="entVerify2faInput" class="ent-input" placeholder="Enter 6-digit code to enable">
              <button class="btn btn-gold btn-sm" onclick="entConfirmEnable2fa()">Verify & Enable 2FA</button>
            </div>
          </div>
        `;
      }
    } catch (err) { toast(err.message, 'error'); }
  };

  window.entConfirmEnable2fa = async function () {
    const code = (document.getElementById('entVerify2faInput')?.value || '').trim();
    try {
      const res = await entApi('auth.php?action=enable_2fa', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ code, enable: true })
      });
      toast(res.message);
      AppState.user.two_factor_enabled = true;
      renderStaffSection();
    } catch (err) { toast(err.message, 'error'); }
  };

  window.entDisable2fa = async function () {
    try {
      await entApi('auth.php?action=enable_2fa', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ enable: false })
      });
      toast('2FA disabled.');
      AppState.user.two_factor_enabled = false;
      renderStaffSection();
    } catch (err) { toast(err.message, 'error'); }
  };

  window.entRevokeSession = async function (sid) {
    try {
      await entApi('auth.php?action=revoke_session', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ session_id: sid })
      });
      toast('Session revoked.');
      renderStaffSection();
    } catch (err) { toast(err.message, 'error'); }
  };

  /* ==================== SECTION O: IMMUTABLE AUDIT LOGS ==================== */
  async function renderAuditSection() {
    const root = document.getElementById('tab-ent-audit');
    if (!root) return;
    if (!entHasPerm('audit_logs', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: audit_logs.view</p></div>`;
      return;
    }

    const st = ENT.auditState;
    const types = [
      ['admin_activity', 'Admin Activity'], ['staff_activity', 'Staff Activity'],
      ['login_history', 'Login History'], ['permission_changes', 'Permission Changes'],
      ['data_modifications', 'Data Modifications'], ['security_events', 'Security Events']
    ];

    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">${types.map(([k, l]) => `<button class="ent-chip ${st.type === k ? 'active' : ''}" onclick="entSetAuditType('${k}')">${l}</button>`).join('')}</div>
        <div class="ent-filters-row">
          <input type="text" class="ent-input" placeholder="Search actor, action, IP..." value="${esc(st.search)}" onkeydown="if(event.key==='Enter'){ENT_AUDIT_SEARCH(this.value)}">
          ${entHasPerm('audit_logs', 'export') ? `<button class="btn btn-primary btn-sm" onclick="entDownloadAuditCsv()">Export CSV</button>` : ''}
        </div>
      </div>
      <div id="entAuditTableBox"><div class="ent-panel" style="color:#94a3b8;">Loading immutable logs...</div></div>
    `;
    window.ENT_AUDIT_SEARCH = (q) => { ENT.auditState.search = q.trim(); entLoadAuditLogs(); };
    entLoadAuditLogs();
  }

  window.entSetAuditType = function (t) { ENT.auditState.type = t; renderAuditSection(); };

  async function entLoadAuditLogs() {
    const box = document.getElementById('entAuditTableBox');
    if (!box) return;
    const st = ENT.auditState;
    try {
      const qs = new URLSearchParams({ type: st.type, search: st.search, module: st.module });
      const data = await entApi(`admin_audit.php?${qs.toString()}`);
      const logs = data.logs || [];

      if (st.type === 'login_history') {
        box.innerHTML = `
          <div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table">
            <thead><tr><th>Time (IST)</th><th>Username</th><th>Status</th><th>Reason</th><th>IP Address</th><th>User-Agent</th></tr></thead>
            <tbody>
              ${logs.map(l => `<tr><td>${esc(formatIst(l.logged_at))}</td><td><strong>${esc(l.username)}</strong></td><td><span class="ent-badge ${l.login_status === 'success' ? 'ent-badge-green' : 'ent-badge-red'}">${esc(l.login_status)}</span></td><td>${esc(l.failure_reason || '—')}</td><td>${esc(l.ip_address)}</td><td style="font-size:11px;max-width:220px;">${esc(l.device_info)}</td></tr>`).join('')}
            </tbody>
          </table></div></div>
        `;
        return;
      }

      box.innerHTML = `
        <div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table">
          <thead><tr><th>Time (IST)</th><th>Actor</th><th>Module & Action</th><th>Record</th><th>Payload / Changes</th><th>IP Address</th></tr></thead>
          <tbody>
            ${logs.length === 0 ? `<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No matching audit events.</td></tr>` : logs.map(l => `
              <tr>
                <td style="font-size:11.5px;">${esc(formatIst(l.created_at))}</td>
                <td><strong>${esc(l.actor_name || l.actor_id)}</strong></td>
                <td><span class="ent-badge ent-badge-blue">${esc(l.module)}</span> <strong>${esc(l.action)}</strong></td>
                <td style="font-size:11.5px;">${esc(l.record_type || '')} ${esc(l.record_id || '')}</td>
                <td style="font-size:11px;max-width:280px;word-break:break-word;">${esc((l.new_values_json || l.old_values_json || '').slice(0, 140))}</td>
                <td>${esc(l.ip_address)}</td>
              </tr>
            `).join('')}
          </tbody>
        </table></div></div>
      `;
    } catch (err) {
      box.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entDownloadAuditCsv = function () {
    const token = localStorage.getItem('tk_admin_token') || '';
    const qs = new URLSearchParams({ type: ENT.auditState.type, search: ENT.auditState.search, export: 'csv', token });
    window.open(`${API_BASE}/admin_audit.php?${qs.toString()}`, '_blank');
  };

  /* ==================== SECTION M: HEADER, FOOTER & CUSTOM META CODE CMS ==================== */
  async function renderSeoCustomCodeSection(mode = 'custom_code') {
    const root = document.getElementById('tab-ent-seo');
    if (!root) return;
    if (!entHasPerm('seo', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3><p style="color:#94a3b8;">Missing permission: seo.view</p></div>`;
      return;
    }

    const tabs = [
      ['custom_code', 'Header & Footer Editor'],
      ['meta', 'Meta Tags & <head> Code'],
      ['scripts', 'Body Scripts & Custom HTML'],
      ['robots', 'Robots.txt & Sitemap']
    ];

    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">
          ${tabs.map(([k, l]) => `<button type="button" class="ent-chip ${mode === k ? 'active' : ''}" onclick="entSwitchSeoMode('${k}')">${esc(l)}</button>`).join('')}
        </div>
        <div class="ent-filters-row">
          <a href="../" target="_blank" class="btn btn-secondary btn-sm">Preview Live Website ↗</a>
          ${entHasPerm('seo', 'edit') ? `<button type="button" class="btn btn-danger btn-sm" onclick="entResetSiteCustomCode()">Reset Defaults</button>` : ''}
        </div>
      </div>
      <div id="entSeoWorkspace"><div class="ent-panel" style="color:#94a3b8;">Loading Header, Footer & Custom Code configuration...</div></div>
    `;

    try {
      const data = await entApi('admin_site_code.php');
      ENT.seoData = data.site_code || {};
      ENT.robotsTxt = data.robots_txt || '';
      paintSeoWorkspace(mode);
    } catch (err) {
      const ws = document.getElementById('entSeoWorkspace');
      if (ws) ws.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entSwitchSeoMode = function (mode) {
    renderSeoCustomCodeSection(mode);
  };

  function paintSeoWorkspace(mode) {
    const ws = document.getElementById('entSeoWorkspace');
    if (!ws) return;
    const c = ENT.seoData || {};
    const canEdit = entHasPerm('seo', 'edit');
    const codeStyle = 'width:100%;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12.5px;line-height:1.5;min-height:135px;resize:vertical;';

    if (mode === 'robots') {
      ws.innerHTML = `
        <div class="ent-panel" style="margin-bottom:16px;">
          <h3>Robots.txt Crawler Rules & Sitemap Links</h3>
          <p style="font-size:12.5px;color:#94a3b8;margin-bottom:12px;">Control search engine indexing and open live SEO resources.</p>
          <textarea id="seoRobotsTxtInput" class="ent-input" style="${codeStyle}">${esc(ENT.robotsTxt || '')}</textarea>
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">
            ${canEdit ? `<button type="button" class="btn btn-gold btn-sm" onclick="entSaveRobotsTxt()">Save Robots.txt</button>` : ''}
            <a class="btn btn-secondary btn-sm" href="../sitemap.php" target="_blank">Open Dynamic Sitemap.xml ↗</a>
            <a class="btn btn-secondary btn-sm" href="../robots.txt" target="_blank">View Live Robots.txt ↗</a>
            <button type="button" class="btn btn-secondary btn-sm" onclick="navigateEnterprise('categories:seo')">Edit Category SEO</button>
          </div>
        </div>
      `;
      return;
    }

    const commonFooterNote = `<div style="font-size:11.5px;color:#94a3b8;">Changes apply immediately to both <code>index.php</code> (SSR for search engines/crawlers), <code>ad.php</code> detail pages, and dynamic <code>index.html</code> fallback.</div>`;

    if (mode === 'meta') {
      ws.innerHTML = `
        <form onsubmit="entSaveSiteCodeForm(event, 'meta')" class="ent-panel" style="display:grid;gap:14px;">
          <h3>Homepage SEO Meta & Global &lt;head&gt; Custom Code</h3>
          ${commonFooterNote}
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
              <label class="form-label">Homepage SEO &lt;title&gt; Override (optional)</label>
              <input id="sc_seo_title" class="ent-input" style="width:100%;" placeholder="Leave blank for default title" value="${esc(c.seo_title || '')}">
            </div>
            <div>
              <label class="form-label">Google Site Verification Code (meta content)</label>
              <input id="sc_google_site_verification" class="ent-input" style="width:100%;" placeholder="e.g. abcXYZ_1234567890" value="${esc(c.google_site_verification || '')}">
            </div>
          </div>
          <div>
            <label class="form-label">Homepage Meta Description (optional)</label>
            <input id="sc_seo_description" class="ent-input" style="width:100%;" placeholder="Custom meta description for search engines" value="${esc(c.seo_description || '')}">
          </div>
          <div>
            <label class="form-label">Homepage Meta Keywords (comma-separated)</label>
            <input id="sc_seo_keywords" class="ent-input" style="width:100%;" placeholder="classifieds, cars, properties, jobs, Tenkasi..." value="${esc(c.seo_keywords || '')}">
          </div>
          <div>
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:6px;">
              <label class="form-label" style="margin:0;">Custom &lt;head&gt; Meta / CSS / Tracking Code (injected before &lt;/head&gt;)</label>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <button type="button" class="btn btn-sm btn-secondary" onclick="entAppendSnippet('sc_custom_head_code', 'meta_custom')">+ Meta Tag</button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="entAppendSnippet('sc_custom_head_code', 'ga4')">+ Google Analytics</button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="entAppendSnippet('sc_custom_head_code', 'adsense')">+ AdSense</button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="entAppendSnippet('sc_custom_head_code', 'css')">+ Custom CSS</button>
              </div>
            </div>
            <textarea id="sc_custom_head_code" class="ent-input" style="${codeStyle}" placeholder="<!-- Paste <meta>, <script>, Google Tag, Pixel or <style> code here -->">${esc(c.custom_head_code || '')}</textarea>
          </div>
          <div>${canEdit ? `<button type="submit" class="btn btn-gold">Save Meta & &lt;head&gt; Code</button>` : ''}</div>
        </form>
      `;
      return;
    }

    if (mode === 'scripts') {
      ws.innerHTML = `
        <form onsubmit="entSaveSiteCodeForm(event, 'scripts')" class="ent-panel" style="display:grid;gap:14px;">
          <h3>Custom Header, Footer & Before &lt;/body&gt; Raw Code Blocks</h3>
          ${commonFooterNote}
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div>
              <label class="form-label">Header Injection Mode</label>
              <select id="sc_header_custom_mode" class="ent-select" style="width:100%;">
                <option value="append_top" ${c.header_custom_mode === 'append_top' ? 'selected' : ''}>Insert inside Header (Top)</option>
                <option value="append_bottom" ${c.header_custom_mode === 'append_bottom' ? 'selected' : ''}>Insert inside Header (Bottom)</option>
                <option value="replace" ${c.header_custom_mode === 'replace' ? 'selected' : ''}>Replace Entire Header HTML</option>
              </select>
            </div>
            <div>
              <label class="form-label">Footer Injection Mode</label>
              <select id="sc_footer_custom_mode" class="ent-select" style="width:100%;">
                <option value="append" ${c.footer_custom_mode === 'append' ? 'selected' : ''}>Append inside Default Footer</option>
                <option value="replace" ${c.footer_custom_mode === 'replace' ? 'selected' : ''}>Replace Entire Footer HTML</option>
              </select>
            </div>
          </div>
          <div>
            <label class="form-label">Custom Header HTML / Code</label>
            <textarea id="sc_custom_header_code" class="ent-input" style="${codeStyle}" placeholder="<!-- Custom Header HTML bar / links / widgets -->">${esc(c.custom_header_code || '')}</textarea>
          </div>
          <div>
            <label class="form-label">Custom Footer HTML / Code</label>
            <textarea id="sc_custom_footer_code" class="ent-input" style="${codeStyle}" placeholder="<!-- Custom Footer HTML links / badge / disclaimer -->">${esc(c.custom_footer_code || '')}</textarea>
          </div>
          <div>
            <label class="form-label">Before &lt;/body&gt; Scripts / Chat Widgets (Tawk.to, WhatsApp widget, Custom JS)</label>
            <textarea id="sc_custom_body_end_code" class="ent-input" style="${codeStyle}" placeholder="<!-- Paste scripts to execute right before </body> -->">${esc(c.custom_body_end_code || '')}</textarea>
          </div>
          <div>${canEdit ? `<button type="submit" class="btn btn-gold">Publish Custom Header/Footer Code</button>` : ''}</div>
        </form>
      `;
      return;
    }

    // Default: 'custom_code' — Complete Header & Footer Visual + Code Editor
    ws.innerHTML = `
      <form onsubmit="entSaveSiteCodeForm(event, 'all')" style="display:grid;gap:16px;">
        <div class="ent-panel" style="display:grid;gap:12px;">
          <h3>Website Header Customization & Custom HTML</h3>
          ${commonFooterNote}
          <div style="display:grid;grid-template-columns:2fr 1fr 110px 110px;gap:10px;">
            <div>
              <label class="form-label">Top Announcement Bar Text (blank = hidden)</label>
              <input id="sc_header_announcement_text" class="ent-input" style="width:100%;" placeholder="e.g. Post Free Classified Ads Across Tamil Nadu & India!" value="${esc(c.header_announcement_text || '')}">
            </div>
            <div>
              <label class="form-label">Banner Link URL (optional)</label>
              <input id="sc_header_announcement_link" class="ent-input" style="width:100%;" placeholder="https://..." value="${esc(c.header_announcement_link || '')}">
            </div>
            <div>
              <label class="form-label">Bg Color</label>
              <input type="color" id="sc_header_announcement_bg" class="ent-input" style="width:100%;height:38px;padding:3px;" value="${esc(c.header_announcement_bg || '#002F34')}">
            </div>
            <div>
              <label class="form-label">Text Color</label>
              <input type="color" id="sc_header_announcement_color" class="ent-input" style="width:100%;height:38px;padding:3px;" value="${esc(c.header_announcement_color || '#FFCE32')}">
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
            <div>
              <label class="form-label">Brand Text Fallback</label>
              <input id="sc_header_brand_title" class="ent-input" style="width:100%;" placeholder="mithraads.com" value="${esc(c.header_brand_title || '')}">
            </div>
            <div>
              <label class="form-label">Header Subtitle</label>
              <input id="sc_header_brand_subtitle" class="ent-input" style="width:100%;" placeholder="BUY & SELL MARKETPLACE" value="${esc(c.header_brand_subtitle || '')}">
            </div>
            <div>
              <label class="form-label">Header Code Placement</label>
              <select id="sc_header_custom_mode" class="ent-select" style="width:100%;">
                <option value="append_top" ${c.header_custom_mode === 'append_top' ? 'selected' : ''}>Append Inside Header (Top)</option>
                <option value="append_bottom" ${c.header_custom_mode === 'append_bottom' ? 'selected' : ''}>Append Inside Header (Bottom)</option>
                <option value="replace" ${c.header_custom_mode === 'replace' ? 'selected' : ''}>Replace Entire Header HTML</option>
              </select>
            </div>
          </div>
          <div>
            <label class="form-label">Custom Header HTML / Code</label>
            <textarea id="sc_custom_header_code" class="ent-input" style="${codeStyle};min-height:95px;" placeholder="<!-- Optional custom header links, banner or HTML -->">${esc(c.custom_header_code || '')}</textarea>
          </div>
        </div>

        <div class="ent-panel" style="display:grid;gap:12px;">
          <h3>Website Footer Customization & Custom HTML</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
            <div>
              <label class="form-label">Footer Brand Column Title</label>
              <input id="sc_footer_about_title" class="ent-input" style="width:100%;" value="${esc(c.footer_about_title || '')}">
            </div>
            <div>
              <label class="form-label">Phone Number</label>
              <input id="sc_footer_phone" class="ent-input" style="width:100%;" value="${esc(c.footer_phone || '')}">
            </div>
            <div>
              <label class="form-label">WhatsApp Number</label>
              <input id="sc_footer_whatsapp" class="ent-input" style="width:100%;" value="${esc(c.footer_whatsapp || '')}">
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
            <div>
              <label class="form-label">Support Email</label>
              <input id="sc_footer_email" class="ent-input" style="width:100%;" value="${esc(c.footer_email || '')}">
            </div>
            <div>
              <label class="form-label">Copyright Line</label>
              <input id="sc_footer_copyright" class="ent-input" style="width:100%;" value="${esc(c.footer_copyright || '')}">
            </div>
            <div>
              <label class="form-label">Footer Code Placement</label>
              <select id="sc_footer_custom_mode" class="ent-select" style="width:100%;">
                <option value="append" ${c.footer_custom_mode === 'append' ? 'selected' : ''}>Append Inside Footer</option>
                <option value="replace" ${c.footer_custom_mode === 'replace' ? 'selected' : ''}>Replace Entire Footer HTML</option>
              </select>
            </div>
          </div>
          <div>
            <label class="form-label">About Marketplace Description</label>
            <input id="sc_footer_about_desc" class="ent-input" style="width:100%;" value="${esc(c.footer_about_desc || '')}">
          </div>
          <div>
            <label class="form-label">Popular Locations (comma-separated links in Footer Column 1)</label>
            <input id="sc_footer_locations_csv" class="ent-input" style="width:100%;" value="${esc(c.footer_locations_csv || '')}">
          </div>
          <div>
            <label class="form-label">Custom Footer HTML / Code</label>
            <textarea id="sc_custom_footer_code" class="ent-input" style="${codeStyle};min-height:95px;" placeholder="<!-- Optional custom footer links, badges or full replacement footer HTML -->">${esc(c.custom_footer_code || '')}</textarea>
          </div>
        </div>

        <div class="ent-panel" style="display:grid;gap:12px;">
          <h3>Quick Meta &amp; Tracking Injection (&lt;head&gt; &amp; &lt;/body&gt;)</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <div>
              <label class="form-label">Custom &lt;head&gt; Meta / Analytics / Style Code</label>
              <textarea id="sc_custom_head_code" class="ent-input" style="${codeStyle};min-height:110px;" placeholder="<!-- Paste <meta>, verification tags, GA4, AdSense or <style> -->">${esc(c.custom_head_code || '')}</textarea>
            </div>
            <div>
              <label class="form-label">Before &lt;/body&gt; Scripts / Chat Widgets</label>
              <textarea id="sc_custom_body_end_code" class="ent-input" style="${codeStyle};min-height:110px;" placeholder="<!-- Paste floating widget / JS scripts before </body> -->">${esc(c.custom_body_end_code || '')}</textarea>
            </div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            ${canEdit ? `<button type="submit" class="btn btn-gold">Save & Publish Header, Footer & Meta Code</button>` : ''}
            <span style="font-size:11.5px;color:#94a3b8;">Last updated: ${esc(c.updated_at ? formatIst(c.updated_at) : 'Factory default')}</span>
          </div>
        </div>
      </form>
    `;
  }

  window.entAppendSnippet = function (targetId, kind) {
    const el = document.getElementById(targetId);
    if (!el) return;
    const snippets = {
      meta_custom: '<meta name="author" content="MithraAds.com">\n',
      ga4: '<!-- Google tag (gtag.js) -->\n<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>\n<script>\n  window.dataLayer = window.dataLayer || [];\n  function gtag(){dataLayer.push(arguments);}\n  gtag(\'js\', new Date());\n  gtag(\'config\', \'G-XXXXXXXXXX\');\n</script>\n',
      adsense: '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXXXXXXXXX" crossorigin="anonymous"></script>\n',
      css: '<style>\n  /* Custom site styles */\n</style>\n'
    };
    el.value = (el.value ? el.value.trimEnd() + '\n' : '') + (snippets[kind] || '');
    el.focus();
  };

  window.entSaveSiteCodeForm = async function (e, mode) {
    e.preventDefault();
    const payload = Object.assign({}, ENT.seoData || {});
    const fields = [
      'seo_title', 'seo_description', 'seo_keywords', 'google_site_verification', 'custom_head_code',
      'header_announcement_text', 'header_announcement_link', 'header_announcement_bg', 'header_announcement_color',
      'header_brand_title', 'header_brand_subtitle', 'header_custom_mode', 'custom_header_code',
      'footer_about_title', 'footer_about_desc', 'footer_phone', 'footer_whatsapp', 'footer_email',
      'footer_locations_csv', 'footer_copyright', 'footer_custom_mode', 'custom_footer_code', 'custom_body_end_code'
    ];
    fields.forEach(k => {
      const el = document.getElementById('sc_' + k);
      if (el) payload[k] = el.value;
    });

    try {
      const res = await entApi('admin_site_code.php?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      ENT.seoData = res.site_code || payload;
      toast(res.message || 'Header, Footer & Meta code published!');
      paintSeoWorkspace(mode === 'all' ? 'custom_code' : mode);
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entSaveRobotsTxt = async function () {
    const val = (document.getElementById('seoRobotsTxtInput')?.value || '');
    try {
      const res = await entApi('admin_site_code.php?action=save_robots', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ robots_txt: val })
      });
      ENT.robotsTxt = val;
      toast(res.message || 'robots.txt saved cleanly.');
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  window.entResetSiteCustomCode = async function () {
    if (!confirm('Reset Header, Footer & Custom Meta code back to factory defaults?')) return;
    try {
      const res = await entApi('admin_site_code.php?action=reset', { method: 'POST' });
      ENT.seoData = res.site_code || {};
      toast(res.message || 'Reset completed.');
      paintSeoWorkspace(ENT.currentRoute.split(':')[1] || 'custom_code');
    } catch (err) {
      toast(err.message, 'error');
    }
  };

  /* ==================== UNIVERSAL IN-APP GLASSMORPHIC MODAL ENGINE ==================== */
  let activeModalSubmitHandler = null;
  function entOpenModal({ title = 'Action', submitLabel = 'Save', fields = [], onSubmit }) {
    const modal = document.getElementById('entFormModal');
    const titleEl = document.getElementById('entFormModalTitle');
    const bodyEl = document.getElementById('entFormModalBody');
    const submitBtn = document.getElementById('entFormModalSubmitBtn');
    if (!modal || !bodyEl) return;

    if (titleEl) titleEl.textContent = title;
    if (submitBtn) submitBtn.textContent = submitLabel;
    activeModalSubmitHandler = onSubmit || null;

    bodyEl.innerHTML = fields.map(f => {
      const id = `ent_mf_${f.name}`;
      if (f.type === 'checkbox') {
        return `<label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#e2e8f0;cursor:pointer;"><input type="checkbox" id="${id}" name="${esc(f.name)}" ${f.value ? 'checked' : ''}><span>${esc(f.label)}</span></label>`;
      }
      if (f.type === 'select') {
        const opts = (f.options || []).map(o => {
          const ov = typeof o === 'object' ? o.value : o;
          const ol = typeof o === 'object' ? o.label : o;
          return `<option value="${esc(ov)}" ${String(ov) === String(f.value || '') ? 'selected' : ''}>${esc(ol)}</option>`;
        }).join('');
        return `<div><label class="form-label" for="${id}">${esc(f.label)}</label><select id="${id}" name="${esc(f.name)}" class="ent-select" style="width:100%;">${opts}</select></div>`;
      }
      if (f.type === 'textarea') {
        return `<div><label class="form-label" for="${id}">${esc(f.label)}</label><textarea id="${id}" name="${esc(f.name)}" class="ent-input" rows="3" style="width:100%;" placeholder="${esc(f.placeholder || '')}" ${f.required ? 'required' : ''}>${esc(f.value || '')}</textarea></div>`;
      }
      return `<div><label class="form-label" for="${id}">${esc(f.label)}</label><input type="${esc(f.type || 'text')}" id="${id}" name="${esc(f.name)}" class="ent-input" style="width:100%;" value="${esc(f.value || '')}" placeholder="${esc(f.placeholder || '')}" ${f.required ? 'required' : ''}></div>`;
    }).join('');

    modal.classList.add('active');
    const firstInput = bodyEl.querySelector('input, select, textarea');
    if (firstInput) setTimeout(() => firstInput.focus(), 60);
  }

  window.closeEntFormModal = function () {
    const modal = document.getElementById('entFormModal');
    if (modal) modal.classList.remove('active');
    activeModalSubmitHandler = null;
  };

  window.submitEntFormModal = async function (e) {
    e.preventDefault();
    if (!activeModalSubmitHandler) return closeEntFormModal();
    const bodyEl = document.getElementById('entFormModalBody');
    const vals = {};
    bodyEl.querySelectorAll('input, select, textarea').forEach(el => {
      if (!el.name) return;
      vals[el.name] = el.type === 'checkbox' ? el.checked : el.value;
    });
    try {
      await activeModalSubmitHandler(vals);
      closeEntFormModal();
    } catch (err) {
      toast(err.message || 'Action failed', 'error');
    }
  };

  /* ==================== SECTION F: REVENUE, PACKAGES, COUPONS & REFUNDS ==================== */
  async function renderRevenueSection(mode = 'packages') {
    const root = document.getElementById('tab-ent-revenue');
    if (!root) return;
    if (!entHasPerm('payments', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3></div>`;
      return;
    }
    const tabs = [['packages', 'Packages & Plans'], ['coupons', 'Coupons & Discounts'], ['refunds', 'Refund Claims'], ['transactions', 'Live Transactions (Razorpay)']];
    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">${tabs.map(([k, l]) => `<button class="ent-chip ${mode === k ? 'active' : ''}" onclick="${k === 'transactions' ? "navigateEnterprise('tab:payments')" : `navigateEnterprise('revenue:${k}')`}">${l}</button>`).join('')}</div>
        <div class="ent-filters-row">
          ${mode === 'packages' ? `<button class="btn btn-gold btn-sm" onclick="entOpenNewPackageModal()">+ New Package</button>` : ''}
          ${mode === 'coupons' ? `<button class="btn btn-gold btn-sm" onclick="entOpenNewCouponModal()">+ New Coupon</button>` : ''}
          ${mode === 'refunds' ? `<button class="btn btn-gold btn-sm" onclick="entOpenRefundModal()">+ Log Refund Claim</button>` : ''}
        </div>
      </div>
      <div id="entRevenueBody"><div class="ent-panel" style="color:#94a3b8;">Loading revenue module...</div></div>
    `;
    try {
      const data = await entApi('admin_revenue.php');
      const box = document.getElementById('entRevenueBody');
      if (!box) return;
      if (mode === 'coupons') {
        const list = data.coupons || [];
        box.innerHTML = `<div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Code</th><th>Discount</th><th>Usage</th><th>Expires</th><th>Status</th><th>Action</th></tr></thead><tbody>
          ${list.map(c => `<tr><td><strong>${esc(c.code)}</strong></td><td>${c.discount_value}${c.discount_type === 'percent' ? '%' : ' INR'}</td><td>${c.used_count} / ${c.max_uses}</td><td>${esc(c.expires_at || 'No expiry')}</td><td><span class="ent-badge ${Number(c.is_active) ? 'ent-badge-green' : 'ent-badge-red'}">${Number(c.is_active) ? 'Active' : 'Disabled'}</span></td><td><button class="btn btn-sm btn-secondary" onclick="entToggleRevItem('toggle_coupon','${esc(c.id)}',${Number(c.is_active) ? 0 : 1})">${Number(c.is_active) ? 'Disable' : 'Enable'}</button></td></tr>`).join('') || '<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No coupons yet.</td></tr>'}
        </tbody></table></div></div>`;
        return;
      }
      if (mode === 'refunds') {
        const list = data.refunds || [];
        box.innerHTML = `<div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Transaction</th><th>Customer</th><th>Amount</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead><tbody>
          ${list.map(r => `<tr><td><strong>${esc(r.transaction_id)}</strong></td><td>${esc(r.user_name)}<div style="font-size:11px;color:#94a3b8;">${esc(r.user_phone)}</div></td><td><strong>${fmtInr(r.amount)}</strong></td><td>${esc(r.reason)}</td><td><span class="ent-badge ${r.status === 'approved' ? 'ent-badge-green' : (r.status === 'rejected' ? 'ent-badge-red' : 'ent-badge-amber')}">${esc(r.status)}</span></td><td>${r.status === 'pending' && entHasPerm('payments', 'approve') ? `<button class="btn btn-sm btn-primary" onclick="entRevPost('approve_refund',{id:'${esc(r.id)}'},'refunds')">Approve</button> <button class="btn btn-sm btn-danger" onclick="entRevPost('reject_refund',{id:'${esc(r.id)}'},'refunds')">Reject</button>` : '—'}</td></tr>`).join('') || '<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No refund claims logged.</td></tr>'}
        </tbody></table></div></div>`;
        return;
      }
      const pkgs = data.packages || [];
      box.innerHTML = `
        <div class="ent-kpi-grid" style="margin-bottom:16px;">
          <div class="ent-kpi-card"><div class="ent-kpi-label">Gross Revenue</div><div class="ent-kpi-val" style="color:#34d399;">${fmtInr(data.summary.total_revenue)}</div></div>
          <div class="ent-kpi-card"><div class="ent-kpi-label">Refunded Amount</div><div class="ent-kpi-val" style="color:#f87171;">${fmtInr(data.summary.total_refunded)}</div></div>
          <div class="ent-kpi-card"><div class="ent-kpi-label">Active Packages</div><div class="ent-kpi-val">${data.summary.packages_count}</div></div>
          <div class="ent-kpi-card"><div class="ent-kpi-label">Active Coupons</div><div class="ent-kpi-val">${data.summary.coupons_count}</div></div>
        </div>
        <div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Package Name</th><th>Tier</th><th>Price</th><th>Validity / Limit</th><th>Status</th><th>Action</th></tr></thead><tbody>
          ${pkgs.map(p => `<tr><td><strong>${esc(p.name)}</strong></td><td><span class="ent-badge ent-badge-purple">${esc(p.package_type)}</span></td><td><strong>${fmtInr(p.price)}</strong></td><td>${p.validity_days} days • ${p.ad_limit} ads</td><td><span class="ent-badge ${Number(p.is_active) ? 'ent-badge-green' : 'ent-badge-red'}">${Number(p.is_active) ? 'Active' : 'Disabled'}</span></td><td><button class="btn btn-sm btn-secondary" onclick="entToggleRevItem('toggle_package','${esc(p.id)}',${Number(p.is_active) ? 0 : 1})">${Number(p.is_active) ? 'Disable' : 'Enable'}</button></td></tr>`).join('')}
        </tbody></table></div></div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entRevPost = async function (action, payload, nextMode) {
    await entApi(`admin_revenue.php?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
    toast('Revenue record updated.');
    renderRevenueSection(nextMode);
  };
  window.entToggleRevItem = (action, id, isActive) => window.entRevPost(action, { id, is_active: isActive }, action.includes('coupon') ? 'coupons' : 'packages');
  window.entOpenNewPackageModal = () => entOpenModal({
    title: 'Create Promotion Package', submitLabel: 'Save Package',
    fields: [
      { name: 'name', label: 'Package Name', required: true, placeholder: 'e.g. Featured Boost 15 Days' },
      { name: 'package_type', label: 'Tier Type', type: 'select', options: ['featured', 'premium', 'sponsored', 'subscription', 'free'] },
      { name: 'price', label: 'Price (INR)', type: 'number', value: '299', required: true },
      { name: 'validity_days', label: 'Validity Days', type: 'number', value: '15' },
      { name: 'ad_limit', label: 'Ad Quota', type: 'number', value: '1' }
    ],
    onSubmit: (v) => window.entRevPost('save_package', v, 'packages')
  });
  window.entOpenNewCouponModal = () => entOpenModal({
    title: 'Create Discount Coupon', submitLabel: 'Create Coupon',
    fields: [
      { name: 'code', label: 'Coupon Code', required: true, placeholder: 'FESTIVE25' },
      { name: 'discount_type', label: 'Discount Type', type: 'select', options: ['percent', 'flat'] },
      { name: 'discount_value', label: 'Discount Value', type: 'number', value: '20', required: true },
      { name: 'max_uses', label: 'Max Redemptions', type: 'number', value: '200' },
      { name: 'expires_at', label: 'Expiry Date', type: 'date' }
    ],
    onSubmit: (v) => window.entRevPost('save_coupon', v, 'coupons')
  });
  window.entOpenRefundModal = () => entOpenModal({
    title: 'Log Refund Request', submitLabel: 'Submit Refund Claim',
    fields: [
      { name: 'transaction_id', label: 'Payment / Razorpay ID', required: true, placeholder: 'pay_...' },
      { name: 'user_name', label: 'Customer Name', placeholder: 'Name' },
      { name: 'user_phone', label: 'Phone' },
      { name: 'amount', label: 'Refund Amount (INR)', type: 'number', value: '30', required: true },
      { name: 'reason', label: 'Reason', type: 'textarea', required: true }
    ],
    onSubmit: (v) => window.entRevPost('request_refund', v, 'refunds')
  });

  /* ==================== SECTION H & K: COMPLAINTS, TICKETS & FAQS ==================== */
  async function renderSupportSection(mode = 'tickets') {
    const root = document.getElementById('tab-ent-support');
    if (!root) return;
    if (!entHasPerm('complaints', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3></div>`;
      return;
    }
    const tabs = [['tickets', 'Tickets & Complaints'], ['faqs', 'Knowledge Base & FAQs'], ['reported', 'Reported Ads'], ['buyer', 'Buyer Board']];
    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">${tabs.map(([k, l]) => `<button class="ent-chip ${mode === k ? 'active' : ''}" onclick="${k === 'reported' ? "navigateEnterprise('ads:reported')" : (k === 'buyer' ? "navigateEnterprise('tab:requirements')" : `navigateEnterprise('support:${k}')`)}">${l}</button>`).join('')}</div>
        <div class="ent-filters-row">
          ${mode === 'tickets' ? `<button class="btn btn-gold btn-sm" onclick="entOpenNewTicketModal()">+ Create Ticket</button>` : ''}
          ${mode === 'faqs' ? `<button class="btn btn-gold btn-sm" onclick="entOpenNewFaqModal()">+ Add FAQ</button>` : ''}
        </div>
      </div>
      <div id="entSupportBody"><div class="ent-panel" style="color:#94a3b8;">Loading support desk...</div></div>
    `;
    try {
      const data = await entApi('admin_support.php');
      const box = document.getElementById('entSupportBody');
      if (!box) return;
      if (mode === 'faqs') {
        const faqs = data.faqs || [];
        box.innerHTML = `<div class="ent-panel"><h3>Knowledge Base Articles (${faqs.length})</h3>${faqs.map(f => `<div class="ent-list-item"><div><span class="ent-badge ent-badge-blue">${esc(f.category)}</span> <strong style="margin-left:6px;">${esc(f.question)}</strong><div style="font-size:12px;color:#cbd5e1;margin-top:4px;">${esc(f.answer)}</div></div><button class="btn btn-sm btn-danger" onclick="entDeleteFaq('${esc(f.id)}')">Delete</button></div>`).join('') || 'No FAQs added.'}</div>`;
        return;
      }
      const tickets = data.tickets || [];
      box.innerHTML = `
        <div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Ticket #</th><th>Subject & User</th><th>Category</th><th>Priority</th><th>Status</th><th>Created (IST)</th><th>Action</th></tr></thead><tbody>
          ${tickets.length === 0 ? '<tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:24px;">No support tickets or complaints in queue.</td></tr>' : tickets.map(t => `
            <tr>
              <td><strong>${esc(t.ticket_number)}</strong></td>
              <td><strong>${esc(t.subject)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(t.user_name)} • ${esc(t.user_phone)}</div></td>
              <td><span class="ent-badge ent-badge-slate">${esc(t.category)}</span></td>
              <td><span class="ent-badge ${t.priority === 'high' ? 'ent-badge-red' : 'ent-badge-amber'}">${esc(t.priority)}</span></td>
              <td><span class="ent-badge ${t.status === 'resolved' || t.status === 'closed' ? 'ent-badge-green' : 'ent-badge-blue'}">${esc(t.status)}</span></td>
              <td style="font-size:11.5px;">${esc(formatIst(t.created_at))}</td>
              <td><button class="btn btn-sm btn-primary" onclick="entOpenReplyTicketModal('${esc(t.id)}','${esc(t.ticket_number)}')">Reply / Resolve</button></td>
            </tr>
          `).join('')}
        </tbody></table></div></div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entOpenNewTicketModal = () => entOpenModal({
    title: 'Create Support Ticket / Complaint', submitLabel: 'Create Ticket',
    fields: [
      { name: 'ticket_kind', label: 'Type', type: 'select', options: ['support', 'complaint', 'ad_report'] },
      { name: 'user_name', label: 'Customer Name', required: true },
      { name: 'user_phone', label: 'Customer Phone' },
      { name: 'subject', label: 'Subject', required: true },
      { name: 'priority', label: 'Priority', type: 'select', value: 'high', options: ['low', 'medium', 'high', 'escalated'] },
      { name: 'description', label: 'Details', type: 'textarea', required: true }
    ],
    onSubmit: async (v) => {
      await entApi('admin_support.php?action=create_ticket', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(v) });
      toast('Support ticket created.');
      renderSupportSection('tickets');
    }
  });
  window.entOpenReplyTicketModal = (tid, num) => entOpenModal({
    title: `Reply & Update ${num}`, submitLabel: 'Send Reply',
    fields: [
      { name: 'status', label: 'Set Status', type: 'select', value: 'resolved', options: ['in_progress', 'waiting_user', 'escalated', 'resolved', 'closed'] },
      { name: 'message', label: 'Reply Message', type: 'textarea', required: true, placeholder: 'Enter resolution details or customer response...' },
      { name: 'is_internal', label: 'Internal Staff Note Only (hidden from customer)', type: 'checkbox' }
    ],
    onSubmit: async (v) => {
      await entApi('admin_support.php?action=reply_ticket', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(Object.assign({ ticket_id: tid }, v)) });
      toast('Ticket updated cleanly.');
      renderSupportSection('tickets');
    }
  });
  window.entOpenNewFaqModal = () => entOpenModal({
    title: 'Add Knowledge Base FAQ', submitLabel: 'Save FAQ',
    fields: [
      { name: 'category', label: 'Category', value: 'General' },
      { name: 'question', label: 'Question', required: true },
      { name: 'answer', label: 'Answer', type: 'textarea', required: true }
    ],
    onSubmit: async (v) => {
      await entApi('admin_support.php?action=save_faq', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(v) });
      toast('FAQ published.');
      renderSupportSection('faqs');
    }
  });
  window.entDeleteFaq = async (id) => {
    await entApi('admin_support.php?action=delete_faq', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
    toast('FAQ removed.');
    renderSupportSection('faqs');
  };

  /* ==================== SECTION I: MARKETING, BANNERS & CAMPAIGNS ==================== */
  async function renderMarketingSection(mode = 'banners') {
    const root = document.getElementById('tab-ent-marketing');
    if (!root) return;
    if (!entHasPerm('marketing', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3></div>`;
      return;
    }
    const tabs = [['banners', 'Homepage & Ad Banners'], ['sponsored', 'Sponsored Listings'], ['campaigns', 'Push Campaigns'], ['broadcast', '+ Launch Broadcast']];
    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">${tabs.map(([k, l]) => `<button class="ent-chip ${mode === k ? 'active' : ''}" onclick="${k === 'broadcast' ? 'openAdminBroadcastModal()' : `navigateEnterprise('marketing:${k}')`}">${l}</button>`).join('')}</div>
        <div class="ent-filters-row">${mode === 'banners' ? `<button class="btn btn-gold btn-sm" onclick="entOpenBannerModal()">+ Add Banner</button>` : ''}</div>
      </div>
      <div id="entMarketingBody"><div class="ent-panel" style="color:#94a3b8;">Loading marketing assets...</div></div>
    `;
    try {
      const data = await entApi('admin_marketing.php');
      const box = document.getElementById('entMarketingBody');
      if (!box) return;
      if (mode === 'sponsored') {
        const ads = data.sponsored_ads || [];
        box.innerHTML = `<div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Listing</th><th>Category / Location</th><th>Price</th><th>Featured</th><th>Action</th></tr></thead><tbody>
          ${ads.map(a => `<tr><td><strong>${esc(a.title)}</strong></td><td>${esc(a.propertyType)} • ${esc(a.location)}</td><td>${fmtInr(a.price)}</td><td><span class="ent-badge ${Number(a.isFeatured) ? 'ent-badge-amber' : 'ent-badge-slate'}">${Number(a.isFeatured) ? 'Featured' : 'Standard'}</span></td><td><button class="btn btn-sm btn-secondary" onclick="entToggleSponsored('${esc(a.id)}',${Number(a.isFeatured) ? 0 : 1})">${Number(a.isFeatured) ? 'Unfeature' : 'Make Featured'}</button></td></tr>`).join('') || '<tr><td colspan="5" style="text-align:center;color:#94a3b8;">No sponsored/featured listings yet.</td></tr>'}
        </tbody></table></div></div>`;
        return;
      }
      if (mode === 'campaigns') {
        const camps = data.campaigns || [];
        box.innerHTML = `<div class="ent-panel"><h3>Push Campaign History (${camps.length})</h3>${camps.map(c => `<div class="ent-list-item"><div><strong>${esc(c.title)}</strong><div style="font-size:12px;color:#cbd5e1;">${esc(c.message)}</div></div><span style="font-size:11px;color:#94a3b8;">${esc(formatIst(c.timestamp))}</span></div>`).join('') || '<div style="color:#94a3b8;">No push campaigns dispatched yet. Click "+ Launch Broadcast" above.</div>'}</div>`;
        return;
      }
      const banners = data.banners || [];
      box.innerHTML = `<div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table"><thead><tr><th>Preview & Title</th><th>Placement</th><th>Device</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        ${banners.length === 0 ? '<tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:24px;">No promotional banners created yet.</td></tr>' : banners.map(b => `
          <tr>
            <td><div style="display:flex;align-items:center;gap:10px;"><img src="${esc(b.image_url)}" style="width:68px;height:38px;object-fit:cover;border-radius:6px;" onerror="this.style.display='none'"><strong>${esc(b.title)}</strong></div></td>
            <td><span class="ent-badge ent-badge-blue">${esc(b.placement)}</span></td>
            <td>${esc(b.device_type)}</td>
            <td><span class="ent-badge ${Number(b.is_active) ? 'ent-badge-green' : 'ent-badge-red'}">${Number(b.is_active) ? 'Active' : 'Off'}</span></td>
            <td><button class="btn btn-sm btn-secondary" onclick="entMktPost('toggle_banner',{id:'${esc(b.id)}',is_active:${Number(b.is_active) ? 0 : 1}},'banners')">${Number(b.is_active) ? 'Disable' : 'Enable'}</button> <button class="btn btn-sm btn-danger" onclick="entMktPost('delete_banner',{id:'${esc(b.id)}'},'banners')">Delete</button></td>
          </tr>
        `).join('')}
      </tbody></table></div></div>`;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entMktPost = async (action, payload, nextMode) => {
    await entApi(`admin_marketing.php?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
    toast('Marketing settings updated.');
    renderMarketingSection(nextMode);
  };
  window.entToggleSponsored = (id, isFeatured) => window.entMktPost('toggle_featured', { id, isFeatured }, 'sponsored');
  window.entOpenBannerModal = () => entOpenModal({
    title: 'Create Promotional Banner', submitLabel: 'Save Banner',
    fields: [
      { name: 'title', label: 'Banner Title', required: true },
      { name: 'image_url', label: 'Banner Image URL', required: true, value: 'assets/images/hero_banner.jpg' },
      { name: 'target_url', label: 'Destination Link URL (optional)', placeholder: 'index.html?category=cars' },
      { name: 'placement', label: 'Placement', type: 'select', options: ['homepage_top', 'category_feed', 'sidebar', 'mobile_home'] },
      { name: 'device_type', label: 'Target Device', type: 'select', options: ['all', 'desktop', 'mobile'] }
    ],
    onSubmit: (v) => window.entMktPost('save_banner', v, 'banners')
  });

  /* ==================== SECTION J: REPORTS & CSV / PRINT EXPORT ==================== */
  ENT.reportType = 'ads';
  async function renderReportsSection() {
    const root = document.getElementById('tab-ent-reports');
    if (!root) return;
    if (!entHasPerm('reports', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3></div>`;
      return;
    }
    const rTypes = [['ads', 'Advertisements'], ['users', 'Users'], ['categories', 'Category Summary'], ['locations', 'City / Geo Summary'], ['staff', 'Staff Moderation']];
    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">${rTypes.map(([k, l]) => `<button class="ent-chip ${ENT.reportType === k ? 'active' : ''}" onclick="ENT_SET_REPORT('${k}')">${l}</button>`).join('')}</div>
        <div class="ent-filters-row">
          ${entHasPerm('reports', 'export') ? `<button class="btn btn-primary btn-sm" onclick="entDownloadReportCsv()">Export CSV</button>` : ''}
          <button class="btn btn-secondary btn-sm" onclick="window.print()">Print Report</button>
        </div>
      </div>
      <div id="entReportsTable"><div class="ent-panel" style="color:#94a3b8;">Generating report...</div></div>
    `;
    window.ENT_SET_REPORT = (t) => { ENT.reportType = t; renderReportsSection(); };
    try {
      const data = await entApi(`admin_reports.php?type=${encodeURIComponent(ENT.reportType)}`);
      const rows = data.rows || [];
      const box = document.getElementById('entReportsTable');
      if (!box) return;
      if (!rows.length) {
        box.innerHTML = `<div class="ent-panel" style="color:#94a3b8;">No report rows available.</div>`;
        return;
      }
      const cols = Object.keys(rows[0]);
      box.innerHTML = `
        <div class="ent-table-card"><div class="ent-table-wrap"><table class="ent-table">
          <thead><tr>${cols.map(c => `<th>${esc(c.replace(/_/g, ' '))}</th>`).join('')}</tr></thead>
          <tbody>${rows.slice(0, 150).map(r => `<tr>${cols.map(c => `<td>${esc(r[c])}</td>`).join('')}</tr>`).join('')}</tbody>
        </table></div></div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }
  window.entDownloadReportCsv = function () {
    const token = localStorage.getItem('tk_admin_token') || '';
    window.open(`${API_BASE}/admin_reports.php?type=${encodeURIComponent(ENT.reportType)}&export=csv&token=${encodeURIComponent(token)}`, '_blank');
  };

  /* ==================== SECTION L: FRAUD DETECTION & BLOCKLISTS ==================== */
  async function renderFraudSection() {
    const root = document.getElementById('tab-ent-fraud');
    if (!root) return;
    if (!entHasPerm('ads', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3></div>`;
      return;
    }
    root.innerHTML = `
      <div class="ent-toolbar">
        <div class="ent-chip-group">
          <button class="ent-chip active">Duplicates & Blocklists</button>
          <button class="ent-chip" onclick="navigateEnterprise('ads:manual_review')">High-Risk Ad Queue</button>
          <button class="ent-chip" onclick="navigateEnterprise('ads:rules')">Moderation Thresholds</button>
        </div>
        <div class="ent-filters-row">
          <button class="btn btn-danger btn-sm" onclick="entBlockPhoneModal()">+ Block Phone</button>
          <button class="btn btn-secondary btn-sm" onclick="entBlockIpModal()">+ Block IP</button>
        </div>
      </div>
      <div id="entFraudBody"><div class="ent-panel" style="color:#94a3b8;">Scanning for duplicates & fraud events...</div></div>
    `;
    try {
      const data = await entApi('admin_fraud.php');
      const box = document.getElementById('entFraudBody');
      if (!box) return;
      const dups = data.duplicates || [];
      const phones = data.blocked_phones || [];
      const ips = data.blocked_ips || [];
      const risks = data.high_risk_ads || [];

      box.innerHTML = `
        <div class="ent-split-2" style="margin-bottom:16px;">
          <div class="ent-panel">
            <h3>Duplicate Ad Titles Detected (${dups.length})</h3>
            ${dups.length === 0 ? '<div style="color:#34d399;font-size:12.5px;">No duplicate ad titles found.</div>' : dups.map(d => `<div class="ent-list-item"><div><strong>${esc(d.norm_title)}</strong><div style="font-size:11px;color:#94a3b8;">${d.copies} copies • IDs: ${esc(d.ad_ids)}</div></div><span class="ent-badge ent-badge-red">${d.copies}x</span></div>`).join('')}
          </div>
          <div class="ent-panel">
            <h3>High-Risk Ads (${risks.length})</h3>
            ${risks.length === 0 ? '<div style="color:#34d399;font-size:12.5px;">Zero unreviewed high-risk ads.</div>' : risks.slice(0, 15).map(r => `<div class="ent-list-item"><div><strong>${esc(r.title)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(r.sellerPhone)} • Risk: ${r.risk_score}</div></div><button class="btn btn-sm btn-secondary" onclick="entInspectAdHistory('${esc(r.id)}')">Inspect</button></div>`).join('')}
          </div>
        </div>
        <div class="ent-split-2">
          <div class="ent-panel">
            <h3>Blocked Phone Numbers (${phones.length})</h3>
            ${phones.map(p => `<div class="ent-list-item"><div><strong>${esc(p.phone)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(p.reason)}</div></div><button class="btn btn-sm btn-secondary" onclick="entUnblock('unblock_phone',${p.id})">Unblock</button></div>`).join('') || '<div style="color:#94a3b8;font-size:12px;">No blocked phones.</div>'}
          </div>
          <div class="ent-panel">
            <h3>Blocked IP Addresses (${ips.length})</h3>
            ${ips.map(i => `<div class="ent-list-item"><div><strong>${esc(i.ip_address)}</strong><div style="font-size:11px;color:#94a3b8;">${esc(i.reason)}</div></div><button class="btn btn-sm btn-secondary" onclick="entUnblock('unblock_ip',${i.id})">Unblock</button></div>`).join('') || '<div style="color:#94a3b8;font-size:12px;">No blocked IPs.</div>'}
          </div>
        </div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }

  window.entBlockPhoneModal = () => entOpenModal({
    title: 'Block Fraudulent Phone Number', submitLabel: 'Block Phone',
    fields: [
      { name: 'phone', label: '10-digit Phone Number', required: true, placeholder: '9876543210' },
      { name: 'reason', label: 'Reason', value: 'Repeated spam / fraud listing' }
    ],
    onSubmit: async (v) => {
      await entApi('admin_fraud.php?action=block_phone', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(v) });
      toast('Phone blocked & enforced in auto-moderation.');
      renderFraudSection();
    }
  });
  window.entBlockIpModal = () => entOpenModal({
    title: 'Block Suspicious IP Address', submitLabel: 'Block IP',
    fields: [
      { name: 'ip_address', label: 'IP Address', required: true, placeholder: 'e.g. 203.0.113.5' },
      { name: 'reason', label: 'Reason', value: 'Brute-force / spam submissions' }
    ],
    onSubmit: async (v) => {
      await entApi('admin_fraud.php?action=block_ip', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(v) });
      toast('IP blocked cleanly.');
      renderFraudSection();
    }
  });
  window.entUnblock = async (action, id) => {
    await entApi(`admin_fraud.php?action=${action}`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
    toast('Removed from blocklist.');
    renderFraudSection();
  };

  /* ==================== SECTION N: SYSTEM HEALTH & DATABASE BACKUP ==================== */
  async function renderSystemHealthSection() {
    const root = document.getElementById('tab-ent-system');
    if (!root) return;
    if (!entHasPerm('system_settings', 'view')) {
      root.innerHTML = `<div class="ent-panel"><h3>Access Restricted</h3></div>`;
      return;
    }
    root.innerHTML = `<div class="ent-panel" style="color:#94a3b8;">Checking live server & database diagnostics...</div>`;
    try {
      const data = await entApi('admin_reports.php?type=system_health');
      const h = data.health || {};
      const tc = h.table_counts || {};
      root.innerHTML = `
        <div class="ent-toolbar">
          <div style="font-weight:800;color:#fff;">Server Health & Live MySQL Diagnostics</div>
          <div class="ent-filters-row">
            ${entHasPerm('backup_restore', 'export') ? `<button class="btn btn-gold btn-sm" onclick="entDownloadDbBackup()">Download JSON Database Backup</button>` : ''}
            <button class="btn btn-secondary btn-sm" onclick="navigateEnterprise('tab:settings')">Open .ENV Settings</button>
          </div>
        </div>
        <div class="ent-kpi-grid" style="margin-bottom:16px;">
          <div class="ent-kpi-card"><div class="ent-kpi-label">PHP Runtime</div><div class="ent-kpi-val" style="color:#6ee7b7;font-size:18px;">PHP ${esc(h.php_version)}</div></div>
          <div class="ent-kpi-card"><div class="ent-kpi-label">MySQL Engine</div><div class="ent-kpi-val" style="color:#60a5fa;font-size:18px;">${esc(h.mysql_version)}</div></div>
          <div class="ent-kpi-card"><div class="ent-kpi-label">Schema Version</div><div class="ent-kpi-val" style="color:#fbbf24;font-size:18px;">v${esc(h.schema_version)}</div></div>
          <div class="ent-kpi-card"><div class="ent-kpi-label">Free Server Disk</div><div class="ent-kpi-val" style="font-size:18px;">${esc(h.disk_free_gb)} GB</div></div>
        </div>
        <div class="ent-panel">
          <h3>Database Table Row Counts</h3>
          <div class="ent-kpi-grid">
            ${Object.keys(tc).map(tbl => `<div class="ent-kpi-card"><div class="ent-kpi-label">${esc(tbl)}</div><div class="ent-kpi-val">${tc[tbl]}</div></div>`).join('')}
          </div>
        </div>
      `;
    } catch (err) {
      root.innerHTML = `<div class="ent-alert-banner ent-alert-danger">${esc(err.message)}</div>`;
    }
  }
  window.entDownloadDbBackup = function () {
    const token = localStorage.getItem('tk_admin_token') || '';
    window.open(`${API_BASE}/admin_reports.php?type=backup_json&token=${encodeURIComponent(token)}`, '_blank');
  };

  /* ==================== GLOBAL KEYBOARD SHORTCUT ('/' -> Focus Sidebar Search) ==================== */
  document.addEventListener('keydown', (e) => {
    if (e.key === '/' && document.activeElement && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
      const sbSearch = document.getElementById('sidebarSearchInput');
      if (sbSearch) {
        e.preventDefault();
        sbSearch.focus();
      }
    }
  });

  /* Attach capture-phase login hook on DOMContentLoaded */
  document.addEventListener('DOMContentLoaded', () => {
    const lf = document.getElementById('loginForm');
    if (lf) {
      lf.addEventListener('submit', enterpriseHandleLogin, true);
    }
  });
})();
