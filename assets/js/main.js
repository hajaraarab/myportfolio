const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('active');
    }
  });
}, { threshold: 0.1 });

// Selecteer alle secties die moeten 'onthullen'
document.querySelectorAll('.container, .about-me-section, .tools-banner, footer').forEach(section => {
  section.classList.add('reveal');
  observer.observe(section);
});