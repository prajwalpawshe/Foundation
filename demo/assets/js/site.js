{
  // भाषा बदल / Language switch: English is in the page, Marathi is in each element's data-mr
  const ATTRS = ['alt', 'aria-label', 'content'], items = [];
  for (const el of document.querySelectorAll('[data-mr]')) items.push({ el, en: el.textContent, mr: el.dataset.mr });
  for (const at of ATTRS) for (const el of document.querySelectorAll('[data-mr-' + at + ']')) items.push({ el, at, en: el.getAttribute(at), mr: el.getAttribute('data-mr-' + at) });
  const titleEn = document.title;
  const setLang = lang => {
    document.documentElement.lang = lang;
    for (const i of items) i.at ? i.el.setAttribute(i.at, i[lang]) : i.el.textContent = i[lang];
    for (const b of document.querySelectorAll('[data-lang]')) b.setAttribute('aria-pressed', b.dataset.lang === lang);
    if (document.body.dataset.titleMr) document.title = lang === 'mr' ? document.body.dataset.titleMr : titleEn;
    try { sessionStorage.setItem('lang', lang); } catch {}
  };
  for (const b of document.querySelectorAll('[data-lang]')) b.addEventListener('click', () => setLang(b.dataset.lang));
  // New visits open in English; a refresh in the same tab keeps the chosen language
  try { if (sessionStorage.getItem('lang') === 'mr') setLang('mr'); } catch {}

  const btn = document.getElementById('menu'), nav = document.getElementById('nav');
  const set = open => { nav.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); };
  btn.addEventListener('click', () => set(!nav.classList.contains('open')));
  nav.addEventListener('click', e => { if (e.target.closest('a')) set(false); });
  // Phones show the first five aims until the button is pressed
  const aims = document.getElementById('aims');
  if (aims) {
    aims.classList.add('short');
    aims.querySelector('button').addEventListener('click', () => {
      aims.classList.remove('short');
      const next = aims.querySelector('li:nth-child(6)'); next.tabIndex = -1; next.focus({ preventScroll: true });
    });
  }
  // पोस्टर त्याच पानावर मोठे दाखवणे
  const box = document.getElementById('poster');
  for (const a of document.querySelectorAll('[data-poster]')) a.addEventListener('click', e => {
    e.preventDefault(); box.querySelector('img').src = a.href; box.showModal();
  });
  box.addEventListener('click', e => { if (e.target === box) box.close(); });

  // "सहभागी व्हा" मधील दुव्यावरून फॉर्मचा विषय निवडणे
  const form = document.getElementById('form'), PHONE = '917666511130';
  for (const a of document.querySelectorAll('[data-topic]')) a.addEventListener('click', () => { if (form) form.elements.topic.value = a.dataset.topic; });
  if (form) form.addEventListener('submit', e => {
    e.preventDefault();
    const f = form.elements, extra = f.msg.value.trim();
    const mr = document.documentElement.lang === 'mr';
    const text = encodeURIComponent((mr ? 'नमस्कार, माझे नाव ' : 'Hello, my name is ') + f.name.value.trim() + (mr ? '.\nविषय: ' : '.\nSubject: ') + f.topic.selectedOptions[0].text + (extra ? '\n' + extra : ''));
    if (e.submitter && e.submitter.value === 'sms') location.href = 'sms:+' + PHONE + '?&body=' + text;
    else window.open('https://wa.me/' + PHONE + '?text=' + text, '_blank', 'noopener');
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
  document.addEventListener('click', e => { if (!e.target.closest('.top')) set(false); });

  // Phone bar: appears after the first screen, steps aside while the form is in view
  const dock = document.getElementById('dock'), hero = document.getElementById('hero'), seen = { hero: !!hero, form: false };
  const dockEye = new IntersectionObserver(list => {
    for (const x of list) seen[x.target.id] = x.isIntersecting;
    dock.classList.toggle('away', seen.hero || seen.form);
  });
  if (hero) { dockEye.observe(hero); dock.classList.add('away'); }
  if (form) dockEye.observe(form);

  // Mark the menu link of the section being read
  const links = { about: 'about', aims: 'about', work: 'work', notebooks: 'work', trees: 'work', words: 'words', people: 'people', join: 'join', contact: 'contact' };
  const navEye = new IntersectionObserver(list => {
    for (const x of list) {
      const a = nav.querySelector('a[href$="#' + (links[x.target.id] || 'none') + '"]');
      if (x.isIntersecting) { nav.querySelectorAll('[aria-current]').forEach(n => n.removeAttribute('aria-current')); if (a) a.setAttribute('aria-current', 'true'); }
    }
  }, { rootMargin: '-40% 0px -55% 0px' });
  if (hero) for (const id of ['hero', ...Object.keys(links)]) navEye.observe(document.getElementById(id));

  // Donors: slides on by itself every 2 seconds. Waits while a visitor points at, touches or tabs into it
  const slider = document.getElementById('donors');
  if (slider) {
    const DELAY = 2000; // milliseconds each donor stays still
    const track = slider.querySelector('.track'), bar = slider.querySelector('.slide-nav'), hold = bar.querySelector('.hold'), dots = [...bar.querySelectorAll('.dot')];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches, n = dots.length;
    let on = !still, over = false, touch = false, visible = false, timer, copy;
    const step = () => track.clientWidth + parseFloat(getComputedStyle(track).columnGap);
    const at = () => Math.round(track.scrollLeft / step());
    const go = i => track.scrollTo({ left: i * step(), behavior: still ? 'auto' : 'smooth' });
    // After the last donor a copy of the first slides in, then the real first takes its place unseen
    const settle = () => {
      if (!copy || at() < n) return;
      track.scrollTo({ left: 0, behavior: 'instant' }); copy.remove(); copy = null;
    };
    const next = () => {
      if (at() < n - 1) return go(at() + 1);
      if (!copy) { copy = track.children[0].cloneNode(true); copy.setAttribute('aria-hidden', 'true'); track.append(copy); }
      go(n);
    };
    const wait = () => {
      clearTimeout(timer);
      if (on && visible && !over && !touch && n > 1 && !document.hidden && !slider.querySelector(':focus-visible')) timer = setTimeout(next, DELAY);
      else timer = setTimeout(wait, 300);
    };
    const mark = () => dots.forEach((d, i) => i === at() % n ? d.setAttribute('aria-current', 'true') : d.removeAttribute('aria-current'));
    let quiet;
    track.addEventListener('scroll', () => { mark(); clearTimeout(timer); clearTimeout(quiet); quiet = setTimeout(() => { if (!touch) settle(); wait(); }, 120); });
    dots.forEach((d, i) => d.addEventListener('click', () => { go(i); wait(); }));
    for (const b of document.querySelectorAll('[data-donor]')) b.addEventListener('click', () => { on = false; press(); go(+b.dataset.donor); slider.scrollIntoView({ block: 'center', behavior: still ? 'auto' : 'smooth' }); });
    const press = () => hold.setAttribute('aria-pressed', !on);
    hold.addEventListener('click', () => { on = !on; press(); wait(); });
    slider.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') { over = true; wait(); } });
    slider.addEventListener('pointerleave', () => { over = false; wait(); });
    track.addEventListener('touchstart', () => { touch = true; wait(); }, { passive: true });
    for (const t of ['touchend', 'touchcancel']) track.addEventListener(t, () => { touch = false; wait(); });
    new IntersectionObserver(l => { visible = l[l.length - 1].isIntersecting; wait(); }, { threshold: .3 }).observe(track);
    bar.hidden = n < 2; press(); mark(); wait();
  }

  // Countdown to coming events, in the digits of the chosen language
  const counts = [...document.querySelectorAll('.count')];
  if (counts.length) {
    const tick = () => {
      const mr = document.documentElement.lang === 'mr';
      for (const c of counts) {
        const units = [...c.querySelectorAll('[data-u]')], left = Math.max(0, new Date(c.dataset.to) - Date.now()) / 6e4;
        const v = { d: units.length > 1 ? Math.floor(left / 1440) : Math.ceil(left / 1440), h: Math.floor(left / 60) % 24, m: Math.floor(left) % 60 };
        for (const u of units) { u.textContent = String(v[u.dataset.u]).replace(/\d/g, n => mr ? '०१२३४५६७८९'[n] : n); u.parentElement.hidden = false; }
        c.hidden = left <= 0;
      }
    };
    tick(); setInterval(tick, 15000);
    new MutationObserver(tick).observe(document.documentElement, { attributes: true, attributeFilter: ['lang'] });
  }

  // Gentle entrance while scrolling. Without JavaScript, or with reduced motion, everything is simply visible
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const show = new IntersectionObserver(list => {
      for (const x of list) if (x.isIntersecting) { x.target.classList.remove('pre'); show.unobserve(x.target); }
    }, { rootMargin: '0px 0px -8% 0px' });
    for (const el of document.querySelectorAll('.next-event, .moment, .thanks, .about > *, .aims h2, .aims ol, .work-head, .card, .head-row, .books .copy, .trees .wrap > *, .words figure, blockquote, .people h2, .pair > div, .join h2, .ways li, .contact .wrap > *')) {
      if (el.getBoundingClientRect().top < innerHeight) continue;
      el.style.setProperty('--i', [...el.parentElement.children].indexOf(el) % 4);
      el.classList.add('rv', 'pre'); show.observe(el);
    }
  }
}
