/* ========================================
   LANG.JS - Switcher de langue FR/EN
   Laboratoire de Recherche IUT Fotso Victor
   ======================================== */

// Dictionnaire de traductions
const translations = {
  fr: {
    // Navigation
    'navHome': 'Accueil',
    'navAbout': 'À propos',
    'navTeam': 'Équipe',
    'navAxes': 'Axes de recherche',
    'navPublications': 'Publications',
    'navProjects': 'Projets',
    'navEvents': 'Événements',
    'navNews': 'Actualités',
    'navPartners': 'Partenaires',
    'navContact': 'Contact',
    
    // Hero
    'heroTitle': 'Laboratoire de Recherche IUT Fotso Victor',
    'heroSubtitle': 'Excellence scientifique et innovation au cœur de l\'Afrique centrale',
    'heroCTA': 'Découvrir le laboratoire',
    
    // Stats
    'statResearchers': 'Chercheurs',
    'statPublications': 'Publications',
    'statProjects': 'Projets',
    'statPartners': 'Partenaires',
    
    // Sections
    'latestNews': 'Dernières Actualités',
    'researchAxes': 'Axes de Recherche',
    'ourPartners': 'Nos Partenaires',
    'readMore': 'Lire la suite',
    'downloadPDF': 'Télécharger le PDF',
    
    // Footer
    'footerQuickLinks': 'Liens Rapides',
    'footerContact': 'Contact',
    'footerAddress': 'Adresse',
    'footerEmail': 'Email',
    'footerPhone': 'Téléphone',
    'footerRights': 'Tous droits réservés',
    
    // Buttons
    'btnLearnMore': 'En savoir plus',
    'btnRegister': "S'inscrire",
    'btnSend': 'Envoyer',
    'btnFilter': 'Filtrer',
    'btnAll': 'Tous',
    
    // Filters
    'filterByType': 'Filtrer par type',
    'filterByYear': 'Filtrer par année',
    'filterByCategory': 'Filtrer par catégorie',
    'filterByStatus': 'Filtrer par statut',
    
    // Publication types
    'typeArticle': 'Article',
    'typeThesis': 'Thèse',
    'typeConference': 'Conférence',
    'typeReport': 'Rapport',
    
    // Project status
    'statusOngoing': 'En cours',
    'statusCompleted': 'Terminé',
    'statusUpcoming': 'À venir',
    
    // Team categories
    'categoryProfessors': 'Professeurs',
    'categoryPhD': 'Doctorants',
    'categoryEngineers': 'Ingénieurs',
    'categoryPostdoc': 'Post-docs',
    
    // Messages
    'noResults': 'Aucun résultat trouvé.',
    'noPublications': 'Aucune publication disponible pour ce filtre.',
    'noNews': 'Aucune actualité pour le moment.',
    'noProjects': 'Aucun projet trouvé pour ce statut.',
    'noEvents': 'Aucun événement à afficher.',
    
    // Contact form
    'formName': 'Nom',
    'formFirstName': 'Prénom',
    'formEmail': 'Email',
    'formSubject': 'Sujet',
    'formMessage': 'Message',
    'formRequired': 'Ce champ est obligatoire',
    'formInvalidEmail': 'Email invalide',
    'formSuccess': 'Message envoyé avec succès!',
    'formError': 'Erreur lors de l\'envoi',
    
    // Events
    'pastEvents': 'Événements passés',
    'upcomingEvents': 'Événements à venir',
    'eventDate': 'Date',
    'eventLocation': 'Lieu',
    'eventSpeakers': 'Intervenants',
    
    // Partners
    'nationalPartners': 'Partenaires Nationaux',
    'internationalPartners': 'Partenaires Internationaux',
    
    // About
    'ourMission': 'Notre Mission',
    'ourVision': 'Notre Vision',
    'ourHistory': 'Notre Histoire',
    
    // Axes
    'axisResponsible': 'Responsable',
    'axisResearchers': 'Chercheurs impliqués'
  },
  
  en: {
    // Navigation
    'navHome': 'Home',
    'navAbout': 'About',
    'navTeam': 'Team',
    'navAxes': 'Research Axes',
    'navPublications': 'Publications',
    'navProjects': 'Projects',
    'navEvents': 'Events',
    'navNews': 'News',
    'navPartners': 'Partners',
    'navContact': 'Contact',
    
    // Hero
    'heroTitle': 'IUT Fotso Victor Research Laboratory',
    'heroSubtitle': 'Scientific excellence and innovation in the heart of Central Africa',
    'heroCTA': 'Discover the laboratory',
    
    // Stats
    'statResearchers': 'Researchers',
    'statPublications': 'Publications',
    'statProjects': 'Projects',
    'statPartners': 'Partners',
    
    // Sections
    'latestNews': 'Latest News',
    'researchAxes': 'Research Axes',
    'ourPartners': 'Our Partners',
    'readMore': 'Read more',
    'downloadPDF': 'Download PDF',
    
    // Footer
    'footerQuickLinks': 'Quick Links',
    'footerContact': 'Contact',
    'footerAddress': 'Address',
    'footerEmail': 'Email',
    'footerPhone': 'Phone',
    'footerRights': 'All rights reserved',
    
    // Buttons
    'btnLearnMore': 'Learn more',
    'btnRegister': 'Register',
    'btnSend': 'Send',
    'btnFilter': 'Filter',
    'btnAll': 'All',
    
    // Filters
    'filterByType': 'Filter by type',
    'filterByYear': 'Filter by year',
    'filterByCategory': 'Filter by category',
    'filterByStatus': 'Filter by status',
    
    // Publication types
    'typeArticle': 'Article',
    'typeThesis': 'Thesis',
    'typeConference': 'Conference',
    'typeReport': 'Report',
    
    // Project status
    'statusOngoing': 'Ongoing',
    'statusCompleted': 'Completed',
    'statusUpcoming': 'Upcoming',
    
    // Team categories
    'categoryProfessors': 'Professors',
    'categoryPhD': 'PhD Students',
    'categoryEngineers': 'Engineers',
    'categoryPostdoc': 'Post-docs',
    
    // Messages
    'noResults': 'No results found.',
    'noPublications': 'No publications available for this filter.',
    'noNews': 'No news at the moment.',
    'noProjects': 'No projects found for this status.',
    'noEvents': 'No events to display.',
    
    // Contact form
    'formName': 'Last Name',
    'formFirstName': 'First Name',
    'formEmail': 'Email',
    'formSubject': 'Subject',
    'formMessage': 'Message',
    'formRequired': 'This field is required',
    'formInvalidEmail': 'Invalid email',
    'formSuccess': 'Message sent successfully!',
    'formError': 'Error sending message',
    
    // Events
    'pastEvents': 'Past Events',
    'upcomingEvents': 'Upcoming Events',
    'eventDate': 'Date',
    'eventLocation': 'Location',
    'eventSpeakers': 'Speakers',
    
    // Partners
    'nationalPartners': 'National Partners',
    'internationalPartners': 'International Partners',
    
    // About
    'ourMission': 'Our Mission',
    'ourVision': 'Our Vision',
    'ourHistory': 'Our History',
    
    // Axes
    'axisResponsible': 'Head',
    'axisResearchers': 'Researchers involved'
  }
};

// Langue actuelle
let currentLang = localStorage.getItem('lab-lang') || 'fr';

// ========================================
// INITIALISATION AU CHARGEMENT
// ========================================
document.addEventListener('DOMContentLoaded', function() {
  applyLanguage(currentLang);
  setupLanguageSwitcher();
});

// ========================================
// CONFIGURATION DU SWITCHER DE LANGUE
// ========================================
function setupLanguageSwitcher() {
  const langButtons = document.querySelectorAll('.lang-btn');
  
  langButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      const newLang = this.dataset.lang;
      
      if (newLang !== currentLang) {
        currentLang = newLang;
        localStorage.setItem('lab-lang', currentLang);
        applyLanguage(currentLang);
        
        // Mettre à jour l'état actif des boutons
        langButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
      }
    });
    
    // Définir l'état actif initial
    if (btn.dataset.lang === currentLang) {
      btn.classList.add('active');
    }
  });
}

// ========================================
// APPLIQUER LA TRADUCTION
// ========================================
function applyLanguage(lang) {
  const elements = document.querySelectorAll('[data-lang-key]');
  
  elements.forEach(element => {
    const key = element.dataset.langKey;
    const translation = translations[lang]?.[key];
    
    if (translation) {
      // Vérifier si c'est un input ou un autre élément
      if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
        if (element.placeholder !== undefined) {
          element.placeholder = translation;
        }
      } else {
        element.textContent = translation;
      }
    }
  });
  
  // Mettre à jour la direction du texte si nécessaire (pour l'arabe par exemple)
  document.documentElement.setAttribute('lang', lang);
  
  // Déclencher un événement personnalisé pour les autres scripts
  window.dispatchEvent(new CustomEvent('languageChanged', { detail: { lang } }));
}

// ========================================
// FONCTION UTILITAIRE POUR OBTENIR UNE TRADUCTION
// ========================================
function getTranslation(key) {
  return translations[currentLang]?.[key] || translations['fr'][key] || key;
}

// Export pour utilisation globale
window.getTranslation = getTranslation;
window.currentLang = () => currentLang;

// ========================================
// ÉCOUTEUR D'ÉVÉNEMENT POUR CHANGEMENT DE LANGUE
// ========================================
window.addEventListener('languageChanged', function(e) {
  console.log('Langue changée:', e.detail.lang);
  // Ici on peut ajouter d'autres traitements si nécessaire
});
