(function () {
	// Menu burger mobile
	var burger = document.querySelector('.burger');
	var nav = document.querySelector('.main-nav');
	if (burger && nav) {
		burger.addEventListener('click', function () {
			var open = nav.classList.toggle('open');
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		nav.querySelectorAll('a').forEach(function (a) {
			a.addEventListener('click', function () { nav.classList.remove('open'); });
		});
	}

	if (!('IntersectionObserver' in window)) return;

	// Lien du menu actif selon la section visible
	var links = document.querySelectorAll('.main-nav a');
	var spy = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (!e.isIntersecting) return;
			links.forEach(function (l) {
				l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id);
			});
		});
	}, { rootMargin: '-45% 0px -50% 0px' });
	document.querySelectorAll('main section[id]').forEach(function (s) { spy.observe(s); });

	// Apparition douce des blocs
	var items = document.querySelectorAll('.step, .car, .section-title, .contact-form');
	var reveal = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) { e.target.classList.add('visible'); reveal.unobserve(e.target); }
		});
	}, { threshold: 0.15 });
	items.forEach(function (el) { el.classList.add('reveal'); reveal.observe(el); });
})();
