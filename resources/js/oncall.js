// On-call console
import { bus, focusSection } from './ui'

const KEY = 'oncall.v2'
const $ = (s, r = document) => r.querySelector(s)

export function initOnCall({ tree, layers, incident }) {
  const root = $('[data-oncall]')
  if (!root) return
  const panel = $('[data-oncall-panel]', root)
  const logEl = $('[data-oncall-log]', root)
  const form = $('[data-oncall-form]', root)
  const input = $('[data-oncall-input]', root)
  const suggest = $('[data-oncall-suggest]', root)
  const toast = $('[data-oncall-toast]', root)
  const toastText = $('[data-oncall-toast-text]', root)
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content
  const firstName = (logEl.textContent.match(/know (\w+)'s/) || [])[1] || 'him'
  const touch = matchMedia('(pointer: coarse)').matches
  const askHint = touch ? 'Tap on-call' : 'Press /'

  // state
  const state = load() || { history: [], log: [], signals: {}, toasts: 0, dismissed: 0, said: {} }
  let busy = false, lastToastAt = 0, toastTimer = 0
  const sig = state.signals
  sig.sections ||= []

  function load() { try { return JSON.parse(sessionStorage.getItem(KEY)) } catch { return null } }
  function save() { try { sessionStorage.setItem(KEY, JSON.stringify(state)) } catch {} }

  // log rendering
  function linkify(node, text) {
    const re = /(https?:\/\/[^\s)]+|[\w.+-]+@[\w-]+\.[\w.]+)/g
    let last = 0, m
    while ((m = re.exec(text))) {
      node.append(text.slice(last, m.index))
      const a = document.createElement('a')
      a.href = m[0].includes('@') && !m[0].startsWith('http') ? 'mailto:' + m[0] : m[0]
      a.textContent = m[0]; a.target = '_blank'; a.rel = 'noopener'; a.style.color = 'var(--signal)'
      node.append(a); last = m.index + m[0].length
    }
    node.append(text.slice(last))
  }

  function add(kind, text, { persist = true, html = false } = {}) {
    const p = document.createElement('p')
    p.className = `line ${kind}`
    if (html) p.innerHTML = text; else linkify(p, text)
    logEl.appendChild(p)
    logEl.scrollTop = logEl.scrollHeight
    if (persist) { state.log.push([kind, text, html]); state.log = state.log.slice(-40); save() }
    return p
  }

  state.log.forEach(([k, t, h]) => add(k, t, { persist: false, html: h }))
  if (state.log.length) suggest.hidden = true

  // open / close
  function open(prefill) {
    panel.hidden = false; hideToast()
    if (prefill) input.value = prefill
    requestAnimationFrame(() => input.focus())
    bus.emit('oncall-open')
  }
  function close() { panel.hidden = true }
  const isOpen = () => !panel.hidden

  document.querySelectorAll('[data-oncall-open]').forEach(b => b.addEventListener('click', () => (isOpen() ? close() : open())))
  $('[data-oncall-close]', root).addEventListener('click', close)
  addEventListener('keydown', e => {
    if (e.key === 'Escape' && isOpen()) { close(); return }
    if (e.key === '/' && !e.target.closest('input, textarea, [contenteditable]')) { e.preventDefault(); open() }
  })

  suggest.addEventListener('click', e => {
    const b = e.target.closest('[data-ask]'); if (!b) return
    submit(b.dataset.ask)
  })
  form.addEventListener('submit', e => { e.preventDefault(); submit(input.value) })

  // toasts
  function note(id, text, { force = false } = {}) {
    if (state.said[id]) return
    if (isOpen()) { state.said[id] = 1; add('sys', text); return }
    const now = Date.now()
    if (!force && (state.toasts >= 4 || state.dismissed >= 2 || now - lastToastAt < 35000)) return
    state.said[id] = 1; state.toasts++; lastToastAt = now; save()
    toastText.textContent = text
    toast.hidden = false
    clearTimeout(toastTimer); toastTimer = setTimeout(hideToast, 11000)
  }
  function hideToast() { toast.hidden = true; clearTimeout(toastTimer) }
  toast.addEventListener('click', e => {
    if (e.target.closest('[data-oncall-toast-close]')) { state.dismissed++; save(); hideToast(); return }
    add('sys', toastText.textContent); open()
  })

  // commands that never need the network
  const COMMANDS = {
    help: () => add('sys', 'commands: <b>think</b> · <b>incident</b> · <b>chaos</b> · <b>status</b> · <b>work</b> · <b>cv</b> · <b>contact</b> · <b>whoami</b> · <b>clear</b>. type <b>think</b> and a problem to watch me go through it. anything else is a question.', { html: true }),
    clear: () => { logEl.innerHTML = ''; state.log = []; state.history = []; save() },
    status: () => {
      const down = layers ? layers.failedCount() : 0
      add('bot', down ? `${down} layer(s) are down. Scroll to how I work and click them back.` : 'All systems normal.')
    },
    whoami: () => add('bot', `A visitor on ${firstName}'s page. You've looked at ${sig.sections.length ? sig.sections.join(', ') : 'nothing yet'}${sig.seeds ? `, and dropped ${sig.seeds} problem(s) into the search` : ''}.`),
    think: () => { add('bot', 'Watch the top. A fresh problem.'); close(); focusSection('top'); tree?.next() },
    incident: () => { add('bot', 'Something just broke. Have a look.'); close(); incident?.start() },
    chaos: () => { add('bot', 'Chaos drill on the layers. Keep them up for 20 seconds.'); close(); layers?.start() },
    work: () => { add('bot', 'Here is the work.'); close(); focusSection('work') },
    contact: () => { add('bot', 'Contact details are at the bottom.'); close(); focusSection('contact') },
    cv: () => {
      if (root.dataset.cv) { add('bot', 'Downloading the CV.'); location.href = root.dataset.cv; bus.emit('click', { what: 'cv' }) }
      else add('bot', 'The CV is being updated. Email or Telegram him and he will send it.')
    },
    'sudo hire meysam': () => { add('bot', 'Permission granted. Taking you to contact.'); close(); focusSection('contact') },
    exit: () => close(),
  }

  // asking
  async function submit(raw) {
    let text = (raw || '').trim()
    if (!text || busy) return
    input.value = ''; suggest.hidden = true
    add('you', text)
    const cmd = text.toLowerCase().replace(/^\//, '')
    if (COMMANDS[cmd]) { COMMANDS[cmd](); return }
    // "think <problem>": ask the model to run its own search on the hero
    if (/^think\s+\S/i.test(cmd)) text = `Think this problem through on the page: ${text.replace(/^\/?think\s+/i, '')}`

    busy = true
    const thinking = add('bot typing', '', { persist: false })
    try {
      const res = await fetch('/oncall', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf || '' },
        body: JSON.stringify({ message: text, history: state.history.slice(-6), signals: signals() }),
      })
      thinking.remove()
      if (res.status === 429) { add('bot', 'Too many questions too fast. Give me a minute.'); return }
      if (!res.ok) throw new Error(res.status)
      const data = await res.json()
      add('bot', data.reply)
      state.history.push({ role: 'user', content: text }, { role: 'assistant', content: data.reply })
      state.history = state.history.slice(-12); save()
      if (data.action) act(data.action)
    } catch {
      thinking.remove()
      add('bot', 'My line dropped. Try again, or just email him.')
    } finally {
      busy = false
    }
  }

  function act(a) {
    const small = innerWidth < 760
    switch (a.type) {
      case 'focus': setTimeout(() => { if (small) close(); focusSection(a.section) }, 500); break
      case 'open_project': {
        const el = document.getElementById(`project-${a.slug}`)
        if (small) close()
        el?.scrollIntoView({ behavior: 'smooth', block: el?.classList.contains('card') ? 'center' : 'start' })
        setTimeout(() => el?.querySelector('video')?.play().catch(() => {}), 700)
        if (el?.classList.contains('card')) {
          el.classList.remove('is-pointed'); void el.offsetWidth; el.classList.add('is-pointed')
          setTimeout(() => el.classList.remove('is-pointed'), 2600)
        }
        break
      }
      case 'incident': setTimeout(() => { close(); incident?.start() }, 700); break
      case 'layer': setTimeout(() => { if (small) close(); layers?.highlight(a.layer) }, 500); break
      case 'think':
        setTimeout(() => { if (small) close(); focusSection('top'); tree?.run(a) }, 500)
        break
    }
  }

  // What the visitor has done, as short notes for the model.
  function signals() {
    const out = []
    if (sig.sections.length) out.push('looked at sections: ' + sig.sections.join(', '))
    if (sig.seeds) out.push(`clicked the hero search ${sig.seeds} time(s) to drop in problems`)
    if (sig.layers) out.push('scrolled through all the layers in how I work')
    if (sig.watched) out.push('watched a project demo video')
    if (sig.incident) out.push('incident drill: ' + sig.incident)
    if (sig.chaos) out.push('chaos drill: ' + sig.chaos)
    if (sig.copied) out.push('copied the email address')
    if (sig.shots) out.push('opened screenshots')
    if (sig.scenes?.length > 1) out.push('played with the Three.js playground: ' + sig.scenes.join(', '))
    if (sig.aim) out.push('finished the aim trainer in ' + sig.aim)
    return out
  }

  // noticing
  bus.on(ev => {
    switch (ev.type) {
      case 'section':
        if (!sig.sections.includes(ev.id)) sig.sections.push(ev.id)
        break
      case 'seed':
        sig.seeds = (sig.seeds || 0) + 1
        if (sig.seeds === 3) note('seeds', `You like poking at problems. Give me a real one: ${touch ? 'tap on-call and type' : 'press / and type'} think, then your problem.`)
        break
      case 'layers-complete':
        sig.layers = true
        break
      case 'watched':
        sig.watched = true
        note('watched', `That's the real app, running on a demo account. Ask me what ${firstName} built in it. ${askHint}.`)
        break
      case 'incident':
        if (ev.state === 'start') sig.incident = 'started'
        if (ev.state === 'wrong') {
          sig.incident = `${ev.wrong} wrong guesses so far`
          if (ev.wrong === 3) note('hint3', 'Everything you checked is up. What could be up and still not deliver?', { force: true })
        }
        if (ev.state === 'solved') {
          sig.incident = `solved in ${ev.checks} checks`
          note('solved', `Found it in ${ev.checks} check${ev.checks === 1 ? '' : 's'}. That's the habit: check what everyone assumes is fine.`, { force: true })
        }
        break
      case 'chaos':
        if (ev.state === 'end') {
          sig.chaos = `finished with ${ev.uptime}% uptime`
          note('chaos-' + Date.now(), `Drill over: ${ev.uptime}% uptime, ${ev.restored} layer(s) brought back. One person holding every layer is exactly the job.`, { force: true })
        }
        break
      case 'copy-email': sig.copied = true; break
      case 'shot': sig.shots = true; break
      case 'play-scene':
        sig.scenes = [...new Set([...(sig.scenes || []), ev.name])]
        break
      case 'aim-score': {
        const s = (ev.ms / 1000).toFixed(2)
        sig.aim = `${s} s`
        const verdict = ev.ms < 4500 ? 'That is fast. Faster than most people who try it.' : ev.ms < 7000 ? 'Solid. Under 4.5 seconds is where it gets impressive.' : 'Warm-up round. Try again, it gets quicker.'
        note('aim-' + Date.now(), `10 targets in ${s} seconds. ${verdict}`, { force: true })
        break
      }
    }
    save()
  })

  // first hello
  setTimeout(() => note('hello', `I'm the on-call engineer for this page. ${askHint} to ask me anything${touch ? '' : ', or type help'}.`), 9000)

  // Idle and away
  let idleTimer = 0
  const resetIdle = () => { clearTimeout(idleTimer); idleTimer = setTimeout(() => note('idle', `Still there? I can give you the short version of who he is. ${askHint}.`), 60000) }
  ;['scroll', 'mousemove', 'keydown', 'touchstart'].forEach(e => addEventListener(e, resetIdle, { passive: true }))
  resetIdle()

  let hiddenAt = 0
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) { hiddenAt = Date.now(); return }
    if (hiddenAt && Date.now() - hiddenAt > 45000) note('back', 'Welcome back. Nothing broke while you were gone.')
  })
}
