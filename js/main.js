/* ========================================
   MAIN.JS - Navigation, Scroll, Animations
   Laboratoire de Recherche IUT Fotso Victor
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
  
  // ========================================
  // MENU HAMBURGER
  // ========================================
  const hamburger = document.querySelector('.hamburger');
  const navMenu = document.querySelector('.nav-menu');
  
  if (hamburger && navMenu) {
    hamburger.addEventListener('click', function() {
      navMenu.classList.toggle('active');
      hamburger.classList.toggle('active');
    });
    
    // Fermer le menu quand on clique sur un lien
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', function() {
        navMenu.classList.remove('active');
        hamburger.classList.remove('active');
      });
    });
  }
  
  // ========================================
  // BACK TO TOP BUTTON
  // ========================================
  const backToTop = document.querySelector('.back-to-top');
  
  if (backToTop) {
    window.addEventListener('scroll', function() {
      if (window.pageYOffset > 300) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    });
    
    backToTop.addEventListener('click', function() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }
  
  // ========================================
  // ANIMATIONS AU SCROLL (FADE-IN)
  // ========================================
  const fadeElements = document.querySelectorAll('.fade-in');
  
  if (fadeElements.length > 0) {
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);
    
    fadeElements.forEach(element => {
      observer.observe(element);
    });
  }
  
  // ========================================
  // SMOOTH SCROLL POUR LES ANCRES
  // ========================================
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#' && href.length > 1) {
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          const headerHeight = document.querySelector('.header')?.offsetHeight || 0;
          const targetPosition = target.offsetTop - headerHeight;
          
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      }
    });
  });
  
  // ========================================
  // HEADER ACTIVE LINK
  // ========================================
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage) {
      link.classList.add('active');
    }
  });
  
  // ========================================
  // ACCORDION EVENTS (ÉVÉNEMENTS PASSÉS)
  // ========================================
  const accordionHeaders = document.querySelectorAll('.accordion-header');
  
  accordionHeaders.forEach(header => {
    header.addEventListener('click', function() {
      const content = this.nextElementSibling;
      const icon = this.querySelector('.accordion-icon');
      
      content.classList.toggle('active');
      
      if (icon) {
        icon.textContent = content.classList.contains('active') ? '−' : '+';
      }
    });
  });
  
  // ========================================
  // MODAL RESEARCHER PROFILE
  // ========================================
  const modal = document.querySelector('.modal');
  const modalClose = document.querySelector('.modal-close');
  const modalContent = document.querySelector('.modal-content');
  
  if (modal && modalClose) {
    // Fermer la modale
    modalClose.addEventListener('click', function() {
      modal.classList.remove('active');
    });
    
    // Fermer en cliquant en dehors
    modal.addEventListener('click', function(e) {
      if (e.target === modal) {
        modal.classList.remove('active');
      }
    });
    
    // Fermer avec Echap
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && modal.classList.contains('active')) {
        modal.classList.remove('active');
      }
    });
  }
  
  // Ouvrir la modale pour les chercheurs
  document.querySelectorAll('.researcher-card').forEach(card => {
    card.addEventListener('click', function() {
      const researcherId = this.dataset.researcherId;
      openResearcherModal(researcherId);
    });
  });
  
  // ========================================
  // COMPTEUR ANIMÉ POUR LES STATS
  // ========================================
  const statNumbers = document.querySelectorAll('.stat-number');
  
  if (statNumbers.length > 0) {
    const animateCounter = (element, target, duration = 2000) => {
      let start = 0;
      const increment = target / (duration / 16);
      
      const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
          element.textContent = target + (element.dataset.suffix || '');
          clearInterval(timer);
        } else {
          element.textContent = Math.floor(start) + (element.dataset.suffix || '');
        }
      }, 16);
    };
    
    const observerOptions = { threshold: 0.5 };
    
    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const target = parseInt(entry.target.dataset.target);
          animateCounter(entry.target, target);
          statsObserver.unobserve(entry.target);
        }
      });
    }, observerOptions);
    
    statNumbers.forEach(stat => {
      statsObserver.observe(stat);
    });
  }
  
  // ========================================
  // SEARCH FUNCTIONALITY
  // ========================================
  const searchInput = document.querySelector('.search-input');
  
  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const searchContainer = this.closest('.search-container') || document.body;
      const searchableItems = searchContainer.querySelectorAll('.card, .table tr, .timeline-item');
      
      searchableItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
      });
      
      // Afficher message si aucun résultat
      const visibleItems = Array.from(searchableItems).filter(
        item => item.style.display !== 'none'
      );
      
      let noResultsMsg = searchContainer.querySelector('.no-results');
      if (!noResultsMsg) {
        noResultsMsg = document.createElement('div');
        noResultsMsg.className = 'no-results';
        noResultsMsg.setAttribute('data-lang-key', 'noResults');
        noResultsMsg.textContent = 'Aucun résultat trouvé.';
        searchContainer.appendChild(noResultsMsg);
      }
      
      noResultsMsg.style.display = visibleItems.length === 0 ? 'block' : 'none';
    });
  }
  
});

// ========================================
// FONCTION POUR OUVRIR LA MODALE D'UN CHERCHEUR
// ========================================
function openResearcherModal(researcherId) {
  const researchers = {
    '1': {
      name: 'Prof. Jean KAMGA',
      title: 'Directeur du Laboratoire',
      bio: 'Professeur titulaire en Informatique, spécialiste en Intelligence Artificielle et Machine Learning. Docteur de l\'Université de Yaoundé I, il a dirigé plus de 15 thèses de doctorat.',
      specialty: 'Intelligence Artificielle, Machine Learning, Traitement d\'images',
      email: 'jean.kamga@iutfv.cm',
      publications: [
        'Deep Learning for Medical Image Analysis (2024)',
        'Neural Networks Optimization in African Context (2023)',
        'AI Applications in Agriculture (2022)'
      ]
    },
    '2': {
      name: 'Dr. Marie TCHUENTE',
      title: 'Chercheuse Senior',
      bio: 'Docteure en Génie Civil, spécialisée dans les matériaux de construction durables. Elle travaille sur l\'utilisation des matériaux locaux dans la construction.',
      specialty: 'Génie Civil, Matériaux de construction, Développement durable',
      email: 'marie.tchuente@iutfv.cm',
      publications: [
        'Sustainable Building Materials in Central Africa (2024)',
        'Laterite Soil Stabilization Techniques (2023)',
        'Eco-friendly Concrete Mixtures (2022)'
      ]
    },
    '3': {
      name: 'Dr. Paul NJIENGUI',
      title: 'Maître de Conférences',
      bio: 'Spécialiste en électronique et systèmes embarqués. Il développe des solutions IoT pour l\'agriculture et la santé.',
      specialty: 'Électronique, IoT, Systèmes embarqués',
      email: 'paul.njiengui@iutfv.cm',
      publications: [
        'IoT Sensors for Crop Monitoring (2024)',
        'Low-cost Medical Devices for Rural Areas (2023)',
        'Embedded Systems Design (2022)'
      ]
    },
    '4': {
      name: 'Alice MBARGA',
      title: 'Doctorante',
      bio: 'Doctorante en Mathématiques Appliquées, elle travaille sur la modélisation mathématique des phénomènes épidémiologiques.',
      specialty: 'Mathématiques Appliquées, Modélisation, Épidémiologie',
      email: 'alice.mbarga@iutfv.cm',
      publications: [
        'Mathematical Modeling of Malaria Spread (2024)',
        'Statistical Analysis of Disease Patterns (2023)'
      ]
    },
    '5': {
      name: 'Thomas KWEDJO',
      title: 'Ingénieur de Recherche',
      bio: 'Ingénieur en informatique, responsable de l\'infrastructure technique du laboratoire. Expert en cloud computing et Big Data.',
      specialty: 'Cloud Computing, Big Data, Infrastructure IT',
      email: 'thomas.kwedjo@iutfv.cm',
      publications: [
        'Cloud Architecture for Research Labs (2024)',
        'Big Data Processing Frameworks (2023)'
      ]
    },
    '6': {
      name: 'Sarah FONKOU',
      title: 'Post-doctorante',
      bio: 'Post-doctorante en énergie renouvelable, elle développe des solutions solaires adaptées au contexte africain.',
      specialty: 'Énergie Renouvelable, Solaire Photovoltaïque, Stockage',
      email: 'sarah.fonkou@iutfv.cm',
      publications: [
        'Solar Panel Efficiency in Tropical Climate (2024)',
        'Battery Storage Systems for Rural Electrification (2023)'
      ]
    }
  };
  
  const researcher = researchers[researcherId];
  if (!researcher) return;
  
  const modal = document.querySelector('.modal');
  const modalHeader = document.querySelector('.modal-header');
  const modalBody = document.querySelector('.modal-body');
  
  if (!modal || !modalHeader || !modalBody) return;
  
  const publicationsList = researcher.publications.map(pub => `<li>${pub}</li>`).join('');
  
  modalHeader.innerHTML = `
    <h2>${researcher.name}</h2>
    <p class="badge badge-info">${researcher.title}</p>
  `;
  
  modalBody.innerHTML = `
    <div style="margin-bottom: 20px;">
      <h4 style="color: var(--primary-blue); margin-bottom: 10px;">Biographie</h4>
      <p>${researcher.bio}</p>
    </div>
    
    <div style="margin-bottom: 20px;">
      <h4 style="color: var(--primary-blue); margin-bottom: 10px;">Spécialité</h4>
      <p>${researcher.specialty}</p>
    </div>
    
    <div style="margin-bottom: 20px;">
      <h4 style="color: var(--primary-blue); margin-bottom: 10px;">Contact</h4>
      <p><i class="fas fa-envelope"></i> <a href="mailto:${researcher.email}">${researcher.email}</a></p>
    </div>
    
    <div>
      <h4 style="color: var(--primary-blue); margin-bottom: 10px;">Publications</h4>
      <ul style="padding-left: 20px;">
        ${publicationsList}
      </ul>
    </div>
  `;
  
  modal.classList.add('active');
}

// Export pour utilisation globale
window.openResearcherModal = openResearcherModal;
