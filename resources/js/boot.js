// Boot log that types itself out when a project scrolls into view.
const sleep = ms => new Promise(r => setTimeout(r, ms))

export function initBoot() {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches
  document.querySelectorAll('[data-project]').forEach(svc => {
    const pre = svc.querySelector('[data-boot]')
    if (!pre) return
    const slug = svc.dataset.project
    const owned = svc.querySelectorAll('.layers-strip li.on').length
    const total = svc.querySelectorAll('.layers-strip li').length
    const lines = [
      ['  layers owned ', `${owned}/${total}`],
      ['  demo account ', 'loaded'],
      ['  status ', 'live'],
    ]

    const io = new IntersectionObserver(async ([e]) => {
      if (!e.isIntersecting) return
      io.disconnect()
      pre.textContent = ''
      const cmd = `$ boot ${slug}`
      for (const ch of cmd) { pre.textContent += ch; if (!reduce) await sleep(28) }
      pre.append('\n')
      for (const [k, v] of lines) {
        if (!reduce) await sleep(240)
        pre.append(k + '.'.repeat(Math.max(2, 22 - k.length)) + ' ') // values line up in one column
        const ok = document.createElement('span'); ok.className = 'ok'; ok.textContent = v
        pre.append(ok, '\n')
      }
      const cur = document.createElement('span'); cur.className = 'cursor'
      pre.append('$ ', cur)
    }, { threshold: 0.4 })
    io.observe(svc)
  })
}
