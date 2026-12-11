/* Microbes Media: small progressive enhancements. The site works without JS. */
(function () {
  "use strict";

  /* Mobile menu */
  var header = document.querySelector(".site-header");
  var toggle = document.querySelector(".menu-toggle");
  if (header && toggle) {
    toggle.addEventListener("click", function () {
      var open = header.classList.toggle("menu-open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && header.classList.contains("menu-open")) {
        header.classList.remove("menu-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.focus();
      }
    });
    window.matchMedia("(min-width: 1000px)").addEventListener("change", function (m) {
      if (m.matches) { header.classList.remove("menu-open"); toggle.setAttribute("aria-expanded", "false"); }
    });
  }

  /* Hero slider */
  var hero = document.querySelector("[data-slider]");
  if (hero) {
    var slides = hero.querySelectorAll(".hero__slide");
    var dots = hero.querySelectorAll(".hero__dot");
    var current = 0, timer = null;
    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    function go(i) {
      current = (i + slides.length) % slides.length;
      slides.forEach(function (s, n) {
        var on = n === current;
        s.classList.toggle("is-active", on);
        s.setAttribute("aria-hidden", on ? "false" : "true");
        s.querySelectorAll("a, button").forEach(function (el) { el.tabIndex = on ? 0 : -1; });
      });
      dots.forEach(function (d, n) { d.setAttribute("aria-current", n === current ? "true" : "false"); });
    }
    function start() { if (!reduce && slides.length > 1) { stop(); timer = setInterval(function () { go(current + 1); }, 6500); } }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    dots.forEach(function (d, n) { d.addEventListener("click", function () { go(n); start(); }); });
    var prev = hero.querySelector("[data-prev]"), next = hero.querySelector("[data-next]");
    if (prev) prev.addEventListener("click", function () { go(current - 1); start(); });
    if (next) next.addEventListener("click", function () { go(current + 1); start(); });
    hero.addEventListener("mouseenter", stop);
    hero.addEventListener("mouseleave", start);
    hero.addEventListener("focusin", stop);
    document.addEventListener("visibilitychange", function () { document.hidden ? stop() : start(); });
    var x0 = null;
    hero.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener("touchend", function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 40) { go(current + (dx < 0 ? 1 : -1)); start(); }
      x0 = null;
    });
    go(0); start();
  }

  /* Product list filter */
  var filter = document.querySelector("[data-product-filter]");
  if (filter) {
    var rows = document.querySelectorAll("[data-product-row]");
    var groups = document.querySelectorAll("[data-group-row]");
    var count = document.querySelector("[data-result-count]");
    var empty = document.querySelector("[data-empty]");
    var total = rows.length;
    function apply() {
      var q = filter.value.trim().toLowerCase();
      var shown = 0, visibleGroups = {};
      rows.forEach(function (r) {
        var hit = !q || r.getAttribute("data-search").indexOf(q) !== -1;
        r.hidden = !hit;
        if (hit) { shown++; visibleGroups[r.getAttribute("data-group")] = true; }
      });
      groups.forEach(function (g) { g.hidden = !visibleGroups[g.getAttribute("data-group")]; });
      if (count) count.textContent = q ? shown + " of " + total + " products" : total + " products";
      if (empty) empty.hidden = shown !== 0;
    }
    filter.addEventListener("input", apply);
    apply();
  }

  /* Generic list filter (Documents > data sheets) */
  document.querySelectorAll("[data-list-filter]").forEach(function (input) {
    var key = input.getAttribute("data-list-filter");
    var list = document.querySelector('[data-list="' + key + '"]');
    var rows = list ? list.querySelectorAll("[data-list-row]") : [];
    var count = document.querySelector('[data-list-count="' + key + '"]');
    var empty = document.querySelector('[data-list-empty="' + key + '"]');
    input.addEventListener("input", function () {
      var q = input.value.trim().toLowerCase(), shown = 0;
      rows.forEach(function (r) { var hit = !q || r.getAttribute("data-search").indexOf(q) !== -1; r.hidden = !hit; if (hit) shown++; });
      if (count) count.textContent = q ? shown + " of " + rows.length + " data sheets" : rows.length + " data sheets";
      if (empty) empty.hidden = shown !== 0;
      if (list) list.hidden = shown === 0;
    });
  });

  /* Certificates of Analysis search */
  var docForm = document.querySelector("[data-doc-search]");
  if (docForm) {
    var docInput = docForm.querySelector("input");
    var docOut = document.querySelector("[data-doc-result]");
    var docs = [];
    try { docs = JSON.parse(document.getElementById("coa-data").textContent); } catch (e) { docs = []; }
    docForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var q = docInput.value.trim().toLowerCase();
      docOut.hidden = false;
      if (!q) { docOut.innerHTML = '<p class="muted">Enter a document title above and click search.</p>'; return; }
      var hits = docs.filter(function (d) { return (d.title + " " + (d.lot || "")).toLowerCase().indexOf(q) !== -1; });
      if (!hits.length) {
        docOut.innerHTML = '<p class="empty">No certificate matches “' + escapeHtml(docInput.value.trim()) + '”. Email <strong>info@microbesmedia.com</strong> with the product code and lot number and we will send it to you.</p>';
        return;
      }
      docOut.innerHTML = '<ul class="doc-list">' + hits.map(function (d) {
        return '<li><span class="doc-name">' + ICON_DOC + escapeHtml(d.title) + '</span><a class="btn btn--outline btn--sm" href="' + encodeURI(d.url) + '" target="_blank" rel="noopener">Download PDF</a></li>';
      }).join("") + "</ul>";
    });
  }
  var ICON_DOC = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>';
  function escapeHtml(s) { return s.replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }

  /* Enquiry forms. Set data-endpoint on the <form> (e.g. Formspree or your
     own API) to send submissions; without one the visitor's email app opens. */
  document.querySelectorAll("form[data-enquiry]").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.reportValidity()) return;
      var status = form.querySelector(".form__status");
      var data = new FormData(form);
      var endpoint = form.getAttribute("data-endpoint");
      function show(msg) { if (status) { status.hidden = false; status.textContent = msg; } }
      if (endpoint) {
        data.append("_subject", "Website enquiry: " + (data.get("subject") || ""));
        data.append("_replyto", data.get("email") || "");
        var btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = "Sending…"; }
        fetch(endpoint, { method: "POST", body: data, headers: { Accept: "application/json" } })
          .then(function (r) { if (!r.ok) throw new Error(); form.reset(); show("Thank you. Your message has been sent. Our team will be in touch soon."); })
          .catch(function () { show("Your message could not be sent. Please email info@microbesmedia.com or call +91-7428385188."); })
          .then(function () { if (btn) { btn.disabled = false; btn.textContent = "Submit"; } });
        return;
      }
      var body = "Name: " + data.get("name") + "\nEmail: " + data.get("email") + "\n\n" + (data.get("message") || "");
      window.location.href = "mailto:info@microbesmedia.com?subject=" + encodeURIComponent(data.get("subject") || "Website enquiry") + "&body=" + encodeURIComponent(body);
      show("Your email app should open with this message ready to send. If it does not, write to info@microbesmedia.com.");
    });
  });
})();
