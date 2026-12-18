/**
 * Knect Biz Preview-Page Look Counter (Rules 7.1-7.1.6)
 * - Fires only on real, visible human views (skips bots, webdriver, prerender/prefetch)
 * - Deduplicates per browser session via sessionStorage
 * - Sends zero visitor PII (only preview slug + optional referrer host)
 * - Fails silently if offline or endpoint unavailable
 */
(function () {
  "use strict";
  try {
    if (typeof window === "undefined" || typeof document === "undefined") return;
    if (navigator.webdriver) return;

    var ua = navigator.userAgent || "";
    if (/bot|crawl|spider|slurp|lighthouse|headless|preview|facebookexternalhit|slackbot|discordbot|twitterbot|linkedinbot|whatsapp|curl|wget|python/i.test(ua)) {
      return;
    }

    var scriptEl = document.currentScript;
    var slug = (scriptEl && scriptEl.getAttribute("data-slug")) ||
      (document.body && document.body.getAttribute("data-preview-slug")) ||
      window.location.pathname.replace(/^\/+|\/+$/g, "") ||
      "index";

    slug = slug.toLowerCase().replace(/[^a-z0-9/_-]/g, "").slice(0, 80);
    if (!slug) return;

    var endpoint = (scriptEl && scriptEl.getAttribute("data-endpoint")) || "/api/track-look.php";
    var sessionKey = "knect_look_" + slug;

    try {
      if (window.sessionStorage && window.sessionStorage.getItem(sessionKey)) {
        return;
      }
    } catch (_) {}

    function sendLook() {
      if (document.visibilityState && document.visibilityState !== "visible") return;
      try {
        if (window.sessionStorage) window.sessionStorage.setItem(sessionKey, "1");
      } catch (_) {}

      var refHost = "";
      try {
        if (document.referrer) refHost = new URL(document.referrer).hostname.slice(0, 80);
      } catch (_) {}

      var payload = JSON.stringify({ slug: slug, ref: refHost });

      if (navigator.sendBeacon) {
        var blob = new Blob([payload], { type: "application/json" });
        navigator.sendBeacon(endpoint, blob);
      } else if (window.fetch) {
        window.fetch(endpoint, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: payload,
          keepalive: true,
          credentials: "omit"
        }).catch(function () {});
      }
    }

    if (document.visibilityState === "visible") {
      window.setTimeout(sendLook, 800);
    } else {
      document.addEventListener("visibilitychange", function onVis() {
        if (document.visibilityState === "visible") {
          document.removeEventListener("visibilitychange", onVis);
          window.setTimeout(sendLook, 800);
        }
      });
    }
  } catch (_) {
    // Fail silently
  }
})();
