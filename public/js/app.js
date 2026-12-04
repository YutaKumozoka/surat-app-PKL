/**
 * public/js/app.js – Interactive Features & UI Utilities
 * Balai Pemasyarakatan Kelas I Cirebon
 */

// Toast Notification Manager
window.showToast = function (message, type = 'success', duration = 3500) {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  
  let iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
  if (type === 'danger') {
    iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
  } else if (type === 'warning') {
    iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
  }

  toast.innerHTML = `
    <div style="display:flex; align-items:center; gap:8px;">
      ${iconSvg}
      <span>${message}</span>
    </div>
    <button class="toast-close" type="button" aria-label="Tutup">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  `;

  container.appendChild(toast);

  const closeBtn = toast.querySelector('.toast-close');
  const dismiss = () => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(50px)';
    setTimeout(() => toast.remove(), 300);
  };

  closeBtn.addEventListener('click', dismiss);
  setTimeout(dismiss, duration);
};

// Copy to Clipboard
window.copyToClipboard = function (text, label = 'Nomor surat') {
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(text).then(() => {
      window.showToast(`${label} disalin ke clipboard!`, 'success');
    }).catch(() => fallbackCopy(text, label));
  } else {
    fallbackCopy(text, label);
  }
};

function fallbackCopy(text, label) {
  const textArea = document.createElement('textarea');
  textArea.value = text;
  textArea.style.position = 'fixed';
  textArea.style.left = '-999999px';
  document.body.appendChild(textArea);
  textArea.focus();
  textArea.select();
  try {
    document.execCommand('copy');
    window.showToast(`${label} disalin ke clipboard!`, 'success');
  } catch (err) {
    window.showToast('Gagal menyalin teks.', 'danger');
  }
  document.body.removeChild(textArea);
}

// Confirmation Dialog Modal
window.confirmAction = function (message, onConfirm) {
  let modalBackdrop = document.getElementById('customConfirmModal');
  if (!modalBackdrop) {
    modalBackdrop = document.createElement('div');
    modalBackdrop.id = 'customConfirmModal';
    modalBackdrop.className = 'modal-backdrop';
    modalBackdrop.innerHTML = `
      <div class="modal-card">
        <div class="modal-icon-danger">
          <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        </div>
        <h3 class="modal-title" id="confirmModalTitle">Konfirmasi Hapus</h3>
        <p class="modal-desc" id="confirmModalDesc">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="modal-actions">
          <button type="button" class="btn btn-secondary" id="confirmCancelBtn">Batal</button>
          <button type="button" class="btn btn-danger" id="confirmOkBtn">Ya, Hapus</button>
        </div>
      </div>
    `;
    document.body.appendChild(modalBackdrop);
  }

  const descEl = document.getElementById('confirmModalDesc');
  const okBtn = document.getElementById('confirmOkBtn');
  const cancelBtn = document.getElementById('confirmCancelBtn');

  if (message) descEl.textContent = message;

  modalBackdrop.classList.add('active');

  const cleanup = () => {
    modalBackdrop.classList.remove('active');
    okBtn.onclick = null;
    cancelBtn.onclick = null;
  };

  okBtn.onclick = () => {
    cleanup();
    if (typeof onConfirm === 'function') onConfirm();
  };

  cancelBtn.onclick = cleanup;
  modalBackdrop.onclick = (e) => {
    if (e.target === modalBackdrop) cleanup();
  };
};

// Sidebar Toggle & Responsive Drawer
window.toggleSidebar = function () {
  const isMobile = window.innerWidth <= 768;
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');

  if (isMobile) {
    if (sidebar) sidebar.classList.toggle('mobile-open');
    if (overlay) overlay.classList.toggle('active');
  } else {
    const isNow = document.documentElement.classList.toggle('sidebar-collapsed');
    if (document.body) document.body.classList.toggle('sidebar-collapsed', isNow);
    localStorage.setItem('sidebarCollapsed', isNow ? 'true' : 'false');
  }
};

// DOM Content Loaded Handler
document.addEventListener('DOMContentLoaded', function () {

  // Restore Sidebar Collapsed State (Desktop)
  if (window.innerWidth > 768 && localStorage.getItem('sidebarCollapsed') === 'true') {
    document.documentElement.classList.add('sidebar-collapsed');
    if (document.body) document.body.classList.add('sidebar-collapsed');
  }

  // Bind Sidebar Toggle Button
  const btnToggle = document.getElementById('btnSidebarToggle');
  if (btnToggle) {
    btnToggle.addEventListener('click', function (e) {
      e.preventDefault();
      window.toggleSidebar();
    });
  }

  // Bind User Dropdown Menu
  const userWrap = document.getElementById('topbarUserWrap');
  const btnUserMenu = document.getElementById('btnUserMenu');
  if (userWrap && btnUserMenu) {
    btnUserMenu.addEventListener('click', function (e) {
      e.stopPropagation();
      userWrap.classList.toggle('is-open');
    });

    document.addEventListener('click', function (e) {
      if (!userWrap.contains(e.target)) {
        userWrap.classList.remove('is-open');
      }
    });
  }

  // Bind Mobile Overlay Click
  const overlay = document.getElementById('sidebarOverlay');
  if (overlay) {
    overlay.addEventListener('click', function () {
      const sidebar = document.getElementById('sidebar');
      if (sidebar) sidebar.classList.remove('mobile-open');
      overlay.classList.remove('active');
    });
  }

  // Real-time Clock in Topbar
  const clockEl = document.getElementById('topbarClockTime');
  if (clockEl) {
    function updateClock() {
      const now = new Date();
      const options = { weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
      clockEl.textContent = now.toLocaleDateString('id-ID', options) + ' WIB';
    }
    updateClock();
    setInterval(updateClock, 1000);
  }

  // Intercept Delete Actions with data-confirm and submit securely via POST
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      const targetUrl = this.getAttribute('data-action') || this.getAttribute('href');
      if (!targetUrl) return;
      const msg = this.getAttribute('data-confirm') || 'Hapus data ini?';
      window.confirmAction(msg, function () {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = targetUrl;
        form.style.display = 'none';
        document.body.appendChild(form);
        form.submit();
      });
    });
  });

  // Auto-dismiss Alerts after 4s
  document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(function () { el.remove(); }, 400);
    }, 4500);
  });

  // Initialize Searchable Comboboxes
  document.querySelectorAll('select.searchable-select').forEach(function (selectEl) {
    window.initSearchableSelect(selectEl);
  });

});

// Helper HTML Escaper
function escapeHtml(str) {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

// Searchable Combobox Implementation
window.initSearchableSelect = function (selectEl) {
  if (!selectEl || selectEl.dataset.searchableInit === 'true') return;
  selectEl.dataset.searchableInit = 'true';

  function parseOption(opt) {
    const text = (opt.textContent || '').trim();
    let kode = opt.getAttribute('data-kode') || '';
    let nama = text;
    if (!kode) {
      const match = text.match(/^(.*?)\s*[-–]\s*(.*)$/);
      if (match) {
        kode = match[1].trim();
        nama = match[2].trim();
      }
    } else {
      if (text.startsWith(kode)) {
        nama = text.replace(new RegExp('^' + kode.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\s*[-–]?\\s*'), '').trim();
      }
    }
    return {
      value: opt.value,
      text: text,
      kode: kode,
      nama: nama || text,
      selected: opt.selected
    };
  }

  const wrapper = document.createElement('div');
  wrapper.className = 'c-select';
  if (selectEl.id) wrapper.id = 'c-select-' + selectEl.id;

  selectEl.classList.add('c-select-native');

  const trigger = document.createElement('div');
  trigger.className = 'c-select-trigger';
  trigger.tabIndex = 0;
  trigger.setAttribute('role', 'combobox');
  trigger.setAttribute('aria-expanded', 'false');

  const currentDisplay = document.createElement('div');
  currentDisplay.className = 'c-select-current';

  const arrow = document.createElement('span');
  arrow.className = 'c-select-arrow';
  arrow.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>';

  trigger.appendChild(currentDisplay);
  trigger.appendChild(arrow);

  const dropdown = document.createElement('div');
  dropdown.className = 'c-select-dropdown';

  const searchWrap = document.createElement('div');
  searchWrap.className = 'c-select-search-wrap';
  searchWrap.innerHTML = `
    <span class="c-select-search-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    </span>
    <input type="text" class="c-select-search-input" placeholder="Cari kode atau nama (misal: PR, 01, keuangan)..." autocomplete="off" spellcheck="false">
    <button type="button" class="c-select-search-clear" title="Hapus pencarian">
      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  `;

  const searchInput = searchWrap.querySelector('.c-select-search-input');
  const searchClear = searchWrap.querySelector('.c-select-search-clear');

  const optionsList = document.createElement('ul');
  optionsList.className = 'c-select-options';

  const emptyMsg = document.createElement('div');
  emptyMsg.className = 'c-select-empty';
  emptyMsg.style.display = 'none';

  const footer = document.createElement('div');
  footer.className = 'c-select-footer';
  footer.innerHTML = `
    <span class="c-select-count">0 kategori</span>
    <span style="opacity:0.75;">Gunakan ↑ ↓ Enter</span>
  `;
  const countSpan = footer.querySelector('.c-select-count');

  dropdown.appendChild(searchWrap);
  dropdown.appendChild(optionsList);
  dropdown.appendChild(emptyMsg);
  dropdown.appendChild(footer);

  wrapper.appendChild(trigger);
  wrapper.appendChild(dropdown);

  selectEl.parentNode.insertBefore(wrapper, selectEl.nextSibling);

  let parsedOptions = [];

  function buildOptions() {
    optionsList.innerHTML = '';
    parsedOptions = Array.from(selectEl.options).map(parseOption);

    parsedOptions.forEach((item, idx) => {
      const li = document.createElement('li');
      li.className = 'c-select-option' + (item.selected ? ' is-selected' : '');
      li.dataset.value = item.value;
      li.dataset.index = idx;

      let badgeHtml = item.kode ? `<span class="c-select-badge">${escapeHtml(item.kode)}</span>` : '';
      li.innerHTML = `
        ${badgeHtml}
        <span class="c-select-option-text">${escapeHtml(item.nama)}</span>
        <span class="c-select-option-check">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </span>
      `;

      li.addEventListener('click', (e) => {
        e.stopPropagation();
        selectValue(item.value);
        closeDropdown();
        trigger.focus();
      });

      optionsList.appendChild(li);
    });

    updateTriggerDisplay();
    updateCount();
  }

  function updateTriggerDisplay() {
    const selectedOpt = selectEl.options[selectEl.selectedIndex];
    if (!selectedOpt || selectedOpt.value === '') {
      const ph = (selectedOpt && selectedOpt.textContent) ? selectedOpt.textContent : 'Pilih Kategori...';
      currentDisplay.innerHTML = `<span class="c-select-placeholder">${escapeHtml(ph)}</span>`;
      return;
    }
    const data = parseOption(selectedOpt);
    let badgeHtml = data.kode ? `<span class="c-select-badge">${escapeHtml(data.kode)}</span>` : '';
    currentDisplay.innerHTML = `
      ${badgeHtml}
      <span class="c-select-label">${escapeHtml(data.nama)}</span>
    `;
  }

  function selectValue(val) {
    if (selectEl.value !== val) {
      selectEl.value = val;
      selectEl.dispatchEvent(new Event('change', { bubbles: true }));
      selectEl.dispatchEvent(new Event('input', { bubbles: true }));
    }
    updateTriggerDisplay();
    optionsList.querySelectorAll('.c-select-option').forEach(li => {
      li.classList.toggle('is-selected', li.dataset.value === val);
    });
  }

  function filterOptions(term) {
    term = (term || '').trim().toLowerCase();
    searchClear.style.display = term ? 'flex' : 'none';
    let visibleCount = 0;
    const optionLis = optionsList.querySelectorAll('.c-select-option');

    optionLis.forEach(li => {
      const idx = parseInt(li.dataset.index, 10);
      const data = parsedOptions[idx];
      const match = !term ||
        data.text.toLowerCase().includes(term) ||
        data.kode.toLowerCase().includes(term) ||
        data.nama.toLowerCase().includes(term);

      li.style.display = match ? 'flex' : 'none';
      if (match) visibleCount++;
      li.classList.remove('is-highlighted');
    });

    if (visibleCount === 0) {
      emptyMsg.style.display = 'block';
      emptyMsg.textContent = `Tidak ada kategori yang cocok dengan "${term}"`;
    } else {
      emptyMsg.style.display = 'none';
      const firstVis = optionsList.querySelector('.c-select-option[style*="display: flex"], .c-select-option:not([style*="display: none"])');
      if (firstVis && term) firstVis.classList.add('is-highlighted');
    }

    countSpan.textContent = `${visibleCount} dari ${parsedOptions.length} kategori`;
  }

  function updateCount() {
    countSpan.textContent = `${parsedOptions.length} kategori`;
  }

  function openDropdown() {
    document.querySelectorAll('.c-select.is-open').forEach(el => {
      if (el !== wrapper) el.classList.remove('is-open');
    });

    wrapper.classList.add('is-open');
    trigger.setAttribute('aria-expanded', 'true');
    searchInput.value = '';
    filterOptions('');

    setTimeout(() => {
      searchInput.focus();
      const selectedLi = optionsList.querySelector('.c-select-option.is-selected');
      if (selectedLi) {
        selectedLi.scrollIntoView({ block: 'nearest' });
      }
    }, 20);
  }

  function closeDropdown() {
    wrapper.classList.remove('is-open');
    trigger.setAttribute('aria-expanded', 'false');
  }

  trigger.addEventListener('click', (e) => {
    e.stopPropagation();
    if (wrapper.classList.contains('is-open')) {
      closeDropdown();
    } else {
      openDropdown();
    }
  });

  trigger.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown') {
      e.preventDefault();
      openDropdown();
    }
  });

  searchInput.addEventListener('input', () => {
    filterOptions(searchInput.value);
  });

  searchClear.addEventListener('click', (e) => {
    e.stopPropagation();
    searchInput.value = '';
    filterOptions('');
    searchInput.focus();
  });

  searchInput.addEventListener('keydown', (e) => {
    const visibleLis = Array.from(optionsList.querySelectorAll('.c-select-option')).filter(li => li.style.display !== 'none');
    if (!visibleLis.length) {
      if (e.key === 'Escape') closeDropdown();
      return;
    }

    let currentHighlighted = visibleLis.findIndex(li => li.classList.contains('is-highlighted'));

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      if (currentHighlighted < visibleLis.length - 1) {
        if (currentHighlighted >= 0) visibleLis[currentHighlighted].classList.remove('is-highlighted');
        currentHighlighted++;
        visibleLis[currentHighlighted].classList.add('is-highlighted');
        visibleLis[currentHighlighted].scrollIntoView({ block: 'nearest' });
      } else if (currentHighlighted === -1 && visibleLis.length > 0) {
        visibleLis[0].classList.add('is-highlighted');
        visibleLis[0].scrollIntoView({ block: 'nearest' });
      }
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      if (currentHighlighted > 0) {
        visibleLis[currentHighlighted].classList.remove('is-highlighted');
        currentHighlighted--;
        visibleLis[currentHighlighted].classList.add('is-highlighted');
        visibleLis[currentHighlighted].scrollIntoView({ block: 'nearest' });
      }
    } else if (e.key === 'Enter') {
      e.preventDefault();
      const target = currentHighlighted >= 0 ? visibleLis[currentHighlighted] : visibleLis[0];
      if (target) {
        selectValue(target.dataset.value);
        closeDropdown();
        trigger.focus();
      }
    } else if (e.key === 'Escape') {
      e.preventDefault();
      closeDropdown();
      trigger.focus();
    }
  });

  document.addEventListener('click', (e) => {
    if (!wrapper.contains(e.target)) {
      closeDropdown();
    }
  });

  selectEl.addEventListener('change', () => {
    updateTriggerDisplay();
    optionsList.querySelectorAll('.c-select-option').forEach(li => {
      li.classList.toggle('is-selected', li.dataset.value === selectEl.value);
    });
  });

  selectEl.addEventListener('invalid', () => {
    wrapper.classList.add('is-invalid');
    trigger.focus();
  });
  selectEl.addEventListener('input', () => {
    wrapper.classList.remove('is-invalid');
  });

  const id = selectEl.id;
  if (id) {
    const label = document.querySelector('label[for="' + id + '"]');
    if (label) {
      label.addEventListener('click', (e) => {
        e.preventDefault();
        trigger.focus();
        openDropdown();
      });
    }
  }

  buildOptions();
};
