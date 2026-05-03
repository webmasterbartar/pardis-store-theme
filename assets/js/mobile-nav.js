(function () {
  "use strict";

  function isMobileNavViewport() {
    return window.matchMedia("(max-width: 767px)").matches;
  }

  function getRoot() {
    return document.getElementById("ps-mobile-nav");
  }

  function setOpen(isOpen) {
    var root = getRoot();
    if (!root) return;
    if (isOpen) {
      root.classList.add("is-open");
    } else {
      root.classList.remove("is-open");
    }
    root.setAttribute("aria-hidden", isOpen ? "false" : "true");
    document.body.classList.toggle("ps-mobile-nav-open", isOpen);
    if (isOpen) {
      root.removeAttribute("inert");
    } else {
      root.setAttribute("inert", "");
    }
  }

  function openNav() {
    if (window.matchMedia("(max-width: 767px)").matches) {
      var drawer = document.querySelector(".cart-drawer");
      var cb = document.querySelector(".cart-backdrop");
      if (drawer) drawer.classList.remove("is-open");
      if (cb) cb.classList.remove("is-open");
      document.body.classList.remove("cart-drawer-open");
    }
    setOpen(true);
  }

  function closeNav() {
    setOpen(false);
  }

  function switchRoot(index) {
    var root = getRoot();
    if (!root) return;
    var idx = parseInt(String(index), 10);
    if (isNaN(idx)) return;

    var tabs = root.querySelectorAll(".ps-mobile-nav__root");
    var panes = root.querySelectorAll(".ps-mobile-nav__pane");

    tabs.forEach(function (btn, i) {
      var on = i === idx;
      btn.classList.toggle("is-active", on);
      btn.setAttribute("aria-selected", on ? "true" : "false");
    });

    var prevAttr = root.getAttribute("data-ps-mobile-root");
    var prev = prevAttr === null || prevAttr === "" ? null : parseInt(prevAttr, 10);
    if (prev !== idx) {
      root.setAttribute("data-ps-mobile-root", String(idx));
      root.querySelectorAll(".ps-mobile-nav__nest").forEach(function (n) {
        n.setAttribute("hidden", "");
      });
      root.querySelectorAll(".ps-mobile-nav__sub-toggle").forEach(function (t) {
        t.setAttribute("aria-expanded", "false");
      });
    }

    panes.forEach(function (pane, i) {
      if (i === idx) {
        pane.removeAttribute("hidden");
        pane.classList.add("is-active");
      } else {
        pane.setAttribute("hidden", "");
        pane.classList.remove("is-active");
      }
    });
  }

  document.addEventListener(
    "click",
    function (e) {
      if (!isMobileNavViewport()) return;
      var trigger = e.target.closest(".ps-mobile-menu-trigger");
      if (trigger) {
        e.preventDefault();
        e.stopPropagation();
        openNav();
      }
    },
    true
  );

  function bindCloseControls() {
    var root = getRoot();
    if (!root) return;
    var closes = root.querySelectorAll(".ps-mobile-nav__close");
    closes.forEach(function (btn) {
      btn.addEventListener(
        "click",
        function (e) {
          e.preventDefault();
          e.stopPropagation();
          closeNav();
        },
        false
      );
      btn.addEventListener(
        "touchend",
        function (e) {
          if (!root.classList.contains("is-open")) return;
          e.preventDefault();
          closeNav();
        },
        { passive: false }
      );
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bindCloseControls);
  } else {
    bindCloseControls();
  }

  document.addEventListener("click", function (e) {
    var root = getRoot();
    if (!root || !root.classList.contains("is-open")) return;

    if (e.target.closest(".ps-mobile-nav__close")) {
      e.preventDefault();
      e.stopPropagation();
      closeNav();
    }
  });

  document.addEventListener("click", function (e) {
    var root = getRoot();
    if (!root) return;
    var tab = e.target.closest(".ps-mobile-nav__root");
    if (!tab || !root.contains(tab)) return;
    var ix = tab.getAttribute("data-root-index");
    if (ix !== null) switchRoot(ix);
  });

  document.addEventListener("click", function (e) {
    var shell = getRoot();
    if (!shell || !shell.classList.contains("is-open")) return;
    var toggle = e.target.closest(".ps-mobile-nav__sub-toggle");
    if (!toggle || !shell.contains(toggle)) return;
    e.preventDefault();
    var nestId = toggle.getAttribute("aria-controls");
    var nest = nestId ? document.getElementById(nestId) : null;
    if (!nest) return;
    var expanded = toggle.getAttribute("aria-expanded") === "true";
    toggle.setAttribute("aria-expanded", expanded ? "false" : "true");
    if (expanded) {
      nest.setAttribute("hidden", "");
    } else {
      nest.removeAttribute("hidden");
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    var root = getRoot();
    if (root && root.classList.contains("is-open")) closeNav();
  });

  window.psMobileNav = { open: openNav, close: closeNav };
})();
