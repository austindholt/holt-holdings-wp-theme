(function () {
  var toggle = document.querySelector(".menu-toggle");
  var navigation = document.querySelector(".primary-navigation");

  if (!toggle || !navigation) {
    return;
  }

  function closeMenu() {
    navigation.classList.remove("is-open");
    toggle.setAttribute("aria-expanded", "false");
  }

  toggle.addEventListener("click", function () {
    var isOpen = navigation.classList.toggle("is-open");
    toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape" && navigation.classList.contains("is-open")) {
      closeMenu();
      toggle.focus();
    }
  });

  navigation.addEventListener("click", function (event) {
    if (!event.target.closest("a")) {
      return;
    }

    closeMenu();
  });

  document.addEventListener("click", function (event) {
    if (!navigation.contains(event.target) && !toggle.contains(event.target)) closeMenu();
  });

  document.addEventListener("focusin", function (event) {
    if (!navigation.contains(event.target) && !toggle.contains(event.target)) closeMenu();
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth >= 1040) closeMenu();
  });

  document.addEventListener("click", function (event) {
    var link = event.target.closest('a[data-track="outbound-link"], a[href^="https://lowvoltvault.com"]');

    if (!link || typeof window.gtag !== "function" || navigator.doNotTrack === "1" || navigator.globalPrivacyControl === true) {
      return;
    }

    window.gtag("event", "outbound_click", {
      link_category: link.getAttribute("data-link-category") || "external",
      link_label: link.getAttribute("data-link-label") || link.textContent.trim(),
      link_url: link.getAttribute("data-link-url") || link.href,
      link_group: link.getAttribute("data-link-group") || "other",
      link_placement: link.getAttribute("data-link-placement") || new URL(link.href).searchParams.get("utm_content") || "other",
      source_path: window.location.pathname
    });
  });
})();
