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

  var menuViewportWidth = window.innerWidth;
  window.addEventListener("resize", function () {
    // Mobile browser chrome changes height while scrolling; keep the menu open.
    if (window.innerWidth === menuViewportWidth) return;
    menuViewportWidth = window.innerWidth;
    var returnFocus = navigation.contains(document.activeElement);
    closeMenu();
    if (returnFocus) toggle.focus();
  });

  document.addEventListener("click", function (event) {
    var link = event.target.closest('a[data-track="outbound-link"], a[data-track="internal-link"], a[href^="https://lowvoltvault.com"]');

    if (!link || typeof window.gtag !== "function" || navigator.doNotTrack === "1" || navigator.globalPrivacyControl === true) {
      return;
    }

    var destination;
    try {
      destination = new URL(link.getAttribute("data-link-url") || link.href, window.location.href);
    } catch (_) { return; }
    if (!/^https?:$/.test(destination.protocol) || destination.username || destination.password) return;

    // Analytics receives public paths and fixed labels, never destination queries/fragments.
    // The actual href (including all affiliate and campaign parameters) stays untouched.
    var placement = link.getAttribute("data-link-placement") || destination.searchParams.get("utm_content") || "other";
    if (!/^[a-z0-9][a-z0-9_-]{0,79}$/.test(placement)) placement = "other";
    var publicPaths = ["/", "/about/", "/businesses-projects/", "/digital-products/", "/tools-resources/", "/links/", "/contact/", "/merch/"];
    var sourcePath = publicPaths.includes(window.location.pathname) ? window.location.pathname : "/other/";
    var referrerOrigin = "";
    try {
      var referrer = new URL(document.referrer);
      if (/^https?:$/.test(referrer.protocol)) referrerOrigin = referrer.origin;
    } catch (_) { /* No valid web referrer. */ }
    window.gtag("event", link.getAttribute("data-track") === "internal-link" ? "internal_click" : "outbound_click", {
      link_category: link.getAttribute("data-link-category") || "external",
      link_label: link.getAttribute("data-link-label") || link.textContent.trim(),
      link_url: destination.origin + destination.pathname,
      link_group: link.getAttribute("data-link-group") || "other",
      link_placement: placement,
      source_path: sourcePath,
      page_location: window.location.origin + sourcePath,
      page_referrer: referrerOrigin
    });
  });
})();
