// Hero canvas: a search tree that crosses off dead ends and lights up one path.
// API: run({ problem, candidates, answer }), next(), togglePause(), on('state', fn)

export const PRESETS = [
  { problem: 'messages not arriving', candidates: ['server load?', 'database?', 'queue backlog?', 'last deploy?', 'rate limit?', 'dns?', 'their api?', 'disk full?'], answer: 'a phone logged out' },
  { problem: 'signups, but nobody sends', candidates: ['pricing?', 'onboarding copy?', 'a bug?', 'slow app?', 'wrong audience?', 'missing feature?'], answer: 'first send took six steps' },
  { problem: 'scheduled posts go out late', candidates: ['cron?', 'queue workers?', 'server clock?', 'db locks?', 'retries?', 'cache?'], answer: "the user's timezone, not ours" },
  { problem: 'users leave after a month', candidates: ['price?', 'a competitor?', 'bugs?', 'support?', 'features?', 'onboarding?'], answer: 'nothing told them it worked' },
  { problem: 'the app feels slow', candidates: ['server?', 'images?', 'the api?', 'network?', 'too many rebuilds?', 'fonts?'], answer: 'one query, no index' },
  { problem: "free users won't upgrade", candidates: ['price too high?', 'no trial?', 'paywall design?', 'missing feature?', 'trust?'], answer: 'the limit hits too late' },
]

const C = {
  line: 'rgba(236,232,223,0.16)', head: '#ece8df', dead: 'rgba(236,232,223,0.07)',
  x: 'rgba(236,232,223,0.28)', label: 'rgba(236,232,223,0.42)', amber: '#ffb000', text: '#ece8df',
}
const FONT = '500 11px "IBM Plex Mono", ui-monospace, monospace'
const FONT_B = '600 13px "IBM Plex Mono", ui-monospace, monospace'
const rad = d => (d * Math.PI) / 180
const rnd = (a, b) => a + Math.random() * (b - a)
const angDiff = (a, b) => Math.atan2(Math.sin(b - a), Math.cos(b - a))

export function createPossibility(canvas, { slow = false } = {}) {
  const ctx = canvas.getContext('2d')
  const listeners = {}
  const emit = (e, d) => (listeners[e] || []).forEach(f => f(d))
  const speedK = slow ? 0.55 : 1

  let W = 0, H = 0, dpr = 1, wide = true
  let branches = [], labels = [], root = null, preset = null, presetIdx = -1
  let phase = 'idle', phaseT = 0, foundPath = null, checked = 0, alpha = 1, fan = 'right'
  let cursor = null, cursorAt = 0, running = false, visible = false, paused = false, raf = 0, last = 0

  function resize() {
    dpr = Math.min(2, devicePixelRatio || 1)
    W = canvas.clientWidth; H = canvas.clientHeight
    canvas.width = Math.round(W * dpr); canvas.height = Math.round(H * dpr)
    wide = W >= 900
  }

  function defaultOrigin() {
    return wide ? { x: W * 0.5, y: H * 0.52 } : { x: Math.max(18, W * 0.06), y: H * 0.5 }
  }

  // search
  function run(p = null, origin = null, spread = 'right') {
    if (!p) { presetIdx = (presetIdx + 1) % PRESETS.length; p = PRESETS[presetIdx] }
    preset = { problem: p.problem, candidates: [...(p.candidates || [])].sort(() => Math.random() - 0.5), answer: p.answer }
    root = origin || defaultOrigin()
    fan = spread
    branches = []; labels = []; foundPath = null; checked = 0; alpha = 1
    phase = 'grow'; phaseT = 0
    reserve(problemBox())

    const n = spread === 'all' ? 6 : (wide ? 5 : 4)
    for (let i = 0; i < n; i++) {
      const a = spread === 'all'
        ? rad((360 / n) * i + rnd(-18, 18))
        : rad(-62 + (124 / (n - 1)) * i + rnd(-8, 8))
      spawn(null, root.x, root.y, a, 0)
    }
    emit('state', { problem: preset.problem, checked, found: null })
  }

  function spawn(parent, x, y, angle, depth) {
    const base = Math.min(W, H) * (wide ? 0.105 : 0.14)
    const len = base * rnd(0.65, 1.25) * Math.pow(0.86, depth)
    const b = { parent, x, y, angle, depth, len, grown: 0, state: 'grow', speed: rnd(110, 160) * speedK, children: [] }
    if (parent) parent.children.push(b)
    branches.push(b)
    return b
  }

  const tip = b => ({ x: b.x + Math.cos(b.angle) * b.grown, y: b.y + Math.sin(b.angle) * b.grown })

  function steer(angle, from) {
    if (!cursor || performance.now() - cursorAt > 2500) return angle
    const want = Math.atan2(cursor.y - from.y, cursor.x - from.x)
    const d = angDiff(angle, want)
    return angle + Math.max(-rad(28), Math.min(rad(28), d * 0.45))
  }

  function settle(b) {
    const t = tip(b)
    const out = t.x < 12 || t.x > W - 12 || t.y < 12 || t.y > H - 12
    const splitP = [1, 0.78, 0.62, 0.46, 0.3, 0][Math.min(b.depth, 5)]
    if (!out && b.depth < 5 && Math.random() < splitP && branches.length < 240) {
      b.state = 'done'
      const k = b.depth < 2 && Math.random() < 0.3 ? 3 : 2
      for (let i = 0; i < k; i++) {
        const spreadA = rad(rnd(16, 34)) * (i === 0 ? -1 : i === 1 ? 1 : 0.1)
        spawn(b, t.x, t.y, steer(b.angle + spreadA + rad(rnd(-6, 6)), t), b.depth + 1)
      }
      return
    }
    b.state = 'leaf'; b.out = out; b.endT = performance.now()
    checked++
    if (!out && preset.candidates.length) {
      const text = preset.candidates[0]
      const box = labelBox(t, text, FONT)
      if (box && free(box)) { preset.candidates.shift(); b.label = text; reserve(box); b.box = box }
    }
    emit('state', { problem: preset.problem, checked, found: null })
  }

  function labelBox(t, text, font) {
    ctx.font = font
    const w = ctx.measureText(text).width + 10, h = 16
    const right = t.x + 8 + w < W - 8
    const x = right ? t.x + 8 : t.x - 8 - w
    const box = { x, y: t.y - h / 2, w, h, right }
    return box.y > 4 && box.y + h < H - 4 && box.x > 4 ? box : null
  }
  function problemBox() {
    ctx.font = FONT_B
    const w = ctx.measureText(preset.problem).width + 28
    const x = Math.min(Math.max(8, root.x - w / 2), W - w - 8)
    const y = root.y - 40
    return { x, y, w, h: 22 }
  }
  const free = box => labels.every(o => box.x > o.x + o.w || box.x + box.w < o.x || box.y > o.y + o.h || box.y + box.h < o.y)
  const reserve = box => labels.push(box)

  function pickFound() {
    const leaves = branches.filter(b => b.state === 'leaf' && !b.out && !b.label)
    leaves.sort((a, b) => b.depth - a.depth || Math.random() - 0.5)
    for (const leaf of leaves) {
      const box = labelBox(tip(leaf), preset.answer, FONT_B)
      if (box && free(box)) {
        leaf.found = true; leaf.box = box; reserve(box)
        const path = []
        for (let n = leaf; n; n = n.parent) path.unshift(n)
        return path
      }
    }
    return null
  }

  // loop
  function update(dt) {
    phaseT += dt
    if (phase === 'grow') {
      let growing = 0
      for (const b of branches) {
        if (b.state !== 'grow') continue
        growing++
        b.grown = Math.min(b.len, b.grown + b.speed * dt)
        if (b.grown >= b.len) settle(b)
      }
      if (!growing) {
        foundPath = pickFound()
        phase = foundPath ? 'trace' : 'fade'; phaseT = 0
      }
    } else if (phase === 'trace' && phaseT > 1.4 / speedK) {
      phase = 'hold'; phaseT = 0
      emit('state', { problem: preset.problem, checked, found: preset.answer })
    } else if (phase === 'hold' && phaseT > 5) {
      phase = 'fade'; phaseT = 0
    } else if (phase === 'fade') {
      alpha = Math.max(0, 1 - phaseT / 0.9)
      if (alpha === 0) run()
    }
  }

  function draw() {
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0)
    ctx.clearRect(0, 0, W, H)
    if (!root) return
    ctx.globalAlpha = alpha
    ctx.lineCap = 'round'
    const fading = phase === 'trace' || phase === 'hold'
    const now = performance.now()

    for (const b of branches) {
      const t = tip(b)
      const deadEnd = b.state === 'leaf' && !b.found
      ctx.strokeStyle = fading && !b.found && deadEnd ? C.dead : C.line
      ctx.lineWidth = Math.max(0.7, 1.7 - b.depth * 0.2)
      ctx.beginPath(); ctx.moveTo(b.x, b.y); ctx.lineTo(t.x, t.y); ctx.stroke()

      if (b.state === 'grow') {
        ctx.fillStyle = C.head
        ctx.beginPath(); ctx.arc(t.x, t.y, 1.8, 0, 7); ctx.fill()
      } else if (deadEnd && !b.out) {
        const k = Math.min(1, (now - b.endT) / 400)
        ctx.strokeStyle = C.x; ctx.lineWidth = 1
        const s = 3 * k
        ctx.beginPath(); ctx.moveTo(t.x - s, t.y - s); ctx.lineTo(t.x + s, t.y + s); ctx.moveTo(t.x + s, t.y - s); ctx.lineTo(t.x - s, t.y + s); ctx.stroke()
        if (b.label) {
          ctx.font = FONT; ctx.fillStyle = C.label; ctx.textBaseline = 'middle'
          const tx = b.box.right ? b.box.x : b.box.x + 10
          ctx.fillText(b.label, tx, t.y)
          if (k >= 1) { // crossed off
            const w = ctx.measureText(b.label).width
            ctx.strokeStyle = C.label; ctx.beginPath(); ctx.moveTo(tx, t.y + 0.5); ctx.lineTo(tx + w * Math.min(1, (now - b.endT - 400) / 300), t.y + 0.5); ctx.stroke()
          }
        }
      }
    }

    // the path nobody checks
    if (foundPath && (phase === 'trace' || phase === 'hold' || phase === 'fade')) {
      const pts = [{ x: foundPath[0].x, y: foundPath[0].y }, ...foundPath.map(tip)]
      const segs = []; let total = 0
      for (let i = 1; i < pts.length; i++) { const d = Math.hypot(pts[i].x - pts[i - 1].x, pts[i].y - pts[i - 1].y); segs.push(d); total += d }
      const prog = phase === 'trace' ? Math.min(1, phaseT / (1.4 / speedK)) : 1
      let left = total * (1 - Math.pow(1 - prog, 3))
      ctx.save()
      ctx.strokeStyle = C.amber; ctx.lineWidth = 2; ctx.shadowColor = C.amber; ctx.shadowBlur = 12
      ctx.beginPath(); ctx.moveTo(pts[0].x, pts[0].y)
      let head = pts[0]
      for (let i = 1; i < pts.length && left > 0; i++) {
        const f = Math.min(1, left / segs[i - 1])
        head = { x: pts[i - 1].x + (pts[i].x - pts[i - 1].x) * f, y: pts[i - 1].y + (pts[i].y - pts[i - 1].y) * f }
        ctx.lineTo(head.x, head.y); left -= segs[i - 1]
      }
      ctx.stroke()
      ctx.fillStyle = C.amber; ctx.beginPath(); ctx.arc(head.x, head.y, 3.2, 0, 7); ctx.fill()
      ctx.restore()

      if (prog >= 1) {
        const leaf = foundPath[foundPath.length - 1], t = tip(leaf), box = leaf.box
        const pulse = (Math.sin(now / 260) + 1) / 2
        ctx.strokeStyle = `rgba(255,176,0,${0.5 - pulse * 0.4})`; ctx.lineWidth = 1
        ctx.beginPath(); ctx.arc(t.x, t.y, 6 + pulse * 8, 0, 7); ctx.stroke()
        ctx.fillStyle = 'rgba(11,11,10,0.85)'; ctx.fillRect(box.x - 2, box.y - 2, box.w + 4, box.h + 4)
        ctx.strokeStyle = 'rgba(255,176,0,0.55)'; ctx.strokeRect(box.x - 2, box.y - 2, box.w + 4, box.h + 4)
        ctx.font = FONT_B; ctx.fillStyle = C.amber; ctx.textBaseline = 'middle'
        ctx.fillText(preset.answer, box.x + 4, box.y + box.h / 2)
      }
    }

    // the problem at the root
    const pb = labels[0]
    ctx.fillStyle = 'rgba(19,19,17,0.92)'; ctx.fillRect(pb.x, pb.y, pb.w, pb.h)
    ctx.strokeStyle = 'rgba(236,232,223,0.22)'; ctx.lineWidth = 1; ctx.strokeRect(pb.x + 0.5, pb.y + 0.5, pb.w - 1, pb.h - 1)
    ctx.font = FONT_B; ctx.fillStyle = C.text; ctx.textBaseline = 'middle'
    ctx.fillText(preset.problem, pb.x + 18, pb.y + pb.h / 2 + 0.5)
    ctx.fillStyle = C.amber; ctx.beginPath(); ctx.arc(pb.x + 9, pb.y + pb.h / 2, 3, 0, 7); ctx.fill()
    ctx.fillStyle = C.text; ctx.beginPath(); ctx.arc(root.x, root.y, 3.5, 0, 7); ctx.fill()
    ctx.globalAlpha = 1
  }

  function frame(ts) {
    if (!running) return
    const dt = Math.min(0.05, (ts - (last || ts)) / 1000); last = ts
    update(dt); draw()
    raf = requestAnimationFrame(frame)
  }
  function play() { if (running || paused || !visible || document.hidden) return; running = true; last = 0; raf = requestAnimationFrame(frame) }
  function stop() { running = false; cancelAnimationFrame(raf) }

  // input
  const host = canvas.parentElement
  host.addEventListener('pointermove', e => {
    const r = canvas.getBoundingClientRect()
    cursor = { x: e.clientX - r.left, y: e.clientY - r.top }; cursorAt = performance.now()
  })
  host.addEventListener('click', e => {
    if (e.target.closest('a, button, input, textarea')) return
    const r = canvas.getBoundingClientRect()
    const p = { x: e.clientX - r.left, y: e.clientY - r.top }
    if (p.x < 0 || p.y < 0 || p.x > W || p.y > H) return
    run(null, p, 'all')
    emit('seed', p)
  })

  resize(); run()
  new ResizeObserver(() => { const w = W; resize(); if (Math.abs(W - w) > 40) run(preset) }).observe(canvas)
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; visible ? play() : stop() }, { threshold: 0.05 }).observe(canvas)
  document.addEventListener('visibilitychange', () => (document.hidden ? stop() : play()))

  return {
    on(e, f) { (listeners[e] ||= []).push(f) },
    run(p) {
      const clean = s => String(s || '').replace(/[\u0000-\u001f]/g, '').slice(0, 42)
      run({ problem: clean(p.problem) || 'a problem', candidates: (p.candidates || []).slice(0, 8).map(clean).filter(Boolean), answer: clean(p.answer) || 'the thing nobody checks' })
    },
    next: () => run(),
    togglePause() { paused = !paused; paused ? stop() : play(); return paused },
  }
}
