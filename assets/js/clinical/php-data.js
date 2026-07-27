(() => {
  const state = window.HMCMS_DATA;
  if (!state) return;

  const escapeHtml = (value) =>
    String(value ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#039;');

  const notify = (message, isError = false) => {
    if (typeof window.appNotify === 'function') {
      window.appNotify(message);
      return;
    }
    if (isError) window.alert(message);
  };

  const selectedBundle = () => state.selectedPatient;
  const selectedPatient = () => selectedBundle()?.patient ?? null;

  const value = (id, nextValue) => {
    const field = document.getElementById(id);
    if (field && nextValue !== null && nextValue !== undefined) {
      field.value = String(nextValue);
    }
  };

  const sourceValue = (element) =>
    window.hmcmGetSourceValue?.(element) ?? element?.value ?? '';

  const englishFormPayload = (form) =>
    Object.fromEntries(
      [...new FormData(form).entries()].map(([name, submittedValue]) => {
        const control = form.elements.namedItem(name);
        return [name, control && 'value' in control ? sourceValue(control) : submittedValue];
      }),
    );

  const text = (selector, nextValue) => {
    const element = document.querySelector(selector);
    if (element && nextValue !== null && nextValue !== undefined) {
      element.textContent = String(nextValue);
    }
  };

  const statusClass = (status) =>
    status === 'Healthy'
      ? 'badge-soft-green'
      : status === 'Critical'
        ? 'text-bg-danger'
        : 'badge-soft-amber';

  const formatDate = (date) => {
    if (!date) return '';
    const parsed = new Date(`${String(date).slice(0, 10)}T00:00:00`);
    return Number.isNaN(parsed.getTime())
      ? String(date)
      : new Intl.DateTimeFormat('en-IN', {
          day: 'numeric',
          month: 'short',
          year: 'numeric',
        }).format(parsed);
  };

  const request = async (path, options = {}) => {
    const response = await fetch(`${state.apiBase}/${path}`, {
      ...options,
      headers: {
        Accept: 'application/json',
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        ...(options.method && options.method !== 'GET'
          ? { 'X-CSRF-Token': state.csrfToken }
          : {}),
        ...(options.headers ?? {}),
      },
    });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok || payload.success === false) {
      throw new Error(payload.message || `Request failed with status ${response.status}.`);
    }
    return payload;
  };

  const populateSelects = () => {
    const doctor = document.getElementById('doctor_id');
    if (doctor && Array.isArray(state.doctors)) {
      doctor.innerHTML = [
        '<option value="">Select</option>',
        ...state.doctors.map(
          (item) =>
            `<option value="${escapeHtml(item.id)}">${escapeHtml(item.name)} · ${escapeHtml(item.speciality)}</option>`,
        ),
      ].join('');
    }

    const camp = document.getElementById('camp_id');
    if (camp && Array.isArray(state.camps)) {
      camp.innerHTML = [
        '<option value="">Walk-in / OPD</option>',
        ...state.camps.map(
          (item) =>
            `<option value="${escapeHtml(item.id)}">${escapeHtml(item.name)}</option>`,
        ),
      ].join('');
    }
  };

  const updatePatientQueryLinks = () => {
    const patient = selectedPatient();
    if (!patient) return;
    const prescription = state.latestPrescription;

    document
      .querySelectorAll(
        'a[href*="diagnosis.php"],a[href*="prescription.php"],a[href*="generate-prescription.php"]',
      )
      .forEach((link) => {
        try {
          const url = new URL(link.href, window.location.href);
          url.searchParams.set('patient', patient.id);
          if (
            prescription?.id &&
            url.pathname.endsWith('/generate-prescription.php')
          ) {
            url.searchParams.set('prescription', prescription.id);
          }
          link.href = url.href;
        } catch (_) {
          // Keep the original link if it cannot be parsed.
        }
      });
  };

  const renderDiagnosisHistory = (bundle) => {
    const tables = [...document.querySelectorAll('.history-table')];
    const table = tables.at(-1);
    if (!table || state.page !== 'diagnosis') return;

    const history = bundle.diagnoses ?? [];
    const note = table.closest('.section-card')?.querySelector('.section-note');
    if (note) note.textContent = `Previous consultations for ${bundle.patient.name}`;
    table.querySelector('tbody').innerHTML = history.length
      ? history
          .map(
            (item) => `
              <tr>
                <td>${escapeHtml(item.visit)}</td>
                <td>${escapeHtml(item.diagnosis)}</td>
                <td>${escapeHtml(item.doctor)}</td>
                <td><span class="badge ${item.hasPrescription ? 'badge-soft-green' : 'badge-soft-amber'}">${item.hasPrescription ? 'Prescribed' : 'Pending'}</span></td>
                <td>
                  <a href="diagnosis.php?patient=${encodeURIComponent(bundle.patient.id)}" class="link">View</a> ·
                  <a href="prescription.php?patient=${encodeURIComponent(bundle.patient.id)}" class="link">Prescribe</a>${
                    item.prescriptionId
                      ? ` · <a href="generate-prescription.php?patient=${encodeURIComponent(bundle.patient.id)}&prescription=${item.prescriptionId}" class="link">Print</a>`
                      : ''
                  }
                </td>
              </tr>`,
          )
          .join('')
      : '<tr><td colspan="5" class="text-center text-secondary py-4">No previous diagnoses found.</td></tr>';
  };

  const renderDiagnosisPage = (bundle) => {
    if (state.page !== 'diagnosis' || !bundle) return;
    const patient = bundle.patient;
    const diagnosis = bundle.latestDiagnosis ?? {};

    populateSelects();
    value('patient_search', patient.name);
    value('patient_id', patient.id);
    value('patient_name', patient.name);
    value('patient_age', patient.age);
    value('patient_gender', patient.gender);
    value('doctor_id', diagnosis.doctorId || patient.doctorId);
    value('camp_id', diagnosis.campId || patient.campId);
    value('visit_date', diagnosis.visitDate);
    value('chief_complaint', diagnosis.chiefComplaint);
    value('disease_category', diagnosis.diseaseCategory);
    value('symptoms', diagnosis.symptoms);
    value('clinical_findings', diagnosis.clinicalFindings);
    value('diagnosis', diagnosis.diagnosis);
    value('severity', diagnosis.severity);
    value('blood_pressure', diagnosis.bloodPressure);
    value('pulse', diagnosis.pulse);
    value('temperature', diagnosis.temperature);
    value('respiratory_rate', diagnosis.respiratoryRate);
    value('height', diagnosis.height ?? patient.height);
    value('weight', diagnosis.weight ?? patient.weight);
    value('bmi', diagnosis.bmi ?? patient.bmi);
    value('treatment_plan', diagnosis.treatmentPlan);
    value('advice', diagnosis.advice);
    value('followup_date', diagnosis.followupDate);

    const searchHint = document.getElementById('searchHint');
    if (searchHint) {
      searchHint.style.display = 'block';
      searchHint.textContent = `Selected: ${patient.name} · ${patient.id} · ${patient.mobile}`;
    }

    const detail = document.getElementById('patientDiagnosisDetail');
    if (detail) {
      const note = detail.querySelector('.section-note');
      const badge = detail.querySelector('.badge');
      const paragraphs = detail.querySelectorAll('p');
      if (note) note.textContent = `${patient.name} · ${patient.id}`;
      if (badge) {
        badge.textContent = patient.status;
        badge.className = `badge ${statusClass(patient.status)}`;
      }
      if (paragraphs[0]) paragraphs[0].textContent = diagnosis.diagnosis || 'No diagnosis recorded';
      if (paragraphs[1]) paragraphs[1].textContent = diagnosis.symptoms || 'No symptoms recorded';
      if (paragraphs[2]) paragraphs[2].textContent = `${diagnosis.doctor || patient.doctor} · ${diagnosis.visit || ''}`;
    }

    const context = document.querySelector('.patient-context');
    if (context) {
      const heading = context.querySelector('h2');
      const status = heading?.querySelector('.badge');
      const avatar = context.querySelector('.patient-avatar');
      if (avatar) {
        avatar.textContent = patient.name
          .split(' ')
          .map((part) => part[0])
          .join('')
          .slice(0, 2)
          .toUpperCase();
        avatar.setAttribute('aria-label', `${patient.name} avatar`);
      }
      if (heading?.firstChild) heading.firstChild.nodeValue = `${patient.name} `;
      if (status) {
        status.textContent = patient.status;
        status.className = `badge ${statusClass(patient.status)}`;
      }
      const subtitle = context.querySelector('.text-secondary');
      if (subtitle) {
        subtitle.textContent = `${patient.id} · ${patient.gender} · ${patient.age} years · ${patient.bloodGroup} Blood Group`;
      }
      const patientMeta = {
        Height: patient.height ? `${patient.height} cm` : '—',
        Weight: patient.weight ? `${patient.weight} kg` : '—',
        BMI: patient.bmi ?? '—',
        Mobile: patient.mobile,
        Emergency: patient.emergency,
        'Last visit': diagnosis.visit || '—',
        Doctor: diagnosis.doctor || patient.doctor,
      };
      context.querySelectorAll('.patient-meta > span').forEach((item) => {
        const label = window.hmcmGetSourceText?.(item) || [...item.childNodes]
          .filter((node) => node.nodeType === Node.TEXT_NODE)
          .map((node) => node.textContent)
          .join('')
          .trim();
        const output = item.querySelector('b');
        if (output && label in patientMeta) output.textContent = String(patientMeta[label]);
      });
      const badges = context.querySelectorAll('.mt-2 .badge');
      if (badges[0]) badges[0].textContent = `Allergy: ${patient.allergy}`;
      if (badges[1]) badges[1].textContent = `Chronic: ${patient.chronic}`;

      const scoreRing = context.querySelector('.score-ring');
      const scoreValue = scoreRing?.querySelector('span');
      const scoreLabel = context.querySelector('.health-score strong');
      const scoreMessage = context.querySelector('.health-score .text-secondary.small');
      const score = Number(patient.healthScore ?? 0);
      const scoreColor =
        patient.healthTone === 'danger'
          ? '#dc2626'
          : patient.healthTone === 'warning'
            ? '#d97706'
            : '#15803d';
      if (scoreRing) {
        scoreRing.style.background = `conic-gradient(${scoreColor} 0 ${score}%, #e5e7eb ${score}% 100%)`;
        scoreRing.style.color = scoreColor;
        scoreRing.setAttribute(
          'aria-label',
          `Health score ${score} percent, ${patient.healthLabel}`,
        );
      }
      if (scoreValue) scoreValue.textContent = `${score}%`;
      if (scoreLabel) {
        scoreLabel.textContent = patient.healthLabel;
        scoreLabel.className = `d-block fs-5 text-${patient.healthTone}`;
      }
      if (scoreMessage) scoreMessage.textContent = patient.healthMessage;
    }

    const vitalValues = [
      diagnosis.bloodPressure,
      diagnosis.pulse,
      diagnosis.temperature,
      diagnosis.spo2,
      diagnosis.respiratoryRate,
      diagnosis.height ? `${diagnosis.height} cm` : patient.height ? `${patient.height} cm` : '—',
      diagnosis.weight ? `${diagnosis.weight} kg` : patient.weight ? `${patient.weight} kg` : '—',
      diagnosis.bmi ?? patient.bmi ?? '—',
    ];
    document.querySelectorAll('.vital-grid .vital-card b').forEach((element, index) => {
      if (vitalValues[index]) element.textContent = String(vitalValues[index]);
    });

    const stats = state.stats ?? {};
    const statValues = [
      stats.todayPatients,
      stats.todayPrescriptions,
      stats.pendingFollowups,
      stats.criticalCases,
      stats.medicineAlerts,
    ];
    document.querySelectorAll('.emr-stats .emr-stat b').forEach((element, index) => {
      if (statValues[index] !== undefined) element.textContent = String(statValues[index]);
    });

    renderDiagnosisHistory(bundle);
  };

  const renderPrescriptionHistory = (bundle) => {
    if (state.page !== 'prescription') return;
    const table = [...document.querySelectorAll('.history-table')].at(-1);
    if (!table) return;
    const note = table.closest('.section-card')?.querySelector('.section-note');
    if (note) note.textContent = `${bundle.patient.name}’s previous prescribed medicines`;
    table.querySelector('tbody').innerHTML = (bundle.prescriptions ?? []).length
      ? bundle.prescriptions
          .map(
            (item) => `
              <tr>
                <td>${escapeHtml(item.date)}</td>
                <td>${escapeHtml(item.diagnosis)}</td>
                <td>${escapeHtml(item.doctor)}</td>
                <td>
                  <a href="generate-prescription.php?patient=${encodeURIComponent(bundle.patient.id)}&prescription=${item.id}" class="link">View</a> ·
                  <a href="generate-prescription.php?patient=${encodeURIComponent(bundle.patient.id)}&prescription=${item.id}" class="link">Print</a> ·
                  <a href="generate-prescription.php?patient=${encodeURIComponent(bundle.patient.id)}&prescription=${item.id}" class="link">Download</a>
                </td>
              </tr>`,
          )
          .join('')
      : '<tr><td colspan="4" class="text-center text-secondary py-4">No previous prescriptions found.</td></tr>';
  };

  const renderPrescriptionPage = (bundle) => {
    if (state.page !== 'prescription' || !bundle) return;
    const patient = bundle.patient;
    const diagnosis = bundle.latestDiagnosis ?? {};
    const prescription = state.latestPrescription;
    const summaryValues = {
      'Patient name': patient.name,
      'Patient ID': patient.id,
      Age: patient.age,
      Gender: patient.gender,
      Doctor: diagnosis.doctor || patient.doctor,
      'Visit date': diagnosis.visit,
      Diagnosis: diagnosis.diagnosis,
    };
    document.querySelectorAll('.patient-summary .summary-item').forEach((item) => {
      const labelElement = item.querySelector('span');
      const label = window.hmcmGetSourceText?.(labelElement) || labelElement?.textContent.trim();
      const output = item.querySelector('strong');
      if (output && label in summaryValues) output.textContent = String(summaryValues[label] ?? '');
    });
    value('general_instructions', prescription?.generalInstructions || 'Take medicines as directed and complete the course.');
    value('diet_advice', prescription?.dietAdvice || diagnosis.advice || 'Follow the doctor’s diet guidance.');
    value('followup_date', prescription?.followupDate || diagnosis.followupDate);

    const previewName = document.querySelector('.live-preview .d-flex strong');
    const previewDetails = document.querySelector('.live-preview .d-flex small.text-secondary');
    const previewDoctor = document.querySelector('.live-preview .d-flex > small');
    if (previewName) previewName.textContent = patient.name;
    if (previewDetails) previewDetails.textContent = `${patient.id} · ${patient.age}y · ${patient.gender}`;
    if (previewDoctor) {
      previewDoctor.innerHTML = `${escapeHtml(diagnosis.doctor || patient.doctor)}<br>${escapeHtml(diagnosis.visit || '')}`;
    }
    document.querySelectorAll('#diagnosisSummary,#liveDiagnosis').forEach((element) => {
      element.textContent = diagnosis.diagnosis || 'No diagnosis recorded';
    });
    const safetyAlerts = document.querySelectorAll('#safetyAlerts .safety-alert span');
    if (safetyAlerts[0]) {
      safetyAlerts[0].innerHTML = `<b>Allergy alert</b><br>${escapeHtml(
        patient.allergy && patient.allergy !== 'None known'
          ? `Patient allergy: ${patient.allergy}.`
          : 'No known medicine allergy recorded.',
      )}`;
    }
    const followupOutput = document.querySelector('.live-preview .mt-3 b');
    if (followupOutput) {
      const start = new Date(`${diagnosis.visitDate || new Date().toISOString().slice(0, 10)}T00:00:00`);
      const end = new Date(`${prescription?.followupDate || diagnosis.followupDate || diagnosis.visitDate}T00:00:00`);
      const days = Math.max(0, Math.round((end - start) / 86400000));
      followupOutput.textContent = `${days} ${days === 1 ? 'Day' : 'Days'}`;
    }

    const prescriptionSignals = document.querySelectorAll('[aria-label="Prescription intelligence"] button strong');
    if (prescriptionSignals[1]) {
      const count = prescription?.items?.length ?? document.querySelectorAll('#medicineRows tr').length;
      prescriptionSignals[1].textContent = `${count} ${count === 1 ? 'item' : 'items'}`;
    }
    if (prescriptionSignals[2]) {
      const available = prescription?.items
        ?.map((item) => state.medicines.find((medicine) => medicine.id === item.medicineId)?.stock)
        .filter((stock) => Number.isFinite(stock));
      if (available?.length) prescriptionSignals[2].textContent = `${Math.min(...available)} ready`;
    }

    renderPrescriptionHistory(bundle);
  };

  const renderGeneratePage = () => {
    if (state.page !== 'generate-prescription' || !state.latestPrescription) return;
    const prescription = state.latestPrescription;
    const patient = prescription.patient;
    const sheet = document.querySelector('.print-sheet');
    if (!sheet || !patient) return;

    const headerNumber = sheet.querySelector('.rx-header .text-end small');
    if (headerNumber) headerNumber.textContent = prescription.number;
    const informationColumns = sheet.querySelectorAll('.row.g-4.py-4.border-bottom .col-md-6');
    if (informationColumns[0]) {
      const patientName = informationColumns[0].querySelector('strong');
      const patientLine = informationColumns[0].querySelector('div.text-secondary');
      if (patientName) patientName.textContent = patient.name;
      if (patientLine) patientLine.textContent = `Patient ID: ${patient.id} · ${patient.age} years · ${patient.gender}`;
    }
    if (informationColumns[1]) {
      const doctorName = informationColumns[1].querySelector('strong');
      const doctorLine = informationColumns[1].querySelector('div.text-secondary');
      if (doctorName) doctorName.textContent = prescription.doctor;
      if (doctorLine) doctorLine.textContent = `${prescription.speciality} · Visit: ${prescription.date}`;
    }

    text('#printDiagnosis', prescription.diagnosis);
    const diagnosisSection = document.getElementById('printDiagnosis')?.closest('.py-4');
    const diagnosisNote = diagnosisSection?.querySelector('p');
    if (diagnosisNote) {
      diagnosisNote.textContent = prescription.clinicalFindings || `${prescription.severity} severity · Follow the documented treatment plan.`;
    }

    const medicineBody = sheet.querySelector('.print-medicine-table tbody');
    if (medicineBody) {
      medicineBody.innerHTML = (prescription.items ?? [])
        .map(
          (item) => `
            <tr>
              <td><strong>${escapeHtml(item.name)} ${escapeHtml(item.strength)}</strong></td>
              <td>${escapeHtml(item.dosage)} · ${escapeHtml(item.frequency)}</td>
              <td>${escapeHtml(item.duration)}</td>
              <td>${escapeHtml(item.instructions || item.route)}</td>
            </tr>`,
        )
        .join('');
    }

    const advice = sheet.querySelector('.row.g-4.border-top.pt-4 .col-md-8');
    const adviceLines = advice?.querySelectorAll('p');
    if (adviceLines?.[0]) adviceLines[0].textContent = prescription.generalInstructions;
    if (adviceLines?.[1]) {
      adviceLines[1].innerHTML = `${escapeHtml(prescription.dietAdvice)} Follow up on <strong>${escapeHtml(formatDate(prescription.followupDate))}</strong>.`;
    }
    document.querySelectorAll('.barcode-placeholder').forEach((element) => {
      element.innerHTML = `|||| |||| ||||<br>${escapeHtml(prescription.number)}`;
    });
  };

  const renderCurrentPage = () => {
    renderDiagnosisPage(selectedBundle());
    renderPrescriptionPage(selectedBundle());
    renderGeneratePage();
    updatePatientQueryLinks();
    const patient = selectedPatient();
    const topSearch = document.querySelector('.topbar input.search');
    if (topSearch && patient) topSearch.value = patient.name;
    document.dispatchEvent(new CustomEvent('hmcm:content-updated'));
  };

  const selectPatient = async (reference) => {
    const patientId = typeof reference === 'string' ? reference : reference?.id;
    if (!patientId) return null;
    try {
      const response = await request(`patients.php?id=${encodeURIComponent(patientId)}`);
      state.selectedPatient = response.data;
      state.latestPrescription = response.data.prescriptions?.[0]
        ? (await request(`prescriptions.php?id=${response.data.prescriptions[0].id}`)).prescription
        : null;
      const patient = response.data.patient;
      sessionStorage.setItem('hmcmSelectedPatient', JSON.stringify(patient));
      sessionStorage.setItem('hmcmDiagnosis', response.data.latestDiagnosis?.diagnosis || '');
      const url = new URL(window.location.href);
      url.searchParams.set('patient', patient.id);
      if (state.latestPrescription?.id) url.searchParams.set('prescription', state.latestPrescription.id);
      else url.searchParams.delete('prescription');
      history.replaceState({}, '', url);
      renderCurrentPage();
      notify(`${patient.name} loaded from the patient database`);
      return response.data;
    } catch (error) {
      notify(error.message || 'Patient data could not be loaded.', true);
      return null;
    }
  };

  const saveDiagnosis = async (form) => {
    const submitButtons = form.querySelectorAll('button[type="submit"]');
    submitButtons.forEach((button) => (button.disabled = true));
    try {
      const payload = englishFormPayload(form);
      const response = await request('diagnoses.php', {
        method: 'POST',
        body: JSON.stringify(payload),
      });
      state.selectedPatient = response.data.bundle;
      const index = state.patients.findIndex((item) => item.id === response.data.bundle.patient.id);
      if (index >= 0) state.patients[index] = response.data.bundle.patient;
      renderCurrentPage();
      notify(response.message);
      return response.data;
    } catch (error) {
      notify(error.message || 'Diagnosis could not be saved.', true);
      return false;
    } finally {
      submitButtons.forEach((button) => (button.disabled = false));
    }
  };

  const savePrescription = async (form) => {
    const bundle = selectedBundle();
    if (!bundle?.patient || !bundle.latestDiagnosis) {
      notify('Select a patient with a diagnosis before saving a prescription.', true);
      return false;
    }

    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) submitButton.disabled = true;
    try {
      const items = [...document.querySelectorAll('#medicineRows tr')].map((row) => ({
        name: sourceValue(row.querySelector('.medicine-name')),
        strength: sourceValue(row.querySelector('.strength')),
        dosage: row.querySelector('[name="dosage[]"]')?.value ?? '',
        frequency: row.querySelector('[name="frequency[]"]')?.value ?? '',
        duration: row.querySelector('[name="duration[]"]')?.value ?? '',
        route: row.querySelector('[name="route[]"]')?.value ?? '',
        instructions: sourceValue(row.querySelector('[name="instructions[]"]')),
      }));
      const payload = {
        patient_id: bundle.patient.id,
        diagnosis_id: bundle.latestDiagnosis.id,
        doctor_id: bundle.latestDiagnosis.doctorId || bundle.patient.doctorId,
        general_instructions: sourceValue(document.getElementById('general_instructions')),
        diet_advice: sourceValue(document.getElementById('diet_advice')),
        followup_date: document.getElementById('followup_date')?.value ?? '',
        items,
      };
      const response = await request('prescriptions.php', {
        method: 'POST',
        body: JSON.stringify(payload),
      });
      state.latestPrescription = response.data.prescription;
      state.selectedPatient.prescriptions = response.data.history;
      renderCurrentPage();
      notify(response.message);
      return response.data.prescription;
    } catch (error) {
      notify(error.message || 'Prescription could not be saved.', true);
      return false;
    } finally {
      if (submitButton) submitButton.disabled = false;
    }
  };

  window.HMCMSData = {
    request,
    render: renderCurrentPage,
    saveDiagnosis,
    savePrescription,
    selectPatient,
    state,
  };

  document.addEventListener('hmcm:patient-selected', (event) => {
    selectPatient(event.detail);
  });
  document.addEventListener('DOMContentLoaded', renderCurrentPage, { once: true });
  window.addEventListener('load', updatePatientQueryLinks, { once: true });
})();
