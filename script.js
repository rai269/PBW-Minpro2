// ============================================================
// script.js — Versi Dinamis (Tugas 2)
// Data sekarang di-fetch dari API PHP, bukan hardcode
// ============================================================

const { createApp } = Vue;

createApp({
  data() {
    return {
      // Data profil — akan diisi dari api/profile.php
      profile: {
        name:         '',
        role:         '',
        tagline:      '',
        about_text:   '',
        email:        '',
        github_url:   '',
        linkedin_url: '',
        photo:        ''
      },
      // Data array — akan diisi dari masing-masing endpoint
      skills:       [],
      projects:     [],
      experiences:  [],
      certificates: []
    };
  },

  computed: {
    // Menggabungkan nama skill menjadi satu baris untuk terminal
    skillLine() {
      return this.skills.map(s => s.name).join(' · ');
    }
  },

  // mounted() dipanggil otomatis saat Vue selesai render
  // Di sini kita fetch semua data dari API PHP
  async mounted() {
    await this.fetchAllData();
  },

  methods: {
    async fetchAllData() {
      try {
        // Fetch semua endpoint secara bersamaan (parallel)
        const [profileRes, skillsRes, projectsRes, expRes, certRes] = await Promise.all([
          fetch('api/profile.php'),
          fetch('api/skills.php'),
          fetch('api/projects.php'),
          fetch('api/experiences.php'),
          fetch('api/certificates.php')
        ]);

        // Parse JSON dari setiap response
        this.profile      = await profileRes.json();
        this.skills       = await skillsRes.json();
        this.projects     = await projectsRes.json();
        this.experiences  = await expRes.json();
        this.certificates = await certRes.json();

      } catch (err) {
        console.error('Gagal fetch data:', err);
      }
    }
  }

// .mount('#app') — menghubungkan Vue ke elemen HTML
}).mount('#app');


// ============================================================
// THEME TOGGLE — sama persis dengan tugas 1
// ============================================================
const toggle = document.getElementById('toggleA');

toggle.addEventListener('click', () => {
  const root      = document.documentElement.style;
  const currentBg = getComputedStyle(document.documentElement).getPropertyValue('--bg-color').trim();

  if (currentBg === '#0a0a0a') {
    root.setProperty('--bg-color',      '#f2f2f2');
    root.setProperty('--text-color',    '#2b3a55');
    root.setProperty('--muted',         '#6b8fb2');
    root.setProperty('--accent-green',  '#3a6cf6');
    root.setProperty('--accent-purple', '#ff7b3d');
    root.setProperty('--accent-color',  '#3a6cf6');
    root.setProperty('--whoami-color',  '#6B8FB2');
    root.setProperty('--contact-color', '#2b3a55');
    toggle.textContent = 'Eva 01 Theme';
  } else {
    root.setProperty('--bg-color',      '#0a0a0a');
    root.setProperty('--text-color',    '#e0e0e0');
    root.setProperty('--muted',         '#999');
    root.setProperty('--accent-green',  '#39ff14');
    root.setProperty('--accent-purple', '#5b2e8a');
    root.setProperty('--accent-color',  '#39ff14');
    root.setProperty('--whoami-color',  '#e0e0e0');
    root.setProperty('--contact-color', '#ffffff');
    toggle.textContent = 'Ayanami Theme';
  }
});