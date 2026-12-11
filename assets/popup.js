(function () {
	'use strict';
	var cfg = window.banglaBlocksPopup || { delay: 5, maxPerDay: 1, logic: 'or', rules: { delay: true }, scrollPct: 50, countdown: 0, effect: 'none', device: 'all', urlContains: '' };
	var L = cfg.labels || { day: 'দিন', hour: 'ঘণ্টা', minute: 'মিনিট', second: 'সেকেন্ড', ended: 'অফার শেষ!', copied: 'কপি হয়েছে!', bn_digits: true };
	var KEY = 'banglablocks_popup_shows';
	var VKEY = 'banglablocks_page_views';

	function today() { return new Date().toDateString(); }
	function showsToday() {
		try { var v = JSON.parse(localStorage.getItem(KEY) || '{}'); return v.date === today() ? (v.count || 0) : 0; } catch (e) { return 0; }
	}
	function markShown() { try { localStorage.setItem(KEY, JSON.stringify({ date: today(), count: showsToday() + 1 })); } catch (e) {} }
	function pageViews() {
		try {
			var n = parseInt(sessionStorage.getItem(VKEY) || '0', 10) + 1;
			sessionStorage.setItem(VKEY, String(n));
			return n;
		} catch (e) { return 1; }
	}
	function pad(n) { return (n < 10 ? '0' : '') + n; }
	function bn(n) { return L.bn_digits ? String(n).replace(/[0-9]/g, function (d) { return '০১২৩৪৫৬৭৮৯'[d]; }) : String(n); }

	function startCountdown(el, endTs) {
		function tick() {
			var diff = endTs - Date.now();
			if (diff <= 0) { el.textContent = L.ended; return; }
			var d = Math.floor(diff / 86400000), h = Math.floor(diff % 86400000 / 3600000), m = Math.floor(diff % 3600000 / 60000), s = Math.floor(diff % 60000 / 1000);
			el.innerHTML = '<span>' + bn(pad(d)) + '<small>' + L.day + '</small></span><span>' + bn(pad(h)) + '<small>' + L.hour + '</small></span><span>' + bn(pad(m)) + '<small>' + L.minute + '</small></span><span>' + bn(pad(s)) + '<small>' + L.second + '</small></span>';
			setTimeout(tick, 1000);
		}
		tick();
	}

	function spawnFx(layer, kind) {
		if (!layer || kind === 'none') return;
		if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		var colors = ['#f59e0b', '#25d366', '#3b82f6', '#ef4444', '#a855f7'];
		var shapes = {
			confetti: ['■', '●', '▲', '★'],
			stars: ['★', '☾', '✦'],
			snow: ['❄', '●', '✻']
		}[kind] || ['★'];
		var html = '';
		for (var i = 0; i < 24; i++) {
			var left = Math.random() * 100, dur = 2.5 + Math.random() * 3, delay = Math.random() * 2, size = 10 + Math.random() * 12;
			var color = kind === 'snow' ? '#ffffff' : colors[Math.floor(Math.random() * colors.length)];
			html += '<span class="bb-fx-p" style="left:' + left + '%;font-size:' + size + 'px;color:' + color + ';animation-duration:' + dur + 's;animation-delay:' + delay + 's">' + shapes[Math.floor(Math.random() * shapes.length)] + '</span>';
		}
		layer.innerHTML = html;
	}

	function init() {
		var popup = document.getElementById('banglablocks-popup');
		if (!popup) return;
		var demoMode = cfg.demoMode || /[?&]bb_demo=/.test(location.search);
		if (!popup.hidden) { // Server-rendered visible (demo mode): wire countdown/effects/close now.
			var cd0 = document.getElementById('bb-countdown');
			if (cd0 && cfg.countdown > 0) startCountdown(cd0, cfg.countdown);
			spawnFx(popup.querySelector('[data-bb-fx]'), cfg.effect);
			popup.querySelectorAll('[data-bb-close]').forEach(function (el) { el.addEventListener('click', function () { popup.hidden = true; }); });
			var cb0 = popup.querySelector('[data-bb-copy]');
			if (cb0) cb0.addEventListener('click', function () { var code = document.getElementById('bb-coupon-code'); if (code && navigator.clipboard) navigator.clipboard.writeText(code.textContent.trim()); cb0.textContent = L.copied; });
			return;
		}
		if (!demoMode && cfg.maxPerDay > 0 && showsToday() >= cfg.maxPerDay) return;
		if (demoMode) { setTimeout(open, 1000); return; }
		if (cfg.urlContains && location.href.indexOf(cfg.urlContains) === -1) return;
		var isMobile = window.matchMedia('(max-width: 782px)').matches;
		if (cfg.device === 'mobile' && !isMobile) return;
		if (cfg.device === 'desktop' && isMobile) return;

		var views = pageViews();
		var opened = false;
		function open() {
			if (opened) return;
			opened = true;
			popup.hidden = false;
			markShown();
			var cd = document.getElementById('bb-countdown');
			if (cd && cfg.countdown > 0) startCountdown(cd, cfg.countdown);
			spawnFx(popup.querySelector('[data-bb-fx]'), cfg.effect);
			var closeBtn = popup.querySelector('.bb-popup__close');
			if (closeBtn) closeBtn.focus();
		}
		function close() { popup.hidden = true; }
		popup.querySelectorAll('[data-bb-close]').forEach(function (el) { el.addEventListener('click', close); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !popup.hidden) close(); });
		var copyBtn = popup.querySelector('[data-bb-copy]');
		if (copyBtn) copyBtn.addEventListener('click', function () {
			var code = document.getElementById('bb-coupon-code');
			if (code && navigator.clipboard) { navigator.clipboard.writeText(code.textContent.trim()); copyBtn.textContent = L.copied; }
		});

		// Rule engine: each enabled rule reports met/unmet; OR fires on first met, AND when all met.
		var rules = cfg.rules || { delay: true };
		var enabled = Object.keys(rules).filter(function (k) { return rules[k]; });
		if (!enabled.length) enabled = ['delay'];
		var met = {};
		function report(name) {
			if (met[name]) return;
			met[name] = true;
			if (cfg.logic === 'and') {
				if (enabled.every(function (k) { return met[k]; })) open();
			} else { open(); }
		}

		if (rules.delay) setTimeout(function () { report('delay'); }, Math.max(0, cfg.delay) * 1000);
		if (rules.scroll) {
			var onScroll = function () {
				var h = document.documentElement;
				var pct = (h.scrollTop + window.innerHeight) / h.scrollHeight * 100;
				if (pct >= cfg.scrollPct) { report('scroll'); window.removeEventListener('scroll', onScroll); }
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		}
		if (rules.exit) {
			document.addEventListener('mouseout', function (e) { if (!e.relatedTarget && e.clientY <= 0) report('exit'); });
			if (cfg.logic !== 'and') setTimeout(function () { report('exit'); }, Math.max(15, cfg.delay) * 1000);
		}
		if (rules.views) { if (views >= (cfg.viewsCount || 2)) report('views'); }
		if (rules.idle) {
			var idleTimer;
			var resetIdle = function () {
				clearTimeout(idleTimer);
				idleTimer = setTimeout(function () { report('idle'); }, (cfg.idleSecs || 30) * 1000);
			};
			['mousemove', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (ev) { document.addEventListener(ev, resetIdle, { passive: true }); });
			resetIdle();
		}
		if (rules.click && cfg.clickSelector) {
			document.addEventListener('click', function (e) {
				try { if (e.target.closest(cfg.clickSelector)) report('click'); } catch (err) {}
			});
		}
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
