(function () {
	'use strict';
	var ICONS = {
		tag: '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".6" fill="currentColor"/>',
		gift: '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
		bolt: '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
		heart: '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z"/>',
		star: '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
		percent: '<path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>'
	};
	var PRESETS = {
		eid: { bg1: '#065f46', bg2: '#047857', grad: true, text: '#ffffff', btn: '#f59e0b', btntext: '#ffffff', icon: 'star', effect: 'stars', anim: 'zoom', radius: 20, layout: 'center' },
		boishakh: { bg1: '#b91c1c', bg2: '#dc2626', grad: true, text: '#ffffff', btn: '#facc15', btntext: '#7f1d1d', icon: 'gift', effect: 'confetti', anim: 'slide', radius: 16, layout: 'center' },
		flash: { bg1: '#111827', bg2: '#7c2d12', grad: true, text: '#ffffff', btn: '#ef4444', btntext: '#ffffff', icon: 'bolt', effect: 'confetti', anim: 'zoom', radius: 12, layout: 'center' },
		minimal: { bg1: '#ffffff', bg2: '#f1f5f9', grad: false, text: '#0f172a', btn: '#122e5e', btntext: '#ffffff', icon: 'none', effect: 'none', anim: 'fade', radius: 12, layout: 'corner' }
	};
	function $(id) { return document.getElementById(id); }
	function field(name) { return document.querySelector('[name="banglablocks_settings[' + name + ']"]'); }
	function val(name) { var f = field(name); return f ? f.value : ''; }
	function checked(name) { var f = field(name); return f ? f.checked : false; }
	function esc(t) { var d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }

	function render(replay) {
		var stage = $('bb-preview-stage');
		var box = $('bb-preview-popup');
		if (!stage || !box) return;
		var bg = checked('bg_gradient') ? 'linear-gradient(135deg,' + val('bg1') + ',' + val('bg2') + ')' : val('bg1');
		var style = '--bb-bg:' + bg + ';--bb-text:' + val('text_color') + ';--bb-btn:' + val('btn_color') + ';--bb-btn-text:' + val('btn_text_color') + ';--bb-radius:' + val('radius') + 'px';
		var icon = ICONS[val('icon')] ? '<div class="bb-popup__icon"><svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + ICONS[val('icon')] + '</svg></div>' : '';
		var fx = val('effect') !== 'none' ? '<div class="bb-fx" data-bb-fx="' + val('effect') + '"></div>' : '';
		var coupon = val('coupon') ? '<div class="bb-popup__coupon"><code>' + esc(val('coupon')) + '</code><button type="button" class="bb-popup__copy">কপি করুন</button></div>' : '';
		var cd = val('countdown_end') ? '<div class="bb-popup__countdown"><span>০২<small>দিন</small></span><span>১১<small>ঘণ্টা</small></span><span>৩৫<small>মিনিট</small></span><span>২৫<small>সেকেন্ড</small></span></div>' : '';
		box.innerHTML = '<div class="bb-popup__card bb-layout-' + val('design_layout') + ' bb-anim-' + val('animation') + '" style="' + style + '">' + fx + icon +
			'<h2 class="bb-popup__headline">' + esc(val('headline')) + '</h2>' +
			'<p class="bb-popup__text">' + esc(val('text')) + '</p>' + cd + coupon +
			'<span class="bb-popup__btn">' + esc(val('button_text')) + '</span></div>';
		if (replay) {
			var card = box.querySelector('.bb-popup__card');
			if (card) { card.style.animation = 'none'; void card.offsetWidth; card.style.animation = ''; }
		}
		var rv = $('bb-radius-val');
		if (rv) rv.textContent = val('radius') + 'px';
	}

	function applyPreset(key) {
		var p = PRESETS[key];
		if (!p) return;
		var map = { bg1: p.bg1, bg2: p.bg2, text_color: p.text, btn_color: p.btn, btn_text_color: p.btntext, radius: p.radius, icon: p.icon, effect: p.effect, animation: p.anim, design_layout: p.layout };
		Object.keys(map).forEach(function (k) { var f = field(k); if (f) f.value = map[k]; });
		var g = field('bg_gradient'); if (g) g.checked = p.grad;
		render(true);
	}

	document.addEventListener('DOMContentLoaded', function () {
		var form = document.querySelector('form[action="options.php"]');
		if (form) { form.addEventListener('input', function () { render(false); }); form.addEventListener('change', function () { render(false); }); }
		var preset = $('bb-preset');
		if (preset) preset.addEventListener('change', function () { applyPreset(preset.value); });
		var d = $('bb-prev-desktop'), m = $('bb-prev-mobile'), r = $('bb-prev-replay'), stage = $('bb-preview-stage');
		if (d && stage) d.addEventListener('click', function () { stage.classList.remove('is-mobile'); });
		if (m && stage) m.addEventListener('click', function () { stage.classList.add('is-mobile'); });
		if (r) r.addEventListener('click', function () { render(true); });
		render(false);
	});
})();
