(() => {
  const searchInput = document.querySelector('.topbar input.search');

  if (!searchInput || searchInput.dataset.patientSearchReady === 'true') return;

  const patientDirectory =
    Array.isArray(window.HMCMS_DATA?.patients) && window.HMCMS_DATA.patients.length
      ? window.HMCMS_DATA.patients
      : [
    {
      id: 'PT-10024',
      name: 'Rahul Sharma',
      age: 32,
      gender: 'Male',
      mobile: '+91 98765 43210',
      doctor: 'Dr. Sharma',
      diagnosis: 'Viral Fever',
      camp: 'SwasthyaSetu Community Camp',
      visit: '20 Jul 2026',
      status: 'Healthy',
    },
    {
      id: 'PT-10031',
      name: 'Sunita Kapoor',
      age: 45,
      gender: 'Female',
      mobile: '+91 98111 24580',
      doctor: 'Dr. Nair',
      diagnosis: 'Hypertension follow-up',
      camp: 'Women Wellness Camp',
      visit: '20 Jul 2026',
      status: 'Follow-up',
    },
    {
      id: 'PT-10038',
      name: 'Arjun Kumar',
      age: 29,
      gender: 'Male',
      mobile: '+91 99220 38117',
      doctor: 'Dr. Sharma',
      diagnosis: 'Acute respiratory infection',
      camp: 'Respiratory Health Camp',
      visit: '20 Jul 2026',
      status: 'Follow-up',
    },
    {
      id: 'PT-10042',
      name: 'Priya Das',
      age: 56,
      gender: 'Female',
      mobile: '+91 97644 10229',
      doctor: 'Dr. Iyer',
      diagnosis: 'Diabetes review',
      camp: 'Diabetes Screening Camp',
      visit: '19 Jul 2026',
      status: 'Critical',
    },
        ];

  window.hmcmPatientDirectory = patientDirectory;
  searchInput.dataset.patientSearchReady = 'true';
  searchInput.type = 'search';
  searchInput.placeholder = 'Search patient by name, ID, mobile or diagnosis…';
  searchInput.autocomplete = 'off';
  searchInput.setAttribute('aria-label', 'Search patients');
  searchInput.setAttribute('role', 'combobox');
  searchInput.setAttribute('aria-autocomplete', 'list');
  searchInput.setAttribute('aria-expanded', 'false');
  searchInput.setAttribute('aria-controls', 'topbarPatientResults');

  const style = document.createElement('style');
  style.textContent = `
    .patient-search-shell{position:relative;flex:0 1 520px;width:min(520px,48vw);z-index:160}
    .patient-search-shell .search{width:100%!important;height:44px;padding-left:42px;padding-right:66px;border-radius:13px;background:#fff}
    .patient-search-shell .patient-search-icon{position:absolute;left:15px;top:50%;z-index:2;transform:translateY(-50%);color:#2563eb;pointer-events:none}
    .patient-search-shell .patient-search-icon i{min-width:auto!important;font-size:14px!important}
    .patient-search-shortcut{position:absolute;right:12px;top:50%;transform:translateY(-50%);padding:2px 7px;border:1px solid #dbe4f0;border-radius:6px;color:#64748b;background:#f8fafc;font-size:10px;font-weight:800;pointer-events:none}
    .patient-search-results{position:absolute;left:0;right:0;top:calc(100% + 10px);z-index:180;overflow:hidden;border:1px solid #cbdaf0;border-radius:16px;background:#fff;box-shadow:0 22px 55px #1725542e;transform-origin:top;animation:patientSearchOpen .2s cubic-bezier(.2,.8,.2,1)}
    .patient-search-results[hidden]{display:none}
    .patient-search-head{display:flex;align-items:center;justify-content:space-between;padding:12px 14px 9px;border-bottom:1px solid #edf2f7;color:#64748b;font-size:10px;font-weight:850;letter-spacing:.08em;text-transform:uppercase}
    .patient-search-list{max-height:390px;overflow-y:auto;padding:6px}
    .patient-search-option{display:grid;grid-template-columns:42px minmax(0,1fr) auto;align-items:center;gap:11px;width:100%;padding:10px;border:0;border-radius:12px;color:#172554;background:transparent;text-align:left;transition:background .18s ease,transform .18s ease}
    .patient-search-option:hover,.patient-search-option.is-active{background:linear-gradient(100deg,#eff6ff,#f5f3ff);transform:translateX(2px)}
    .patient-search-avatar{display:grid;place-items:center;width:42px;height:42px;border-radius:13px;color:#fff;background:linear-gradient(135deg,#2563eb,#7c3aed);box-shadow:0 7px 15px #4338ca36;font-size:12px;font-weight:850}
    .patient-search-copy{min-width:0}
    .patient-search-copy strong,.patient-search-copy small,.patient-search-copy span{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .patient-search-copy strong{font-size:13px}
    .patient-search-copy small{margin:2px 0;color:#64748b;font-size:11px}
    .patient-search-copy span{color:#475569;font-size:11px}
    .patient-search-status{align-self:start;padding:4px 7px;border-radius:999px;font-size:9px;font-weight:850;white-space:nowrap}
    .patient-search-status.is-healthy{color:#047857;background:#d1fae5}
    .patient-search-status.is-follow-up{color:#b45309;background:#fef3c7}
    .patient-search-status.is-critical{color:#be123c;background:#ffe4e6}
    .patient-search-empty{padding:25px 16px;text-align:center;color:#64748b}
    .patient-search-empty i{display:block;margin-bottom:8px;color:#94a3b8!important;font-size:22px!important}
    .patient-search-foot{display:flex;justify-content:space-between;gap:12px;padding:9px 14px;border-top:1px solid #edf2f7;color:#64748b;background:#f8fafc;font-size:10px}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-shell .search{border-color:#33445d;color:#e5edf8;background:#0b1627}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-shortcut{border-color:#334155;color:#94a3b8;background:#111d31}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-results{border-color:#33445d;background:#0f1a2b;box-shadow:0 24px 60px #020617a6}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-head,.clinical-motion-mode[data-clinical-theme="dark"] .patient-search-foot{border-color:#29384f;color:#94a3b8;background:#0b1627}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-option{color:#e5edf8}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-option:hover,.clinical-motion-mode[data-clinical-theme="dark"] .patient-search-option.is-active{background:linear-gradient(100deg,#172554,#251a45)}
    .clinical-motion-mode[data-clinical-theme="dark"] .patient-search-copy small,.clinical-motion-mode[data-clinical-theme="dark"] .patient-search-copy span{color:#94a3b8}
    @keyframes patientSearchOpen{from{opacity:0;transform:translateY(-8px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}
    @media(max-width:992px){.patient-search-shell{flex:1 1 auto;width:auto;min-width:180px}}
    @media(max-width:767px){.patient-search-shell{order:3;flex:1 0 100%;width:100%}.patient-search-shell .search{display:block!important}.patient-search-results{top:calc(100% + 7px)}}
    @media(max-width:560px){.clinical-motion-mode .topbar .patient-search-shell .search{display:block!important}.patient-search-shell{min-width:100%}.patient-search-shortcut{display:none}}
    @media(prefers-reduced-motion:reduce){.patient-search-results{animation:none}.patient-search-option{transition:none}}
  `;
  document.head.append(style);

  const shell = document.createElement('div');
  shell.className = 'patient-search-shell';
  searchInput.parentNode.insertBefore(shell, searchInput);
  shell.append(searchInput);
  shell.insertAdjacentHTML(
    'afterbegin',
    '<span class="patient-search-icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>',
  );
  shell.insertAdjacentHTML(
    'beforeend',
    '<span class="patient-search-shortcut" aria-hidden="true">/</span><section class="patient-search-results" id="topbarPatientResults" aria-label="Patient search results" hidden><div class="patient-search-head"><span>Patients</span><span id="patientSearchCount">0 results</span></div><div class="patient-search-list" role="listbox"></div><div class="patient-search-foot"><span>↑ ↓ Navigate</span><span>Enter to select · Esc to close</span></div></section>',
  );

  const resultsPanel = shell.querySelector('.patient-search-results');
  const resultsList = shell.querySelector('.patient-search-list');
  const resultCount = shell.querySelector('#patientSearchCount');
  let visiblePatients = [];
  let activeIndex = -1;

  const initials = (name) =>
    name
      .split(' ')
      .map((part) => part[0])
      .join('')
      .slice(0, 2)
      .toUpperCase();

  const searchableText = (patient) =>
    [
      patient.name,
      patient.id,
      patient.mobile,
      patient.doctor,
      patient.diagnosis,
      patient.camp,
      patient.status,
    ]
      .join(' ')
      .toLowerCase();

  const statusClass = (status) =>
    status === 'Healthy'
      ? 'is-healthy'
      : status === 'Critical'
        ? 'is-critical'
        : 'is-follow-up';

  const setExpanded = (expanded) => {
    resultsPanel.hidden = !expanded;
    searchInput.setAttribute('aria-expanded', String(expanded));
    if (!expanded) {
      activeIndex = -1;
      searchInput.removeAttribute('aria-activedescendant');
    }
  };

  const syncActiveOption = () => {
    const options = [...resultsList.querySelectorAll('.patient-search-option')];
    options.forEach((option, index) => {
      const active = index === activeIndex;
      option.classList.toggle('is-active', active);
      option.setAttribute('aria-selected', String(active));
      if (active) {
        searchInput.setAttribute('aria-activedescendant', option.id);
        option.scrollIntoView({ block: 'nearest' });
      }
    });
  };

  const renderResults = (query = '') => {
    const normalizedQuery = query.trim().toLowerCase();
    visiblePatients = patientDirectory.filter(
      (patient) => !normalizedQuery || searchableText(patient).includes(normalizedQuery),
    );
    activeIndex = -1;
    resultCount.textContent = `${visiblePatients.length} ${visiblePatients.length === 1 ? 'result' : 'results'}`;

    if (!visiblePatients.length) {
      resultsList.innerHTML =
        '<div class="patient-search-empty"><i class="fa-solid fa-user-slash"></i>No patient found. Try a name, patient ID, mobile number, diagnosis, doctor, or camp.</div>';
      setExpanded(true);
      return;
    }

    resultsList.innerHTML = visiblePatients
      .map(
        (patient, index) => `
          <button class="patient-search-option" id="patientSearchOption${index}" type="button" role="option" aria-selected="false" data-patient-id="${patient.id}">
            <span class="patient-search-avatar">${initials(patient.name)}</span>
            <span class="patient-search-copy">
              <strong>${patient.name}</strong>
              <small>${patient.id} · ${patient.age} / ${patient.gender} · ${patient.mobile}</small>
              <span>${patient.diagnosis} · ${patient.doctor} · ${patient.camp}</span>
            </span>
            <span class="patient-search-status ${statusClass(patient.status)}">${patient.status}</span>
          </button>
        `,
      )
      .join('');
    setExpanded(true);
  };

  const updatePrescriptionPatient = (patient) => {
    const values = {
      'Patient name': patient.name,
      'Patient ID': patient.id,
      Age: patient.age,
      Gender: patient.gender,
      Doctor: patient.doctor,
      'Visit date': patient.visit,
      Diagnosis: patient.diagnosis,
    };

    document.querySelectorAll('.patient-summary .summary-item').forEach((item) => {
      const labelElement = item.querySelector('span');
      const label = window.hmcmGetSourceText?.(labelElement) || labelElement?.textContent.trim();
      const value = item.querySelector('strong');
      if (value && label in values) value.textContent = values[label];
    });

    const previewPatient = document.querySelector('.live-preview .d-flex strong');
    const previewDetails = document.querySelector('.live-preview .d-flex small.text-secondary');
    if (previewPatient) previewPatient.textContent = patient.name;
    if (previewDetails) {
      previewDetails.textContent = `${patient.id} · ${patient.age}y · ${patient.gender}`;
    }
    document.querySelectorAll('#diagnosisSummary,#liveDiagnosis').forEach((element) => {
      element.textContent = patient.diagnosis;
    });
  };

  const selectPatient = (patient) => {
    searchInput.value = patient.name;
    sessionStorage.setItem('hmcmSelectedPatient', JSON.stringify(patient));
    sessionStorage.setItem('hmcmDiagnosis', patient.diagnosis);
    setExpanded(false);

    const diagnosisPageHandlesSelection = typeof window.openPatient === 'function';
    if (diagnosisPageHandlesSelection) window.openPatient(patient.id);
    updatePrescriptionPatient(patient);
    if (!diagnosisPageHandlesSelection) {
      document.dispatchEvent(
        new CustomEvent('hmcm:patient-selected', { detail: patient }),
      );
    }
    window.appNotify?.(`${patient.name} selected · ${patient.id}`);
  };

  searchInput.addEventListener('focus', () => renderResults(searchInput.value));
  searchInput.addEventListener('input', () => renderResults(searchInput.value));
  searchInput.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      setExpanded(false);
      return;
    }
    if (!['ArrowDown', 'ArrowUp', 'Enter'].includes(event.key)) return;
    if (resultsPanel.hidden) renderResults(searchInput.value);
    if (!visiblePatients.length) return;

    if (event.key === 'ArrowDown') {
      event.preventDefault();
      activeIndex = (activeIndex + 1) % visiblePatients.length;
      syncActiveOption();
    } else if (event.key === 'ArrowUp') {
      event.preventDefault();
      activeIndex = (activeIndex - 1 + visiblePatients.length) % visiblePatients.length;
      syncActiveOption();
    } else if (event.key === 'Enter') {
      event.preventDefault();
      selectPatient(visiblePatients[Math.max(activeIndex, 0)]);
    }
  });

  resultsList.addEventListener('click', (event) => {
    const option = event.target.closest('.patient-search-option');
    if (!option) return;
    const patient = patientDirectory.find(({ id }) => id === option.dataset.patientId);
    if (patient) selectPatient(patient);
  });

  document.addEventListener('click', (event) => {
    if (!shell.contains(event.target)) setExpanded(false);
  });

  document.addEventListener('keydown', (event) => {
    const target = event.target;
    const isTyping =
      target instanceof HTMLInputElement ||
      target instanceof HTMLTextAreaElement ||
      target instanceof HTMLSelectElement ||
      target?.isContentEditable;
    if (event.key === '/' && !isTyping) {
      event.preventDefault();
      searchInput.focus();
    }
  });

  try {
    const storedPatient = JSON.parse(
      sessionStorage.getItem('hmcmSelectedPatient') || 'null',
    );
    if (storedPatient?.id) {
      const directoryPatient =
        patientDirectory.find(({ id }) => id === storedPatient.id) || storedPatient;
      const selectedPatient = {
        ...directoryPatient,
        ...storedPatient,
      };
      searchInput.value = selectedPatient.name;
      updatePrescriptionPatient(selectedPatient);
    }
  } catch (error) {
    // Search remains available when session storage contains invalid data.
  }
})();
