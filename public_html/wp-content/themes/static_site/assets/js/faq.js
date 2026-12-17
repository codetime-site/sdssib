const itemss = document.querySelectorAll(".accordion button");

function toggleAccordion() {
  const itemToggle = this.getAttribute('aria-expanded');

  for (i = 0; i < itemss.length; i++) {
    itemss[i].setAttribute('aria-expanded', 'false');
  }

  if (itemToggle == 'false') {
    this.setAttribute('aria-expanded', 'true');
  }
}

itemss.forEach(item => item.addEventListener('click', toggleAccordion));


// colors 
const toggleBtn = document.querySelector('#theme-toggle');

toggleBtn.addEventListener('click', () => {
  const html = document.documentElement;
  const isDark = html.getAttribute('theme_dark') === 'bd-dark';

  if (isDark) {
    html.removeAttribute('theme_dark');
  } else {
    html.setAttribute('theme_dark', 'bd-dark');
  }
});
