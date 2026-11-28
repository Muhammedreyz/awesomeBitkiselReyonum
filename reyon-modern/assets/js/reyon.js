/* Reyon Modern storefront script (jQuery is already loaded by WooCommerce). */
(function ($) {
	"use strict";
	var C = window.ReyonModern || {};
	var T = C.i18n || {};
	var $body = $(document.body);
	var ctx = C.isCart ? "page" : (C.isCheckout ? "checkout" : "");
	var t = function (k, v) {
		var s = T[k] || k;
		return s.replace(/\{(\w+)\}/g, function (_, n) { return v && v[n] !== undefined ? v[n] : ""; });
	};
	var store = {
		get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
		set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
	};

	/* ---------- cart state ---------- */
	function cartData() {
		var el = document.getElementById("sm-cart-data");
		try { return JSON.parse(el ? el.textContent : "{}"); } catch (e) { return {}; }
	}
	function qtyOf(pid) { var d = cartData(); return (d.items && d.items[pid]) || 0; }

	function stepperHtml(pid, q) {
		return '<div class="sm-stepper"><button type="button" data-dec="' + pid + '" aria-label="−">−</button><output aria-live="polite">' + t("in_cart", { n: "<b>" + q + "</b>" }) + '</output><button type="button" data-inc="' + pid + '" aria-label="+">+</button></div>';
	}
	function paintSteppers() {
		$(".sm-addwrap").each(function () {
			var $w = $(this), pid = $w.data("add"), q = qtyOf(pid);
			if (!$w.data("orig")) { $w.data("orig", $w.html()); }
			if (q > 0) { $w.html(stepperHtml(pid, q)); }
			else if ($w.find(".sm-stepper").length) { $w.html($w.data("orig")); }
		});
		$("[data-quick]").each(function () {
			var on = qtyOf($(this).data("quick")) > 0, round = $(this).hasClass("sm-rc__add");
			$(this).toggleClass("is-done", on).html(on ? "✓" : (round ? "+" : "+ " + t("add")));
		});
	}

	function applyFragments(res) {
		if (res && res.fragments) {
			$.each(res.fragments, function (sel, html) { $(sel).replaceWith(html); });
			$body.trigger("wc_fragments_refreshed");
		}
		$(".sm-badge").addClass("sm-bump");
		setTimeout(function () { $(".sm-badge").removeClass("sm-bump"); }, 400);
	}
	function afterCartChange() {
		if (C.isCheckout) { $body.trigger("update_checkout"); }
		paintSteppers();
		convertPrices();
	}
	function post(action, data) {
		return $.post(C.ajax, $.extend({ action: action, sm_ctx: ctx }, data));
	}
	/* Server refused (e.g. a single stick with nothing else in the cart): say why. */
	var toastTimer;
	function toast(msg, isErr) {
		var $toast = $(".sm-sheet");
		if (!$toast.length) { window.alert(msg); return; }
		$toast.html('<div class="sm-sheet__msg"></div><button type="button" class="sm-sheet__x" data-close aria-label="OK">×</button>')
			.toggleClass("is-err", !!isErr).find(".sm-sheet__msg").text(msg).end().addClass("is-on");
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { $toast.removeClass("is-on"); }, 5000);
	}
	$(document).on("click", ".sm-sheet [data-close]", function () { $(".sm-sheet").removeClass("is-on"); });
	function failed(res) {
		if (res && res.success === false) {
			toast((res.data && res.data.message) || t("addon_err"), true);
			return true;
		}
		return false;
	}
	/* Run a cart action, redraw the cart views, optionally open the drawer. */
	function cartAction(action, data, open) {
		$(".sm-cv").addClass("is-busy");
		return post(action, data).done(function (res) {
			if (failed(res)) { return; }
			applyFragments(res);
			afterCartChange();
			if (open) { openDrawer(); }
		}).always(function () { $(".sm-cv").removeClass("is-busy"); });
	}
	function setQty(pid, qty, open) { return cartAction("sm_cart_set", { pid: pid, qty: qty }, open); }

	/* ---------- drawer ---------- */
	var lastFocus;
	function openDrawer() {
		var $d = $(".sm-drawer");
		if (!$d.length || C.isCart || C.isCheckout) { return false; }
		lastFocus = document.activeElement;
		$d.addClass("is-open").attr("aria-hidden", "false");
		$("html").addClass("sm-lock");
		setTimeout(function () { $d.find(".sm-cv__x").trigger("focus"); }, 50);
		return true;
	}
	function closeDrawer() {
		$(".sm-drawer").removeClass("is-open").attr("aria-hidden", "true");
		$("html").removeClass("sm-lock");
		if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
	}
	$(document).on("click", "[data-drawer-close]", closeDrawer);
	$(document).on("keydown", function (e) { if (e.key === "Escape") { closeDrawer(); } });
	$(document).on("click", ".sm-act--cart, .sm-tab-cart", function (e) { if (openDrawer()) { e.preventDefault(); } });

	$body.on("added_to_cart", function () { paintSteppers(); convertPrices(); openDrawer(); });
	$body.on("wc_fragments_refreshed wc_fragments_loaded", function () { paintSteppers(); convertPrices(); });

	/* ---------- clicks ---------- */
	$(document).on("click", "[data-inc]", function () { var p = $(this).data("inc"); setQty(p, qtyOf(p) + 1); });
	$(document).on("click", "[data-dec]", function () { var p = $(this).data("dec"); setQty(p, Math.max(0, qtyOf(p) - 1)); });
	$(document).on("click", "[data-quick]", function () {
		var $b = $(this), p = $b.data("quick");
		if (qtyOf(p) > 0) { return; }
		$b.prop("disabled", true);
		setQty(p, 1, !$b.closest(".sm-cv").length).always(function () { $b.prop("disabled", false); });
	});
	/* "Add together": the pack chosen on this page plus an add-on-only item. */
	$(document).on("click", "[data-with]", function () {
		var $b = $(this), parts = String($b.data("with")).split(":");
		var main = parts[0] === "-1" ? currentPid() : parts[0];
		$b.prop("disabled", true);
		cartAction("sm_add_with", { main: main, addon: parts[1] }, true).always(function () { $b.prop("disabled", false); });
	});
	$(document).on("click", "[data-swap]", function (e) {
		e.preventDefault();
		var parts = String($(this).data("swap")).split(":");
		$(this).prop("disabled", true);
		cartAction("sm_cart_swap", { from: parts[0], to: parts[1] });
	});
	/* Quantity and remove on cart lines; removing a pack first offers a smaller one. */
	$(document).on("click", "[data-line]", function () {
		var $b = $(this), key = $b.data("line"), q = parseInt($b.data("q"), 10);
		var $ln = $b.closest(".sm-ln"), down = $ln.find("[data-down]").data("down");
		if (q === 0 && down && !$ln.data("asked")) {
			$ln.data("asked", 1);
			$('<div class="sm-downsell" role="alert"><strong></strong><span></span><div class="bts"><button type="button" class="keep"></button><button type="button" class="drop"></button></div></div>')
				.find("strong").text(t("down_t")).end()
				.find("span").text(down.text).end()
				.find(".keep").text(down.keep).attr("data-swap", down.key + ":" + down.to).end()
				.find(".drop").text(t("down_drop")).attr({ "data-line": key, "data-q": 0 }).end()
				.appendTo($ln.find(".sm-ln__body"));
			return;
		}
		cartAction("sm_cart_line", { key: key, qty: q });
	});
	/* Coupons */
	$(document).on("click", "[data-coupon]", function () { cartAction("sm_coupon", { code: $(this).data("coupon") }); });
	$(document).on("click", "[data-coupon-off]", function () { cartAction("sm_coupon", { off: $(this).data("coupon-off") }); });
	$(document).on("submit", "[data-coupon-form]", function (e) {
		e.preventDefault();
		var code = $.trim($(this).find("input").val());
		if (code) { cartAction("sm_coupon", { code: code }); }
	});
	$(document).on("click", "[data-copy]", function () {
		var $b = $(this), code = String($b.data("copy"));
		var done = function () { $b.find("small").text("✓"); };
		if (navigator.clipboard) { navigator.clipboard.writeText(code).then(done, done); } else { done(); }
	});
	$(document).on("click", ".sm-cv__go[aria-disabled=true]", function (e) { e.preventDefault(); toast(t("addon_err"), true); });

	/* Rate a product of a delivered order (Hesabım). */
	$(document).on("submit", "[data-rate-form]", function (e) {
		e.preventDefault();
		var $f = $(this), $m = $f.find(".sm-rate__msg");
		if (!$f.find("input[name=rating]:checked").length) { $m.text(t("review_rate")).addClass("is-err"); return; }
		$f.find("button").prop("disabled", true);
		$.post(C.ajax, $f.serialize() + "&action=sm_review").done(function (res) {
			var msg = (res && res.data && res.data.message) || "";
			$m.text(msg).toggleClass("is-err", !(res && res.success));
			if (res && res.success) { $f.addClass("is-done").find(".sm-rate__stars input, textarea, button").prop("disabled", true); }
		}).always(function () { if (!$f.hasClass("is-done")) { $f.find("button").prop("disabled", false); } });
	});

	/* Reorder from Hesabım. */
	$(document).on("click", "[data-reorder]", function () {
		var $b = $(this);
		$b.prop("disabled", true).addClass("is-loading");
		post("sm_reorder", { order: $b.data("reorder") }).done(function (res) {
			if (failed(res)) { return; }
			applyFragments(res); afterCartChange();
			if (!openDrawer()) { window.location.href = C.cartUrl; }
		}).always(function () { $b.prop("disabled", false).removeClass("is-loading"); });
	});

	/* Order bump on checkout (the box is re-rendered with the order review). */
	$(document).on("change", "[data-bump]", function (e) {
		// Other checkout plugins fire synthetic "change" on every field; act only on a real click.
		if (!e.originalEvent) { return; }
		var $c = $(this), want = $c.is(":checked") ? 1 : 0, pid = $c.data("bump");
		if ((qtyOf(pid) > 0 ? 1 : 0) === want) { return; }
		$c.prop("disabled", true);
		post("sm_cart_set", { pid: pid, qty: want }).done(function (res) {
			applyFragments(res);
			$body.trigger("update_checkout");
		}).always(function () { $c.prop("disabled", false); });
	});
	$body.on("updated_checkout", function () { $("[data-bump], [data-bump-pid]").prop("disabled", false); });
	/* Single sticks next to the order: add / change quantity. */
	$(document).on("click", "[data-bump-pid]", function (e) {
		e.preventDefault();
		var $b = $(this), pid = $b.data("bumpPid"), qty = parseInt($b.data("qty"), 10) || 0;
		$b.closest(".sm-obump").find("button").prop("disabled", true);
		post("sm_cart_set", { pid: pid, qty: qty }).done(function (res) {
			applyFragments(res);
			$body.trigger("update_checkout");
		}).fail(function () { $b.closest(".sm-obump").find("button").prop("disabled", false); });
	});

	/* ---------- product page ---------- */
	var PDP = null, $pdp = $(), pdpQty = 1;
	function initPdp() {
		try { PDP = JSON.parse(($("#sm-pdp-data").text() || "null")); } catch (e) { PDP = null; }
		$pdp = $(".sm-pdp");
		pdpQty = 1;
	}
	initPdp();
	function currentPid() { return $pdp.attr("data-pid"); }
	function switchPack(id) {
		var d = PDP && PDP[id];
		if (!d) { return false; }
		$pdp.attr("data-pid", id);
		$("[data-pack]").attr("aria-checked", "false").filter('[data-pack="' + id + '"]').attr("aria-checked", "true");
		$pdp.find('[data-f="title"]').text(d.title);
		$pdp.find('[data-f="price"]').html(d.price);
		$pdp.find('[data-f="gal"]').html(d.gal);
		$('[data-f="sticky"]').html(d.price);
		$(".sm-buy, .sm-stickybuy").toggleClass("is-off", !d.buy);
		document.title = d.doc;
		if (window.history && history.replaceState) { history.replaceState({ smPack: id }, "", d.url); }
		convertPrices();
		return true;
	}
	$(document).on("click", "a[data-pack]", function (e) {
		if (e.metaKey || e.ctrlKey || e.shiftKey) { return; }
		if (switchPack($(this).data("pack"))) { e.preventDefault(); }
	});
	$(document).on("click", "[data-pq]", function () {
		pdpQty = Math.max(1, Math.min(99, pdpQty + parseInt($(this).data("pq"), 10)));
		$('[data-f="qty"]').text(pdpQty);
	});
	$(document).on("click", "[data-pdp-add]", function () {
		var $b = $(this), now = $b.data("pdp-add") === "now";
		$("[data-pdp-add], [data-sticky-add]").prop("disabled", true);
		$b.addClass("is-loading");
		post("sm_cart_add", { pid: currentPid(), qty: pdpQty }).done(function (res) {
			if (failed(res)) { return; }
			if (now) { window.location.href = C.checkout; return; }
			applyFragments(res);
			afterCartChange();
			openDrawer();
		}).always(function () { $("[data-pdp-add], [data-sticky-add]").prop("disabled", false); $b.removeClass("is-loading"); });
	});
	$(document).on("click", "[data-sticky-add]", function () { $("[data-pdp-add]").not('[data-pdp-add="now"]').first().trigger("click"); });

	/* Gallery: swipe (scroll snap), thumbnails, arrows, counter. */
	function galGo($g, i) {
		var tr = $g.find(".sm-gal__track")[0];
		if (!tr) { return; }
		var n = tr.children.length;
		i = (i + n) % n;
		tr.scrollTo({ left: i * tr.clientWidth * (document.dir === "rtl" ? -1 : 1), behavior: "smooth" });
	}
	function galIndex(tr) { return Math.round(Math.abs(tr.scrollLeft) / Math.max(1, tr.clientWidth)); }
	$(document).on("click", ".sm-gal__thumbs [data-gi]", function () { galGo($(this).closest(".sm-gal"), parseInt($(this).data("gi"), 10)); });
	$(document).on("click", ".sm-gal__nav", function () {
		var $g = $(this).closest(".sm-gal"), tr = $g.find(".sm-gal__track")[0];
		galGo($g, galIndex(tr) + ($(this).hasClass("is-next") ? 1 : -1));
	});
	document.addEventListener("scroll", function (e) {
		var tr = e.target;
		if (!tr.classList || !tr.classList.contains("sm-gal__track")) { return; }
		var i = galIndex(tr), $g = $(tr).closest(".sm-gal");
		$g.find(".sm-gal__n b").text(i + 1);
		$g.find("[data-gi]").removeClass("is-on").eq(i).addClass("is-on");
	}, true);

	/* Tap a photo: full-screen viewer (swipe between photos, pinch to zoom). */
	$(document).on("click", ".sm-gal__s", function () {
		var $g = $(this).closest(".sm-gal"), start = $(this).index();
		var $d = $('<dialog class="sm-zoom" aria-label="Photo"><button type="button" class="sm-zoom__x" aria-label="×">×</button><div class="sm-zoom__track"></div></dialog>');
		$g.find(".sm-gal__s").each(function () {
			$("<figure>").append($("<img>", { src: $(this).data("full") || $(this).find("img").attr("src"), alt: $(this).find("img").attr("alt") || "" })).appendTo($d.find(".sm-zoom__track"));
		});
		$d.appendTo("body");
		var d = $d[0];
		if (!d.showModal) { $d.remove(); return; }
		d.showModal();
		var tr = $d.find(".sm-zoom__track")[0];
		tr.scrollLeft = start * tr.clientWidth * (document.dir === "rtl" ? -1 : 1);
		$d.on("click", ".sm-zoom__x", function () { d.close(); });
		$d.on("close", function () { $d.remove(); });
	});

	/* ---------- search suggestions (Store API) ---------- */
	var sugTimer, sugReq;
	function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }); }
	$(document).on("input", "#sm-q", function () {
		var $q = $(this), $sug = $q.closest(".sm-search").find(".sm-suggest");
		var v = $.trim($q.val());
		clearTimeout(sugTimer);
		if (v.length < 2) { $sug.prop("hidden", true); return; }
		sugTimer = setTimeout(function () {
			if (sugReq) { sugReq.abort(); }
			sugReq = $.getJSON(C.ajax, { action: "sm_search", q: v, lang: C.lang }).done(function (res) {
				var items = (res && res.data) || [];
				if (!items.length) { $sug.html('<div class="empty">' + esc(t("search_none", { q: v })) + "</div>").prop("hidden", false); return; }
				$sug.html(items.map(function (p) {
					return '<a href="' + esc(p.url) + '"><img src="' + esc(p.img) + '" alt=""><span>' + esc($("<div>").html(p.name).text()) + '</span><span class="p">' + p.html + "</span></a>";
				}).join("")).prop("hidden", false);
				convertPrices();
			});
		}, 180);
	});
	$(document).on("click", function (e) { if (!$(e.target).closest(".sm-search").length) { $(".sm-suggest").prop("hidden", true); } });

	/* ---------- language / currency popover ---------- */
	$(document).on("click", ".sm-loc__btn", function (e) {
		e.stopPropagation();
		var $pop = $("#sm-loc-pop"), open = $pop.prop("hidden");
		$pop.prop("hidden", !open);
		$(this).attr("aria-expanded", open);
		if (open) { prefetchLangs(); }
	});
	$(document).on("click", function (e) { if (!$(e.target).closest(".sm-loc").length) { $("#sm-loc-pop").prop("hidden", true); $(".sm-loc__btn").attr("aria-expanded", "false"); } });

	/* ---------- reference currency (never on cart/checkout: payment is in TL) ---------- */
	var FX = C.fx;
	function currentCur() {
		if (!FX) { return "TRY"; }
		var saved = store.get("sm-cur-" + C.lang);
		var ok = FX.curs.some(function (c) { return c.code === saved; });
		return ok ? saved : FX.default;
	}
	function rateOf(code) { var r = 1; (FX ? FX.curs : []).forEach(function (c) { if (c.code === code) { r = c.rate; } }); return r; }
	function fmt(tl, code, decimals) {
		var v = tl * rateOf(code);
		var d = (code === "RUB" || code === "KZT") ? 0 : decimals;
		try { return new Intl.NumberFormat(FX.locale, { style: "currency", currency: code, minimumFractionDigits: d, maximumFractionDigits: d }).format(v); }
		catch (e) { return v.toFixed(d) + " " + code; }
	}
	function convertPrices() {
		if (!FX) { return; }
		var cur = (C.isCart || C.isCheckout) ? "TRY" : currentCur();
		$(".sm-p").each(function () {
			var $p = $(this);
			if ($p.data("orig") === undefined) { $p.data("orig", $p.html()); }
			if (cur === "TRY") { if ($p.data("conv")) { $p.html($p.data("orig")).removeData("conv"); } return; }
			var tl = parseFloat($p.attr("data-tl"));
			var d = parseInt($p.attr("data-d"), 10);
			$p.text(fmt(tl, cur, isNaN(d) ? 2 : Math.min(d, 2))).attr("title", $("<div>").html($p.data("orig")).text()).data("conv", 1);
		});
		$(".sm-loc__lbl").text(C.lang.toUpperCase() + " · " + (cur === "TRY" ? "TL" : cur));
	}
	function buildCurrencyButtons() {
		var $wrap = $(".sm-curs");
		if (!FX || !$wrap.length) { $wrap.closest("div").remove(); return; }
		var cur = currentCur();
		$wrap.html(FX.curs.map(function (c) {
			return '<button type="button" class="sm-loc__opt" data-cur="' + c.code + '" aria-pressed="' + (c.code === cur) + '">' + c.label + "</button>";
		}).join(""));
	}
	$(document).on("click", "[data-cur]", function () {
		store.set("sm-cur-" + C.lang, $(this).data("cur"));
		buildCurrencyButtons();
		convertPrices();
	});
	$body.on("updated_checkout updated_cart_totals", convertPrices);

	/* ---------- banners ---------- */
	function initSlides() { $(".sm-slides").each(function () {
		var $s = $(this), $slides = $s.find(".sm-slide"), $dots = $s.find(".sm-dots button"), i = 0, timer;
		if ($slides.length < 2) { return; }
		var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		function go(n) { i = (n + $slides.length) % $slides.length; $slides.removeClass("is-on").eq(i).addClass("is-on"); $dots.removeClass("is-on").eq(i).addClass("is-on"); }
		function restart() { clearInterval(timer); if (!reduce) { timer = setInterval(function () { go(i + 1); }, 6000); } }
		$dots.each(function (k) { $(this).on("click", function () { go(k); restart(); }); });
		$s.find(".is-prev").on("click", function () { go(i - 1); restart(); });
		$s.find(".is-next").on("click", function () { go(i + 1); restart(); });
		var x0 = null;
		$s.on("touchstart", function (e) { x0 = e.originalEvent.touches[0].clientX; });
		$s.on("touchend", function (e) { if (x0 === null) { return; } var dx = e.originalEvent.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) { go(i + (dx < 0 ? 1 : -1)); restart(); } x0 = null; });
		restart();
	}); }

	/* ---------- language switch without a page load ----------
	 * Catalogue pages (home, shop, categories, products) swap header, content
	 * and footer in place with the other language's page, fetched in the
	 * background (prefetched when the language menu opens). The address bar
	 * gets the language URL, so every language keeps its own indexable page.
	 * Cart, checkout and account pages use a normal page load. */
	var pageCache = {};
	function isShopFlow(path) { return /\/(sepet|odeme|hesabim|siparis-takibi|cart|checkout|myaccount)(-[a-z]{2})?\/?/.test(path); }
	function canSoft(url) {
		if (!window.fetch || !window.DOMParser || !window.history || !history.pushState) { return false; }
		try { var u = new URL(url, location.href); return u.origin === location.origin && !C.isCart && !C.isCheckout && !$body.hasClass("woocommerce-account") && !isShopFlow(u.pathname) && !isShopFlow(location.pathname); } catch (e) { return false; }
	}
	function fetchPage(url) {
		if (!pageCache[url]) {
			pageCache[url] = fetch(url, { credentials: "same-origin" }).then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.text(); });
			pageCache[url].catch(function () { delete pageCache[url]; });
		}
		return pageCache[url];
	}
	function prefetchLangs() {
		$(".sm-loc__opt[hreflang], .sd-footer__langs a").each(function () {
			if (this.getAttribute("aria-current") !== "true" && canSoft(this.href)) { fetchPage(this.href).catch(function () {}); }
		});
	}
	function swapHead(doc) {
		["meta[name=\"description\"]", "link[rel=\"canonical\"]", "meta[property=\"og:locale\"]", "meta[property=\"og:title\"]", "meta[property=\"og:url\"]"].forEach(function (sel) {
			var a = document.head.querySelector(sel), b = doc.head.querySelector(sel);
			if (a && b) { a.replaceWith(b.cloneNode(true)); }
		});
		$(document.head).find("link[rel=\"alternate\"][hreflang]").remove();
		doc.head.querySelectorAll("link[rel=\"alternate\"][hreflang]").forEach(function (l) { document.head.appendChild(l.cloneNode(true)); });
		doc.head.querySelectorAll("link[rel=\"stylesheet\"][id]").forEach(function (l) { if (!document.getElementById(l.id)) { document.head.appendChild(l.cloneNode(true)); } });
	}
	function swapTo(url, push) {
		$("html").addClass("sm-swapping");
		return fetchPage(url).then(function (html) {
			var doc = new DOMParser().parseFromString(html, "text/html");
			if (!doc.getElementById("sd-main") || !doc.querySelector(".sm-shell")) { location.href = url; return; }
			var apply = function () {
				var de = document.documentElement, nd = doc.documentElement;
				de.lang = nd.lang;
				if (nd.getAttribute("dir")) { de.setAttribute("dir", nd.getAttribute("dir")); } else { de.removeAttribute("dir"); }
				document.title = doc.title;
				swapHead(doc);
				document.body.className = doc.body.className;
				[".sm-shell", "#sd-main", ".sd-footer", ".sm-tabbar", "#sm-cart-data", ".sm-drawer", ".sm-sheet", ".sm-stickybuy"].forEach(function (sel) {
					var a = document.querySelector(sel), b = doc.querySelector(sel);
					if (a && b) { a.replaceWith(document.importNode(b, true)); } else if (a && !b) { a.remove(); } else if (!a && b) { document.body.appendChild(document.importNode(b, true)); }
				});
				// Page settings (this script's strings and URLs, WooCommerce's AJAX URLs) for the new language.
				doc.querySelectorAll("script[id$=\"-js-extra\"]").forEach(function (sc) { try { (0, eval)(sc.textContent); } catch (e) {} });
				C = window.ReyonModern || C; T = C.i18n || {}; FX = C.fx; ctx = C.isCart ? "page" : (C.isCheckout ? "checkout" : "");
				if (push) { history.pushState({ rmSoft: 1 }, "", url); }
				initPage();
			};
			if (document.startViewTransition) { document.startViewTransition(apply); } else { apply(); }
		}).catch(function () { location.href = url; }).then(function () { $("html").removeClass("sm-swapping"); });
	}
	$(document).on("click", ".sm-loc__opt[hreflang], .sd-footer__langs a", function (e) {
		if (e.metaKey || e.ctrlKey || e.shiftKey || this.getAttribute("aria-current") === "true" || !canSoft(this.href)) { return; }
		e.preventDefault();
		$("#sm-loc-pop").prop("hidden", true);
		swapTo(this.href, true);
	});
	$(document).on("pointerenter focus", ".sd-footer__langs a", function () { if (canSoft(this.href)) { fetchPage(this.href).catch(function () {}); } });
	if (window.history && history.replaceState && !(history.state && history.state.rmSoft)) {
		try { history.replaceState($.extend({}, history.state || {}, { rmSoft: 1 }), ""); } catch (e) {}
	}
	window.addEventListener("popstate", function (e) {
		if (e.state && e.state.rmSoft && canSoft(location.href)) { swapTo(location.href, false); }
	});

	function initPage() {
		initPdp();
		initSlides();
		buildCurrencyButtons();
		paintSteppers();
		convertPrices();
	}
	initPage();
})(jQuery);
