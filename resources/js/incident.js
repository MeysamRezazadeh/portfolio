// Incident drill
import { bus } from './ui'

const sleep = ms => new Promise(r => setTimeout(r, ms))

export function initIncident(map) {
  const root = document.querySelector('[data-incident]')
  if (!root) return null

  const startBtn = root.querySelector('[data-incident-start]')
  const board = root.querySelector('[data-incident-board]')
  const log = root.querySelector('[data-incident-log]')
  const checksEl = root.querySelector('[data-incident-checks]')
  const resolve = root.querySelector('[data-incident-resolve]')
  const countEl = root.querySelector('[data-incident-count]')
  const reset = root.querySelector('[data-incident-reset]')
  const suspects = [...root.querySelectorAll('[data-suspect]')]
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches

  let checks = 0, wrong = 0, busy = false, active = false

  const line = (text, cls = '') => {
    const s = document.createElement('span')
    if (cls) s.className = cls
    s.textContent = text + '\n'
    log.appendChild(s)
    log.scrollTop = log.scrollHeight
  }

  function start() {
    if (active) return
    active = true; checks = 0; wrong = 0
    root.classList.remove('solved')
    board.hidden = false; resolve.hidden = true; startBtn.hidden = true
    suspects.forEach(b => { b.classList.remove('ok', 'bad'); b.disabled = false })
    log.textContent = ''
    line('$ incident opened 03:12, whatsapp deliveries missing', 't-cmd')
    line('pick something to check.')
    checksEl.textContent = '0 checks'
    map?.setFailed('whatsapp', true)
    bus.emit('incident', { state: 'start' })
  }

  async function check(btn) {
    if (busy || btn.classList.contains('ok') || btn.classList.contains('bad')) return
    busy = true; checks++
    checksEl.textContent = `${checks} check${checks === 1 ? '' : 's'}`
    const cause = btn.hasAttribute('data-cause')
    const label = btn.querySelector('.suspect-label').textContent
    line('')
    line(`$ inspect ${label.toLowerCase()}`, 't-cmd')
    for (const l of JSON.parse(btn.dataset.lines)) {
      if (!reduce) await sleep(260)
      line('  ' + l, cause && /logged_out|unlinked/.test(l) ? 't-bad' : '')
    }
    if (!reduce) await sleep(200)
    if (cause) {
      btn.classList.add('bad')
      line('  >> found it', 't-bad')
      busy = false
      return solve()
    }
    btn.classList.add('ok')
    line('  looks fine.', 't-ok')
    wrong++
    busy = false
    bus.emit('incident', { state: 'wrong', wrong, label })
  }

  function solve() {
    root.classList.add('solved')
    suspects.forEach(b => { b.disabled = true })
    countEl.textContent = checks
    resolve.hidden = false
    active = false
    setTimeout(() => map?.setFailed('whatsapp', false), 1800)
    bus.emit('incident', { state: 'solved', checks })
  }

  startBtn.addEventListener('click', start)
  suspects.forEach(b => b.addEventListener('click', () => check(b)))
  reset.addEventListener('click', () => { active = false; start() })

  return {
    start() { document.getElementById('incident').scrollIntoView({ behavior: 'smooth' }); setTimeout(start, 500) },
  }
}
