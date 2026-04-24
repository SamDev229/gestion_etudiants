// --- Validation générique d'un champ ---
function validateField(input, errorEl, message) {
  if (!input.value.trim()) {
    input.classList.add('error');
    errorEl.textContent = message;
    errorEl.classList.add('visible');
    return false;
  }
  input.classList.remove('error');
  errorEl.classList.remove('visible');
  return true;
}

// --- Validation du formulaire étudiant ---
function initFormValidation(formId) {
  const form = document.getElementById(formId);
  if (!form) return;

  const nomInput    = form.querySelector('#nom');
  const prenomInput = form.querySelector('#prenom');
  const nomError    = form.querySelector('#nom-error');
  const prenomError = form.querySelector('#prenom-error');

  // Nettoyage en temps réel
  if (nomInput)    nomInput.addEventListener('input',    () => validateField(nomInput,    nomError,    'Le nom est requis.'));
  if (prenomInput) prenomInput.addEventListener('input', () => validateField(prenomInput, prenomError, 'Le prénom est requis.'));

  form.addEventListener('submit', function (e) {
    let valid = true;
    if (nomInput    && !validateField(nomInput,    nomError,    'Le nom est requis.'))    valid = false;
    if (prenomInput && !validateField(prenomInput, prenomError, 'Le prénom est requis.')) valid = false;

    if (!valid) {
      e.preventDefault();
      // Scroll au premier champ en erreur
      const firstError = form.querySelector('.error');
      if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });
}

// --- Confirmation de suppression ---
function confirmDelete(nom, prenom, url) {
  const confirmed = confirm(`⚠️ Supprimer l'étudiant "${prenom} ${nom}" ?\n\nCette action est irréversible.`);
  if (confirmed) window.location.href = url;
}

// --- Auto-hide des alertes flash ---
function initAlerts() {
  const alerts = document.querySelectorAll('.alert[data-autohide]');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 3500);
  });
}

// --- Mise en surbrillance de la nav active ---
function initActiveNav() {
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('nav a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage || (currentPage === '' && href === 'index.php')) {
      link.classList.add('active');
    }
  });
}

// --- Initialisation ---
document.addEventListener('DOMContentLoaded', () => {
  initFormValidation('form-etudiant');
  initAlerts();
  initActiveNav();
});
