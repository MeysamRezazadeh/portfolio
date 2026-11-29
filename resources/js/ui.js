// Page behaviours
export const bus = {
  emit(type, data = {}) { window.dispatchEvent(new CustomEvent('pf', { detail: { type, ...data } })) },
  on(fn) { window.addEventListener('pf', e => fn(e.detail)) },
}

const $ = (s, r = document) => r.querySelector(s)
const $$ = (s, r = document) => [...r.querySelectorAll(s)]

export function initUi() {
  // local clock
  const clock = $('[data-clock]')
  if (clock) {
    const fmt = new Intl.DateTimeFormat('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: clock.dataset.tz || undefined })
    const tick = () => { clock.textContent = fmt.format(new Date()) }
    tick(); setInterval(tick, 15000)
  }

  // "This page has been up for"
  const up = $('[data-uptime]')
  if (up) {
    const t0 = Date.now()
    setInterval(() => {
      const s = Math.floor((Date.now() - t0) / 1000)
      up.textContent = [s / 3600, (s % 3600) / 60, s % 60].map(n => String(Math.floor(n)).padStart(2, '0')).join(':')
    }, 1000)
  }

  // Top bar border + active section
  const bar = $('[data-topbar]')
  const onScroll = () => bar?.classList.toggle('scrolled', scrollY > 8)
  addEventListener('scroll', onScroll, { passive: true }); onScroll()

  const links = new Map($$('.topbar-nav a').map(a => [a.getAttribute('href').slice(1), a]))
  const seen = new Set()
  const spy = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return
      const id = e.target.dataset.section
      links.forEach((a, key) => a.classList.toggle('active', key === id))
      if (!seen.has(id)) { seen.add(id); bus.emit('section', { id }) }
    })
  }, { rootMargin: '-45% 0px -50% 0px' })
  $$('[data-section]').forEach(s => spy.observe(s))

  // Reveal blocks once
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const targets = $$('.section-head:not(.how-head), .service-grid, .shots, .incident, .contact-grid, .ai-era, .enjoy, .card, .quote, .galaxy, .play-list, .experience, .tl-item')
    targets.forEach(t => t.classList.add('reveal'))
    const rv = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); rv.unobserve(e.target) } }), { threshold: 0.12 })
    targets.forEach(t => rv.observe(t))
  }

  // Videos play only while on screen
  const vids = $$('video[data-autoplay]')
  // fall back to the next source if a format fails to decode
  vids.forEach(v => {
    const sources = [...v.querySelectorAll('source')]
    sources.forEach((src, i) => src.addEventListener('error', () => {
      if (i === sources.length - 1) v.classList.add('video-failed')
    }))
    v.addEventListener('error', () => {
      const next = sources.find(s => !v.dataset.tried?.includes(s.src) && s.src !== v.currentSrc)
      if (!next) { v.classList.add('video-failed'); return }
      v.dataset.tried = (v.dataset.tried || '') + ' ' + v.currentSrc
      const t = v.currentTime
      v.src = next.src
      v.load()
      v.currentTime = t
      v.play().catch(() => {})
    })
  })
  const vo = new IntersectionObserver(es => es.forEach(e => {
    const v = e.target
    if (e.isIntersecting) { v.play().catch(() => {}) } else { v.pause() }
  }), { threshold: 0.35 })
  vids.forEach(v => {
    vo.observe(v)
    let reported = false
    v.addEventListener('timeupdate', () => {
      if (!reported && v.currentTime >= 20) { reported = true; bus.emit('watched', { which: v.dataset.track }) }
    })
  })

  // Featured projects: Demo / Under the hood
  $$('[data-view-btn]').forEach(b => b.addEventListener('click', () => {
    const art = b.closest('[data-view]')
    const view = b.dataset.viewBtn
    art.dataset.view = view
    $$('[data-view-btn]', art).forEach(x => x.setAttribute('aria-selected', String(x === b)))
    $$('[data-view-panel]', art).forEach(p => { p.hidden = p.dataset.viewPanel !== view })
    if (view === 'demo') $$('video[data-autoplay]', art).forEach(v => v.play().catch(() => {}))
    bus.emit('view', { project: art.dataset.project, view })
  }))

  // Live dots on project links (checked server side, cached)
  const live = $$('[data-status-url]')
  if (live.length) {
    const key = u => { try { const x = new URL(u); return x.host.replace(/^www\./, '') + x.pathname.replace(/\/$/, '') } catch { return u } }
    fetch('/status/links', { headers: { Accept: 'application/json' } })
      .then(r => r.ok ? r.json() : {})
      .then(map => {
        const up = new Set(Object.entries(map).filter(([, v]) => v === 'up').map(([k]) => key(k)))
        live.forEach(a => {
          const ok = up.has(key(a.dataset.statusUrl))
          a.classList.toggle('is-up', ok)
          if (ok) a.title = 'Up right now'
        })
      })
      .catch(() => {})
  }

  // Playground scenes, loaded only when they come near the screen
  const gal = $('[data-galaxy]')
  if (gal) {
    const go = new IntersectionObserver(es => {
      if (!es[0].isIntersecting) return
      go.disconnect()
      import('./playground')
        .then(m => m.initPlayground(gal, {
          slow: matchMedia('(prefers-reduced-motion: reduce)').matches,
          emit: (type, data) => bus.emit(type === 'aim' ? 'aim-score' : 'play-scene', data),
        }))
        .catch(() => gal.classList.add('no-webgl'))
    }, { rootMargin: '300px 0px' })
    go.observe(gal)
  }

  // Screenshot lightbox
  const dlg = $('[data-lightbox-dialog]')
  $$('[data-lightbox]').forEach(b => b.addEventListener('click', () => {
    if (!dlg) return
    $('[data-lightbox-img]', dlg).src = b.dataset.lightbox
    $('[data-lightbox-img]', dlg).alt = b.dataset.caption || ''
    $('[data-lightbox-caption]', dlg).textContent = b.dataset.caption || ''
    dlg.showModal()
    bus.emit('shot', { caption: b.dataset.caption })
  }))
  dlg?.addEventListener('click', e => { if (e.target === dlg) dlg.close() })

  // Copy email
  $$('[data-copy]').forEach(b => b.addEventListener('click', async () => {
    const label = $('[data-copy-label]', b)
    try { await navigator.clipboard.writeText(b.dataset.copy); if (label) label.textContent = 'copied' } catch { location.href = 'mailto:' + b.dataset.copy }
    b.classList.add('copied')
    setTimeout(() => { b.classList.remove('copied'); if (label) label.textContent = 'copy' }, 2200)
    bus.emit('copy-email')
  }))

  $$('[data-track]').forEach(a => a.addEventListener('click', () => bus.emit('click', { what: a.dataset.track })))
}

export function focusSection(id) {
  const el = document.getElementById(id)
  if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' })
}
