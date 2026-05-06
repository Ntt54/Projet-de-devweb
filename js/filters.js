/* ========================================
   FILTERS.JS - Filtres Publications, Équipe, Projets
   Laboratoire de Recherche IUT Fotso Victor
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
  
  // ========================================
  // FILTRES PUBLICATIONS (TYPE + ANNÉE)
  // ========================================
  const publicationFilters = document.querySelectorAll('.publication-filter');
  const publicationItems = document.querySelectorAll('.publication-item');
  const yearFilter = document.querySelector('#year-filter');
  const typeFilters = document.querySelectorAll('.type-filter');
  
  function filterPublications() {
    const selectedType = document.querySelector('.type-filter.active')?.dataset.type || 'all';
    const selectedYear = yearFilter?.value || 'all';
    
    let visibleCount = 0;
    
    publicationItems.forEach(item => {
      const itemType = item.dataset.type;
      const itemYear = item.dataset.year;
      
      const matchesType = selectedType === 'all' || itemType === selectedType;
      const matchesYear = selectedYear === 'all' || itemYear === selectedYear;
      
      if (matchesType && matchesYear) {
        item.style.display = '';
        visibleCount++;
      } else {
        item.style.display = 'none';
      }
    });
    
    // Afficher message si aucun résultat
    showNoResults(publicationItems[0]?.parentElement, visibleCount, 'Aucune publication disponible pour ce filtre.');
  }
  
  if (typeFilters.length > 0) {
    typeFilters.forEach(filter => {
      filter.addEventListener('click', function() {
        typeFilters.forEach(f => f.classList.remove('active'));
        this.classList.add('active');
        filterPublications();
      });
    });
  }
  
  if (yearFilter) {
    yearFilter.addEventListener('change', filterPublications);
  }
  
  // ========================================
  // FILTRES ÉQUIPE (CATÉGORIE)
  // ========================================
  const teamFilters = document.querySelectorAll('.team-filter');
  const teamMembers = document.querySelectorAll('.team-member');
  
  function filterTeam() {
    const selectedCategory = document.querySelector('.team-filter.active')?.dataset.category || 'all';
    
    let visibleCount = 0;
    
    teamMembers.forEach(member => {
      const memberCategory = member.dataset.category;
      
      if (selectedCategory === 'all' || memberCategory === selectedCategory) {
        member.style.display = '';
        visibleCount++;
      } else {
        member.style.display = 'none';
      }
    });
    
    showNoResults(teamMembers[0]?.parentElement, visibleCount, 'Aucun membre trouvé dans cette catégorie.');
  }
  
  if (teamFilters.length > 0) {
    teamFilters.forEach(filter => {
      filter.addEventListener('click', function() {
        teamFilters.forEach(f => f.classList.remove('active'));
        this.classList.add('active');
        filterTeam();
      });
    });
  }
  
  // ========================================
  // FILTRES PROJETS (STATUT)
  // ========================================
  const projectFilters = document.querySelectorAll('.project-filter');
  const projectItems = document.querySelectorAll('.project-item');
  
  function filterProjects() {
    const selectedStatus = document.querySelector('.project-filter.active')?.dataset.status || 'all';
    
    let visibleCount = 0;
    
    projectItems.forEach(item => {
      const itemStatus = item.dataset.status;
      
      if (selectedStatus === 'all' || itemStatus === selectedStatus) {
        item.style.display = '';
        visibleCount++;
      } else {
        item.style.display = 'none';
      }
    });
    
    showNoResults(projectItems[0]?.parentElement, visibleCount, 'Aucun projet trouvé pour ce statut.');
  }
  
  if (projectFilters.length > 0) {
    projectFilters.forEach(filter => {
      filter.addEventListener('click', function() {
        projectFilters.forEach(f => f.classList.remove('active'));
        this.classList.add('active');
        filterProjects();
      });
    });
  }
  
  // ========================================
  // FILTRES ACTUALITÉS (CATÉGORIE)
  // ========================================
  const newsFilters = document.querySelectorAll('.news-filter');
  const newsItems = document.querySelectorAll('.news-item');
  
  function filterNews() {
    const selectedCategory = document.querySelector('.news-filter.active')?.dataset.category || 'all';
    
    let visibleCount = 0;
    
    newsItems.forEach(item => {
      const itemCategory = item.dataset.category;
      
      if (selectedCategory === 'all' || itemCategory === selectedCategory) {
        item.style.display = '';
        visibleCount++;
      } else {
        item.style.display = 'none';
      }
    });
    
    showNoResults(newsItems[0]?.parentElement, visibleCount, 'Aucune actualité pour le moment.');
  }
  
  if (newsFilters.length > 0) {
    newsFilters.forEach(filter => {
      filter.addEventListener('click', function() {
        newsFilters.forEach(f => f.classList.remove('active'));
        this.classList.add('active');
        filterNews();
      });
    });
  }
  
  // ========================================
  // FONCTION UTILITAIRE: AFFICHER MESSAGE "NO RESULTS"
  // ========================================
  function showNoResults(container, count, message) {
    if (!container) return;
    
    let noResultsMsg = container.querySelector('.no-results');
    
    if (count === 0) {
      if (!noResultsMsg) {
        noResultsMsg = document.createElement('div');
        noResultsMsg.className = 'no-results';
        noResultsMsg.textContent = message;
        container.appendChild(noResultsMsg);
      }
      noResultsMsg.style.display = 'block';
    } else {
      if (noResultsMsg) {
        noResultsMsg.style.display = 'none';
      }
    }
  }
  
  // ========================================
  // FILTRE AXES DE RECHERCHE (OPTIONNEL)
  // ========================================
  const axisFilters = document.querySelectorAll('.axis-filter');
  const axisItems = document.querySelectorAll('.axis-item');
  
  if (axisFilters.length > 0 && axisItems.length > 0) {
    axisFilters.forEach(filter => {
      filter.addEventListener('click', function() {
        axisFilters.forEach(f => f.classList.remove('active'));
        this.classList.add('active');
        
        const selectedDomain = this.dataset.domain;
        
        axisItems.forEach(item => {
          const itemDomain = item.dataset.domain;
          
          if (selectedDomain === 'all' || itemDomain === selectedDomain) {
            item.style.display = '';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
  }
  
});

// ========================================
// INITIALISATION DES FILTRES AU CHARGEMENT
// ========================================
window.addEventListener('load', function() {
  // Activer le premier filtre par défaut s'il n'y en a pas d'actif
  document.querySelectorAll('.filters').forEach(filterContainer => {
    const activeFilter = filterContainer.querySelector('.filter-btn.active');
    if (!activeFilter) {
      const firstFilter = filterContainer.querySelector('.filter-btn');
      if (firstFilter) {
        firstFilter.classList.add('active');
      }
    }
  });
});
