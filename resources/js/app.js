import { initUi, bus } from './ui'
import { createPossibility } from './possibility'
import { initLayers } from './layers'
import { initBoot } from './boot'
import { initIncident } from './incident'
import { initOnCall } from './oncall'

function boot() {
  if (!document.querySelector('[data-section="top"]')) return // admin and other pages
  initUi()

  // Hero: the live possibility search
  const canvas = document.querySelector('[data-possibility]')
  const tree = canvas ? createPossibility(canvas, { slow: matchMedia('(prefers-reduced-motion: reduce)').matches }) : null
  if (tree) {
    const el = s => document.querySelector(s)
    tree.on('state', st => {
      el('[data-ro-problem]').textContent = st.problem
      el('[data-ro-checked]').textContent = st.checked
      el('[data-ro-found]').textContent = st.found || 'searching'
    })
    tree.on('seed', () => bus.emit('seed'))
    const pause = el('[data-hero-pause]')
    pause?.addEventListener('click', e => {
      e.stopPropagation()
      const p = tree.togglePause()
      pause.textContent = p ? 'resume' : 'pause'
      pause.setAttribute('aria-pressed', String(p))
    })
  }

  const layers = initLayers()
  initBoot()
  const incident = initIncident(null)
  initOnCall({ tree, layers, incident })
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot)
else boot()
