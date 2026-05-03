(function () {
  "use strict";

  function getEls() {
    return {
      openBtn: document.querySelector(".ps-cart-button"),
      floatingOpenBtn: document.querySelector(".floating-cart-button"),
      backdrop: document.querySelector(".cart-backdrop"),
      drawer: document.querySelector(".cart-drawer"),
      closeBtn: document.querySelector(".cart-close-button"),
      list: document.querySelector(".js-cart-items"),
      count: document.querySelector(".js-cart-count"),
      badge: document.querySelector(".ps-cart-badge"),
      subtotal: document.querySelector(".js-cart-subtotal"),
      total: document.querySelector(".js-cart-total"),
    };
  }

  function updateCountUI(count) {
    var els = getEls();
    if (els.count) {
      els.count.textContent = String(count);
    }
    if (els.badge) {
      els.badge.textContent = String(count);
      els.badge.setAttribute("data-count", String(count));
    }
  }

  function setOpenState(isOpen) {
    var els = getEls();
    if (!els.drawer || !els.backdrop) return;
    if (isOpen && window.psMobileNav && typeof window.psMobileNav.close === "function") {
      window.psMobileNav.close();
    }
    els.drawer.classList.toggle("is-open", isOpen);
    els.backdrop.classList.toggle("is-open", isOpen);
    document.body.classList.toggle("cart-drawer-open", isOpen);
  }

  function post(action, payload) {
    var config = window.helloHeaderCart || {};
    var body = new URLSearchParams();
    body.append("action", action);
    body.append("nonce", config.nonce || "");
    Object.keys(payload || {}).forEach(function (key) {
      body.append(key, payload[key]);
    });

    return fetch(config.ajax_url || "/wp-admin/admin-ajax.php", {
      method: "POST",
      credentials: "same-origin",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: body.toString(),
    }).then(function (res) { return res.json(); });
  }

  function renderCart(data) {
    if (!data || !data.success || !data.data) return;
    var payload = data.data;
    var els = getEls();
    if (els.list) els.list.innerHTML = payload.items_html || "";
    if (els.subtotal) els.subtotal.innerHTML = payload.subtotal_html || "۰ تومان";
    if (els.total) els.total.innerHTML = payload.total_html || "۰ تومان";
    updateCountUI(payload.count || 0);
  }

  function refreshCart() {
    return post("hello_header_cart_data", {}).then(renderCart).catch(function () {});
  }

  function scheduleCartRefresh(delays) {
    (delays || [0]).forEach(function (delay) {
      window.setTimeout(refreshCart, delay);
    });
  }

  /** هم‌تراز با مگا منو: آف‌کنواس در @media (max-width: 768px) */
  function isMobileViewport() {
    return window.matchMedia("(max-width: 768px)").matches;
  }

  function setMegaMenuOpenState(isOpen) {
    var megaMenu = document.querySelector(".ps-header-nav .mega-menu-container .mega-menu");
    var megaButton = document.querySelector(".ps-header-nav .mega-menu-container .mega-menu-button");
    if (!megaMenu) return;
    megaMenu.classList.toggle("active", isOpen);
    megaMenu.setAttribute("aria-hidden", isOpen ? "false" : "true");
    if (megaButton) {
      megaButton.setAttribute("aria-expanded", isOpen ? "true" : "false");
    }
    document.body.classList.toggle("ps-mobile-menu-open", isOpen);
  }

  document.addEventListener("click", function (e) {
    if (e.target.closest("#ps-mobile-nav.is-open")) {
      return;
    }
    var openTrigger = e.target.closest(".ps-cart-button");
    var floatingOpenTrigger = e.target.closest(".floating-cart-button");
    var closeTrigger = e.target.closest(".cart-close-button");
    var backdrop = e.target.closest(".cart-backdrop");
    var qtyBtn = e.target.closest(".qty-button[data-cart-item-key]");
    var removeBtn = e.target.closest(".cart-item-delete[data-cart-item-key]");
    var addToCartBtn = e.target.closest(".product-cart-button[data-product-id]");
    var wooAddToCartTrigger = e.target.closest(
      ".add_to_cart_button, .ajax_add_to_cart, .single_add_to_cart_button, button[name='add-to-cart']"
    );

    if (isMobileViewport()) {
      var megaMenuOverlay = e.target.closest(".ps-header-nav .mega-menu");
      if (megaMenuOverlay && e.target.classList.contains("mega-menu")) {
        e.preventDefault();
        setMegaMenuOpenState(false);
        return;
      }
    }

    if (openTrigger) {
      e.preventDefault();
      setOpenState(true);
      refreshCart();
      return;
    }

    if (floatingOpenTrigger) {
      e.preventDefault();
      setOpenState(true);
      refreshCart();
      return;
    }

    if (closeTrigger || backdrop) {
      e.preventDefault();
      setOpenState(false);
      return;
    }

    if (removeBtn) {
      e.preventDefault();
      post("hello_header_cart_update", {
        cart_item_key: removeBtn.getAttribute("data-cart-item-key"),
        op: "remove",
      }).then(renderCart).catch(function () {});
      return;
    }

    if (qtyBtn) {
      e.preventDefault();
      post("hello_header_cart_update", {
        cart_item_key: qtyBtn.getAttribute("data-cart-item-key"),
        op: qtyBtn.getAttribute("data-op") || "inc",
      }).then(renderCart).catch(function () {});
      return;
    }

    // Fallback for custom add-to-cart buttons that don't trigger Woo events
    if (addToCartBtn) {
      scheduleCartRefresh([300, 800, 1400]);
    }

    // Fallback for Woo add-to-cart triggers when no event fires
    if (wooAddToCartTrigger) {
      scheduleCartRefresh([300, 800, 1400]);
    }
  }, true);

  // WooCommerce standard event for most AJAX add-to-cart flows
  if (window.jQuery) {
    window.jQuery(document.body).on(
      "added_to_cart removed_from_cart wc_fragment_refresh wc_fragments_refreshed wc_fragments_loaded updated_wc_div updated_cart_totals",
      function () {
        scheduleCartRefresh([0, 250]);
      }
    );

    // Single-product forms and some plugins skip standard Woo events.
    window.jQuery(document).on("submit", "form.cart", function () {
      scheduleCartRefresh([500, 1100, 1800]);
    });

    // Catch WC ajax endpoints as a universal fallback.
    window.jQuery(document).ajaxComplete(function (_event, xhr, settings) {
      var url = (settings && settings.url) || "";
      if (
        /wc-ajax=add_to_cart/.test(url) ||
        /wc-ajax=get_refreshed_fragments/.test(url) ||
        /wc-ajax=remove_from_cart/.test(url) ||
        /wc-ajax=update_cart/.test(url) ||
        /action=woocommerce_ajax_add_to_cart/.test(url)
      ) {
        if (xhr && xhr.status >= 200 && xhr.status < 300) {
          scheduleCartRefresh([100, 450]);
        }
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    refreshCart();
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      setMegaMenuOpenState(false);
    }
  });
})();
