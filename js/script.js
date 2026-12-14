const header = document.getElementById("header");
const navToggle = document.getElementById("navToggler");
const navigation = document.getElementById("navigation");
const drawer = matchMedia("(max-width: 991px)");
const pages = new Map([...document.querySelectorAll(".page")].map((page) => [page.id, page]));
const menuLinks = navigation.querySelectorAll("[data-page]");
const modeToggle = document.getElementById("mode-toggle");
const preferredLight = matchMedia("(prefers-color-scheme: light)");

function setDrawer(open) {
  if (drawer.matches && !open && navigation.contains(document.activeElement)) {
    navToggle.focus();
  }
  header.classList.toggle("active", open);
  navToggle.setAttribute("aria-expanded", String(open));
  navigation.inert = drawer.matches && !open;
}

setDrawer(false);
drawer.addEventListener("change", () => setDrawer(false));
navToggle.addEventListener("click", () => setDrawer(!header.classList.contains("active")));
document.addEventListener("click", (event) => {
  if (header.classList.contains("active") && !header.contains(event.target)) {
    setDrawer(false);
  }
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && header.classList.contains("active")) {
    setDrawer(false);
    navToggle.focus();
  }
});

function setMood(light, savedTheme) {
  document.body.classList.toggle("light", light);
  document.body.classList.toggle("dark", !light);
  document.documentElement.classList.remove("theme-1", "theme-2", "theme-3", "theme-4", "theme-5");
  const theme = /^theme-[1-5]$/.test(savedTheme) ? savedTheme : (light ? "theme-4" : "theme-1");
  document.documentElement.classList.add(theme);
  modeToggle.firstElementChild.className = light ? "fas fa-moon" : "fas fa-sun";
  modeToggle.setAttribute("aria-pressed", String(light));
}

const savedMood = localStorage.getItem("mood");
setMood(savedMood === null ? preferredLight.matches : savedMood === "1", localStorage.getItem("theme"));
modeToggle.addEventListener("click", () => {
  const light = document.body.classList.contains("dark");
  const theme = light ? "theme-4" : "theme-1";
  setMood(light, theme);
  localStorage.setItem("mood", light ? "1" : "2");
  localStorage.setItem("theme", theme);
});

function setActivePage(pageId) {
  pages.forEach((page, id) => page.classList.toggle("active", id === pageId));
  menuLinks.forEach((link) => {
    const active = link.dataset.page === pageId;
    link.classList.toggle("active", active);
    if (active) link.setAttribute("aria-current", "page");
    else link.removeAttribute("aria-current");
  });
  setDrawer(false);
}

if (pages.has("home")) {
  const initialPage = document.querySelector(".page.active").id;
  const updateFromLocation = () => {
    const hash = location.hash.slice(1);
    const page = location.pathname.split("/").filter(Boolean)[1] ?? initialPage;
    setActivePage(pages.has(hash) ? hash : (pages.has(page) ? page : initialPage));
  };

  document.querySelectorAll(".targeted-link[data-page]").forEach((link) => {
    link.addEventListener("click", (event) => {
      const destination = link.dataset.page;
      if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey ||
          event.shiftKey || event.altKey || !pages.has(destination)) return;
      event.preventDefault();
      if (location.href !== link.href) history.pushState(null, "", link.href);
      setActivePage(destination);
    });
  });

  if (location.hash) updateFromLocation();
  window.addEventListener("popstate", updateFromLocation);
  window.addEventListener("hashchange", updateFromLocation);
}
