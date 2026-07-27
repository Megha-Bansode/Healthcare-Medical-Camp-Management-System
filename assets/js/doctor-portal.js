(() => {
  const root = document.documentElement;
  const topbar = document.querySelector('.portal-topbar');
  const sidebar = document.querySelector('.portal-sidebar');
  const mobileToggle = document.querySelector('.mobile-nav-toggle');
  const mobileClose = document.querySelector('.mobile-nav-close');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const themeStorageKey = 'hmcmClinicalTheme';

  root.classList.add('app-ready');

  const createToast = () => {
    const toast = document.createElement('div');
    toast.className = 'toast-success portal-toast';
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    document.body.append(toast);
    return toast;
  };

  const toast = createToast();
  let toastTimer;
  const notify = (message) => {
    clearTimeout(toastTimer);
    toast.textContent = message;
    toast.classList.add('show');
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
  };

  const preferredTheme = () => {
    try {
      return localStorage.getItem(themeStorageKey) || 'normal';
    } catch (error) {
      return 'normal';
    }
  };

  const applyTheme = (theme) => {
    const normalized = theme === 'dark' ? 'dark' : 'normal';
    root.dataset.clinicalTheme = normalized;
    root.style.colorScheme = normalized === 'dark' ? 'dark' : 'light';

    const toggle = document.querySelector('.portal-theme-toggle');
    if (toggle) {
      const dark = normalized === 'dark';
      toggle.setAttribute('aria-pressed', String(dark));
      toggle.setAttribute('aria-label', dark ? 'Switch to normal theme' : 'Switch to dark theme');
      toggle.innerHTML = `<span class="theme-icon"><i class="fa-solid fa-${dark ? 'sun' : 'moon'}" aria-hidden="true"></i></span><span class="theme-label">${dark ? 'Light' : 'Dark'}</span>`;
    }
  };

  if (topbar) {
    const themeToggle = document.createElement('button');
    themeToggle.type = 'button';
    themeToggle.className = 'theme-toggle portal-theme-toggle';
    const profile = topbar.querySelector('.profile');
    topbar.insertBefore(themeToggle, profile || null);
    applyTheme(preferredTheme());

    themeToggle.addEventListener('click', () => {
      const nextTheme = root.dataset.clinicalTheme === 'dark' ? 'normal' : 'dark';
      const update = () => applyTheme(nextTheme);

      try {
        localStorage.setItem(themeStorageKey, nextTheme);
      } catch (error) {
        // Theme remains available for this page view.
      }

      if (!reducedMotion && typeof document.startViewTransition === 'function') {
        document.startViewTransition(update);
      } else {
        update();
      }
    });
  } else {
    applyTheme(preferredTheme());
  }

  const removeDuplicateThemeToggles = () => {
    const toggles = [...document.querySelectorAll('.theme-toggle')];
    toggles.slice(1).forEach((toggle) => toggle.remove());
  };

  removeDuplicateThemeToggles();
  const themeToggleObserver = new MutationObserver(removeDuplicateThemeToggles);
  themeToggleObserver.observe(document.body, { childList: true, subtree: true });

  if (sidebar && mobileToggle && mobileClose && !sidebar.classList.contains('role-aware-sidebar')) {
    const backdrop = document.createElement('button');
    backdrop.type = 'button';
    backdrop.className = 'mobile-nav-backdrop';
    backdrop.setAttribute('aria-label', 'Close navigation');
    document.body.append(backdrop);

    const setNavigation = (open) => {
      root.classList.toggle('mobile-nav-open', open);
      mobileToggle.setAttribute('aria-expanded', String(open));
      mobileToggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    };

    mobileToggle.addEventListener('click', () => {
      setNavigation(!root.classList.contains('mobile-nav-open'));
    });
    mobileClose.addEventListener('click', () => setNavigation(false));
    backdrop.addEventListener('click', () => setNavigation(false));
    document.addEventListener('click', (event) => {
      if (event.target.closest('.mobile-nav-close, .mobile-nav-backdrop')) {
        setNavigation(false);
      }
    });
    sidebar.addEventListener('click', (event) => {
      if (innerWidth <= 992 && event.target.closest('a')) setNavigation(false);
    });
    addEventListener('keydown', (event) => {
      if (event.key === 'Escape') setNavigation(false);
    });
    addEventListener('resize', () => {
      if (innerWidth > 992) setNavigation(false);
    }, { passive: true });
  }

  const globalSearch = document.querySelector('#portalGlobalSearch');
  addEventListener('keydown', (event) => {
    if (
      event.key === '/' &&
      !event.metaKey &&
      !event.ctrlKey &&
      !event.altKey &&
      !['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement?.tagName)
    ) {
      event.preventDefault();
      globalSearch?.focus();
    }
  });

  document.querySelector('.notification-button')?.addEventListener('click', () => {
    notify('No new clinical notifications.');
  });

  const revealItems = [...document.querySelectorAll('.portal-reveal')];
  revealItems.forEach((item, index) => {
    item.style.setProperty('--portal-delay', `${Math.min(index % 5, 4) * 55}ms`);
  });

  if (reducedMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  } else {
    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          entry.target.classList.toggle('is-visible', entry.isIntersecting);
        });
      },
      { threshold: 0.08, rootMargin: '5% 0px -7% 0px' },
    );
    revealItems.forEach((item) => revealObserver.observe(item));
  }

  const translationExtensions = {
    hi: {
      'Doctor Dashboard': 'डॉक्टर डैशबोर्ड',
      'Patient Management': 'मरीज़ प्रबंधन',
      'Clinical command center': 'क्लिनिकल कमांड सेंटर',
      'Patient records': 'मरीज़ रिकॉर्ड',
      'View patients': 'मरीज़ देखें',
      'Start diagnosis': 'निदान शुरू करें',
      'Connected clinical care': 'समन्वित क्लिनिकल देखभाल',
      'Every patient signal, one focused view.': 'हर मरीज़ संकेत, एक केंद्रित दृश्य।',
      'Review critical cases': 'गंभीर मामलों की समीक्षा करें',
      'Secure clinical access': 'सुरक्षित क्लिनिकल पहुँच',
      'Critical cases': 'गंभीर मामले',
      'Follow-up care': 'फॉलो-अप देखभाल',
      'Recent patient activity': 'हाल की मरीज़ गतिविधि',
      'View all patients': 'सभी मरीज़ देखें',
      'Quick actions': 'त्वरित कार्रवाई',
      'Patient management': 'मरीज़ प्रबंधन',
      'New diagnosis': 'नया निदान',
      'Write prescription': 'प्रिस्क्रिप्शन लिखें',
      'Review & print': 'समीक्षा और प्रिंट',
      'Medicine alerts': 'दवा अलर्ट',
      'Medical camps': 'चिकित्सा शिविर',
      'Open camp monitoring': 'शिविर निगरानी खोलें',
      'Clear filters': 'फ़िल्टर हटाएँ',
      'Open diagnosis': 'निदान खोलें',
      'Total patients': 'कुल मरीज़',
      'Stable records': 'स्थिर रिकॉर्ड',
      'Clinical registry': 'क्लिनिकल रजिस्ट्री',
      'Healthy care status': 'स्थिर देखभाल स्थिति',
      'स्वस्थ care status': 'स्थिर देखभाल स्थिति',
      'Continued care': 'निरंतर देखभाल',
      'Priority review': 'प्राथमिकता समीक्षा',
      'Care status': 'देखभाल स्थिति',
      'All statuses': 'सभी स्थितियाँ',
      'Medical camp': 'चिकित्सा शिविर',
      'All camps': 'सभी शिविर',
      'Apply filters': 'फ़िल्टर लागू करें',
      'Patient list': 'मरीज़ सूची',
      'Live data': 'लाइव डेटा',
      'Health score': 'स्वास्थ्य स्कोर',
      'Latest clinical summary': 'नवीनतम क्लिनिकल सारांश',
      'Diagnosis history': 'निदान इतिहास',
      'Open full diagnosis': 'पूरा निदान खोलें',
      'Current vitals': 'वर्तमान जीवन संकेत',
      'Print latest': 'नवीनतम प्रिंट करें',
      'Field operations': 'मैदानी संचालन',
      'Live camp monitoring': 'लाइव शिविर निगरानी',
      'Refresh data': 'डेटा रीफ़्रेश करें',
      'View reports': 'रिपोर्ट देखें',
      'Live camp network': 'लाइव शिविर नेटवर्क',
      'Community care, visible in real time.': 'सामुदायिक देखभाल, रियल टाइम में दिखाई दे।',
      'Track every scheduled and active medical camp, patient outreach, center location, and field status from one connected workspace.':
        'हर निर्धारित और सक्रिय चिकित्सा शिविर, मरीज़ पहुँच, केंद्र स्थान और मैदानी स्थिति को एक ही कार्यक्षेत्र में देखें।',
      'Explore camp directory': 'शिविर सूची देखें',
      'Active camps': 'सक्रिय शिविर',
      'Scheduled and ongoing': 'निर्धारित और जारी',
      'Patients today': 'आज के मरीज़',
      'Across ongoing camps': 'सभी जारी शिविरों में',
      'Doctors on duty': 'ड्यूटी पर डॉक्टर',
      'Estimated field coverage': 'अनुमानित मैदानी कवरेज',
      'Critical alerts': 'गंभीर अलर्ट',
      'Medicine stock attention': 'दवा भंडार पर ध्यान आवश्यक',
      'Connected locations': 'जुड़े हुए स्थान',
      'Camp directory': 'शिविर सूची',
      'Live database': 'लाइव डेटाबेस',
      'No camps found': 'कोई शिविर नहीं मिला',
      'Register a healthcare center and schedule a camp to see it here.':
        'यहाँ शिविर देखने के लिए स्वास्थ्य केंद्र पंजीकृत करें और शिविर निर्धारित करें।',
      Start: 'आरंभ',
      Treated: 'उपचारित',
      End: 'समाप्ति',
      'View details': 'विवरण देखें',
      'Camp activity': 'शिविर गतिविधि',
      'Camp details': 'शिविर विवरण',
      'Chief Medical Officer': 'मुख्य चिकित्सा अधिकारी',
      'Medicines dispatched': 'भेजी गई दवाइयाँ',
      'Patients treated': 'उपचारित मरीज़',
      'Recent activity feed': 'हाल की गतिविधियाँ',
      'Live updates': 'लाइव अपडेट',
      Close: 'बंद करें',
      'View full analytics': 'पूरा विश्लेषण देखें',
      'Operational intelligence': 'संचालन विश्लेषण',
      'Analytics & Reports': 'विश्लेषण और रिपोर्ट',
      'Export PDF': 'पीडीएफ निर्यात करें',
      'Export CSV': 'सीएसवी निर्यात करें',
      'Connected outcomes': 'समन्वित परिणाम',
      'Turn camp activity into clearer decisions.': 'शिविर गतिविधि से अधिक स्पष्ट निर्णय लें।',
      'Review patient outreach, camp performance, medicine distribution, and monthly success trends in one focused reporting workspace.':
        'मरीज़ पहुँच, शिविर प्रदर्शन, दवा वितरण और मासिक सफलता के रुझान एक ही रिपोर्टिंग कार्यक्षेत्र में देखें।',
      'Review detailed data': 'विस्तृत डेटा देखें',
      'Export-ready summaries': 'निर्यात के लिए तैयार सारांश',
      'Camps conducted': 'आयोजित शिविर',
      'Patients registered': 'पंजीकृत मरीज़',
      'Latest monthly outreach': 'नवीनतम मासिक पहुँच',
      'Units distributed': 'वितरित इकाइयाँ',
      'Success rate': 'सफलता दर',
      'Latest reported period': 'नवीनतम रिपोर्ट अवधि',
      'Report controls': 'रिपोर्ट नियंत्रण',
      'Filter report view': 'रिपोर्ट दृश्य फ़िल्टर करें',
      'Choose a period, healthcare center, and reporting focus.':
        'अवधि, स्वास्थ्य केंद्र और रिपोर्ट का विषय चुनें।',
      'Date range': 'तिथि सीमा',
      'Last 7 days': 'पिछले 7 दिन',
      'Last 30 days': 'पिछले 30 दिन',
      'Last 3 months': 'पिछले 3 महीने',
      'This year': 'इस वर्ष',
      'Custom range…': 'कस्टम अवधि…',
      'Healthcare center': 'स्वास्थ्य केंद्र',
      'All centers': 'सभी केंद्र',
      'Report type': 'रिपोर्ट प्रकार',
      'General overview': 'सामान्य अवलोकन',
      'Patient demographics': 'मरीज़ जनसांख्यिकी',
      'Medicine utilization': 'दवा उपयोग',
      'Seven-month view': 'सात महीने का दृश्य',
      'Camp performance & patient outreach': 'शिविर प्रदर्शन और मरीज़ पहुँच',
      'A comparative view of treatments and camps conducted.':
        'उपचार और आयोजित शिविरों का तुलनात्मक दृश्य।',
      'Updated monthly': 'मासिक अपडेट',
      Snapshot: 'संक्षिप्त जानकारी',
      'Latest insights': 'नवीनतम जानकारी',
      'Open medical camps': 'चिकित्सा शिविर खोलें',
      'Monthly breakdown': 'मासिक विवरण',
      'Detailed report data': 'विस्तृत रिपोर्ट डेटा',
      'The same records are used for PDF and CSV exports.':
        'पीडीएफ और सीएसवी निर्यात के लिए यही रिकॉर्ड उपयोग होते हैं।',
      'Export enabled': 'निर्यात सक्षम',
    },
    mr: {
      'Doctor Dashboard': 'डॉक्टर डॅशबोर्ड',
      'Patient Management': 'रुग्ण व्यवस्थापन',
      'Clinical command center': 'क्लिनिकल कमांड सेंटर',
      'Patient records': 'रुग्ण नोंदी',
      'View patients': 'रुग्ण पहा',
      'Start diagnosis': 'निदान सुरू करा',
      'Connected clinical care': 'समन्वित क्लिनिकल सेवा',
      'Every patient signal, one focused view.': 'प्रत्येक रुग्ण संकेत, एका केंद्रित दृश्यात.',
      'Review critical cases': 'गंभीर प्रकरणांचे पुनरावलोकन करा',
      'Secure clinical access': 'सुरक्षित क्लिनिकल प्रवेश',
      'Critical cases': 'गंभीर प्रकरणे',
      'Follow-up care': 'पुढील भेट सेवा',
      'Recent patient activity': 'अलीकडील रुग्ण हालचाल',
      'View all patients': 'सर्व रुग्ण पहा',
      'Quick actions': 'जलद क्रिया',
      'Patient management': 'रुग्ण व्यवस्थापन',
      'New diagnosis': 'नवीन निदान',
      'Write prescription': 'औषधपत्र लिहा',
      'Review & print': 'पुनरावलोकन आणि प्रिंट',
      'Medicine alerts': 'औषध सूचना',
      'Medical camps': 'वैद्यकीय शिबिरे',
      'Open camp monitoring': 'शिबिर निरीक्षण उघडा',
      'Clear filters': 'फिल्टर काढा',
      'Open diagnosis': 'निदान उघडा',
      'Total patients': 'एकूण रुग्ण',
      'Stable records': 'स्थिर नोंदी',
      'Clinical registry': 'क्लिनिकल नोंदणी',
      'Healthy care status': 'स्थिर देखभाल स्थिती',
      'निरोगी care status': 'स्थिर देखभाल स्थिती',
      'Continued care': 'सातत्यपूर्ण देखभाल',
      'Priority review': 'प्राधान्य पुनरावलोकन',
      'Care status': 'देखभाल स्थिती',
      'All statuses': 'सर्व स्थिती',
      'Medical camp': 'वैद्यकीय शिबिर',
      'All camps': 'सर्व शिबिरे',
      'Apply filters': 'फिल्टर लागू करा',
      'Patient list': 'रुग्ण यादी',
      'Live data': 'थेट डेटा',
      'Health score': 'आरोग्य गुण',
      'Latest clinical summary': 'नवीनतम क्लिनिकल सारांश',
      'Diagnosis history': 'निदान इतिहास',
      'Open full diagnosis': 'संपूर्ण निदान उघडा',
      'Current vitals': 'सध्याची जीवनचिन्हे',
      'Print latest': 'नवीनतम प्रिंट करा',
      'Field operations': 'मैदानी कार्यप्रणाली',
      'Live camp monitoring': 'थेट शिबिर निरीक्षण',
      'Refresh data': 'डेटा रीफ्रेश करा',
      'View reports': 'अहवाल पहा',
      'Live camp network': 'थेट शिबिर नेटवर्क',
      'Community care, visible in real time.': 'सामुदायिक सेवा, प्रत्यक्ष वेळेत दृश्यमान.',
      'Track every scheduled and active medical camp, patient outreach, center location, and field status from one connected workspace.':
        'प्रत्येक नियोजित आणि सक्रिय वैद्यकीय शिबिर, रुग्ण सेवा, केंद्राचे ठिकाण आणि मैदानी स्थिती एका कार्यक्षेत्रात पहा.',
      'Explore camp directory': 'शिबिर सूची पहा',
      'Active camps': 'सक्रिय शिबिरे',
      'Scheduled and ongoing': 'नियोजित आणि सुरू',
      'Patients today': 'आजचे रुग्ण',
      'Across ongoing camps': 'सर्व सुरू असलेल्या शिबिरांत',
      'Doctors on duty': 'सेवेवरील डॉक्टर',
      'Estimated field coverage': 'अंदाजित मैदानी व्याप्ती',
      'Critical alerts': 'गंभीर सूचना',
      'Medicine stock attention': 'औषध साठ्याकडे लक्ष आवश्यक',
      'Connected locations': 'जोडलेली ठिकाणे',
      'Camp directory': 'शिबिर सूची',
      'Live database': 'थेट डेटाबेस',
      'No camps found': 'कोणतेही शिबिर सापडले नाही',
      'Register a healthcare center and schedule a camp to see it here.':
        'येथे शिबिर पाहण्यासाठी आरोग्य केंद्र नोंदवा आणि शिबिर नियोजित करा.',
      Start: 'सुरुवात',
      Treated: 'उपचार केले',
      End: 'समाप्ती',
      'View details': 'तपशील पहा',
      'Camp activity': 'शिबिर हालचाल',
      'Camp details': 'शिबिर तपशील',
      'Chief Medical Officer': 'मुख्य वैद्यकीय अधिकारी',
      'Medicines dispatched': 'पाठवलेली औषधे',
      'Patients treated': 'उपचार केलेले रुग्ण',
      'Recent activity feed': 'अलीकडील हालचाली',
      'Live updates': 'थेट अपडेट',
      Close: 'बंद करा',
      'View full analytics': 'संपूर्ण विश्लेषण पहा',
      'Operational intelligence': 'कार्यप्रणाली विश्लेषण',
      'Analytics & Reports': 'विश्लेषण आणि अहवाल',
      'Export PDF': 'पीडीएफ निर्यात करा',
      'Export CSV': 'सीएसव्ही निर्यात करा',
      'Connected outcomes': 'समन्वित परिणाम',
      'Turn camp activity into clearer decisions.': 'शिबिरातील हालचालींमधून अधिक स्पष्ट निर्णय घ्या.',
      'Review patient outreach, camp performance, medicine distribution, and monthly success trends in one focused reporting workspace.':
        'रुग्ण सेवा, शिबिर कामगिरी, औषध वितरण आणि मासिक यशाचे कल एका अहवाल कार्यक्षेत्रात पहा.',
      'Review detailed data': 'सविस्तर डेटा पहा',
      'Export-ready summaries': 'निर्यातीसाठी तयार सारांश',
      'Camps conducted': 'आयोजित शिबिरे',
      'Patients registered': 'नोंदणीकृत रुग्ण',
      'Latest monthly outreach': 'नवीनतम मासिक सेवा',
      'Units distributed': 'वितरित युनिट',
      'Success rate': 'यशाचा दर',
      'Latest reported period': 'नवीनतम अहवाल कालावधी',
      'Report controls': 'अहवाल नियंत्रणे',
      'Filter report view': 'अहवाल दृश्य फिल्टर करा',
      'Choose a period, healthcare center, and reporting focus.':
        'कालावधी, आरोग्य केंद्र आणि अहवालाचा विषय निवडा.',
      'Date range': 'तारीख कालावधी',
      'Last 7 days': 'मागील 7 दिवस',
      'Last 30 days': 'मागील 30 दिवस',
      'Last 3 months': 'मागील 3 महिने',
      'This year': 'हे वर्ष',
      'Custom range…': 'सानुकूल कालावधी…',
      'Healthcare center': 'आरोग्य केंद्र',
      'All centers': 'सर्व केंद्रे',
      'Report type': 'अहवाल प्रकार',
      'General overview': 'सामान्य आढावा',
      'Patient demographics': 'रुग्ण लोकसंख्या माहिती',
      'Medicine utilization': 'औषध वापर',
      'Seven-month view': 'सात महिन्यांचे दृश्य',
      'Camp performance & patient outreach': 'शिबिर कामगिरी आणि रुग्ण सेवा',
      'A comparative view of treatments and camps conducted.':
        'उपचार आणि आयोजित शिबिरांचे तुलनात्मक दृश्य.',
      'Updated monthly': 'दरमहा अपडेट',
      Snapshot: 'संक्षिप्त माहिती',
      'Latest insights': 'नवीनतम माहिती',
      'Open medical camps': 'वैद्यकीय शिबिरे उघडा',
      'Monthly breakdown': 'मासिक तपशील',
      'Detailed report data': 'सविस्तर अहवाल डेटा',
      'The same records are used for PDF and CSV exports.':
        'पीडीएफ आणि सीएसव्ही निर्यातीसाठी याच नोंदी वापरल्या जातात.',
      'Export enabled': 'निर्यात सुरू',
    },
  };
  const translatedNodes = new WeakMap();

  const applyPortalTranslations = (language) => {
    document.querySelectorAll(
      '.portal-page-heading, .portal-hero, .portal-metric, .section-title, .portal-quick-actions, .portal-filter-card, .patient-directory-header, .patient-profile-actions, .patient-health-score, .operations-section, .operations-modal',
    ).forEach((container) => {
      const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT);
      let node;
      while ((node = walker.nextNode())) {
        if (!node.nodeValue?.trim()) continue;
        if (!translatedNodes.has(node)) translatedNodes.set(node, node.nodeValue);
        const source = translatedNodes.get(node);
        const normalized = source.trim().replace(/\s+/g, ' ');
        const translated = language === 'en' ? normalized : translationExtensions[language]?.[normalized];
        if (!translated) continue;
        const leading = source.match(/^\s*/)?.[0] || '';
        const trailing = source.match(/\s*$/)?.[0] || '';
        node.nodeValue = `${leading}${translated}${trailing}`;
      }
    });
  };

  document.addEventListener('hmcm:app-language-changed', (event) => {
    applyPortalTranslations(event.detail?.language || 'en');
  });
  setTimeout(() => applyPortalTranslations(window.hmcmGetAppLanguage?.() || 'en'), 0);

  window.portalNotify = notify;
})();
