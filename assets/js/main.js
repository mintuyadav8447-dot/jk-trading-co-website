/**
 * J K Trading Co. — Frontend interactivity (vanilla JS, zero dependencies).
 * Features: sticky header elevation, mobile drawer, accessible dropdown,
 * FAQ accordion, gallery category filter + keyboard lightbox, quote form
 * validation + WordPress AJAX submit + WhatsApp instant builder.
 */
(function () {
	'use strict';

	/* 1. Sticky Header Scroll Shadow */
	var header = document.getElementById('site-header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 12);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* 2. Mobile Navigation Drawer */
	var mobileToggle = document.getElementById('mobile-toggle');
	var mobileClose = document.getElementById('mobile-close');
	var mobileDrawer = document.getElementById('mobile-drawer');
	var mobileBackdrop = document.getElementById('mobile-backdrop');

	function openDrawer() {
		if (!mobileDrawer) return;
		mobileDrawer.classList.add('is-open');
		mobileDrawer.setAttribute('aria-hidden', 'false');
		if (mobileBackdrop) mobileBackdrop.hidden = false;
		if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
		document.body.style.overflow = 'hidden';
	}

	function closeDrawer() {
		if (!mobileDrawer) return;
		mobileDrawer.classList.remove('is-open');
		mobileDrawer.setAttribute('aria-hidden', 'true');
		if (mobileBackdrop) mobileBackdrop.hidden = true;
		if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
		document.body.style.overflow = '';
	}

	if (mobileToggle) mobileToggle.addEventListener('click', openDrawer);
	if (mobileClose) mobileClose.addEventListener('click', closeDrawer);
	if (mobileBackdrop) mobileBackdrop.addEventListener('click', closeDrawer);

	/* Mobile sub-menu accordion */
	document.querySelectorAll('.mobile-sub-toggle').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var expanded = btn.getAttribute('aria-expanded') === 'true';
			btn.setAttribute('aria-expanded', String(!expanded));
			var group = btn.closest('.mobile-nav__group');
			var sub = group ? group.querySelector('.mobile-subnav') : null;
			if (sub) sub.hidden = expanded;
		});
	});

	/* 3. FAQ Accordion */
	document.querySelectorAll('[data-accordion]').forEach(function (list) {
		list.querySelectorAll('.faq-trigger').forEach(function (trigger) {
			trigger.addEventListener('click', function () {
				var item = trigger.closest('.faq-item');
				var panel = item ? item.querySelector('.faq-panel') : null;
				var isOpen = item && item.classList.contains('is-open');

				list.querySelectorAll('.faq-item').forEach(function (other) {
					other.classList.remove('is-open');
					var t = other.querySelector('.faq-trigger');
					var p = other.querySelector('.faq-panel');
					if (t) t.setAttribute('aria-expanded', 'false');
					if (p) p.hidden = true;
				});

				if (!isOpen && item && panel) {
					item.classList.add('is-open');
					trigger.setAttribute('aria-expanded', 'true');
					panel.hidden = false;
				}
			});
		});
	});

	/* 4. Gallery Category Filter & Keyboard Lightbox */
	var filterButtons = document.querySelectorAll('.filter-btn');
	var galleryGrid = document.getElementById('gallery-grid');
	var galleryEmpty = document.getElementById('gallery-empty');
	var tiles = galleryGrid ? Array.prototype.slice.call(galleryGrid.querySelectorAll('.gallery-tile')) : [];

	if (filterButtons.length && tiles.length) {
		filterButtons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var target = btn.getAttribute('data-filter');
				filterButtons.forEach(function (b) {
					var active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-selected', String(active));
				});
				var visibleCount = 0;
				tiles.forEach(function (tile) {
					var cat = tile.getAttribute('data-category');
					var show = target === 'all' || cat === target;
					tile.hidden = !show;
					if (show) visibleCount++;
				});
				if (galleryEmpty) galleryEmpty.hidden = visibleCount > 0;
			});
		});
	}

	var lightbox = document.getElementById('lightbox');
	var lbImg = document.getElementById('lightbox-img');
	var lbTitle = document.getElementById('lightbox-title');
	var lbCap = document.getElementById('lightbox-caption');
	var lbCat = document.getElementById('lightbox-cat');
	var lbPrev = document.getElementById('lightbox-prev');
	var lbNext = document.getElementById('lightbox-next');
	var activeTriggers = [];
	var currentIndex = 0;

	function getVisibleTriggers() {
		return tiles
			.filter(function (t) { return !t.hidden; })
			.map(function (t) { return t.querySelector('.gallery-tile__trigger'); })
			.filter(Boolean);
	}

	function renderLightbox(idx) {
		if (!activeTriggers.length || !lbImg) return;
		currentIndex = (idx + activeTriggers.length) % activeTriggers.length;
		var el = activeTriggers[currentIndex];
		lbImg.src = el.getAttribute('data-src') || '';
		lbImg.alt = el.getAttribute('data-title') || '';
		if (lbTitle) lbTitle.textContent = el.getAttribute('data-title') || '';
		if (lbCap) lbCap.textContent = el.getAttribute('data-caption') || '';
		if (lbCat) lbCat.textContent = el.getAttribute('data-cat') || '';
	}

	function openLightbox(triggerEl) {
		if (!lightbox) return;
		activeTriggers = getVisibleTriggers();
		var idx = activeTriggers.indexOf(triggerEl);
		renderLightbox(idx >= 0 ? idx : 0);
		lightbox.hidden = false;
		document.body.style.overflow = 'hidden';
	}

	function closeLightbox() {
		if (!lightbox || lightbox.hidden) return;
		lightbox.hidden = true;
		if (lbImg) lbImg.src = '';
		document.body.style.overflow = '';
	}

	document.querySelectorAll('.gallery-tile__trigger').forEach(function (trigger) {
		trigger.addEventListener('click', function () { openLightbox(trigger); });
	});
	document.querySelectorAll('[data-lightbox-close]').forEach(function (el) {
		el.addEventListener('click', closeLightbox);
	});
	if (lbPrev) lbPrev.addEventListener('click', function () { renderLightbox(currentIndex - 1); });
	if (lbNext) lbNext.addEventListener('click', function () { renderLightbox(currentIndex + 1); });

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeLightbox();
			closeDrawer();
		} else if (lightbox && !lightbox.hidden) {
			if (e.key === 'ArrowLeft') renderLightbox(currentIndex - 1);
			if (e.key === 'ArrowRight') renderLightbox(currentIndex + 1);
		}
	});

	/* 5. Quote / Pickup Request Form Validation, WP AJAX & WhatsApp Builder */
	var form = document.getElementById('quote-form');
	if (form) {
		var fileInput = document.getElementById('jkt-photo');
		var fileLabel = document.getElementById('jkt-file-label');
		var statusBox = document.getElementById('jkt-form-status');
		var submitBtn = document.getElementById('jkt-submit-btn');
		var waBtn = document.getElementById('jkt-send-whatsapp');

		if (fileInput && fileLabel) {
			fileInput.addEventListener('change', function () {
				var f = fileInput.files && fileInput.files[0];
				fileLabel.textContent = f ? ('Selected: ' + f.name) : 'Choose a photo to help us estimate faster';
			});
		}

		function setError(id, msg) {
			var input = document.getElementById(id);
			var err = form.querySelector('[data-error-for="' + id + '"]');
			if (err) err.textContent = msg || '';
			if (input && input.closest('.form-field')) {
				input.closest('.form-field').classList.toggle('has-error', Boolean(msg));
			}
		}

		function validateForm() {
			var valid = true;
			var name = (document.getElementById('jkt-name').value || '').trim();
			var phone = (document.getElementById('jkt-phone').value || '').trim();
			var email = (document.getElementById('jkt-email').value || '').trim();
			var cat = (document.getElementById('jkt-category').value || '').trim();
			var loc = (document.getElementById('jkt-location').value || '').trim();

			setError('jkt-name', '');
			setError('jkt-phone', '');
			setError('jkt-email', '');
			setError('jkt-category', '');
			setError('jkt-location', '');

			if (name.length < 2) { setError('jkt-name', 'Please enter your full name.'); valid = false; }
			if (phone.replace(/\D/g, '').length < 10) { setError('jkt-phone', 'Please enter a valid 10+ digit phone number.'); valid = false; }
			if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { setError('jkt-email', 'Please enter a valid email address.'); valid = false; }
			if (!cat) { setError('jkt-category', 'Please select a scrap category.'); valid = false; }
			if (loc.length < 2) { setError('jkt-location', 'Please enter your Gurgaon sector or area.'); valid = false; }

			return valid;
		}

		function showStatus(kind, message) {
			if (!statusBox) return;
			statusBox.hidden = false;
			statusBox.className = 'form-status ' + (kind === 'success' ? 'is-success' : 'is-error');
			statusBox.textContent = message;
		}

		function buildWhatsAppMessage() {
			var name = (document.getElementById('jkt-name').value || '').trim();
			var phone = (document.getElementById('jkt-phone').value || '').trim();
			var cat = (document.getElementById('jkt-category').value || '').trim();
			var qty = (document.getElementById('jkt-qty').value || '').trim();
			var loc = (document.getElementById('jkt-location').value || '').trim();
			var msg = (document.getElementById('jkt-message').value || '').trim();

			var lines = [
				'Hello J K Trading Co., I would like a scrap quote:',
				name ? 'Name: ' + name : '',
				phone ? 'Phone: ' + phone : '',
				cat ? 'Category: ' + cat : '',
				qty ? 'Est. Qty/Weight: ' + qty : '',
				loc ? 'Gurgaon Location: ' + loc : '',
				msg ? 'Details: ' + msg : ''
			].filter(Boolean);
			var num = (window.JKT_CONFIG && window.JKT_CONFIG.whatsappNum) ? window.JKT_CONFIG.whatsappNum : '918750157508';
			return 'https://wa.me/' + num + '?text=' + encodeURIComponent(lines.join('\n'));
		}

		if (waBtn) {
			waBtn.addEventListener('click', function () {
				window.open(buildWhatsAppMessage(), '_blank', 'noopener,noreferrer');
			});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validateForm()) {
				showStatus('error', 'Please review the highlighted fields above.');
				return;
			}

			var cfg = window.JKT_CONFIG || {};
			if (!cfg.ajaxUrl) {
				// Static preview fallback: confirm validation & guide user to WhatsApp / call.
				showStatus('success', 'Inquiry validated! In the live WordPress site this saves to Scrap Inquiries & emails Jktradingco@gmail.com. You can also tap "Send via WhatsApp" to message us immediately.');
				return;
			}

			var data = new FormData(form);
			data.append('action', 'jkt_submit_quote');
			data.append('jkt_nonce', cfg.nonce || '');

			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = 'Submitting...';
			}

			fetch(cfg.ajaxUrl, {
				method: 'POST',
				body: data,
				credentials: 'same-origin'
			})
				.then(function (res) { return res.json(); })
				.then(function (payload) {
					if (payload && payload.success) {
						showStatus('success', payload.data.message);
						form.reset();
						if (fileLabel) fileLabel.textContent = 'Choose a photo to help us estimate faster';
					} else {
						var errMsg = (payload && payload.data && payload.data.message) ? payload.data.message : 'Something went wrong. Please call +91-8750157508.';
						showStatus('error', errMsg);
					}
				})
				.catch(function () {
					showStatus('error', 'Network error. Please call +91-8750157508 or send your inquiry via WhatsApp.');
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.innerHTML = 'Submit Pickup Request <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
					}
				});
		});
	}
})();
