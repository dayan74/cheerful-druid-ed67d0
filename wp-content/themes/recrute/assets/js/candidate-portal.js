/**
 * Candidate Portal & CV Submission JavaScript
 * Theme: Recrute Recruitment Agency
 */

(function () {
  'use strict';

  // Seed default candidates if not present in localStorage
  const INITIAL_CANDIDATES = [
    {
      id: 'MM-2026-84912',
      name: 'Alexander Wright',
      email: 'alexander.wright@example.com',
      phone: '+91 98401 23456',
      whatsapp: '+91 98401 23456',
      city: 'Chennai',
      state: 'Tamil Nadu',
      country: 'India',
      jobTitle: 'Senior Accountant',
      experience: '5–10 years',
      company: 'Deloitte Financials',
      currentSalary: '$55,000 / yr',
      expectedSalary: '$70,000 / yr',
      noticePeriod: '30 Days',
      status: 'Shortlisted',
      qualification: "Master's Degree",
      degree: 'M.Com Finance',
      university: 'Madras University',
      skills: ['Financial Analysis', 'Tally Prime', 'MS Excel', 'Tax Auditing', 'SAP ERP'],
      languages: [
        { lang: 'English', read: 'Fluent', write: 'Fluent', speak: 'Fluent' },
        { lang: 'Tamil', read: 'Fluent', write: 'Fluent', speak: 'Native' }
      ],
      preferredCategories: ['Accounting & Finance', 'Banking'],
      preferredRole: 'Finance Manager / Senior Accountant',
      preferredLocations: ['Chennai', 'Bangalore', 'Dubai'],
      relocate: 'Yes',
      empType: ['Full Time'],
      workMode: ['Hybrid', 'On-site'],
      cvFileName: 'Alexander_Wright_Senior_Accountant_CV.pdf',
      cvFileSize: '2.4 MB',
      coverLetter: 'Results-driven Senior Accountant with over 7 years of expertise in financial reporting, corporate tax compliance, and budget forecasting.',
      appliedDate: '2026-08-22 14:30',
      jobAppliedFor: 'Senior Accountant',
      jobId: 'JOB-1025',
      notes: [
        { author: 'Senior Recruiter', date: '2026-08-23 10:15', text: 'Strong accounting background. Excellent communication in screening call.' }
      ]
    },
    {
      id: 'MM-2026-72391',
      name: 'Priya Sundaram',
      email: 'priya.sundaram@example.com',
      phone: '+91 98840 98765',
      whatsapp: '+91 98840 98765',
      city: 'Bangalore',
      state: 'Karnataka',
      country: 'India',
      jobTitle: 'Full Stack Node.js & React Developer',
      experience: '3–5 years',
      company: 'TechWave Solutions',
      currentSalary: '$40,000 / yr',
      expectedSalary: '$60,000 / yr',
      noticePeriod: 'Immediate',
      status: 'Interview Scheduled',
      qualification: 'Engineering',
      degree: 'B.E Computer Science',
      university: 'Anna University',
      skills: ['React.js', 'Node.js', 'TypeScript', 'PostgreSQL', 'Docker', 'AWS'],
      languages: [
        { lang: 'English', read: 'Fluent', write: 'Fluent', speak: 'Fluent' },
        { lang: 'Hindi', read: 'Good', write: 'Good', speak: 'Good' }
      ],
      preferredCategories: ['IT & Software'],
      preferredRole: 'Lead Frontend / Fullstack Engineer',
      preferredLocations: ['Bangalore', 'Hyderabad', 'Remote'],
      relocate: 'Yes',
      empType: ['Full Time', 'Contract'],
      workMode: ['Remote', 'Hybrid'],
      cvFileName: 'Priya_Sundaram_FullStack_Resume.pdf',
      cvFileSize: '1.8 MB',
      coverLetter: 'Passionate full-stack software engineer specializing in scalable React and Node applications.',
      appliedDate: '2026-08-21 11:20',
      jobAppliedFor: 'Senior Full Stack Developer',
      jobId: 'JOB-1088',
      notes: [
        { author: 'Tech Lead Recruiter', date: '2026-08-22 16:00', text: 'Cleared technical screening round with 92% score. Client interview scheduled.' }
      ]
    },
    {
      id: 'MM-2026-45129',
      name: 'Mohamed Tariq',
      email: 'tariq.m@example.com',
      phone: '+971 50 123 4567',
      whatsapp: '+971 50 123 4567',
      city: 'Dubai',
      state: 'Dubai',
      country: 'United Arab Emirates',
      jobTitle: 'Construction Project Engineer',
      experience: '5–10 years',
      company: 'Arabian Contracting LLC',
      currentSalary: 'AED 18,000 / mo',
      expectedSalary: 'AED 24,000 / mo',
      noticePeriod: '30 Days',
      status: 'New',
      qualification: 'Engineering',
      degree: 'B.Tech Civil Engineering',
      university: 'NIT Trichy',
      skills: ['AutoCAD', 'Primavera P6', 'Site Supervision', 'BOQ Estimation', 'HSE Compliance'],
      languages: [
        { lang: 'English', read: 'Fluent', write: 'Fluent', speak: 'Fluent' },
        { lang: 'Arabic', read: 'Good', write: 'Basic', speak: 'Good' }
      ],
      preferredCategories: ['Construction', 'Engineering'],
      preferredRole: 'Site Engineer / Project Manager',
      preferredLocations: ['Dubai', 'Abu Dhabi', 'Qatar'],
      relocate: 'Yes',
      empType: ['Full Time'],
      workMode: ['On-site'],
      cvFileName: 'Mohamed_Tariq_Civil_Engineer_CV.pdf',
      cvFileSize: '3.1 MB',
      coverLetter: 'Certified Civil Engineer with 6+ years GCC experience managing high-rise commercial construction sites.',
      appliedDate: '2026-08-24 09:10',
      jobAppliedFor: 'Construction Site Supervisor',
      jobId: 'JOB-1044',
      notes: []
    }
  ];

  // Helper: Local Storage Candidate DB
  window.AgencyCandidateDB = {
    getAll: function () {
      const data = localStorage.getItem('agency_recruitment_candidates');
      if (!data) {
        localStorage.setItem('agency_recruitment_candidates', JSON.stringify(INITIAL_CANDIDATES));
        return INITIAL_CANDIDATES;
      }
      try {
        return JSON.parse(data);
      } catch (e) {
        return INITIAL_CANDIDATES;
      }
    },
    saveAll: function (candidates) {
      localStorage.setItem('agency_recruitment_candidates', JSON.stringify(candidates));
    },
    add: function (candidate) {
      const all = this.getAll();
      all.unshift(candidate);
      this.saveAll(all);
      return candidate;
    },
    updateStatus: function (id, newStatus) {
      const all = this.getAll();
      const item = all.find(c => c.id === id);
      if (item) {
        item.status = newStatus;
        this.saveAll(all);
      }
    },
    addNote: function (id, author, text) {
      const all = this.getAll();
      const item = all.find(c => c.id === id);
      if (item) {
        if (!item.notes) item.notes = [];
        const now = new Date();
        const timestamp = now.toISOString().replace('T', ' ').substring(0, 16);
        item.notes.push({ author, date: timestamp, text });
        this.saveAll(all);
      }
    }
  };

  // State for CV submission form
  const state = {
    currentStep: 1,
    totalSteps: 6,
    skills: ['MS Excel', 'Communication'],
    languages: [
      { lang: 'English', read: 'Fluent', write: 'Fluent', speak: 'Fluent' }
    ],
    uploadedCV: null,
    optDocs: {},
    captchaAnswer: 0,
    jobAppliedFor: '',
    jobId: ''
  };

  document.addEventListener('DOMContentLoaded', function () {
    initJobContext();
    initStepper();
    initSkillsManager();
    initLanguagesManager();
    initFileUpload();
    initCharCounter();
    initAntiSpam();
    initConsentCheck();
    initFAQ();
  });

  // 1. Detect Job query parameters
  function initJobContext() {
    const urlParams = new URLSearchParams(window.location.search);
    const jobTitle = urlParams.get('job');
    const jobId = urlParams.get('job_id') || urlParams.get('id');

    if (jobTitle) {
      state.jobAppliedFor = jobTitle;
      state.jobId = jobId || 'JOB-SPECIFIC';
      const banner = document.getElementById('jobContextBanner');
      const jobTitleEl = document.getElementById('jobContextTitle');
      const jobIdEl = document.getElementById('jobContextId');
      if (banner && jobTitleEl) {
        jobTitleEl.textContent = jobTitle;
        if (jobIdEl && jobId) jobIdEl.textContent = jobId;
        banner.classList.add('active');
      }
    }
  }

  // 2. Stepper & Step Transitions
  function initStepper() {
    updateStepperUI();

    // Previous buttons
    document.querySelectorAll('.cv-btn-prev').forEach(btn => {
      btn.addEventListener('click', function () {
        if (state.currentStep > 1) {
          state.currentStep--;
          showStep(state.currentStep);
        }
      });
    });

    // Next buttons
    document.querySelectorAll('.cv-btn-next').forEach(btn => {
      btn.addEventListener('click', function () {
        if (validateStep(state.currentStep)) {
          if (state.currentStep < state.totalSteps) {
            state.currentStep++;
            showStep(state.currentStep);
          }
        }
      });
    });

    // Step bullets click (allow jumping to previously completed steps)
    document.querySelectorAll('.cv-step-item').forEach(item => {
      item.addEventListener('click', function () {
        const targetStep = parseInt(this.getAttribute('data-step'), 10);
        if (targetStep < state.currentStep || validateStep(state.currentStep)) {
          state.currentStep = targetStep;
          showStep(targetStep);
        }
      });
    });

    // Final Form Submission
    const form = document.getElementById('cvSubmissionForm');
    if (form) {
      form.addEventListener('submit', handleFormSubmit);
    }

    // Reset Form button on success page
    const resetBtn = document.getElementById('btnSubmitAnother');
    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        window.location.reload();
      });
    }

    // Download summary button
    const downloadBtn = document.getElementById('btnDownloadSummary');
    if (downloadBtn) {
      downloadBtn.addEventListener('click', handleDownloadSummary);
    }
  }

  function showStep(stepIndex) {
    document.querySelectorAll('.cv-step-panel').forEach(panel => {
      panel.classList.remove('active');
    });

    const activePanel = document.getElementById(`stepPanel${stepIndex}`);
    if (activePanel) {
      activePanel.classList.add('active');
    }

    // If step 6 (Review), generate summary preview
    if (stepIndex === 6) {
      renderReviewSummary();
    }

    updateStepperUI();
    window.scrollTo({ top: document.getElementById('applicationFormCard').offsetTop - 80, behavior: 'smooth' });
  }

  const STEP_METADATA = [
    { title: 'Personal Details', subtitle: 'Contact & Info' },
    { title: 'Professional Info', subtitle: 'Experience & Role' },
    { title: 'Education & Skills', subtitle: 'Degrees & Skill Matrix' },
    { title: 'Preferences', subtitle: 'Desired Role & Location' },
    { title: 'Upload Documents', subtitle: 'CV & Certificates' },
    { title: 'Review & Submit', subtitle: 'Verify & Confirm' }
  ];

  function updateStepperUI() {
    const items = document.querySelectorAll('.cv-step-item');
    const progressBar = document.querySelector('.cv-stepper-progress-bar');
    const mobileIndicator = document.getElementById('mobileStepText');
    const mobileCircle = document.getElementById('mobileStepCircle');
    const mobileTitle = document.getElementById('mobileStepTitle');
    const mobileSubtitle = document.getElementById('mobileStepSubtitle');
    const mobileProgressFill = document.getElementById('mobileProgressFill');
    const mobileDots = document.querySelectorAll('.cv-mobile-dot');

    items.forEach((item, idx) => {
      const stepNum = idx + 1;
      item.classList.remove('active', 'completed');
      if (stepNum === state.currentStep) {
        item.classList.add('active');
      } else if (stepNum < state.currentStep) {
        item.classList.add('completed');
      }
    });

    if (progressBar) {
      const progressPercent = ((state.currentStep - 1) / (state.totalSteps - 1)) * 100;
      progressBar.style.width = `${progressPercent}%`;
    }

    // Update Mobile Stepper Elements
    if (mobileIndicator) {
      mobileIndicator.textContent = `Step ${state.currentStep} of ${state.totalSteps}`;
    }
    if (mobileCircle) {
      mobileCircle.textContent = state.currentStep;
    }
    const currMeta = STEP_METADATA[state.currentStep - 1];
    if (currMeta) {
      if (mobileTitle) mobileTitle.textContent = currMeta.title;
      if (mobileSubtitle) mobileSubtitle.textContent = currMeta.subtitle;
    }
    if (mobileProgressFill) {
      const percent = (state.currentStep / state.totalSteps) * 100;
      mobileProgressFill.style.width = `${percent}%`;
    }
    mobileDots.forEach((dot, idx) => {
      const stepNum = idx + 1;
      dot.classList.remove('active', 'completed');
      if (stepNum === state.currentStep) {
        dot.classList.add('active');
      } else if (stepNum < state.currentStep) {
        dot.classList.add('completed');
      }
    });
  }

  // 3. Step Validations
  function validateStep(step) {
    let isValid = true;
    const panel = document.getElementById(`stepPanel${step}`);
    if (!panel) return true;

    // Reset previous errors in panel
    panel.querySelectorAll('.cv-form-group').forEach(grp => grp.classList.remove('has-error'));

    if (step === 1) {
      // Step 1: Personal Details
      const name = document.getElementById('candidateFullName');
      const email = document.getElementById('candidateEmail');
      const phone = document.getElementById('candidatePhone');
      const city = document.getElementById('candidateCity');

      if (!name.value.trim()) {
        showError(name, 'Please enter your full name');
        isValid = false;
      }
      if (!email.value.trim() || !validateEmail(email.value.trim())) {
        showError(email, 'Please enter a valid email address');
        isValid = false;
      }
      if (!phone.value.trim() || phone.value.trim().length < 7) {
        showError(phone, 'Please enter a valid mobile number');
        isValid = false;
      }
      if (!city.value.trim()) {
        showError(city, 'Please enter your current city');
        isValid = false;
      }
    } else if (step === 2) {
      // Step 2: Professional Details
      const jobTitle = document.getElementById('candidateJobTitle');
      const experience = document.getElementById('candidateExperience');

      if (!jobTitle.value.trim()) {
        showError(jobTitle, 'Please enter your current or target job title');
        isValid = false;
      }
      if (!experience.value) {
        showError(experience, 'Please select your total work experience');
        isValid = false;
      }
    } else if (step === 3) {
      // Step 3: Education & Skills
      const qualification = document.getElementById('candidateQualification');
      if (!qualification.value) {
        showError(qualification, 'Please select your highest qualification');
        isValid = false;
      }
      if (state.skills.length === 0) {
        alert('Please add at least one professional skill tag.');
        isValid = false;
      }
    } else if (step === 4) {
      // Step 4: Job Preferences
      const checkedCats = document.querySelectorAll('input[name="job_categories"]:checked');
      if (checkedCats.length === 0) {
        alert('Please select at least one preferred job category.');
        isValid = false;
      }
    } else if (step === 5) {
      // Step 5: CV & Documents
      if (!state.uploadedCV) {
        alert('Please upload your CV / Resume (PDF, DOC, DOCX up to 10MB) before proceeding.');
        isValid = false;
      }
    }

    return isValid;
  }

  function showError(inputEl, msg) {
    const formGroup = inputEl.closest('.cv-form-group');
    if (formGroup) {
      formGroup.classList.add('has-error');
      const errSpan = formGroup.querySelector('.cv-error-feedback');
      if (errSpan) errSpan.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> ${msg}`;
    }
  }

  function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  // 4. Dynamic Skills Tag System
  function initSkillsManager() {
    const input = document.getElementById('skillInput');
    const addBtn = document.getElementById('btnAddSkill');
    const container = document.getElementById('skillsTagContainer');

    function renderTags() {
      if (!container) return;
      container.innerHTML = '';
      state.skills.forEach((skill, index) => {
        const tag = document.createElement('span');
        tag.className = 'cv-skill-tag';
        tag.innerHTML = `
          <span>${escapeHtml(skill)}</span>
          <span class="remove-skill" data-index="${index}" title="Remove skill">&times;</span>
        `;
        container.appendChild(tag);
      });

      // Remove handlers
      container.querySelectorAll('.remove-skill').forEach(btn => {
        btn.addEventListener('click', function () {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          state.skills.splice(idx, 1);
          renderTags();
        });
      });
    }

    function addSkill(val) {
      const clean = val.trim();
      if (clean && !state.skills.includes(clean)) {
        state.skills.push(clean);
        renderTags();
      }
      if (input) input.value = '';
    }

    if (addBtn && input) {
      addBtn.addEventListener('click', () => addSkill(input.value));
      input.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
          e.preventDefault();
          addSkill(input.value);
        }
      });
    }

    // Popular skill pills
    document.querySelectorAll('.cv-quick-skill-pill').forEach(pill => {
      pill.addEventListener('click', function () {
        const skill = this.getAttribute('data-skill');
        addSkill(skill);
      });
    });

    renderTags();
  }

  // 5. Dynamic Multi-Language Grid
  function initLanguagesManager() {
    const tableBody = document.getElementById('languageTableBody');
    const addBtn = document.getElementById('btnAddLanguage');

    function renderLanguages() {
      if (!tableBody) return;
      tableBody.innerHTML = '';

      state.languages.forEach((item, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td>
            <input type="text" class="lang-name" data-index="${index}" value="${escapeHtml(item.lang)}" placeholder="e.g. English, Arabic">
          </td>
          <td>
            <select class="lang-read" data-index="${index}">
              <option value="Basic" ${item.read === 'Basic' ? 'selected' : ''}>Basic</option>
              <option value="Good" ${item.read === 'Good' ? 'selected' : ''}>Good</option>
              <option value="Fluent" ${item.read === 'Fluent' ? 'selected' : ''}>Fluent</option>
              <option value="Native" ${item.read === 'Native' ? 'selected' : ''}>Native</option>
            </select>
          </td>
          <td>
            <select class="lang-write" data-index="${index}">
              <option value="Basic" ${item.write === 'Basic' ? 'selected' : ''}>Basic</option>
              <option value="Good" ${item.write === 'Good' ? 'selected' : ''}>Good</option>
              <option value="Fluent" ${item.write === 'Fluent' ? 'selected' : ''}>Fluent</option>
              <option value="Native" ${item.write === 'Native' ? 'selected' : ''}>Native</option>
            </select>
          </td>
          <td>
            <select class="lang-speak" data-index="${index}">
              <option value="Basic" ${item.speak === 'Basic' ? 'selected' : ''}>Basic</option>
              <option value="Good" ${item.speak === 'Good' ? 'selected' : ''}>Good</option>
              <option value="Fluent" ${item.speak === 'Fluent' ? 'selected' : ''}>Fluent</option>
              <option value="Native" ${item.speak === 'Native' ? 'selected' : ''}>Native</option>
            </select>
          </td>
          <td style="text-align: center;">
            <button type="button" class="cv-btn-delete-row" data-index="${index}" title="Remove language">
              <i class="fa-solid fa-trash-can"></i>
            </button>
          </td>
        `;
        tableBody.appendChild(row);
      });

      // Bind input changes
      tableBody.querySelectorAll('.lang-name').forEach(el => {
        el.addEventListener('input', function () {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          state.languages[idx].lang = this.value;
        });
      });
      tableBody.querySelectorAll('.lang-read').forEach(el => {
        el.addEventListener('change', function () {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          state.languages[idx].read = this.value;
        });
      });
      tableBody.querySelectorAll('.lang-write').forEach(el => {
        el.addEventListener('change', function () {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          state.languages[idx].write = this.value;
        });
      });
      tableBody.querySelectorAll('.lang-speak').forEach(el => {
        el.addEventListener('change', function () {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          state.languages[idx].speak = this.value;
        });
      });

      // Bind row deletes
      tableBody.querySelectorAll('.cv-btn-delete-row').forEach(btn => {
        btn.addEventListener('click', function () {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          if (state.languages.length > 1) {
            state.languages.splice(idx, 1);
            renderLanguages();
          } else {
            alert('Please keep at least one primary language.');
          }
        });
      });
    }

    if (addBtn) {
      addBtn.addEventListener('click', function () {
        state.languages.push({ lang: '', read: 'Good', write: 'Good', speak: 'Good' });
        renderLanguages();
      });
    }

    renderLanguages();
  }

  // 6. CV & Document Uploads
  function initFileUpload() {
    const dropzone = document.getElementById('cvDropzone');
    const fileInput = document.getElementById('cvFileInput');
    const previewCard = document.getElementById('cvPreviewCard');
    const fileNameEl = document.getElementById('cvPreviewName');
    const fileSizeEl = document.getElementById('cvPreviewSize');
    const removeBtn = document.getElementById('btnRemoveCV');
    const replaceBtn = document.getElementById('btnReplaceCV');

    if (!dropzone || !fileInput) return;

    // Dropzone click triggers input
    dropzone.addEventListener('click', (e) => {
      if (e.target !== removeBtn && e.target !== replaceBtn) {
        fileInput.click();
      }
    });

    // Drag & Drop events
    ['dragenter', 'dragover'].forEach(name => {
      dropzone.addEventListener(name, (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
      });
    });

    ['dragleave', 'drop'].forEach(name => {
      dropzone.addEventListener(name, (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
      });
    });

    dropzone.addEventListener('drop', (e) => {
      if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        processFile(e.dataTransfer.files[0]);
      }
    });

    fileInput.addEventListener('change', (e) => {
      if (fileInput.files && fileInput.files[0]) {
        processFile(fileInput.files[0]);
      }
    });

    function processFile(file) {
      const allowedExts = ['pdf', 'doc', 'docx'];
      const ext = file.name.split('.').pop().toLowerCase();
      const maxBytes = 10 * 1024 * 1024; // 10MB

      if (!allowedExts.includes(ext)) {
        alert('Invalid file format. Please upload your CV in PDF, DOC, or DOCX format.');
        return;
      }
      if (file.size > maxBytes) {
        alert('File size exceeds the 10MB limit. Please compress your file and try again.');
        return;
      }

      state.uploadedCV = {
        name: file.name,
        size: formatBytes(file.size),
        rawFile: file
      };

      if (fileNameEl) fileNameEl.textContent = file.name;
      if (fileSizeEl) fileSizeEl.textContent = formatBytes(file.size);

      dropzone.style.display = 'none';
      if (previewCard) previewCard.classList.add('active');
    }

    if (removeBtn) {
      removeBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        state.uploadedCV = null;
        fileInput.value = '';
        if (previewCard) previewCard.classList.remove('active');
        dropzone.style.display = 'block';
      });
    }

    if (replaceBtn) {
      replaceBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
      });
    }

    // Optional Document inputs
    document.querySelectorAll('.cv-opt-file-input').forEach(optInput => {
      optInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          const docType = this.getAttribute('data-doc-type');
          const file = this.files[0];
          state.optDocs[docType] = {
            name: file.name,
            size: formatBytes(file.size)
          };
          const label = this.closest('.cv-opt-doc-item').querySelector('.opt-doc-status');
          if (label) {
            label.textContent = `✓ ${file.name} (${formatBytes(file.size)})`;
            label.style.color = 'var(--portal-success)';
          }
        }
      });
    });
  }

  function formatBytes(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
  }

  // 7. Character Counter for Cover Letter
  function initCharCounter() {
    const textarea = document.getElementById('candidateCoverLetter');
    const counter = document.getElementById('charCount');
    if (textarea && counter) {
      textarea.addEventListener('input', function () {
        counter.textContent = this.value.length;
      });
    }
  }

  // 8. Anti-Spam Math Challenge
  function initAntiSpam() {
    const num1 = Math.floor(Math.random() * 8) + 2;
    const num2 = Math.floor(Math.random() * 8) + 1;
    state.captchaAnswer = num1 + num2;

    const mathLabel = document.getElementById('captchaMathText');
    if (mathLabel) {
      mathLabel.textContent = `${num1} + ${num2} = ?`;
    }
  }

  // 9. Consent Checkboxes Enable Submit Button
  function initConsentCheck() {
    const chk1 = document.getElementById('consentAccurate');
    const chk2 = document.getElementById('consentContact');
    const chk3 = document.getElementById('consentTerms');
    const submitBtn = document.getElementById('btnSubmitApplication');

    function checkConsent() {
      if (chk1 && chk2 && chk3 && submitBtn) {
        submitBtn.disabled = !(chk1.checked && chk2.checked && chk3.checked);
      }
    }

    if (chk1 && chk2 && chk3) {
      [chk1, chk2, chk3].forEach(el => el.addEventListener('change', checkConsent));
    }
  }

  // 10. Render Review Summary (Step 6)
  function renderReviewSummary() {
    // Personal info
    document.getElementById('revFullName').textContent = document.getElementById('candidateFullName').value || '—';
    document.getElementById('revEmail').textContent = document.getElementById('candidateEmail').value || '—';
    const code = document.getElementById('candidateCountryCode').value;
    const phone = document.getElementById('candidatePhone').value;
    document.getElementById('revPhone').textContent = `${code} ${phone}`.trim() || '—';
    const city = document.getElementById('candidateCity').value;
    const stateVal = document.getElementById('candidateState').value;
    document.getElementById('revLocation').textContent = [city, stateVal].filter(Boolean).join(', ') || '—';

    // Professional info
    document.getElementById('revJobTitle').textContent = document.getElementById('candidateJobTitle').value || '—';
    document.getElementById('revExperience').textContent = document.getElementById('candidateExperience').value || '—';
    document.getElementById('revCompany').textContent = document.getElementById('candidateCompany').value || '—';
    const currSal = document.getElementById('candidateCurrentSalary').value;
    const expSal = document.getElementById('candidateExpectedSalary').value;
    document.getElementById('revSalary').textContent = (currSal || expSal) ? `${currSal || '—'} → ${expSal || '—'}` : 'Not Specified';

    // Education
    document.getElementById('revQualification').textContent = document.getElementById('candidateQualification').value || '—';
    document.getElementById('revDegree').textContent = document.getElementById('candidateDegree').value || '—';
    document.getElementById('revUniversity').textContent = document.getElementById('candidateUniversity').value || '—';

    // Skills
    const revSkillsContainer = document.getElementById('revSkillsTags');
    if (revSkillsContainer) {
      revSkillsContainer.innerHTML = state.skills.map(s => `<span class="cv-skill-tag"><span>${escapeHtml(s)}</span></span>`).join(' ') || '—';
    }

    // Preferences
    const selectedCats = Array.from(document.querySelectorAll('input[name="job_categories"]:checked')).map(el => el.value);
    document.getElementById('revCategories').textContent = selectedCats.join(', ') || 'Any';
    document.getElementById('revRole').textContent = document.getElementById('candidatePrefRole').value || 'Open to all matching roles';
    const selectedLocs = Array.from(document.querySelectorAll('input[name="preferred_locations"]:checked')).map(el => el.value);
    document.getElementById('revPreferredLocations').textContent = selectedLocs.join(', ') || 'Flexible';

    // Documents
    document.getElementById('revCVFileName').textContent = state.uploadedCV ? `${state.uploadedCV.name} (${state.uploadedCV.size})` : 'No CV Uploaded';

    // Bind Edit Jump Buttons
    document.querySelectorAll('.cv-btn-edit-step').forEach(btn => {
      btn.onclick = function () {
        const targetStep = parseInt(this.getAttribute('data-goto-step'), 10);
        state.currentStep = targetStep;
        showStep(targetStep);
      };
    });
  }

  // 11. Handle Form Submission
  function handleFormSubmit(e) {
    e.preventDefault();

    // Verify Captcha
    const captchaInput = document.getElementById('candidateCaptcha');
    if (captchaInput && parseInt(captchaInput.value, 10) !== state.captchaAnswer) {
      alert('Anti-spam math answer is incorrect. Please solve the simple calculation again.');
      captchaInput.focus();
      return;
    }

    const submitBtn = document.getElementById('btnSubmitApplication');
    const originalText = submitBtn.innerHTML;

    // Loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Submitting Application...`;

    // Generate reference number
    const randomSuffix = Math.floor(10000 + Math.random() * 90000);
    const refNumber = `MM-2026-${randomSuffix}`;

    // Collect all data
    const selectedCats = Array.from(document.querySelectorAll('input[name="job_categories"]:checked')).map(el => el.value);
    const selectedLocs = Array.from(document.querySelectorAll('input[name="preferred_locations"]:checked')).map(el => el.value);
    const selectedEmp = Array.from(document.querySelectorAll('input[name="employment_type"]:checked')).map(el => el.value);
    const selectedModes = Array.from(document.querySelectorAll('input[name="work_mode"]:checked')).map(el => el.value);

    const now = new Date();
    const timestamp = now.toISOString().replace('T', ' ').substring(0, 16);

    const candidateRecord = {
      id: refNumber,
      name: document.getElementById('candidateFullName').value.trim(),
      email: document.getElementById('candidateEmail').value.trim(),
      phone: `${document.getElementById('candidateCountryCode').value} ${document.getElementById('candidatePhone').value.trim()}`.trim(),
      whatsapp: document.getElementById('candidateWhatsApp').value.trim(),
      dob: document.getElementById('candidateDOB').value,
      gender: document.getElementById('candidateGender').value,
      city: document.getElementById('candidateCity').value.trim(),
      state: document.getElementById('candidateState').value,
      country: document.getElementById('candidateCountry').value,
      address: document.getElementById('candidateAddress').value.trim(),
      jobTitle: document.getElementById('candidateJobTitle').value.trim(),
      experience: document.getElementById('candidateExperience').value,
      company: document.getElementById('candidateCompany').value.trim(),
      currentSalary: document.getElementById('candidateCurrentSalary').value.trim(),
      expectedSalary: document.getElementById('candidateExpectedSalary').value.trim(),
      noticePeriod: document.getElementById('candidateNoticePeriod').value,
      employmentStatus: document.getElementById('candidateEmpStatus').value,
      status: 'New',
      qualification: document.getElementById('candidateQualification').value,
      degree: document.getElementById('candidateDegree').value.trim(),
      specialization: document.getElementById('candidateSpecialization').value.trim(),
      university: document.getElementById('candidateUniversity').value.trim(),
      passingYear: document.getElementById('candidatePassingYear').value,
      skills: [...state.skills],
      languages: [...state.languages],
      preferredCategories: selectedCats,
      preferredRole: document.getElementById('candidatePrefRole').value.trim() || 'Any',
      preferredLocations: selectedLocs,
      relocate: document.querySelector('input[name="relocate"]:checked')?.value || 'Yes',
      empType: selectedEmp,
      workMode: selectedModes,
      cvFileName: state.uploadedCV ? state.uploadedCV.name : 'Candidate_Resume.pdf',
      cvFileSize: state.uploadedCV ? state.uploadedCV.size : '1.5 MB',
      coverLetter: document.getElementById('candidateCoverLetter').value.trim(),
      appliedDate: timestamp,
      jobAppliedFor: state.jobAppliedFor || 'General Candidate Pool',
      jobId: state.jobId || 'GENERAL-POOL',
      notes: []
    };

    // Send Email Notifications (Candidate Confirmation + Admin Notification)
    try {
      fetch('send-email.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(candidateRecord)
      })
      .then(res => res.json())
      .then(emailRes => {
        console.log('Email notifications dispatched:', emailRes);
        if (emailRes && emailRes.emailPreview) {
          localStorage.setItem('agency_last_email_sent', JSON.stringify(emailRes.emailPreview));
        }
      })
      .catch(err => {
        console.warn('Email dispatch service warning (fallback active):', err);
      });
    } catch (e) {
      console.warn('Email dispatch error:', e);
    }

    setTimeout(() => {
      // Save to candidate database
      window.AgencyCandidateDB.add(candidateRecord);

      // Hide form card panels, show success screen
      document.getElementById('stepPanel6').classList.remove('active');
      document.querySelector('.cv-stepper-wrapper').style.display = 'none';
      document.querySelector('.cv-mobile-step-indicator').style.display = 'none';

      const successScreen = document.getElementById('cvSuccessScreen');
      const refEl = document.getElementById('successRefNumber');
      const emailEl = document.getElementById('successCandidateEmail');

      if (refEl) refEl.textContent = refNumber;
      if (emailEl) emailEl.textContent = candidateRecord.email;
      if (successScreen) successScreen.classList.add('active');

      // Scroll to success screen
      window.scrollTo({ top: document.getElementById('applicationFormCard').offsetTop - 80, behavior: 'smooth' });

      // Store current submitted record in session for download
      window.lastSubmittedApplication = candidateRecord;
    }, 1200);
  }

  // 12. Download Application Summary
  function handleDownloadSummary() {
    const record = window.lastSubmittedApplication || window.AgencyCandidateDB.getAll()[0];
    if (!record) return;

    const content = `=====================================================
RECRUITMENT AGENCY - CANDIDATE APPLICATION SUMMARY
=====================================================
Reference ID      : ${record.id}
Date Submitted    : ${record.appliedDate}
Status            : ${record.status}
Job Applied For   : ${record.jobAppliedFor} (Ref: ${record.jobId})

-----------------------------------------------------
1. CANDIDATE CONTACT & PERSONAL DETAILS
-----------------------------------------------------
Full Name         : ${record.name}
Email Address     : ${record.email}
Phone Number      : ${record.phone}
WhatsApp Number   : ${record.whatsapp || 'N/A'}
Current Location  : ${record.city}, ${record.state}, ${record.country}
Address           : ${record.address || 'N/A'}

-----------------------------------------------------
2. PROFESSIONAL PROFILE
-----------------------------------------------------
Current Role      : ${record.jobTitle}
Total Experience  : ${record.experience}
Current Employer  : ${record.company || 'N/A'}
Current Salary    : ${record.currentSalary || 'N/A'}
Expected Salary   : ${record.expectedSalary || 'N/A'}
Notice Period     : ${record.noticePeriod || 'Immediate'}

-----------------------------------------------------
3. EDUCATION & SKILLS
-----------------------------------------------------
Qualification     : ${record.qualification} (${record.degree || ''})
University        : ${record.university || 'N/A'}
Passing Year      : ${record.passingYear || 'N/A'}
Key Skills        : ${record.skills.join(', ')}

-----------------------------------------------------
4. JOB PREFERENCES
-----------------------------------------------------
Job Categories    : ${record.preferredCategories.join(', ')}
Preferred Roles   : ${record.preferredRole}
Preferred Location: ${record.preferredLocations.join(', ')}
Relocation        : ${record.relocate}
Employment Type   : ${record.empType.join(', ')}
Work Mode         : ${record.workMode.join(', ')}

-----------------------------------------------------
5. DOCUMENTS & COVER LETTER
-----------------------------------------------------
CV/Resume File    : ${record.cvFileName} (${record.cvFileSize})
Cover Letter      :
${record.coverLetter || 'No cover letter provided.'}

=====================================================
Recruiting Agency Career Portal | Confidential Record
=====================================================`;

    const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `Application_${record.id}_${record.name.replace(/\s+/g, '_')}.txt`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  }

  // 13. FAQ Accordion
  function initFAQ() {
    document.querySelectorAll('.cv-accordion-header').forEach(header => {
      header.addEventListener('click', function () {
        const item = this.parentElement;
        const isOpen = item.classList.contains('open');

        // Close other items
        document.querySelectorAll('.cv-accordion-item').forEach(i => i.classList.remove('open'));

        if (!isOpen) {
          item.classList.add('open');
        }
      });
    });
  }

  function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, function (m) {
      return ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      })[m];
    });
  }
})();
