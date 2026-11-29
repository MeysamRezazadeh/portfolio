// Layer rail and the hidden chaos drill (Konami code).
import { bus } from './ui'

const KONAMI = ['arrowup', 'arrowup', 'arrowdown', 'arrowdown', 'arrowleft', 'arrowright', 'arrowleft', 'arrowright', 'b', 'a']

export function initLayers() {
  const rail = document.querySelector('[data-layers]')
  if (!rail) return null
  const line = rail.querySelector('.rail-line')
  const rows = [...rail.querySelectorAll('[data-layer]')]
  const hud = document.querySelector('[data-chaos-hud]')
  const upEl = hud?.querySelector('[data-chaos-uptime]')
  const timeEl = hud?.querySelector('[data-chaos-time]')
  const footer = document.querySelector('.footer')
  const footerText = document.querySelector('[data-footer-status]')

  // Drill state first: the scroll handler reads `running`.
  let running = false, timer = 0, left = 0, samples = 0, healthy = 0, restored = 0

  // scroll signal
  let ticking = false, litAll = false
  function place() {
    ticking = false
    const r = line.getBoundingClientRect()
    const target = innerHeight * 0.55
    // Stop on the last layer's tick instead of running off the end of the rail.
    const end = rows.length ? rows[rows.length - 1].getBoundingClientRect().top - r.top + 34 : r.height
    const y = Math.max(0, Math.min(end, target - r.top))
    line.style.setProperty('--sig', y + 'px')
    rows.forEach(row => {
      const top = row.getBoundingClientRect().top - r.top + 34
      row.classList.toggle('lit', running || y >= top) // the drill keeps every layer visible
    })
    if (!litAll && y >= end - 2) { litAll = true; bus.emit('layers-complete') }
  }
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(place) } }, { passive: true })
  addEventListener('resize', place)
  place()

  // chaos drill
  const failed = () => rows.filter(r => r.classList.contains('failed'))

  rows.forEach(row => row.addEventListener('click', () => {
    if (!running || !row.classList.contains('failed')) return
    row.classList.remove('failed'); restored++
    bus.emit('chaos-restore', { layer: row.dataset.layer })
  }))

  function tick() {
    left--
    const ok = rows.filter(r => !r.classList.contains('failed'))
    const n = left < 10 ? 1 : (left % 2 ? 0 : 1)
    for (let i = 0; i < n && ok.length; i++) ok.splice(Math.floor(Math.random() * ok.length), 1)[0].classList.add('failed')
    samples++; healthy += 1 - failed().length / rows.length
    const uptime = (healthy / samples) * 100
    upEl.textContent = uptime.toFixed(1); timeEl.textContent = left
    footer?.classList.toggle('alarm', failed().length > 0)
    if (footerText) footerText.textContent = failed().length ? `${failed().length} layer(s) down` : 'all systems normal'
    if (left <= 0) stop(uptime)
  }

  function start() {
    if (running || !hud) return
    document.getElementById('how').scrollIntoView({ behavior: 'smooth' })
    running = true; left = 20; samples = 0; healthy = 0; restored = 0
    hud.hidden = false; upEl.textContent = '100.0'; timeEl.textContent = left
    rows.forEach(r => r.classList.add('lit'))
    bus.emit('chaos', { state: 'start' })
    timer = setInterval(tick, 1000)
  }

  function stop(uptime) {
    clearInterval(timer); running = false
    rows.forEach(r => r.classList.remove('failed'))
    hud.hidden = true; footer?.classList.remove('alarm')
    if (footerText) footerText.textContent = 'all systems normal'
    place()
    bus.emit('chaos', { state: 'end', uptime: Math.round(uptime * 10) / 10, restored })
  }

  let pos = 0
  addEventListener('keydown', e => {
    if (e.target.closest('input, textarea')) return
    const k = e.key.toLowerCase()
    pos = k === KONAMI[pos] ? pos + 1 : (k === KONAMI[0] ? 1 : 0)
    if (pos === KONAMI.length) { pos = 0; start() }
  })

  return {
    start,
    highlight(key) {
      const row = rows.find(r => r.dataset.layer === key)
      if (!row) return
      row.scrollIntoView({ behavior: 'smooth', block: 'center' })
      setTimeout(() => { row.classList.remove('flash'); void row.offsetWidth; row.classList.add('flash') }, 500)
    },
    get running() { return running },
    failedCount: () => failed().length,
  }
}
