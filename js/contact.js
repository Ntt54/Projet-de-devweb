/* ========================================
   CONTACT.JS - Validation du formulaire
   Laboratoire de Recherche IUT Fotso Victor
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
  
  const contactForm = document.getElementById('contact-form');
  
  if (!contactForm) return;
  
  // ========================================
  // VALIDATION DU FORMULAIRE
  // ========================================
  contactForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Récupérer les valeurs
    const nom = document.getElementById('nom');
    const prenom = document.getElementById('prenom');
    const email = document.getElementById('email');
    const sujet = document.getElementById('sujet');
    const message = document.getElementById('message');
    
    // Réinitialiser les erreurs
    resetErrors([nom, prenom, email, sujet, message]);
    
    // Valider chaque champ
    let isValid = true;
    
    if (!validateRequired(nom)) {
      showError(nom, getTranslation('formRequired') || 'Ce champ est obligatoire');
      isValid = false;
    }
    
    if (!validateRequired(prenom)) {
      showError(prenom, getTranslation('formRequired') || 'Ce champ est obligatoire');
      isValid = false;
    }
    
    if (!validateRequired(email)) {
      showError(email, getTranslation('formRequired') || 'Ce champ est obligatoire');
      isValid = false;
    } else if (!validateEmail(email)) {
      showError(email, getTranslation('formInvalidEmail') || 'Email invalide');
      isValid = false;
    }
    
    if (!validateRequired(sujet)) {
      showError(sujet, getTranslation('formRequired') || 'Ce champ est obligatoire');
      isValid = false;
    }
    
    if (!validateRequired(message)) {
      showError(message, getTranslation('formRequired') || 'Ce champ est obligatoire');
      isValid = false;
    } else if (message.value.trim().length < 10) {
      showError(message, 'Le message doit contenir au moins 10 caractères');
      isValid = false;
    }
    
    // Si tout est valide
    if (isValid) {
      // Simulation d'envoi
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi en cours...';
      
      // Simuler un délai d'envoi (2 secondes)
      setTimeout(() => {
        // Afficher un message de succès
        showSuccessMessage();
        
        // Réinitialiser le formulaire
        contactForm.reset();
        
        // Réactiver le bouton
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        
        // Cacher le message de succès après 5 secondes
        setTimeout(() => {
          hideSuccessMessage();
        }, 5000);
      }, 2000);
    }
  });
  
  // ========================================
  // VALIDATION EN TEMPS RÉEL
  // ========================================
  const formInputs = contactForm.querySelectorAll('.form-control');
  
  formInputs.forEach(input => {
    input.addEventListener('blur', function() {
      validateField(this);
    });
    
    input.addEventListener('input', function() {
      // Retirer l'erreur quand l'utilisateur commence à taper
      if (this.classList.contains('error')) {
        this.classList.remove('error');
        const errorDiv = this.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('form-error')) {
          errorDiv.style.display = 'none';
        }
      }
    });
  });
  
  // ========================================
  // FONCTIONS DE VALIDATION
  // ========================================
  
  function validateField(field) {
    const value = field.value.trim();
    
    switch(field.id) {
      case 'nom':
      case 'prenom':
      case 'sujet':
      case 'message':
        return validateRequired(field);
      
      case 'email':
        if (!validateRequired(field)) {
          return false;
        }
        return validateEmail(field);
      
      default:
        return true;
    }
  }
  
  function validateRequired(field) {
    const value = field.value.trim();
    if (value === '') {
      showError(field, getTranslation('formRequired') || 'Ce champ est obligatoire');
      return false;
    }
    return true;
  }
  
  function validateEmail(field) {
    const value = field.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (!emailRegex.test(value)) {
      showError(field, getTranslation('formInvalidEmail') || 'Email invalide');
      return false;
    }
    return true;
  }
  
  function showError(field, message) {
    field.classList.add('error');
    
    let errorDiv = field.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('form-error')) {
      errorDiv = document.createElement('div');
      errorDiv.className = 'form-error';
      field.parentNode.insertBefore(errorDiv, field.nextSibling);
    }
    
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
  }
  
  function resetErrors(fields) {
    fields.forEach(field => {
      field.classList.remove('error');
      const errorDiv = field.nextElementSibling;
      if (errorDiv && errorDiv.classList.contains('form-error')) {
        errorDiv.style.display = 'none';
      }
    });
  }
  
  // ========================================
  // MESSAGE DE SUCCÈS
  // ========================================
  function showSuccessMessage() {
    let successMsg = document.querySelector('.form-success');
    
    if (!successMsg) {
      successMsg = document.createElement('div');
      successMsg.className = 'form-success';
      successMsg.innerHTML = `
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
          <i class="fas fa-check-circle" style="margin-right: 10px;"></i>
          ${getTranslation('formSuccess') || 'Message envoyé avec succès!'}
        </div>
      `;
      
      const formTitle = contactForm.querySelector('h2') || contactForm.querySelector('h3');
      if (formTitle) {
        formTitle.parentNode.insertBefore(successMsg, formTitle.nextSibling);
      } else {
        contactForm.insertBefore(successMsg, contactForm.firstChild);
      }
    }
    
    successMsg.style.display = 'block';
  }
  
  function hideSuccessMessage() {
    const successMsg = document.querySelector('.form-success');
    if (successMsg) {
      successMsg.style.display = 'none';
    }
  }
  
  // ========================================
  // GESTION DU FOCUS SUR LES CHAMPS
  // ========================================
  formInputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
      this.parentElement.classList.remove('focused');
    });
  });
  
});

// ========================================
// ÉCOUTEUR POUR LE CHANGEMENT DE LANGUE
// ========================================
window.addEventListener('languageChanged', function() {
  // Re-valider les champs avec la nouvelle langue si nécessaire
  const errorFields = document.querySelectorAll('.form-control.error');
  errorFields.forEach(field => {
    const errorDiv = field.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('form-error')) {
      if (field.id === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim())) {
        errorDiv.textContent = getTranslation('formInvalidEmail') || 'Email invalide';
      } else {
        errorDiv.textContent = getTranslation('formRequired') || 'Ce champ est obligatoire';
      }
    }
  });
});
