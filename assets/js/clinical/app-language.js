(() => {
  const topbar = document.querySelector('.topbar');
  if (!topbar || document.querySelector('.app-language-box')) return;

  const translations = {
    en: {
      'App language': 'App language',
      Dashboard: 'Dashboard',
      'Care management': 'Care management',
      Patients: 'Patients',
      Appointments: 'Appointments',
      Doctors: 'Doctors',
      'Medical Camps': 'Medical Camps',
      Diagnosis: 'Diagnosis',
      Prescriptions: 'Prescriptions',
      'Generate Prescription': 'Generate Prescription',
      Operations: 'Operations',
      'Medicine Inventory': 'Medicine Inventory',
      Reports: 'Reports',
      'Admin Staff': 'Admin Staff',
      Administrator: 'Administrator',
      'Open prescriptions': 'Open prescriptions',
      'Back to diagnosis': 'Back to diagnosis',
      'Connected care journey': 'Connected care journey',
      'Autosave ready': 'Autosave ready',
      Patient: 'Patient',
      Prescription: 'Prescription',
      'Review & Print': 'Review & Print',
      'Patient list': 'Patient list',
      'Select a patient to open their diagnosis detail':
        'Select a patient to open their diagnosis detail',
      'Diagnosis detail': 'Diagnosis detail',
      'Patient selection': 'Patient selection',
      'Search a patient to populate visit details':
        'Search a patient to populate visit details',
      'Patient search': 'Patient search',
      'Patient ID': 'Patient ID',
      'Patient name': 'Patient name',
      Age: 'Age',
      Gender: 'Gender',
      Doctor: 'Doctor',
      Symptoms: 'Symptoms',
      'Disease category': 'Disease category',
      'Provisional diagnosis': 'Provisional diagnosis',
      'Clinical notes': 'Clinical notes',
      'Current vitals': 'Current vitals',
      'Advanced search': 'Advanced search',
      'Save diagnosis': 'Save diagnosis',
      'Save & continue to prescription': 'Save & continue to prescription',
      'Patient summary': 'Patient summary',
      'Current visit': 'Current visit',
      Medicines: 'Medicines',
      'Start typing a medicine name to see suggestions':
        'Start typing a medicine name to see suggestions',
      'Add medicine row': 'Add medicine row',
      'Prescription details': 'Prescription details',
      Advice: 'Advice',
      'Follow-up date': 'Follow-up date',
      Preview: 'Preview',
      'Save prescription': 'Save prescription',
      'Generate & print': 'Generate & print',
      'Prescription history': 'Prescription history',
      'Visit date': 'Visit date',
      Actions: 'Actions',
      'Generate prescription': 'Generate prescription',
      'Prescription ready for review': 'Prescription ready for review',
      Back: 'Back',
      Print: 'Print',
      'Download PDF': 'Download PDF',
      'Email prescription': 'Email prescription',
      'Patient information': 'Patient information',
      'Medicines prescribed': 'Medicines prescribed',
      'Clinical advice': 'Clinical advice',
      'Doctor signature': 'Doctor signature',
      Healthy: 'Healthy',
      'Follow-up': 'Follow-up',
      Critical: 'Critical',
      'Search patient by name, ID, mobile or diagnosis…':
        'Search patient by name, ID, mobile or diagnosis…',
      'Search patient or ID': 'Search patient or ID',
      'Name, ID, or mobile number': 'Name, ID, or mobile number',
      'Language changed': 'Language changed',
    },
    hi: {
      'App language': 'ऐप की भाषा',
      Dashboard: 'डैशबोर्ड',
      'Care management': 'देखभाल प्रबंधन',
      Patients: 'मरीज़',
      Appointments: 'अपॉइंटमेंट',
      Doctors: 'डॉक्टर',
      'Medical Camps': 'चिकित्सा शिविर',
      Diagnosis: 'निदान',
      Prescriptions: 'प्रिस्क्रिप्शन',
      'Generate Prescription': 'प्रिस्क्रिप्शन बनाएँ',
      Operations: 'संचालन',
      'Medicine Inventory': 'दवा भंडार',
      Reports: 'रिपोर्ट',
      'Admin Staff': 'प्रशासनिक स्टाफ',
      Administrator: 'प्रशासक',
      'Open prescriptions': 'प्रिस्क्रिप्शन खोलें',
      'Back to diagnosis': 'निदान पर वापस जाएँ',
      'Connected care journey': 'समन्वित उपचार यात्रा',
      'Autosave ready': 'ऑटोसेव तैयार',
      Patient: 'मरीज़',
      Prescription: 'प्रिस्क्रिप्शन',
      'Review & Print': 'समीक्षा और प्रिंट',
      'Patient list': 'मरीज़ सूची',
      'Select a patient to open their diagnosis detail':
        'निदान विवरण खोलने के लिए मरीज़ चुनें',
      'Diagnosis detail': 'निदान विवरण',
      'Patient selection': 'मरीज़ चयन',
      'Search a patient to populate visit details':
        'विज़िट विवरण भरने के लिए मरीज़ खोजें',
      'Patient search': 'मरीज़ खोज',
      'Patient ID': 'मरीज़ आईडी',
      'Patient name': 'मरीज़ का नाम',
      Age: 'आयु',
      Gender: 'लिंग',
      Doctor: 'डॉक्टर',
      Symptoms: 'लक्षण',
      'Disease category': 'रोग श्रेणी',
      'Provisional diagnosis': 'प्रारंभिक निदान',
      'Clinical notes': 'क्लिनिकल नोट्स',
      'Current vitals': 'वर्तमान जीवन संकेत',
      'Advanced search': 'उन्नत खोज',
      'Save diagnosis': 'निदान सहेजें',
      'Save & continue to prescription': 'सहेजें और प्रिस्क्रिप्शन पर जाएँ',
      'Patient summary': 'मरीज़ सारांश',
      'Current visit': 'वर्तमान विज़िट',
      Medicines: 'दवाइयाँ',
      'Start typing a medicine name to see suggestions':
        'सुझाव देखने के लिए दवा का नाम लिखें',
      'Add medicine row': 'दवा की पंक्ति जोड़ें',
      'Prescription details': 'प्रिस्क्रिप्शन विवरण',
      Advice: 'सलाह',
      'Follow-up date': 'फॉलो-अप तिथि',
      Preview: 'पूर्वावलोकन',
      'Save prescription': 'प्रिस्क्रिप्शन सहेजें',
      'Generate & print': 'बनाएँ और प्रिंट करें',
      'Prescription history': 'प्रिस्क्रिप्शन इतिहास',
      'Visit date': 'विज़िट तिथि',
      Actions: 'कार्रवाई',
      'Generate prescription': 'प्रिस्क्रिप्शन बनाएँ',
      'Prescription ready for review': 'प्रिस्क्रिप्शन समीक्षा के लिए तैयार',
      Back: 'वापस',
      Print: 'प्रिंट',
      'Download PDF': 'पीडीएफ डाउनलोड करें',
      'Email prescription': 'प्रिस्क्रिप्शन ईमेल करें',
      'Patient information': 'मरीज़ की जानकारी',
      'Medicines prescribed': 'निर्धारित दवाइयाँ',
      'Clinical advice': 'चिकित्सकीय सलाह',
      'Doctor signature': 'डॉक्टर के हस्ताक्षर',
      Healthy: 'स्वस्थ',
      'Follow-up': 'फॉलो-अप',
      Critical: 'गंभीर',
      'Search patient by name, ID, mobile or diagnosis…':
        'नाम, आईडी, मोबाइल या निदान से मरीज़ खोजें…',
      'Search patient or ID': 'मरीज़ या आईडी खोजें',
      'Name, ID, or mobile number': 'नाम, आईडी या मोबाइल नंबर',
      'Language changed': 'भाषा बदल दी गई',
    },
    mr: {
      'App language': 'ॲपची भाषा',
      Dashboard: 'डॅशबोर्ड',
      'Care management': 'आरोग्य सेवा व्यवस्थापन',
      Patients: 'रुग्ण',
      Appointments: 'भेटी',
      Doctors: 'डॉक्टर',
      'Medical Camps': 'वैद्यकीय शिबिरे',
      Diagnosis: 'निदान',
      Prescriptions: 'औषधपत्रे',
      'Generate Prescription': 'औषधपत्र तयार करा',
      Operations: 'कार्यप्रणाली',
      'Medicine Inventory': 'औषध साठा',
      Reports: 'अहवाल',
      'Admin Staff': 'प्रशासकीय कर्मचारी',
      Administrator: 'प्रशासक',
      'Open prescriptions': 'औषधपत्रे उघडा',
      'Back to diagnosis': 'निदानाकडे परत जा',
      'Connected care journey': 'समन्वित आरोग्य सेवा प्रवास',
      'Autosave ready': 'स्वयंचलित जतन तयार',
      Patient: 'रुग्ण',
      Prescription: 'औषधपत्र',
      'Review & Print': 'पुनरावलोकन आणि प्रिंट',
      'Patient list': 'रुग्ण यादी',
      'Select a patient to open their diagnosis detail':
        'निदान तपशील उघडण्यासाठी रुग्ण निवडा',
      'Diagnosis detail': 'निदान तपशील',
      'Patient selection': 'रुग्ण निवड',
      'Search a patient to populate visit details':
        'भेटीचा तपशील भरण्यासाठी रुग्ण शोधा',
      'Patient search': 'रुग्ण शोध',
      'Patient ID': 'रुग्ण आयडी',
      'Patient name': 'रुग्णाचे नाव',
      Age: 'वय',
      Gender: 'लिंग',
      Doctor: 'डॉक्टर',
      Symptoms: 'लक्षणे',
      'Disease category': 'रोग श्रेणी',
      'Provisional diagnosis': 'प्राथमिक निदान',
      'Clinical notes': 'क्लिनिकल नोंदी',
      'Current vitals': 'सध्याची जीवनचिन्हे',
      'Advanced search': 'प्रगत शोध',
      'Save diagnosis': 'निदान जतन करा',
      'Save & continue to prescription': 'जतन करा आणि औषधपत्राकडे जा',
      'Patient summary': 'रुग्ण सारांश',
      'Current visit': 'सध्याची भेट',
      Medicines: 'औषधे',
      'Start typing a medicine name to see suggestions':
        'सूचना पाहण्यासाठी औषधाचे नाव लिहा',
      'Add medicine row': 'औषधाची ओळ जोडा',
      'Prescription details': 'औषधपत्र तपशील',
      Advice: 'सल्ला',
      'Follow-up date': 'पुढील भेटीची तारीख',
      Preview: 'पूर्वावलोकन',
      'Save prescription': 'औषधपत्र जतन करा',
      'Generate & print': 'तयार करा आणि प्रिंट करा',
      'Prescription history': 'औषधपत्र इतिहास',
      'Visit date': 'भेटीची तारीख',
      Actions: 'क्रिया',
      'Generate prescription': 'औषधपत्र तयार करा',
      'Prescription ready for review': 'औषधपत्र पुनरावलोकनासाठी तयार',
      Back: 'मागे',
      Print: 'प्रिंट',
      'Download PDF': 'पीडीएफ डाउनलोड करा',
      'Email prescription': 'औषधपत्र ईमेल करा',
      'Patient information': 'रुग्णाची माहिती',
      'Medicines prescribed': 'लिहून दिलेली औषधे',
      'Clinical advice': 'वैद्यकीय सल्ला',
      'Doctor signature': 'डॉक्टरांची स्वाक्षरी',
      Healthy: 'निरोगी',
      'Follow-up': 'पुढील भेट',
      Critical: 'गंभीर',
      'Search patient by name, ID, mobile or diagnosis…':
        'नाव, आयडी, मोबाइल किंवा निदानाने रुग्ण शोधा…',
      'Search patient or ID': 'रुग्ण किंवा आयडी शोधा',
      'Name, ID, or mobile number': 'नाव, आयडी किंवा मोबाइल क्रमांक',
      'Language changed': 'भाषा बदलली',
    },
  };

  const extendedTranslations = {
    hi: {
      'Application language': 'एप्लिकेशन की भाषा',
      'Search patients, doctors, or records…': 'मरीज़, डॉक्टर या रिकॉर्ड खोजें…',
      'Search patients': 'मरीज़ खोजें',
      'Patient search results': 'मरीज़ खोज परिणाम',
      'Search patient list': 'मरीज़ सूची खोजें',
      'Open navigation': 'नेविगेशन खोलें',
      'Close navigation': 'नेविगेशन बंद करें',
      'Switch to normal theme': 'सामान्य थीम पर जाएँ',
      'Switch to dark theme': 'डार्क थीम पर जाएँ',
      'Use normal theme': 'सामान्य थीम उपयोग करें',
      'Use dark theme': 'डार्क थीम उपयोग करें',
      Normal: 'सामान्य',
      Dark: 'डार्क',
      'Mute interface sounds': 'इंटरफ़ेस ध्वनियाँ बंद करें',
      'Enable interface sounds': 'इंटरफ़ेस ध्वनियाँ चालू करें',
      'Interface sounds enabled': 'इंटरफ़ेस ध्वनियाँ चालू हैं',
      'Interface sounds muted': 'इंटरफ़ेस ध्वनियाँ बंद हैं',
      'Patient care workflow': 'मरीज़ देखभाल कार्यप्रवाह',
      Selected: 'चयनित',
      'Clinical review': 'क्लिनिकल समीक्षा',
      'Treatment plan': 'उपचार योजना',
      'Final document': 'अंतिम दस्तावेज़',
      'This session': 'यह सत्र',
      'Draft saved': 'ड्राफ्ट सहेजा गया',
      'Draft restored': 'ड्राफ्ट पुनर्स्थापित',
      'Medicines restored': 'दवाइयाँ पुनर्स्थापित',
      'Saving…': 'सहेजा जा रहा है…',
      'Please wait': 'कृपया प्रतीक्षा करें',
      'Clinical intelligence': 'क्लिनिकल इंटेलिजेंस',
      'Connected care, clearer decisions': 'समन्वित देखभाल, अधिक स्पष्ट निर्णय',
      'Review patient context, vitals, history, and clinical guidance in one focused workspace.':
        'एक ही कार्यक्षेत्र में मरीज़ का संदर्भ, जीवन संकेत, इतिहास और क्लिनिकल मार्गदर्शन देखें।',
      'Healthcare overview': 'स्वास्थ्य सेवा अवलोकन',
      'Live patient signals': 'लाइव मरीज़ संकेत',
      'Clinical insights arriving in real time': 'क्लिनिकल जानकारी रियल टाइम में',
      'Select a signal to explore': 'विवरण के लिए संकेत चुनें',
      'Heart rhythm': 'हृदय गति',
      'Pulse · Normal': 'नाड़ी · सामान्य',
      'A steady double-beat animation mirrors the current pulse reading.':
        'स्थिर दोहरी धड़कन का एनीमेशन वर्तमान नाड़ी को दर्शाता है।',
      Temperature: 'तापमान',
      'Slightly elevated': 'थोड़ा बढ़ा हुआ',
      'Temperature movement rises gently to highlight a value needing attention.':
        'तापमान की गति ध्यान देने योग्य मान को सहज रूप से दिखाती है।',
      'Blood pressure': 'रक्तचाप',
      'Within range': 'सामान्य सीमा में',
      'The fluid motion represents balanced systolic and diastolic pressure.':
        'तरल गति संतुलित सिस्टोलिक और डायस्टोलिक दबाव दर्शाती है।',
      'Care direction': 'देखभाल दिशा',
      'Plan ready': 'योजना तैयार',
      'Doctor review': 'डॉक्टर समीक्षा',
      'The stethoscope settles last, connecting vitals to the diagnosis workflow.':
        'स्टेथोस्कोप जीवन संकेतों को निदान कार्यप्रवाह से जोड़ता है।',
      'Prescription intelligence': 'प्रिस्क्रिप्शन इंटेलिजेंस',
      'Every medicine checked before it moves': 'आगे बढ़ने से पहले हर दवा की जाँच',
      'Safety scan': 'सुरक्षा जाँच',
      Protected: 'सुरक्षित',
      'Allergy aware': 'एलर्जी की जानकारी सहित',
      'The shield sends two safety waves while allergy and interaction checks run.':
        'एलर्जी और दवा पारस्परिक क्रिया की जाँच के दौरान सुरक्षा संकेत सक्रिय रहते हैं।',
      'Live prescription': 'लाइव प्रिस्क्रिप्शन',
      'The capsule rotates as medicine rows are added or removed below.':
        'दवा की पंक्तियाँ जोड़ने या हटाने पर कैप्सूल संकेत बदलता है।',
      Inventory: 'भंडार',
      'Stock connected': 'स्टॉक से जुड़ा',
      'The inventory stack lifts to show medicine availability at a glance.':
        'भंडार संकेत एक नज़र में दवा की उपलब्धता दिखाता है।',
      'Care continues': 'देखभाल जारी',
      'The calendar flips forward to keep the patient journey connected.':
        'कैलेंडर आगे की देखभाल को मरीज़ यात्रा से जोड़ता है।',
      'Select a patient before saving.': 'सहेजने से पहले मरीज़ चुनें।',
      Select: 'चुनें',
      'Doctor is required.': 'डॉक्टर चुनना आवश्यक है।',
      Camp: 'शिविर',
      'Walk-in / OPD': 'वॉक-इन / ओपीडी',
      'Community Health Check-up': 'सामुदायिक स्वास्थ्य जाँच',
      'Visit date is required.': 'विज़िट तिथि आवश्यक है।',
      'Clinical information': 'क्लिनिकल जानकारी',
      'Capture findings for this consultation': 'इस परामर्श के निष्कर्ष दर्ज करें',
      'Chief complaint': 'मुख्य शिकायत',
      'Clinical findings': 'क्लिनिकल निष्कर्ष',
      'Infectious disease': 'संक्रामक रोग',
      Respiratory: 'श्वसन संबंधी',
      Gastrointestinal: 'पाचन संबंधी',
      'General medicine': 'सामान्य चिकित्सा',
      'Symptoms are required.': 'लक्षण दर्ज करना आवश्यक है।',
      'Diagnosis is required.': 'निदान दर्ज करना आवश्यक है।',
      Severity: 'गंभीरता',
      Mild: 'हल्का',
      Moderate: 'मध्यम',
      Severe: 'गंभीर',
      'Vitals & treatment recommendation': 'जीवन संकेत और उपचार सुझाव',
      Pulse: 'नाड़ी',
      'Respiratory rate': 'श्वसन दर',
      Height: 'ऊँचाई',
      Weight: 'वज़न',
      'Auto calculated': 'स्वतः गणना',
      'Treatment plan': 'उपचार योजना',
      Reset: 'रीसेट',
      'Diagnosis history': 'निदान इतिहास',
      'Prescription status': 'प्रिस्क्रिप्शन स्थिति',
      Prescribed: 'दवा लिखी गई',
      Pending: 'लंबित',
      View: 'देखें',
      Edit: 'संपादित करें',
      Download: 'डाउनलोड',
      Prescribe: 'दवा लिखें',
      'Age / Gender': 'आयु / लिंग',
      'Assigned doctor': 'नियुक्त डॉक्टर',
      'Latest diagnosis': 'नवीनतम निदान',
      Status: 'स्थिति',
      'Attending doctor': 'उपचार करने वाले डॉक्टर',
      "Today's patients": 'आज के मरीज़',
      "Today's prescriptions": 'आज के प्रिस्क्रिप्शन',
      'Pending follow-ups': 'लंबित फॉलो-अप',
      'Critical cases': 'गंभीर मामले',
      'Medicine alerts': 'दवा अलर्ट',
      Mobile: 'मोबाइल',
      Emergency: 'आपातकालीन संपर्क',
      'Last visit': 'पिछली विज़िट',
      Allergy: 'एलर्जी',
      Chronic: 'दीर्घकालिक स्थिति',
      'None reported': 'कोई जानकारी नहीं',
      'Health score': 'स्वास्थ्य स्कोर',
      'Urgent clinical review and close monitoring required.':
        'तत्काल क्लिनिकल समीक्षा और निकट निगरानी आवश्यक है।',
      'Active condition requires scheduled review and monitoring.':
        'सक्रिय स्थिति के लिए निर्धारित समीक्षा और निगरानी आवश्यक है।',
      'Vitals and current risk indicators are within the expected range.':
        'जीवन संकेत और वर्तमान जोखिम संकेतक अपेक्षित सीमा में हैं।',
      Normal: 'सामान्य',
      Elevated: 'बढ़ा हुआ',
      Respiration: 'श्वसन',
      Captured: 'दर्ज किया गया',
      'AI clinical suggestions': 'एआई क्लिनिकल सुझाव',
      'UI demo': 'यूआई डेमो',
      'Clinical support only — confirm with assessment':
        'केवल क्लिनिकल सहायता — जाँच द्वारा पुष्टि करें',
      'Potential clinical direction': 'संभावित क्लिनिकल दिशा',
      'POSSIBLE CONDITIONS': 'संभावित स्थितियाँ',
      'SUGGESTED TESTS': 'सुझाए गए परीक्षण',
      'SUGGESTED MEDICINES': 'सुझाई गई दवाइयाँ',
      'Clinical timeline': 'क्लिनिकल समयरेखा',
      'Previous visits and care events': 'पिछली विज़िट और देखभाल घटनाएँ',
      'Diagnosis saved successfully': 'निदान सफलतापूर्वक सहेजा गया',
      'Diagnosis saved successfully.': 'निदान सफलतापूर्वक सहेजा गया।',
      Patients: 'मरीज़',
      '↑ ↓ Navigate': '↑ ↓ नेविगेट करें',
      'Enter to select · Esc to close': 'चुनने के लिए Enter · बंद करने के लिए Esc',
      'No patient found. Try a name, patient ID, mobile number, diagnosis, doctor, or camp.':
        'कोई मरीज़ नहीं मिला। नाम, आईडी, मोबाइल, निदान, डॉक्टर या शिविर से खोजें।',
      'Current visit': 'वर्तमान विज़िट',
      'Medicine name': 'दवा का नाम',
      Strength: 'क्षमता',
      Dosage: 'खुराक',
      Frequency: 'आवृत्ति',
      Duration: 'अवधि',
      Route: 'मार्ग',
      Instructions: 'निर्देश',
      Action: 'कार्रवाई',
      'Additional instructions': 'अतिरिक्त निर्देश',
      'General instructions': 'सामान्य निर्देश',
      'Diet advice': 'आहार संबंधी सलाह',
      'Next follow-up date': 'अगली फॉलो-अप तिथि',
      'Previous prescriptions': 'पिछले प्रिस्क्रिप्शन',
      Date: 'तिथि',
      Duplicate: 'प्रतिलिपि बनाएँ',
      'SwasthyaSetu Clinical Centre': 'स्वास्थ्यसेतु क्लिनिकल केंद्र',
      'Allergy alert': 'एलर्जी अलर्ट',
      'Patient has a Penicillin allergy.': 'मरीज़ को पेनिसिलिन से एलर्जी है।',
      'Interaction check': 'दवा पारस्परिक क्रिया जाँच',
      'No major interaction detected in this demo.': 'इस डेमो में कोई गंभीर पारस्परिक क्रिया नहीं मिली।',
      'Follow-up in': 'फॉलो-अप',
      'Prescription template': 'प्रिस्क्रिप्शन टेम्पलेट',
      'General Fever': 'सामान्य बुखार',
      Diabetes: 'मधुमेह',
      Hypertension: 'उच्च रक्तचाप',
      'Cold & Cough': 'सर्दी और खाँसी',
      Typhoid: 'टाइफाइड',
      'Medicine is required.': 'दवा चुनना आवश्यक है।',
      'Checking inventory…': 'भंडार जाँचा जा रहा है…',
      'Not linked to inventory': 'भंडार से जुड़ा नहीं है',
      'In stock': 'स्टॉक में',
      'Low stock': 'कम स्टॉक',
      'Before Food': 'भोजन से पहले',
      'After Food': 'भोजन के बाद',
      Morning: 'सुबह',
      Afternoon: 'दोपहर',
      Night: 'रात',
      Oral: 'मौखिक',
      Topical: 'त्वचा पर',
      Injection: 'इंजेक्शन',
      Inhalation: 'इनहेलेशन',
      'With water': 'पानी के साथ',
      'As directed': 'निर्देशानुसार',
      'Remove medicine': 'दवा हटाएँ',
      'Prescription saved': 'प्रिस्क्रिप्शन सहेजा गया',
      'Prescription saved successfully.': 'प्रिस्क्रिप्शन सफलतापूर्वक सहेजा गया।',
      'The prescription is ready to generate and print.': 'प्रिस्क्रिप्शन बनाने और प्रिंट करने के लिए तैयार है।',
      Continue: 'जारी रखें',
      'Doctor information': 'डॉक्टर की जानकारी',
      'Diagnosis summary': 'निदान सारांश',
      PRESCRIPTION: 'प्रिस्क्रिप्शन',
      Medicine: 'दवा',
      'Dosage & frequency': 'खुराक और आवृत्ति',
      'Instructions & advice': 'निर्देश और सलाह',
      'QR Code': 'क्यूआर कोड',
      Placeholder: 'प्लेसहोल्डर',
      'Prescription generated': 'प्रिस्क्रिप्शन तैयार हुआ',
      'The printable prescription is ready.': 'प्रिंट करने योग्य प्रिस्क्रिप्शन तैयार है।',
      'Email workflow is ready for backend integration.': 'ईमेल कार्यप्रवाह बैकएंड एकीकरण के लिए तैयार है।',
      'No diagnosis recorded': 'कोई निदान दर्ज नहीं है',
      'No symptoms recorded': 'कोई लक्षण दर्ज नहीं हैं',
      'No known medicine allergy recorded.': 'दवा से कोई ज्ञात एलर्जी दर्ज नहीं है।',
      'No previous diagnoses found.': 'कोई पिछला निदान नहीं मिला।',
      'No previous prescriptions found.': 'कोई पिछला प्रिस्क्रिप्शन नहीं मिला।',
      Male: 'पुरुष',
      Female: 'महिला',
      'Blood Group': 'रक्त समूह',
      Day: 'दिन',
      Days: 'दिन',
      item: 'दवा',
      items: 'दवाइयाँ',
      ready: 'उपलब्ध',
      result: 'परिणाम',
      results: 'परिणाम',
      'General Medicine': 'सामान्य चिकित्सा',
      'Supportive treatment recommended. Mild severity; no respiratory distress.':
        'सहायक उपचार की सलाह दी गई है। गंभीरता हल्की है; श्वसन संबंधी परेशानी नहीं है।',
      'Take medicines as directed and complete the course.':
        'निर्देशानुसार दवाइयाँ लें और पूरा कोर्स करें।',
      'Drink plenty of fluids and have light, nutritious meals.':
        'पर्याप्त तरल लें और हल्का, पौष्टिक भोजन करें।',
      'Drink plenty of fluids, have light nutritious meals, and rest.':
        'पर्याप्त तरल लें, हल्का पौष्टिक भोजन करें और आराम करें।',
      'After lunch': 'दोपहर के भोजन के बाद',
      'As needed for hydration': 'हाइड्रेशन के लिए आवश्यकतानुसार',
      'Stable vitals and no active risk flags': 'जीवन संकेत स्थिर हैं और कोई सक्रिय जोखिम संकेत नहीं है',
      'SwasthyaSetu healthcare management': 'स्वास्थ्यसेतु स्वास्थ्य सेवा प्रबंधन',
      'Open visit details': 'विज़िट विवरण खोलें',
      'Visit detail selected. Use View or Print to continue.':
        'विज़िट विवरण चुना गया। आगे बढ़ने के लिए देखें या प्रिंट करें।',
      'Community to care': 'समुदाय से देखभाल तक',
      'SwasthyaSetu in motion': 'स्वास्थ्यसेतु की सक्रिय यात्रा',
      'A connected journey from community to care.': 'समुदाय से देखभाल तक एक समन्वित यात्रा।',
      'See how medical camps connect patients, health workers, doctors, prescriptions, and follow-up care through one coordinated experience.':
        'देखें कि चिकित्सा शिविर मरीज़ों, स्वास्थ्य कर्मियों, डॉक्टरों, प्रिस्क्रिप्शन और फॉलो-अप देखभाल को कैसे जोड़ते हैं।',
      'Discover nearby medical camps': 'नज़दीकी चिकित्सा शिविर खोजें',
      'Connect with trusted professionals': 'विश्वसनीय स्वास्थ्य विशेषज्ञों से जुड़ें',
      'Continue care beyond the camp': 'शिविर के बाद भी देखभाल जारी रखें',
      'Pause healthcare story': 'स्वास्थ्य सेवा कहानी रोकें',
      'Play healthcare story': 'स्वास्थ्य सेवा कहानी चलाएँ',
      'Critical care': 'गंभीर देखभाल',
      Stable: 'स्थिर',
      'Needs follow-up': 'फॉलो-अप आवश्यक',
      'BP · Normal': 'रक्तचाप · सामान्य',
      'Temperature · Elevated': 'तापमान · बढ़ा हुआ',
      'SpO₂ · Normal': 'SpO₂ · सामान्य',
      'Respiration · Normal': 'श्वसन · सामान्य',
      'BMI · Healthy': 'बीएमआई · स्वस्थ',
      'Prescription not found.': 'प्रिस्क्रिप्शन नहीं मिला।',
      'Patient not found.': 'मरीज़ नहीं मिला।',
      'Patient data could not be loaded.': 'मरीज़ का डेटा लोड नहीं हो सका।',
      'Diagnosis could not be saved.': 'निदान सहेजा नहीं जा सका।',
      'Prescription could not be saved.': 'प्रिस्क्रिप्शन सहेजा नहीं जा सका।',
      'Select a patient with a diagnosis before saving a prescription.':
        'प्रिस्क्रिप्शन सहेजने से पहले निदान वाला मरीज़ चुनें।',
    },
    mr: {
      'Application language': 'ॲप्लिकेशनची भाषा',
      'Search patients, doctors, or records…': 'रुग्ण, डॉक्टर किंवा नोंदी शोधा…',
      'Search patients': 'रुग्ण शोधा',
      'Patient search results': 'रुग्ण शोध परिणाम',
      'Search patient list': 'रुग्ण यादी शोधा',
      'Open navigation': 'नेव्हिगेशन उघडा',
      'Close navigation': 'नेव्हिगेशन बंद करा',
      'Switch to normal theme': 'सामान्य थीम वापरा',
      'Switch to dark theme': 'डार्क थीम वापरा',
      'Use normal theme': 'सामान्य थीम वापरा',
      'Use dark theme': 'डार्क थीम वापरा',
      Normal: 'सामान्य',
      Dark: 'डार्क',
      'Mute interface sounds': 'इंटरफेसचे आवाज बंद करा',
      'Enable interface sounds': 'इंटरफेसचे आवाज सुरू करा',
      'Interface sounds enabled': 'इंटरफेसचे आवाज सुरू आहेत',
      'Interface sounds muted': 'इंटरफेसचे आवाज बंद आहेत',
      'Patient care workflow': 'रुग्ण सेवा कार्यप्रवाह',
      Selected: 'निवडलेले',
      'Clinical review': 'क्लिनिकल पुनरावलोकन',
      'Treatment plan': 'उपचार योजना',
      'Final document': 'अंतिम दस्तऐवज',
      'This session': 'हे सत्र',
      'Draft saved': 'मसुदा जतन केला',
      'Draft restored': 'मसुदा पुनर्स्थापित केला',
      'Medicines restored': 'औषधे पुनर्स्थापित केली',
      'Saving…': 'जतन करत आहे…',
      'Please wait': 'कृपया थांबा',
      'Clinical intelligence': 'क्लिनिकल इंटेलिजन्स',
      'Connected care, clearer decisions': 'समन्वित सेवा, अधिक स्पष्ट निर्णय',
      'Review patient context, vitals, history, and clinical guidance in one focused workspace.':
        'एकाच कार्यक्षेत्रात रुग्ण संदर्भ, जीवनचिन्हे, इतिहास आणि क्लिनिकल मार्गदर्शन पहा.',
      'Healthcare overview': 'आरोग्य सेवा आढावा',
      'Live patient signals': 'थेट रुग्ण संकेत',
      'Clinical insights arriving in real time': 'क्लिनिकल माहिती प्रत्यक्ष वेळेत',
      'Select a signal to explore': 'तपशीलासाठी संकेत निवडा',
      'Heart rhythm': 'हृदयाची लय',
      'Pulse · Normal': 'नाडी · सामान्य',
      'A steady double-beat animation mirrors the current pulse reading.':
        'स्थिर दुहेरी ठोक्याचे ॲनिमेशन सध्याची नाडी दर्शवते.',
      Temperature: 'तापमान',
      'Slightly elevated': 'किंचित वाढलेले',
      'Temperature movement rises gently to highlight a value needing attention.':
        'लक्ष देण्याची गरज असलेले तापमान सहजपणे ठळक केले जाते.',
      'Blood pressure': 'रक्तदाब',
      'Within range': 'मर्यादेत',
      'The fluid motion represents balanced systolic and diastolic pressure.':
        'ही हालचाल संतुलित सिस्टोलिक आणि डायस्टोलिक दाब दर्शवते.',
      'Care direction': 'सेवेची दिशा',
      'Plan ready': 'योजना तयार',
      'Doctor review': 'डॉक्टर पुनरावलोकन',
      'The stethoscope settles last, connecting vitals to the diagnosis workflow.':
        'स्टेथोस्कोप जीवनचिन्हांना निदान कार्यप्रवाहाशी जोडतो.',
      'Prescription intelligence': 'औषधपत्र इंटेलिजन्स',
      'Every medicine checked before it moves': 'पुढे जाण्यापूर्वी प्रत्येक औषधाची तपासणी',
      'Safety scan': 'सुरक्षा तपासणी',
      Protected: 'सुरक्षित',
      'Allergy aware': 'ॲलर्जीची माहिती समाविष्ट',
      'The shield sends two safety waves while allergy and interaction checks run.':
        'ॲलर्जी आणि औषध परस्परसंवाद तपासताना सुरक्षा संकेत सक्रिय राहतात.',
      'Live prescription': 'थेट औषधपत्र',
      'The capsule rotates as medicine rows are added or removed below.':
        'औषधांच्या ओळी जोडल्या किंवा काढल्या की कॅप्सूल संकेत बदलतो.',
      Inventory: 'साठा',
      'Stock connected': 'साठ्याशी जोडलेले',
      'The inventory stack lifts to show medicine availability at a glance.':
        'साठा संकेत एका नजरेत औषध उपलब्धता दाखवतो.',
      'Care continues': 'सेवा सुरू राहते',
      'The calendar flips forward to keep the patient journey connected.':
        'कॅलेंडर पुढील सेवेला रुग्ण प्रवासाशी जोडते.',
      'Select a patient before saving.': 'जतन करण्यापूर्वी रुग्ण निवडा.',
      Select: 'निवडा',
      'Doctor is required.': 'डॉक्टर निवडणे आवश्यक आहे.',
      Camp: 'शिबिर',
      'Walk-in / OPD': 'वॉक-इन / ओपीडी',
      'Community Health Check-up': 'सामुदायिक आरोग्य तपासणी',
      'Visit date is required.': 'भेटीची तारीख आवश्यक आहे.',
      'Clinical information': 'क्लिनिकल माहिती',
      'Capture findings for this consultation': 'या सल्लामसलतीचे निष्कर्ष नोंदवा',
      'Chief complaint': 'मुख्य तक्रार',
      'Clinical findings': 'क्लिनिकल निष्कर्ष',
      'Infectious disease': 'संसर्गजन्य रोग',
      Respiratory: 'श्वसनविषयक',
      Gastrointestinal: 'पचनविषयक',
      'General medicine': 'सामान्य औषधोपचार',
      'Symptoms are required.': 'लक्षणे नोंदवणे आवश्यक आहे.',
      'Diagnosis is required.': 'निदान नोंदवणे आवश्यक आहे.',
      Severity: 'तीव्रता',
      Mild: 'सौम्य',
      Moderate: 'मध्यम',
      Severe: 'तीव्र',
      'Vitals & treatment recommendation': 'जीवनचिन्हे आणि उपचार शिफारस',
      Pulse: 'नाडी',
      'Respiratory rate': 'श्वसन दर',
      Height: 'उंची',
      Weight: 'वजन',
      'Auto calculated': 'स्वयंचलित गणना',
      'Treatment plan': 'उपचार योजना',
      Reset: 'रीसेट',
      'Diagnosis history': 'निदान इतिहास',
      'Prescription status': 'औषधपत्र स्थिती',
      Prescribed: 'औषधे लिहून दिली',
      Pending: 'प्रलंबित',
      View: 'पहा',
      Edit: 'संपादित करा',
      Download: 'डाउनलोड',
      Prescribe: 'औषधे लिहा',
      'Age / Gender': 'वय / लिंग',
      'Assigned doctor': 'नियुक्त डॉक्टर',
      'Latest diagnosis': 'नवीनतम निदान',
      Status: 'स्थिती',
      'Attending doctor': 'उपचार करणारे डॉक्टर',
      "Today's patients": 'आजचे रुग्ण',
      "Today's prescriptions": 'आजची औषधपत्रे',
      'Pending follow-ups': 'प्रलंबित पुढील भेटी',
      'Critical cases': 'गंभीर प्रकरणे',
      'Medicine alerts': 'औषध सूचना',
      Mobile: 'मोबाइल',
      Emergency: 'आपत्कालीन संपर्क',
      'Last visit': 'मागील भेट',
      Allergy: 'ॲलर्जी',
      Chronic: 'दीर्घकालीन स्थिती',
      'None reported': 'काही नोंद नाही',
      'Health score': 'आरोग्य गुण',
      'Urgent clinical review and close monitoring required.':
        'तातडीचे क्लिनिकल पुनरावलोकन आणि बारकाईने निरीक्षण आवश्यक आहे.',
      'Active condition requires scheduled review and monitoring.':
        'सक्रिय स्थितीसाठी नियोजित पुनरावलोकन आणि निरीक्षण आवश्यक आहे.',
      'Vitals and current risk indicators are within the expected range.':
        'जीवनचिन्हे आणि सध्याचे जोखीम संकेत अपेक्षित मर्यादेत आहेत.',
      Elevated: 'वाढलेले',
      Respiration: 'श्वसन',
      Captured: 'नोंदवले',
      'AI clinical suggestions': 'एआय क्लिनिकल सूचना',
      'UI demo': 'यूआय डेमो',
      'Clinical support only — confirm with assessment':
        'फक्त क्लिनिकल सहाय्य — तपासणीद्वारे खात्री करा',
      'Potential clinical direction': 'संभाव्य क्लिनिकल दिशा',
      'POSSIBLE CONDITIONS': 'संभाव्य स्थिती',
      'SUGGESTED TESTS': 'सुचवलेल्या तपासण्या',
      'SUGGESTED MEDICINES': 'सुचवलेली औषधे',
      'Clinical timeline': 'क्लिनिकल कालरेषा',
      'Previous visits and care events': 'मागील भेटी आणि सेवा घटना',
      'Diagnosis saved successfully': 'निदान यशस्वीपणे जतन झाले',
      'Diagnosis saved successfully.': 'निदान यशस्वीपणे जतन झाले.',
      Patients: 'रुग्ण',
      '↑ ↓ Navigate': '↑ ↓ नेव्हिगेट करा',
      'Enter to select · Esc to close': 'निवडण्यासाठी Enter · बंद करण्यासाठी Esc',
      'No patient found. Try a name, patient ID, mobile number, diagnosis, doctor, or camp.':
        'रुग्ण सापडला नाही. नाव, आयडी, मोबाइल, निदान, डॉक्टर किंवा शिबिराने शोधा.',
      'Current visit': 'सध्याची भेट',
      'Medicine name': 'औषधाचे नाव',
      Strength: 'क्षमता',
      Dosage: 'मात्रा',
      Frequency: 'वारंवारता',
      Duration: 'कालावधी',
      Route: 'देण्याची पद्धत',
      Instructions: 'सूचना',
      Action: 'क्रिया',
      'Additional instructions': 'अतिरिक्त सूचना',
      'General instructions': 'सामान्य सूचना',
      'Diet advice': 'आहार सल्ला',
      'Next follow-up date': 'पुढील भेटीची तारीख',
      'Previous prescriptions': 'मागील औषधपत्रे',
      Date: 'तारीख',
      Duplicate: 'प्रत तयार करा',
      'SwasthyaSetu Clinical Centre': 'स्वास्थ्यसेतू क्लिनिकल केंद्र',
      'Allergy alert': 'ॲलर्जी सूचना',
      'Patient has a Penicillin allergy.': 'रुग्णाला पेनिसिलिनची ॲलर्जी आहे.',
      'Interaction check': 'औषध परस्परसंवाद तपासणी',
      'No major interaction detected in this demo.': 'या डेमोमध्ये गंभीर परस्परसंवाद आढळला नाही.',
      'Follow-up in': 'पुढील भेट',
      'Prescription template': 'औषधपत्र नमुना',
      'General Fever': 'सामान्य ताप',
      Diabetes: 'मधुमेह',
      Hypertension: 'उच्च रक्तदाब',
      'Cold & Cough': 'सर्दी आणि खोकला',
      Typhoid: 'टायफॉइड',
      'Medicine is required.': 'औषध निवडणे आवश्यक आहे.',
      'Checking inventory…': 'साठा तपासत आहे…',
      'Not linked to inventory': 'साठ्याशी जोडलेले नाही',
      'In stock': 'साठ्यात उपलब्ध',
      'Low stock': 'कमी साठा',
      'Before Food': 'जेवणापूर्वी',
      'After Food': 'जेवणानंतर',
      Morning: 'सकाळ',
      Afternoon: 'दुपार',
      Night: 'रात्र',
      Oral: 'तोंडावाटे',
      Topical: 'त्वचेवर',
      Injection: 'इंजेक्शन',
      Inhalation: 'इनहेलेशन',
      'With water': 'पाण्यासोबत',
      'As directed': 'निर्देशानुसार',
      'Remove medicine': 'औषध काढा',
      'Prescription saved': 'औषधपत्र जतन झाले',
      'Prescription saved successfully.': 'औषधपत्र यशस्वीपणे जतन झाले.',
      'The prescription is ready to generate and print.': 'औषधपत्र तयार करून प्रिंट करण्यासाठी सज्ज आहे.',
      Continue: 'पुढे जा',
      'Doctor information': 'डॉक्टरांची माहिती',
      'Diagnosis summary': 'निदान सारांश',
      PRESCRIPTION: 'औषधपत्र',
      Medicine: 'औषध',
      'Dosage & frequency': 'मात्रा आणि वारंवारता',
      'Instructions & advice': 'सूचना आणि सल्ला',
      'QR Code': 'क्यूआर कोड',
      Placeholder: 'जागा राखीव',
      'Prescription generated': 'औषधपत्र तयार झाले',
      'The printable prescription is ready.': 'प्रिंट करण्यायोग्य औषधपत्र तयार आहे.',
      'Email workflow is ready for backend integration.': 'ईमेल कार्यप्रवाह बॅकएंड एकीकरणासाठी तयार आहे.',
      'No diagnosis recorded': 'निदानाची नोंद नाही',
      'No symptoms recorded': 'लक्षणांची नोंद नाही',
      'No known medicine allergy recorded.': 'औषधांची ज्ञात ॲलर्जी नोंदवलेली नाही.',
      'No previous diagnoses found.': 'मागील निदान सापडले नाही.',
      'No previous prescriptions found.': 'मागील औषधपत्रे सापडली नाहीत.',
      Male: 'पुरुष',
      Female: 'महिला',
      'Blood Group': 'रक्तगट',
      Day: 'दिवस',
      Days: 'दिवस',
      item: 'औषध',
      items: 'औषधे',
      ready: 'उपलब्ध',
      result: 'निकाल',
      results: 'निकाल',
      'General Medicine': 'सामान्य औषधोपचार',
      'Supportive treatment recommended. Mild severity; no respiratory distress.':
        'सहाय्यक उपचाराची शिफारस केली आहे. तीव्रता सौम्य आहे; श्वसनाचा त्रास नाही.',
      'Take medicines as directed and complete the course.':
        'निर्देशानुसार औषधे घ्या आणि पूर्ण उपचारक्रम करा.',
      'Drink plenty of fluids and have light, nutritious meals.':
        'भरपूर द्रव घ्या आणि हलका, पौष्टिक आहार घ्या.',
      'Drink plenty of fluids, have light nutritious meals, and rest.':
        'भरपूर द्रव घ्या, हलका पौष्टिक आहार घ्या आणि विश्रांती करा.',
      'After lunch': 'दुपारच्या जेवणानंतर',
      'As needed for hydration': 'शरीरातील पाणी टिकवण्यासाठी आवश्यकतेनुसार',
      'Stable vitals and no active risk flags': 'जीवनचिन्हे स्थिर आहेत आणि सक्रिय जोखीम संकेत नाहीत',
      'SwasthyaSetu healthcare management': 'स्वास्थ्यसेतू आरोग्य सेवा व्यवस्थापन',
      'Open visit details': 'भेटीचा तपशील उघडा',
      'Visit detail selected. Use View or Print to continue.':
        'भेटीचा तपशील निवडला. पुढे जाण्यासाठी पहा किंवा प्रिंट करा.',
      'Community to care': 'समुदायापासून सेवेकडे',
      'SwasthyaSetu in motion': 'स्वास्थ्यसेतूचा सक्रिय प्रवास',
      'A connected journey from community to care.': 'समुदायापासून सेवेकडे जोडलेला प्रवास.',
      'See how medical camps connect patients, health workers, doctors, prescriptions, and follow-up care through one coordinated experience.':
        'वैद्यकीय शिबिरे रुग्ण, आरोग्य कर्मचारी, डॉक्टर, औषधपत्रे आणि पुढील सेवा कशा जोडतात ते पहा.',
      'Discover nearby medical camps': 'जवळची वैद्यकीय शिबिरे शोधा',
      'Connect with trusted professionals': 'विश्वसनीय आरोग्य तज्ज्ञांशी संपर्क साधा',
      'Continue care beyond the camp': 'शिबिरानंतरही सेवा सुरू ठेवा',
      'Pause healthcare story': 'आरोग्य सेवा कथा थांबवा',
      'Play healthcare story': 'आरोग्य सेवा कथा सुरू करा',
      'Critical care': 'गंभीर सेवा',
      Stable: 'स्थिर',
      'Needs follow-up': 'पुढील भेट आवश्यक',
      'BP · Normal': 'रक्तदाब · सामान्य',
      'Temperature · Elevated': 'तापमान · वाढलेले',
      'SpO₂ · Normal': 'SpO₂ · सामान्य',
      'Respiration · Normal': 'श्वसन · सामान्य',
      'BMI · Healthy': 'बीएमआय · निरोगी',
      'Prescription not found.': 'औषधपत्र सापडले नाही.',
      'Patient not found.': 'रुग्ण सापडला नाही.',
      'Patient data could not be loaded.': 'रुग्णाचा डेटा लोड करता आला नाही.',
      'Diagnosis could not be saved.': 'निदान जतन करता आले नाही.',
      'Prescription could not be saved.': 'औषधपत्र जतन करता आले नाही.',
      'Select a patient with a diagnosis before saving a prescription.':
        'औषधपत्र जतन करण्यापूर्वी निदान असलेला रुग्ण निवडा.',
    },
  };

  const healthcareTranslations = {
    hi: {
      'Application language': 'ऐप की भाषा',
      Appointments: 'मुलाकातें',
      'Clinical intelligence': 'चिकित्सकीय जानकारी',
      'Patient care workflow': 'मरीज़ देखभाल प्रक्रिया',
      'Connected care journey': 'समन्वित उपचार प्रक्रिया',
      'Autosave ready': 'बदलाव अपने आप सुरक्षित होंगे',
      'Clinical review': 'चिकित्सकीय समीक्षा',
      'Prescription intelligence': 'दवा सुरक्षा जानकारी',
      'Every medicine checked before it moves': 'आगे बढ़ने से पहले हर दवा की सुरक्षा जाँच',
      'Current vitals': 'वर्तमान महत्वपूर्ण स्वास्थ्य संकेत',
      'Clinical information': 'चिकित्सकीय जानकारी',
      'Clinical findings': 'चिकित्सकीय निष्कर्ष',
      'Clinical notes': 'चिकित्सकीय टिप्पणियाँ',
      'Current visit': 'वर्तमान परामर्श',
      Strength: 'दवा की शक्ति',
      Frequency: 'कितनी बार',
      Route: 'लेने का तरीका',
      'Add medicine row': 'एक और दवा जोड़ें',
      'Additional instructions': 'अतिरिक्त चिकित्सकीय निर्देश',
      'Live prescription': 'मौजूदा प्रिस्क्रिप्शन',
      'Stock connected': 'दवा भंडार से जुड़ा',
      'Care continues': 'इलाज जारी',
      'Follow-up in': 'अगली जाँच में',
      'Heart rhythm': 'हृदय की लय',
      'Doctor review': 'डॉक्टर द्वारा समीक्षा',
      'Live patient signals': 'मरीज़ के ताज़ा स्वास्थ्य संकेत',
      'Clinical insights arriving in real time': 'चिकित्सकीय जानकारी तुरंत अपडेट हो रही है',
      'Select a signal to explore': 'विवरण देखने के लिए कोई संकेत चुनें',
      'Clinical support only — confirm with assessment':
        'यह केवल चिकित्सकीय सहायता है — जाँच के बाद पुष्टि करें',
      'Potential clinical direction': 'संभावित चिकित्सकीय निष्कर्ष',
      'Clinical timeline': 'उपचार समयरेखा',
      'Previous visits and care events': 'पिछली मुलाकातें और उपचार विवरण',
      'Health score': 'स्वास्थ्य अंक',
      'Critical care': 'गंभीर स्थिति',
      'Urgent clinical review and close monitoring required.':
        'तत्काल चिकित्सकीय समीक्षा और लगातार निगरानी आवश्यक है।',
      'Today\'s clinical statistics': 'आज के चिकित्सकीय आँकड़े',
      'Swipe table →': 'तालिका देखने के लिए स्वाइप करें →',
      'SwasthyaSetu logo': 'स्वास्थ्यसेतु का लोगो',
      'Medical stethoscope, heart, prescription clipboard and medicines':
        'स्टेथोस्कोप, हृदय, प्रिस्क्रिप्शन क्लिपबोर्ड और दवाइयाँ',
      'SwasthyaSetu 3D logo': 'स्वास्थ्यसेतु का 3डी लोगो',
      'Animated SwasthyaSetu healthcare journey': 'स्वास्थ्यसेतु की स्वास्थ्य सेवा यात्रा का एनीमेशन',
      'Animated healthcare journey preview': 'स्वास्थ्य सेवा यात्रा का एनिमेटेड पूर्वावलोकन',
      'General Medicine': 'सामान्य चिकित्सा',
      'Internal Medicine': 'आंतरिक चिकित्सा',
      Diabetology: 'मधुमेह चिकित्सा',
      Paediatrics: 'बाल रोग चिकित्सा',
      'SwasthyaSetu Community Camp': 'स्वास्थ्यसेतु सामुदायिक शिविर',
      'Women Wellness Camp': 'महिला स्वास्थ्य शिविर',
      'Respiratory Health Camp': 'श्वसन स्वास्थ्य शिविर',
      'Diabetes Screening Camp': 'मधुमेह जाँच शिविर',
      'Child Wellness Camp': 'बाल स्वास्थ्य शिविर',
      Completed: 'पूरा हुआ',
      'In progress': 'जारी है',
      'Viral Fever': 'वायरल बुखार',
      Dengue: 'डेंगू',
      Influenza: 'इन्फ्लुएंज़ा',
      'Blood Sugar': 'रक्त शर्करा',
      'Malaria Test': 'मलेरिया जाँच',
      'Seasonal allergy': 'मौसमी एलर्जी',
      'Acute gastritis': 'तीव्र गैस्ट्राइटिस',
      'Hypertension follow-up': 'उच्च रक्तचाप की अनुवर्ती जाँच',
      'Acute respiratory infection': 'तीव्र श्वसन संक्रमण',
      'Diabetes review': 'मधुमेह की समीक्षा',
      'Preventive health review': 'निवारक स्वास्थ्य समीक्षा',
      'Uncontrolled hypertension': 'अनियंत्रित उच्च रक्तचाप',
      'Child wellness review': 'बाल स्वास्थ्य समीक्षा',
      'Migraine review': 'माइग्रेन की समीक्षा',
      'None known': 'कोई ज्ञात एलर्जी नहीं',
      'None reported': 'कोई स्थिति दर्ज नहीं',
      Dust: 'धूल',
      'Seasonal asthma': 'मौसमी दमा',
      'Sulfa drugs': 'सल्फा दवाएँ',
      'Type 2 diabetes': 'टाइप 2 मधुमेह',
      Penicillin: 'पेनिसिलिन',
      Aspirin: 'एस्पिरिन',
      Ibuprofen: 'आइबुप्रोफेन',
      Migraine: 'माइग्रेन',
      'Fever and body ache for two days': 'दो दिनों से बुखार और शरीर में दर्द',
      'Sneezing and itchy eyes': 'छींक और आँखों में खुजली',
      'Upper abdominal discomfort': 'पेट के ऊपरी हिस्से में तकलीफ़',
      'Headache and intermittent dizziness': 'सिरदर्द और बीच-बीच में चक्कर',
      'Cough and sore throat': 'खाँसी और गले में दर्द',
      'High glucose reading': 'रक्त शर्करा का स्तर अधिक',
      'High glucose reading with low blood pressure': 'रक्त शर्करा अधिक और रक्तचाप कम',
      'Routine wellness review': 'नियमित स्वास्थ्य जाँच',
      'Blood pressure review': 'रक्तचाप की समीक्षा',
      'Routine child wellness visit': 'बच्चे की नियमित स्वास्थ्य जाँच',
      'Recurring headache': 'बार-बार सिरदर्द',
      'Recurring headache and ommeting': 'बार-बार सिरदर्द और उल्टी',
      'Fever, fatigue, mild headache and body ache.': 'बुखार, थकान, हल्का सिरदर्द और शरीर में दर्द।',
      'Sneezing, watery eyes and nasal irritation.': 'छींक, आँखों से पानी और नाक में जलन।',
      'Acidity, nausea and epigastric pain.': 'एसिडिटी, मतली और पेट के ऊपरी हिस्से में दर्द।',
      'Occasional headache, dizziness and fatigue.': 'कभी-कभी सिरदर्द, चक्कर और थकान।',
      'Cough, sore throat and mild fever.': 'खाँसी, गले में दर्द और हल्का बुखार।',
      'Increased thirst, fatigue and frequent urination.': 'अधिक प्यास, थकान और बार-बार पेशाब आना।',
      'No active symptoms.': 'अभी कोई सक्रिय लक्षण नहीं हैं।',
      'Mild morning headache.': 'सुबह हल्का सिरदर्द।',
      'One-sided headache with light sensitivity.': 'एक तरफ़ सिरदर्द और रोशनी से परेशानी।',
      'Mild fever; hydration adequate; no respiratory distress.':
        'हल्का बुखार; शरीर में पानी पर्याप्त है; साँस लेने में परेशानी नहीं।',
      'No wheeze or breathing difficulty.': 'घरघराहट या साँस लेने में कठिनाई नहीं।',
      'Mild epigastric tenderness.': 'पेट के ऊपरी हिस्से में हल्की संवेदनशीलता।',
      'Blood pressure above target; no focal neurological deficit.':
        'रक्तचाप लक्ष्य से अधिक है; कोई विशेष तंत्रिका संबंधी कमी नहीं।',
      'Mild pharyngeal congestion; lungs clear.': 'गले में हल्की सूजन; फेफड़े साफ़ हैं।',
      'Random blood sugar 286 mg/dL; patient alert and oriented.':
        'रैंडम रक्त शर्करा 286 mg/dL; मरीज़ सचेत और सामान्य समझ की स्थिति में है।',
      'Vitals within expected range.': 'महत्वपूर्ण स्वास्थ्य संकेत अपेक्षित सीमा में हैं।',
      'BP above target; cardiovascular examination normal.':
        'रक्तचाप लक्ष्य से अधिक है; हृदय संबंधी जाँच सामान्य है।',
      'Growth appropriate for age; immunisation record reviewed.':
        'आयु के अनुसार विकास उचित है; टीकाकरण रिकॉर्ड की समीक्षा की गई।',
      'Neurological screening normal; no red flags.':
        'तंत्रिका संबंधी जाँच सामान्य है; कोई गंभीर चेतावनी संकेत नहीं।',
      'Supportive treatment, hydration and antipyretics.':
        'सहायक उपचार, पर्याप्त तरल और बुखार कम करने की दवा।',
      'Oral antihistamine and allergen avoidance.': 'मुँह से लेने वाली एंटीहिस्टामिन और एलर्जी कारक से बचाव।',
      'Acid suppression and diet modification.': 'एसिड कम करने का उपचार और आहार में बदलाव।',
      'Continue antihypertensive treatment and monitor BP.':
        'उच्च रक्तचाप की दवा जारी रखें और रक्तचाप की निगरानी करें।',
      'Symptomatic care and hydration.': 'लक्षणों के अनुसार उपचार और पर्याप्त तरल।',
      'Medication review and urgent fasting glucose/HbA1c testing.':
        'दवाओं की समीक्षा और खाली पेट शर्करा/HbA1c की तत्काल जाँच।',
      'Continue healthy lifestyle.': 'स्वस्थ जीवनशैली जारी रखें।',
      'Adjust medication after physician review.': 'डॉक्टर की समीक्षा के बाद दवा में बदलाव करें।',
      'Routine preventive care.': 'नियमित निवारक देखभाल।',
      'Trigger management and physician-approved rescue therapy.':
        'कारणों से बचाव और डॉक्टर द्वारा स्वीकृत तात्कालिक उपचार।',
      'Rest, adequate fluids and return if fever persists beyond three days.':
        'आराम करें, पर्याप्त तरल लें और बुखार तीन दिन से अधिक रहे तो दोबारा जाँच कराएँ।',
      'Avoid dust exposure and use a mask outdoors.': 'धूल से बचें और बाहर मास्क पहनें।',
      'Avoid spicy food and late meals.': 'मसालेदार भोजन और देर रात खाना खाने से बचें।',
      'Reduce salt intake and record morning BP daily.':
        'नमक कम लें और हर सुबह रक्तचाप दर्ज करें।',
      'Warm fluids, steam inhalation and return for breathing difficulty.':
        'गुनगुने तरल लें, भाप लें और साँस में कठिनाई हो तो दोबारा जाँच कराएँ।',
      'Avoid sweetened drinks and seek urgent care for vomiting or confusion.':
        'मीठे पेय से बचें और उल्टी या भ्रम होने पर तुरंत चिकित्सा सहायता लें।',
      'Annual screening and regular physical activity.': 'सालाना जाँच और नियमित शारीरिक गतिविधि करें।',
      'Low-salt diet and twice-daily BP monitoring.':
        'कम नमक वाला आहार लें और दिन में दो बार रक्तचाप जाँचें।',
      'Balanced diet, outdoor activity and vaccination follow-up.':
        'संतुलित आहार, बाहर खेलना और टीकाकरण की अगली जाँच।',
      'Maintain headache diary and regular sleep schedule.':
        'सिरदर्द की डायरी रखें और नियमित समय पर सोएँ।',
      'Take the antihistamine at night.': 'एंटीहिस्टामिन दवा रात में लें।',
      'Maintain hydration and avoid known allergens.': 'पर्याप्त पानी लें और ज्ञात एलर्जी कारकों से बचें।',
      'Take medicines before breakfast.': 'दवाइयाँ नाश्ते से पहले लें।',
      'Avoid spicy, oily food and late-night meals.': 'मसालेदार, तला भोजन और देर रात के खाने से बचें।',
      'Continue medicines at the same time every day.': 'हर दिन एक ही समय पर दवाइयाँ लेते रहें।',
      'Limit salt and packaged food.': 'नमक और पैकेटबंद भोजन सीमित करें।',
      'Complete the prescribed course.': 'दवाओं का पूरा निर्धारित कोर्स लें।',
      'Warm fluids and light meals.': 'गुनगुने तरल और हल्का भोजन लें।',
      'Monitor glucose and do not skip meals.': 'रक्त शर्करा जाँचते रहें और भोजन न छोड़ें।',
      'Diabetic diet; avoid added sugar.': 'मधुमेह के अनुकूल आहार लें; अतिरिक्त चीनी से बचें।',
      '45 Wellness Avenue, New Delhi': '45 वेलनेस एवेन्यू, नई दिल्ली',
      'Follow the doctor’s diet guidance.': 'डॉक्टर की आहार संबंधी सलाह का पालन करें।',
      'Do not skip meals': 'भोजन न छोड़ें',
      'May cause drowsiness': 'नींद आ सकती है',
      'Only if needed': 'केवल आवश्यकता होने पर',
      'Before breakfast': 'नाश्ते से पहले',
      'Take at the same time daily': 'हर दिन एक ही समय पर लें',
      'At bedtime': 'सोने से पहले',
      'with water': 'पानी के साथ',
    },
    mr: {
      'Application language': 'ॲपची भाषा',
      'Care management': 'आरोग्यसेवा व्यवस्थापन',
      'Clinical intelligence': 'वैद्यकीय माहिती',
      'Patient care workflow': 'रुग्णसेवा प्रक्रिया',
      'Connected care journey': 'समन्वित उपचार प्रक्रिया',
      'Autosave ready': 'बदल आपोआप जतन होतील',
      'Clinical review': 'वैद्यकीय पुनरावलोकन',
      'Prescription intelligence': 'औषध सुरक्षा माहिती',
      'Every medicine checked before it moves': 'पुढे जाण्यापूर्वी प्रत्येक औषधाची सुरक्षा तपासणी',
      'Current vitals': 'सध्याची महत्त्वाची आरोग्यचिन्हे',
      'Clinical information': 'वैद्यकीय माहिती',
      'Clinical findings': 'वैद्यकीय निष्कर्ष',
      'Clinical notes': 'वैद्यकीय नोंदी',
      'Current visit': 'सध्याची तपासणी',
      Strength: 'औषधाची ताकद',
      Frequency: 'किती वेळा',
      Route: 'औषध घेण्याची पद्धत',
      'Add medicine row': 'आणखी औषध जोडा',
      'Additional instructions': 'अतिरिक्त वैद्यकीय सूचना',
      'Live prescription': 'सध्याचे औषधपत्र',
      'Stock connected': 'औषध साठ्याशी जोडलेले',
      'Care continues': 'उपचार सुरू',
      'Follow-up in': 'पुढील भेटीपर्यंत',
      'Heart rhythm': 'हृदयाची लय',
      'Doctor review': 'डॉक्टरांकडून पुनरावलोकन',
      'Live patient signals': 'रुग्णाची अद्ययावत आरोग्यचिन्हे',
      'Clinical insights arriving in real time': 'वैद्यकीय माहिती तत्काळ अद्ययावत होत आहे',
      'Select a signal to explore': 'तपशील पाहण्यासाठी संकेत निवडा',
      'Clinical support only — confirm with assessment':
        'हे फक्त वैद्यकीय सहाय्य आहे — तपासणीनंतर खात्री करा',
      'Potential clinical direction': 'संभाव्य वैद्यकीय निष्कर्ष',
      'Clinical timeline': 'उपचार कालरेषा',
      'Previous visits and care events': 'मागील भेटी आणि उपचारांची माहिती',
      'Critical care': 'गंभीर स्थिती',
      'Urgent clinical review and close monitoring required.':
        'तातडीचे वैद्यकीय पुनरावलोकन आणि बारकाईने निरीक्षण आवश्यक आहे.',
      'Today\'s clinical statistics': 'आजची वैद्यकीय आकडेवारी',
      'Swipe table →': 'तक्ता पाहण्यासाठी स्वाइप करा →',
      'SwasthyaSetu logo': 'स्वास्थ्यसेतूचा लोगो',
      'Medical stethoscope, heart, prescription clipboard and medicines':
        'स्टेथोस्कोप, हृदय, औषधपत्र क्लिपबोर्ड आणि औषधे',
      'SwasthyaSetu 3D logo': 'स्वास्थ्यसेतूचा 3डी लोगो',
      'Animated SwasthyaSetu healthcare journey': 'स्वास्थ्यसेतूच्या आरोग्यसेवा प्रवासाचे ॲनिमेशन',
      'Animated healthcare journey preview': 'आरोग्यसेवा प्रवासाचे ॲनिमेटेड पूर्वावलोकन',
      'General Medicine': 'सामान्य वैद्यक',
      'Internal Medicine': 'अंतर्गत औषधोपचार',
      Diabetology: 'मधुमेह चिकित्सा',
      Paediatrics: 'बालरोग चिकित्सा',
      'SwasthyaSetu Community Camp': 'स्वास्थ्यसेतू सामुदायिक शिबिर',
      'Women Wellness Camp': 'महिला आरोग्य शिबिर',
      'Respiratory Health Camp': 'श्वसन आरोग्य शिबिर',
      'Diabetes Screening Camp': 'मधुमेह तपासणी शिबिर',
      'Child Wellness Camp': 'बाल आरोग्य शिबिर',
      Completed: 'पूर्ण झाले',
      'In progress': 'सुरू आहे',
      'Viral Fever': 'विषाणूजन्य ताप',
      Dengue: 'डेंग्यू',
      Influenza: 'इन्फ्लुएंझा',
      'Blood Sugar': 'रक्तातील साखर',
      'Malaria Test': 'मलेरिया तपासणी',
      'Seasonal allergy': 'हंगामी ॲलर्जी',
      'Acute gastritis': 'तीव्र जठरदाह',
      'Hypertension follow-up': 'उच्च रक्तदाबाची पुढील तपासणी',
      'Acute respiratory infection': 'तीव्र श्वसन संसर्ग',
      'Diabetes review': 'मधुमेहाचा आढावा',
      'Preventive health review': 'प्रतिबंधात्मक आरोग्य तपासणी',
      'Uncontrolled hypertension': 'अनियंत्रित उच्च रक्तदाब',
      'Child wellness review': 'बाल आरोग्य तपासणी',
      'Migraine review': 'मायग्रेनची तपासणी',
      'None known': 'ज्ञात ॲलर्जी नाही',
      'None reported': 'काहीही नोंदवलेले नाही',
      Dust: 'धूळ',
      'Seasonal asthma': 'हंगामी दमा',
      'Sulfa drugs': 'सल्फा औषधे',
      'Type 2 diabetes': 'प्रकार 2 मधुमेह',
      Penicillin: 'पेनिसिलिन',
      Aspirin: 'ॲस्पिरिन',
      Ibuprofen: 'आयबुप्रोफेन',
      Migraine: 'मायग्रेन',
      'Fever and body ache for two days': 'दोन दिवसांपासून ताप आणि अंगदुखी',
      'Sneezing and itchy eyes': 'शिंका आणि डोळ्यांना खाज',
      'Upper abdominal discomfort': 'पोटाच्या वरच्या भागात अस्वस्थता',
      'Headache and intermittent dizziness': 'डोकेदुखी आणि अधूनमधून चक्कर',
      'Cough and sore throat': 'खोकला आणि घसा दुखणे',
      'High glucose reading': 'रक्तातील साखर जास्त',
      'High glucose reading with low blood pressure': 'रक्तातील साखर जास्त आणि रक्तदाब कमी',
      'Routine wellness review': 'नियमित आरोग्य तपासणी',
      'Blood pressure review': 'रक्तदाबाचा आढावा',
      'Routine child wellness visit': 'बालकाची नियमित आरोग्य तपासणी',
      'Recurring headache': 'वारंवार डोकेदुखी',
      'Recurring headache and ommeting': 'वारंवार डोकेदुखी आणि उलटी',
      'Fever, fatigue, mild headache and body ache.': 'ताप, थकवा, सौम्य डोकेदुखी आणि अंगदुखी.',
      'Sneezing, watery eyes and nasal irritation.': 'शिंका, डोळ्यांतून पाणी आणि नाकात जळजळ.',
      'Acidity, nausea and epigastric pain.': 'आम्लपित्त, मळमळ आणि पोटाच्या वरच्या भागात वेदना.',
      'Occasional headache, dizziness and fatigue.': 'कधीकधी डोकेदुखी, चक्कर आणि थकवा.',
      'Cough, sore throat and mild fever.': 'खोकला, घसा दुखणे आणि सौम्य ताप.',
      'Increased thirst, fatigue and frequent urination.': 'जास्त तहान, थकवा आणि वारंवार लघवी होणे.',
      'No active symptoms.': 'सध्या कोणतीही सक्रिय लक्षणे नाहीत.',
      'Mild morning headache.': 'सकाळी सौम्य डोकेदुखी.',
      'One-sided headache with light sensitivity.': 'एका बाजूला डोकेदुखी आणि प्रकाशाचा त्रास.',
      'Mild fever; hydration adequate; no respiratory distress.':
        'सौम्य ताप; शरीरातील पाणी पुरेसे आहे; श्वसनाचा त्रास नाही.',
      'No wheeze or breathing difficulty.': 'घरघर किंवा श्वास घेण्यास त्रास नाही.',
      'Mild epigastric tenderness.': 'पोटाच्या वरच्या भागात सौम्य कोमलता.',
      'Blood pressure above target; no focal neurological deficit.':
        'रक्तदाब अपेक्षेपेक्षा जास्त आहे; विशिष्ट मज्जासंस्थेची कमतरता नाही.',
      'Mild pharyngeal congestion; lungs clear.': 'घशात सौम्य सूज; फुफ्फुसे स्वच्छ आहेत.',
      'Random blood sugar 286 mg/dL; patient alert and oriented.':
        'यादृच्छिक रक्तशर्करा 286 mg/dL; रुग्ण जागरूक आणि योग्य प्रतिसाद देत आहे.',
      'Vitals within expected range.': 'महत्त्वाची आरोग्यचिन्हे अपेक्षित मर्यादेत आहेत.',
      'BP above target; cardiovascular examination normal.':
        'रक्तदाब अपेक्षेपेक्षा जास्त आहे; हृदय व रक्तवाहिन्यांची तपासणी सामान्य आहे.',
      'Growth appropriate for age; immunisation record reviewed.':
        'वयानुसार वाढ योग्य आहे; लसीकरण नोंदीचे पुनरावलोकन केले.',
      'Neurological screening normal; no red flags.':
        'मज्जासंस्थेची तपासणी सामान्य आहे; कोणतेही गंभीर इशारे नाहीत.',
      'Supportive treatment, hydration and antipyretics.':
        'सहाय्यक उपचार, पुरेसे द्रव आणि ताप कमी करणारी औषधे.',
      'Oral antihistamine and allergen avoidance.': 'तोंडावाटे अँटिहिस्टामिन आणि ॲलर्जीकारकांपासून बचाव.',
      'Acid suppression and diet modification.': 'आम्ल कमी करण्याचे उपचार आणि आहारात बदल.',
      'Continue antihypertensive treatment and monitor BP.':
        'उच्च रक्तदाबाची औषधे सुरू ठेवा आणि रक्तदाबावर लक्ष ठेवा.',
      'Symptomatic care and hydration.': 'लक्षणांनुसार उपचार आणि पुरेसे द्रव.',
      'Medication review and urgent fasting glucose/HbA1c testing.':
        'औषधांचे पुनरावलोकन आणि उपाशीपोटी साखर/HbA1c ची तातडीची तपासणी.',
      'Continue healthy lifestyle.': 'निरोगी जीवनशैली सुरू ठेवा.',
      'Adjust medication after physician review.': 'डॉक्टरांच्या पुनरावलोकनानंतर औषधात बदल करा.',
      'Routine preventive care.': 'नियमित प्रतिबंधात्मक काळजी.',
      'Trigger management and physician-approved rescue therapy.':
        'कारणे टाळा आणि डॉक्टरांनी मंजूर केलेले तातडीचे उपचार घ्या.',
      'Rest, adequate fluids and return if fever persists beyond three days.':
        'विश्रांती घ्या, पुरेसे द्रव प्या आणि ताप तीन दिवसांपेक्षा जास्त राहिल्यास पुन्हा तपासणी करा.',
      'Avoid dust exposure and use a mask outdoors.': 'धुळीपासून दूर राहा आणि बाहेर मास्क वापरा.',
      'Avoid spicy food and late meals.': 'तिखट पदार्थ आणि उशिराचे जेवण टाळा.',
      'Reduce salt intake and record morning BP daily.':
        'मीठ कमी घ्या आणि दररोज सकाळचा रक्तदाब नोंदवा.',
      'Warm fluids, steam inhalation and return for breathing difficulty.':
        'कोमट द्रव प्या, वाफ घ्या आणि श्वास घेण्यास त्रास झाल्यास पुन्हा तपासणी करा.',
      'Avoid sweetened drinks and seek urgent care for vomiting or confusion.':
        'गोड पेये टाळा आणि उलटी किंवा गोंधळ झाल्यास तातडीची वैद्यकीय मदत घ्या.',
      'Annual screening and regular physical activity.': 'वार्षिक तपासणी आणि नियमित शारीरिक हालचाल करा.',
      'Low-salt diet and twice-daily BP monitoring.':
        'कमी मिठाचा आहार घ्या आणि दिवसातून दोनदा रक्तदाब तपासा.',
      'Balanced diet, outdoor activity and vaccination follow-up.':
        'संतुलित आहार, मैदानी खेळ आणि लसीकरणाची पुढील तपासणी.',
      'Maintain headache diary and regular sleep schedule.':
        'डोकेदुखीची नोंद ठेवा आणि नियमित झोपेचे वेळापत्रक पाळा.',
      'Take the antihistamine at night.': 'अँटिहिस्टामिन औषध रात्री घ्या.',
      'Maintain hydration and avoid known allergens.': 'पुरेसे पाणी प्या आणि ज्ञात ॲलर्जीकारक टाळा.',
      'Take medicines before breakfast.': 'औषधे नाश्त्यापूर्वी घ्या.',
      'Avoid spicy, oily food and late-night meals.': 'तिखट, तेलकट पदार्थ आणि उशिराचे जेवण टाळा.',
      'Continue medicines at the same time every day.': 'औषधे दररोज एकाच वेळी घेत राहा.',
      'Limit salt and packaged food.': 'मीठ आणि पॅकेज केलेले पदार्थ मर्यादित ठेवा.',
      'Complete the prescribed course.': 'लिहून दिलेला औषधांचा पूर्ण उपचारक्रम घ्या.',
      'Warm fluids and light meals.': 'कोमट द्रव आणि हलका आहार घ्या.',
      'Monitor glucose and do not skip meals.': 'रक्तातील साखर तपासत राहा आणि जेवण टाळू नका.',
      'Diabetic diet; avoid added sugar.': 'मधुमेहासाठी योग्य आहार घ्या; अतिरिक्त साखर टाळा.',
      '45 Wellness Avenue, New Delhi': '45 वेलनेस अव्हेन्यू, नवी दिल्ली',
      'Follow the doctor’s diet guidance.': 'डॉक्टरांच्या आहारविषयक सल्ल्याचे पालन करा.',
      'Do not skip meals': 'जेवण टाळू नका',
      'May cause drowsiness': 'झोप येऊ शकते',
      'Only if needed': 'फक्त गरज असल्यास',
      'Before breakfast': 'नाश्त्यापूर्वी',
      'Take at the same time daily': 'दररोज एकाच वेळी घ्या',
      'At bedtime': 'झोपण्यापूर्वी',
      'with water': 'पाण्यासोबत',
    },
  };

  Object.entries(extendedTranslations).forEach(([language, entries]) => {
    Object.assign(translations[language], entries);
  });
  Object.entries(healthcareTranslations).forEach(([language, entries]) => {
    Object.assign(translations[language], entries);
  });

  const languageNames = {
    en: 'English',
    hi: 'हिंदी',
    mr: 'मराठी',
  };
  const localizedDateTokens = {
    hi: {
      Jan: 'जन॰',
      Feb: 'फ़र॰',
      Mar: 'मार्च',
      Apr: 'अप्रैल',
      May: 'मई',
      Jun: 'जून',
      Jul: 'जुलाई',
      Aug: 'अग॰',
      Sep: 'सित॰',
      Oct: 'अक्तू॰',
      Nov: 'नव॰',
      Dec: 'दिस॰',
      AM: 'पूर्वाह्न',
      PM: 'अपराह्न',
    },
    mr: {
      Jan: 'जाने.',
      Feb: 'फेब्रु.',
      Mar: 'मार्च',
      Apr: 'एप्रिल',
      May: 'मे',
      Jun: 'जून',
      Jul: 'जुलै',
      Aug: 'ऑग.',
      Sep: 'सप्टें.',
      Oct: 'ऑक्टो.',
      Nov: 'नोव्हें.',
      Dec: 'डिसें.',
      AM: 'पूर्वाह्न',
      PM: 'अपराह्न',
    },
  };
  const storageKey = 'hmcmAppLanguage';
  const rememberedText = new WeakMap();
  const rememberedAttributes = new WeakMap();
  const rememberedValues = new WeakMap();
  const ignoredTextContainers = new Set(['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEXTAREA']);
  const translatableAttributes = ['placeholder', 'aria-label', 'title', 'alt'];

  const style = document.createElement('style');
  style.textContent = `
    .app-language-box{display:flex;align-items:center;gap:9px;flex:0 0 205px;min-height:46px;padding:6px 8px;border:1px solid #c7d2fe;border-radius:13px;background:linear-gradient(135deg,#fff,#f5f3ff);box-shadow:0 7px 18px #312e8117}
    .app-language-icon{display:grid;place-items:center;flex:0 0 32px;width:32px;height:32px;border-radius:10px;color:#fff;background:linear-gradient(135deg,#0ea5e9,#6366f1)}
    .app-language-icon i{min-width:auto!important;color:#fff!important;font-size:14px!important}
    .app-language-copy{min-width:0;flex:1}
    .app-language-copy small{display:block;color:#64748b;font-size:9px;font-weight:850;letter-spacing:.07em;text-transform:uppercase;white-space:nowrap}
    .app-language-select{width:92px;height:32px;padding:4px 22px 4px 7px;border:1px solid #bfdbfe;border-radius:9px;color:#1e3a8a;background-color:#eff6ff;font-size:11px;font-weight:800;cursor:pointer}
    .clinical-motion-mode[data-clinical-theme="dark"] .app-language-box{border-color:#33445d;background:linear-gradient(135deg,#0f1a2b,#15172f);box-shadow:0 9px 22px #02061766}
    .clinical-motion-mode[data-clinical-theme="dark"] .app-language-copy small{color:#94a3b8}
    .clinical-motion-mode[data-clinical-theme="dark"] .app-language-select{border-color:#33445d;color:#bfdbfe;background-color:#172554}
    @media(max-width:1199px){.app-language-box{flex-basis:190px}}
    @media(max-width:767px){.app-language-box{order:4;flex:1 0 100%;width:100%}.app-language-copy{flex:1}.app-language-select{width:140px}}
    @media(max-width:560px){.app-language-box{padding:7px}.app-language-select{width:128px}}
    @media(max-width:992px){html[lang="hi"].clinical-motion-mode .table-responsive:after{content:"तालिका देखने के लिए स्वाइप करें →"}html[lang="mr"].clinical-motion-mode .table-responsive:after{content:"तक्ता पाहण्यासाठी स्वाइप करा →"}}
  `;
  document.head.append(style);

  const box = document.createElement('div');
  box.className = 'app-language-box';
  box.setAttribute('aria-label', 'Application language');
  box.innerHTML =
    '<span class="app-language-icon" aria-hidden="true"><i class="fa-solid fa-language"></i></span><span class="app-language-copy"><small>App language</small></span><label class="visually-hidden" for="appLanguagePreference">Application language</label><select class="app-language-select" id="appLanguagePreference" aria-label="Application language"><option value="en">English</option><option value="hi">हिंदी</option><option value="mr">मराठी</option></select>';
  const profile = topbar.querySelector('.profile');
  topbar.insertBefore(box, profile || null);

  const select = box.querySelector('.app-language-select');
  const languageLabel = box.querySelector('.app-language-copy small');
  let currentLanguage = 'en';

  const localizeDateText = (source, language) => {
    const tokens = localizedDateTokens[language];
    if (!tokens) return source;
    return String(source).replace(
      /\b(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|AM|PM)\b/g,
      (token) => tokens[token] || token,
    );
  };

  const translateText = (source, language) => {
    if (!source || language === 'en') return source;
    source = source.replace(/\s+/g, ' ').trim();
    const exact = translations[language][source];
    if (exact) return exact;

    const word = (value) => translations[language][value] || value;
    let match;
    if ((match = source.match(/^Step\s+(\d+)$/i))) {
      return language === 'hi' ? `चरण ${match[1]}` : `टप्पा ${match[1]}`;
    }
    if ((match = source.match(/^(\d+)\s+(result|results)$/i))) {
      return `${match[1]} ${word(match[2].toLowerCase())}`;
    }
    if ((match = source.match(/^(\d+)\s+(item|items)$/i))) {
      return `${match[1]} ${word(match[2].toLowerCase())}`;
    }
    if ((match = source.match(/^(\d+)\s+(day|days)$/i))) {
      return `${match[1]} ${language === 'hi' ? 'दिन' : 'दिवस'}`;
    }
    if ((match = source.match(/^(\d+)\s+ready$/i))) {
      return `${match[1]} ${word('ready')}`;
    }
    if ((match = source.match(/^(\d+)\s+medicines$/i))) {
      return language === 'hi' ? `${match[1]} दवाइयाँ` : `${match[1]} औषधे`;
    }
    if ((match = source.match(/^Selected:\s*(.+)$/))) {
      return `${language === 'hi' ? 'चयनित' : 'निवडलेले'}: ${match[1]}`;
    }
    if ((match = source.match(/^Found:\s*(.+)$/))) {
      return `${language === 'hi' ? 'मिला' : 'सापडले'}: ${match[1]}`;
    }
    if ((match = source.match(/^Previous consultations for\s+(.+)$/))) {
      return language === 'hi'
        ? `${match[1]} के पिछले परामर्श`
        : `${match[1]} यांच्या मागील सल्लामसलती`;
    }
    if ((match = source.match(/^(.+)[’']s previous prescribed medicines$/))) {
      return language === 'hi'
        ? `${match[1]} की पिछली निर्धारित दवाइयाँ`
        : `${match[1]} यांची मागील लिहून दिलेली औषधे`;
    }
    if ((match = source.match(/^Captured\s+(.+)$/))) {
      return localizeDateText(`${word('Captured')} ${match[1]}`, language);
    }
    if ((match = source.match(/^Patient allergy:\s*(.+)$/))) {
      const hasPeriod = match[1].endsWith('.');
      const allergy = match[1].replace(/\.$/, '');
      return `${language === 'hi' ? 'मरीज़ की एलर्जी' : 'रुग्णाची ॲलर्जी'}: ${word(allergy)}${hasPeriod ? '.' : ''}`;
    }
    if ((match = source.match(/^Allergy:\s*(.+)$/))) {
      return `${word('Allergy')}: ${word(match[1])}`;
    }
    if ((match = source.match(/^Chronic:\s*(.+)$/))) {
      return `${word('Chronic')}: ${word(match[1])}`;
    }
    if ((match = source.match(/^Health score\s+(\d+)\s+percent,\s*(.+)$/i))) {
      return `${word('Health score')} ${match[1]}%, ${word(match[2])}`;
    }
    if ((match = source.match(/^(.+)\s+avatar$/i))) {
      return language === 'hi' ? `${match[1]} का प्रोफ़ाइल चित्र` : `${match[1]} यांचे प्रोफाइल चित्र`;
    }
    if ((match = source.match(/^(.+)\s+·\s+(\d+)\s+medicines$/i))) {
      return language === 'hi'
        ? `${word(match[1])} · ${match[2]} दवाइयाँ`
        : `${word(match[1])} · ${match[2]} औषधे`;
    }
    if ((match = source.match(/^Follow-up in\s+(\d+)\s+Days?$/i))) {
      return language === 'hi'
        ? `अगली जाँच ${match[1]} दिन में`
        : `पुढील तपासणी ${match[1]} दिवसांनी`;
    }
    if ((match = source.match(/^(.+)\s+loaded from the patient database$/))) {
      return language === 'hi'
        ? `${match[1]} का डेटा मरीज़ डेटाबेस से लोड हुआ`
        : `${match[1]} यांचा डेटा रुग्ण डेटाबेसमधून लोड झाला`;
    }
    if ((match = source.match(/^(.+)\s+selected\s+·\s+(.+)$/))) {
      return `${match[1]} ${word('Selected')} · ${match[2]}`;
    }
    if ((match = source.match(/^(.+) is ready for backend integration\.$/))) {
      return language === 'hi'
        ? `${match[1]} बैकएंड एकीकरण के लिए तैयार है।`
        : `${match[1]} बॅकएंड एकीकरणासाठी तयार आहे.`;
    }
    if ((match = source.match(/^(.+) is available in the connected application\.$/))) {
      return language === 'hi'
        ? `${match[1]} कनेक्टेड एप्लिकेशन में उपलब्ध है।`
        : `${match[1]} कनेक्टेड ॲप्लिकेशनमध्ये उपलब्ध आहे.`;
    }

    let translated = source;
    translated = translated.replace(/\bPatient ID:/g, `${word('Patient ID')}:`);
    translated = translated.replace(/\bVisit:/g, `${word('Visit date')}:`);
    translated = translated.replace(/\bFollow up on\b/g, word('Follow-up date'));
    translated = translated.replace(/\b(\d+)\s+years\b/g, (_, years) =>
      language === 'hi' ? `${years} वर्ष` : `${years} वर्षे`,
    );
    translated = translated.replace(/\b(\d+)y\b/g, (_, years) =>
      language === 'hi' ? `${years} वर्ष` : `${years} वर्षे`,
    );
    translated = translated.replace(/\bBlood Group\b/g, word('Blood Group'));
    translated = translated.replace(/\bMale\b/g, word('Male'));
    translated = translated.replace(/\bFemale\b/g, word('Female'));
    translated = translated.replace(/\bIn stock\b/g, word('In stock'));
    translated = translated.replace(/\bLow stock\b/g, word('Low stock'));
    translated = translated.replace(/\bunits available\b/g, language === 'hi' ? 'इकाइयाँ उपलब्ध' : 'युनिट उपलब्ध');
    translated = translated.replace(/\btablets available\b/gi, language === 'hi' ? 'गोलियाँ उपलब्ध' : 'गोळ्या उपलब्ध');
    translated = translated.replace(/\bcapsules available\b/gi, language === 'hi' ? 'कैप्सूल उपलब्ध' : 'कॅप्सूल उपलब्ध');
    translated = translated.replace(/\bsachets available\b/gi, language === 'hi' ? 'सैशे उपलब्ध' : 'सॅशे उपलब्ध');
    translated = translated.replace(/\binhalers available\b/gi, language === 'hi' ? 'इनहेलर उपलब्ध' : 'इनहेलर उपलब्ध');
    translated = translated.replace(/\b(\d+) medicines\b/g, (_, count) =>
      language === 'hi' ? `${count} दवाइयाँ` : `${count} औषधे`,
    );
    translated = translated.replace(/\b(\d+)\s+Days?\b/g, (_, count) =>
      language === 'hi' ? `${count} दिन` : `${count} दिवस`,
    );
    ['Before Food', 'After Food', 'Morning', 'Afternoon', 'Night', 'Oral', 'Topical', 'Injection', 'Inhalation', 'With water', 'As directed'].forEach((fragment) => {
      translated = translated.replaceAll(fragment, word(fragment));
    });
    translated = translated.replace(/^Emergency:/, `${word('Emergency')}:`);
    [
      'General Medicine',
      'Internal Medicine',
      'Diabetology',
      'Paediatrics',
      'Seasonal allergy',
      'Acute gastritis',
      'Hypertension follow-up',
      'Acute respiratory infection',
      'Diabetes review',
      'Preventive health review',
      'Uncontrolled hypertension',
      'Child wellness review',
      'Migraine review',
      'Sulfa drugs',
      'Type 2 diabetes',
      'Diabetic diet; avoid added sugar.',
      '45 Wellness Avenue, New Delhi',
    ].forEach((fragment) => {
      translated = translated.replaceAll(fragment, word(fragment));
    });
    translated = translated.replace(/\bNormal\b/g, word('Normal'));
    translated = translated.replace(/\bElevated\b/g, word('Elevated'));
    translated = translated.replace(/\bHealthy\b/g, word('Healthy'));
    translated = translated.replace(/\bCritical\b/g, word('Critical'));
    return localizeDateText(translated, language);
  };

  const reverseTranslations = Object.fromEntries(
    ['hi', 'mr'].map((language) => [
      language,
      Object.entries(translations[language])
        .filter(([source, translated]) => source !== translated)
        .sort((left, right) => right[1].length - left[1].length),
    ]),
  );

  const toEnglish = (value, language) => {
    if (!value || language === 'en' || !reverseTranslations[language]) return value;
    const leading = value.match(/^\s*/)?.[0] || '';
    const trailing = value.match(/\s*$/)?.[0] || '';
    const content = value.trim();
    const exact = reverseTranslations[language].find(([, translated]) => translated === content);
    if (exact) return `${leading}${exact[0]}${trailing}`;

    let source = content;
    reverseTranslations[language].forEach(([english, translated]) => {
      if (translated.length > 2 && source.includes(translated)) {
        source = source.replaceAll(translated, english);
      }
    });
    return `${leading}${source}${trailing}`;
  };

  const isTranslatableValueControl = (element) => {
    if (element instanceof HTMLTextAreaElement) return true;
    if (!(element instanceof HTMLInputElement)) return false;
    return ![
      'button',
      'checkbox',
      'color',
      'date',
      'datetime-local',
      'file',
      'hidden',
      'month',
      'number',
      'radio',
      'range',
      'reset',
      'submit',
      'time',
      'week',
    ].includes(element.type);
  };

  const sourceValue = (element) => {
    if (!element) return '';
    if (!isTranslatableValueControl(element)) return element.value ?? '';

    const current = element.value ?? '';
    let memory = rememberedValues.get(element);
    if (!memory || (current !== memory.source && current !== memory.rendered)) {
      memory = {
        source: toEnglish(current, currentLanguage),
        rendered: current,
      };
      rememberedValues.set(element, memory);
    }
    return memory.source;
  };

  const translateControlValue = (element, language) => {
    if (!isTranslatableValueControl(element)) return;
    const current = element.value ?? '';
    let memory = rememberedValues.get(element);
    if (!memory || (current !== memory.source && current !== memory.rendered)) {
      memory = {
        source: toEnglish(current, currentLanguage),
        rendered: current,
      };
      rememberedValues.set(element, memory);
    }
    const translated = translateText(memory.source, language);
    memory.rendered = translated;
    if (current !== translated) element.value = translated;
  };

  const translateTextNode = (node, language) => {
    const current = node.nodeValue?.trim();
    if (!current || ignoredTextContainers.has(node.parentElement?.tagName)) return;
    let memory = rememberedText.get(node);
    if (!memory || (current !== memory.source && current !== memory.rendered)) {
      memory = { source: current, rendered: current };
      rememberedText.set(node, memory);
    }
    if (node.parentElement?.tagName === 'OPTION' && !node.parentElement.hasAttribute('value')) {
      node.parentElement.value = memory.source;
    }
    const translated = translateText(memory.source, language);
    memory.rendered = translated;
    const leading = node.nodeValue.match(/^\s*/)?.[0] || '';
    const trailing = node.nodeValue.match(/\s*$/)?.[0] || '';
    const nextValue = `${leading}${translated}${trailing}`;
    if (node.nodeValue !== nextValue) node.nodeValue = nextValue;
  };

  const translateAttributes = (element, language) => {
    if (!(element instanceof Element)) return;
    let memory = rememberedAttributes.get(element);
    if (!memory) {
      memory = {};
      rememberedAttributes.set(element, memory);
    }
    translatableAttributes.forEach((attribute) => {
      if (!element.hasAttribute(attribute)) return;
      const current = element.getAttribute(attribute) || '';
      const previous = memory[attribute];
      if (!previous || (current !== previous.source && current !== previous.rendered)) {
        memory[attribute] = { source: current, rendered: current };
      }
      const translated = translateText(memory[attribute].source, language);
      memory[attribute].rendered = translated;
      if (current !== translated) element.setAttribute(attribute, translated);
    });
  };

  const translateWithin = (root, language) => {
    if (root.nodeType === Node.TEXT_NODE) {
      translateTextNode(root, language);
      return;
    }
    if (!(root instanceof Element)) return;
    translateAttributes(root, language);
    translateControlValue(root, language);
    if (ignoredTextContainers.has(root.tagName)) return;
    [...root.childNodes].forEach((child) => translateWithin(child, language));
  };

  const translateDocumentTitle = (language) => {
    const titles = {
      'Diagnosis | SwasthyaSetu': { hi: 'निदान | स्वास्थ्यसेतु', mr: 'निदान | स्वास्थ्यसेतू' },
      'Prescriptions | SwasthyaSetu': { hi: 'प्रिस्क्रिप्शन | स्वास्थ्यसेतु', mr: 'औषधपत्रे | स्वास्थ्यसेतू' },
      'Generate Prescription | SwasthyaSetu': {
        hi: 'प्रिस्क्रिप्शन बनाएँ | स्वास्थ्यसेतु',
        mr: 'औषधपत्र तयार करा | स्वास्थ्यसेतू',
      },
    };
    if (!document.documentElement.dataset.appLanguageTitle) {
      document.documentElement.dataset.appLanguageTitle = document.title;
    }
    const source = document.documentElement.dataset.appLanguageTitle;
    document.title = language === 'en' ? source : titles[source]?.[language] || source;
  };

  const applyLanguage = (language, announce = false) => {
    currentLanguage = language in translations ? language : 'en';
    document.documentElement.lang = currentLanguage;
    select.value = currentLanguage;
    languageLabel.textContent = translations[currentLanguage]['App language'];
    translateWithin(document.body, currentLanguage);
    translateDocumentTitle(currentLanguage);

    if (announce) {
      window.appNotify?.(
        `${translations[currentLanguage]['Language changed']}: ${languageNames[currentLanguage]}`,
      );
    }
    document.dispatchEvent(
      new CustomEvent('hmcm:app-language-changed', {
        detail: { language: currentLanguage },
      }),
    );
  };

  select.addEventListener('change', () => {
    try {
      localStorage.setItem(storageKey, select.value);
    } catch (error) {
      // The selected language still applies for the current page.
    }
    applyLanguage(select.value, true);
  });

  document.addEventListener('input', (event) => {
    const element = event.target;
    if (!isTranslatableValueControl(element)) return;
    const current = element.value ?? '';
    rememberedValues.set(element, {
      source: toEnglish(current, currentLanguage),
      rendered: current,
    });
  });

  document.addEventListener('formdata', (event) => {
    const controls = [...event.target.elements].filter((element) => {
      if (!element.name || element.disabled || element.type === 'file') return false;
      if ((element.type === 'checkbox' || element.type === 'radio') && !element.checked) return false;
      return !['button', 'reset', 'submit'].includes(element.type);
    });
    const names = new Set(controls.map((element) => element.name));
    names.forEach((name) => {
      const values = controls
        .filter((element) => element.name === name)
        .flatMap((element) =>
          element instanceof HTMLSelectElement && element.multiple
            ? [...element.selectedOptions].map((option) => option.value)
            : [sourceValue(element)],
        );
      event.formData.delete(name);
      values.forEach((value) => event.formData.append(name, value));
    });
  });

  document.addEventListener('hmcm:content-updated', () => {
    queueMicrotask(() => applyLanguage(currentLanguage));
  });

  const observer = new MutationObserver((records) => {
    records.forEach((record) => {
      if (record.type === 'childList') {
        record.addedNodes.forEach((node) => translateWithin(node, currentLanguage));
      } else if (record.type === 'characterData') {
        translateWithin(record.target, currentLanguage);
      } else if (record.type === 'attributes') {
        translateAttributes(record.target, currentLanguage);
      }
    });
  });
  observer.observe(document.body, {
    attributes: true,
    attributeFilter: translatableAttributes,
    characterData: true,
    childList: true,
    subtree: true,
  });

  let storedLanguage = 'en';
  try {
    storedLanguage = localStorage.getItem(storageKey) || 'en';
  } catch (error) {
    storedLanguage = 'en';
  }
  applyLanguage(storedLanguage);
  setTimeout(() => applyLanguage(currentLanguage), 500);

  window.hmcmSetAppLanguage = (language) => applyLanguage(language, true);
  window.hmcmTranslate = (source) => translateText(String(source ?? ''), currentLanguage);
  window.hmcmGetAppLanguage = () => currentLanguage;
  window.hmcmGetSourceText = (element) =>
    element
      ? [...element.childNodes]
          .filter((node) => node.nodeType === Node.TEXT_NODE)
          .map((node) => rememberedText.get(node)?.source || node.nodeValue || '')
          .join(' ')
          .trim()
      : '';
  window.hmcmGetSourceValue = sourceValue;
})();
