// Playground scenes (Three.js)
import * as THREE from 'three'

const AMBER = 0xffb000
const BONE = 0xf2efe8

const rand = seed => () => { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646 }

function disposeTree(obj) {
  obj.traverse(o => {
    o.geometry?.dispose()
    if (o.material) [].concat(o.material).forEach(m => { m.map?.dispose(); m.dispose() })
  })
}

// round sprite for points
function dotTexture() {
  const c = document.createElement('canvas'); c.width = c.height = 64
  const g = c.getContext('2d')
  const grd = g.createRadialGradient(32, 32, 0, 32, 32, 32)
  grd.addColorStop(0, 'rgba(255,255,255,1)'); grd.addColorStop(0.35, 'rgba(255,255,255,.55)'); grd.addColorStop(1, 'rgba(255,255,255,0)')
  g.fillStyle = grd; g.fillRect(0, 0, 64, 64)
  return new THREE.CanvasTexture(c)
}

/* galaxy */
function galaxy(ctx) {
  const scene = new THREE.Scene()
  const camera = new THREE.PerspectiveCamera(55, ctx.aspect(), 0.1, 100)
  camera.position.set(0, 3.6, 6.2); camera.lookAt(0, 0, 0)
  const group = new THREE.Group(); scene.add(group)
  let points = null, tiltX = 0.15, vel = 0, drag = null
  const inside = new THREE.Color(AMBER), outside = new THREE.Color(BONE)

  function build(seed) {
    const r = rand(seed)
    const p = { count: 26000 + Math.floor(r() * 14000), radius: 4.2 + r() * 1.6, branches: 2 + Math.floor(r() * 4), spin: (r() > 0.5 ? 1 : -1) * (0.7 + r() * 1.3), spread: 0.18 + r() * 0.22, power: 2.6 + r() * 1.2 }
    if (points) { disposeTree(points); group.remove(points) }
    const pos = new Float32Array(p.count * 3), col = new Float32Array(p.count * 3), c = new THREE.Color()
    for (let i = 0; i < p.count; i++) {
      const rad = Math.pow(r(), 1.35) * p.radius
      const branch = ((i % p.branches) / p.branches) * Math.PI * 2
      const off = () => Math.pow(r(), p.power) * (r() < 0.5 ? 1 : -1) * p.spread * (rad + 0.4)
      pos[i * 3] = Math.cos(branch + rad * p.spin) * rad + off()
      pos[i * 3 + 1] = off() * 0.55
      pos[i * 3 + 2] = Math.sin(branch + rad * p.spin) * rad + off()
      c.copy(inside).lerp(outside, Math.min(1, rad / p.radius * 1.15))
      col[i * 3] = c.r; col[i * 3 + 1] = c.g; col[i * 3 + 2] = c.b
    }
    const geo = new THREE.BufferGeometry()
    geo.setAttribute('position', new THREE.BufferAttribute(pos, 3))
    geo.setAttribute('color', new THREE.BufferAttribute(col, 3))
    points = new THREE.Points(geo, new THREE.PointsMaterial({ size: 0.018, vertexColors: true, depthWrite: false, blending: THREE.AdditiveBlending, transparent: true, opacity: 0.9 }))
    group.add(points)
    ctx.info(`${p.count.toLocaleString('en-US')} stars, ${p.branches} arms, seed ${seed}`)
  }
  build(2017)

  return {
    scene, camera,
    hint: 'Drag to spin it.',
    action: ['new galaxy', () => build(1 + Math.floor(Math.random() * 99999))],
    down(e) { drag = { x: e.clientX, y: e.clientY } },
    move(e) {
      if (!drag) return
      const dx = e.clientX - drag.x, dy = e.clientY - drag.y
      drag = { x: e.clientX, y: e.clientY }
      group.rotation.y += dx * 0.006; vel = dx * 0.0008
      tiltX = Math.max(-0.6, Math.min(0.9, tiltX + dy * 0.004))
    },
    up() { drag = null },
    update() {
      if (!drag) { group.rotation.y += ctx.speed(0.0022) + vel; vel *= 0.95 }
      group.rotation.x += (tiltX - group.rotation.x) * 0.08
    },
    dispose() { disposeTree(scene) },
  }
}

/* particles */
function particles(ctx) {
  const scene = new THREE.Scene()
  const camera = new THREE.PerspectiveCamera(70, ctx.aspect(), 0.1, 100)
  camera.position.set(0, 0, 6)
  const tex = dotTexture()
  const count = 7000
  let pts = null, base = null, t = 0
  const mouse = { x: 0, y: 0 }
  const palette = [new THREE.Color(AMBER), new THREE.Color(BONE), new THREE.Color(0xff7a00), new THREE.Color(0xffd27a)]

  function build() {
    if (pts) { pts.geometry.dispose(); pts.material.dispose(); scene.remove(pts) }
    const pos = new Float32Array(count * 3), col = new Float32Array(count * 3)
    for (let i = 0; i < count; i++) {
      pos[i * 3] = (Math.random() - 0.5) * 12
      pos[i * 3 + 1] = (Math.random() - 0.5) * 6
      pos[i * 3 + 2] = (Math.random() - 0.5) * 8
      const c = palette[Math.floor(Math.random() * palette.length)]
      col[i * 3] = c.r; col[i * 3 + 1] = c.g; col[i * 3 + 2] = c.b
    }
    base = pos.slice()
    const geo = new THREE.BufferGeometry()
    geo.setAttribute('position', new THREE.BufferAttribute(pos, 3))
    geo.setAttribute('color', new THREE.BufferAttribute(col, 3))
    pts = new THREE.Points(geo, new THREE.PointsMaterial({ size: 0.05, vertexColors: true, transparent: true, opacity: 0.75, alphaMap: tex, depthWrite: false, blending: THREE.AdditiveBlending }))
    scene.add(pts)
    ctx.info(`${count.toLocaleString('en-US')} particles, one wave`)
  }
  build()

  return {
    scene, camera,
    hint: 'Move over it to tilt the wave.',
    action: ['shuffle', build],
    move(e, r) { mouse.x = (e.clientX - r.left) / r.width - 0.5; mouse.y = (e.clientY - r.top) / r.height - 0.5 },
    update(dt) {
      t += ctx.speed(dt)
      const p = pts.geometry.attributes.position.array
      for (let i = 0; i < count; i++) {
        const x = base[i * 3], z = base[i * 3 + 2]
        p[i * 3 + 1] = base[i * 3 + 1] * 0.35 + Math.sin(t * 1.2 + x * 0.9) * 0.6 + Math.cos(t * 0.8 + z * 0.7) * 0.35
      }
      pts.geometry.attributes.position.needsUpdate = true
      pts.rotation.y += (mouse.x * 0.6 - pts.rotation.y) * 0.04
      pts.rotation.x += (mouse.y * 0.4 + 0.25 - pts.rotation.x) * 0.04
    },
    dispose() { disposeTree(scene); tex.dispose() },
  }
}

/* physics */
async function physics(ctx) {
  const CANNON = await import('cannon-es')
  const scene = new THREE.Scene()
  const camera = new THREE.PerspectiveCamera(55, ctx.aspect(), 0.1, 100)
  camera.position.set(-4.5, 4.2, 6.5); camera.lookAt(0, 0.6, 0)

  scene.add(new THREE.AmbientLight(0xffffff, 0.55))
  const sun = new THREE.DirectionalLight(0xffffff, 1.6)
  sun.position.set(4, 7, 3); sun.castShadow = true
  sun.shadow.mapSize.set(1024, 1024)
  Object.assign(sun.shadow.camera, { left: -6, right: 6, top: 6, bottom: -6, far: 20 })
  scene.add(sun)

  const floor = new THREE.Mesh(new THREE.PlaneGeometry(14, 14), new THREE.MeshStandardMaterial({ color: 0x141414, roughness: 0.9 }))
  floor.rotation.x = -Math.PI / 2; floor.receiveShadow = true; scene.add(floor)
  const grid = new THREE.GridHelper(14, 28, 0x2a2a2a, 0x1d1d1d); grid.position.y = 0.001; scene.add(grid)

  const world = new CANNON.World({ gravity: new CANNON.Vec3(0, -9.82, 0) })
  world.broadphase = new CANNON.SAPBroadphase(world)
  world.allowSleep = true
  const mat = new CANNON.Material('default')
  world.defaultContactMaterial = new CANNON.ContactMaterial(mat, mat, { friction: 0.1, restitution: 0.6 })
  const floorBody = new CANNON.Body({ mass: 0, shape: new CANNON.Plane() })
  floorBody.quaternion.setFromAxisAngle(new CANNON.Vec3(-1, 0, 0), Math.PI / 2)
  world.addBody(floorBody)

  const sphereGeo = new THREE.SphereGeometry(1, 24, 24), boxGeo = new THREE.BoxGeometry(1, 1, 1)
  const mats = [new THREE.MeshStandardMaterial({ color: AMBER, roughness: 0.4, metalness: 0.2 }), new THREE.MeshStandardMaterial({ color: BONE, roughness: 0.5 })]
  const objects = []

  function drop(x = (Math.random() - 0.5) * 3, z = (Math.random() - 0.5) * 3) {
    const s = 0.25 + Math.random() * 0.35
    const isBox = Math.random() < 0.5
    const mesh = new THREE.Mesh(isBox ? boxGeo : sphereGeo, mats[objects.length % 2])
    mesh.scale.setScalar(isBox ? s * 2 : s)
    mesh.castShadow = true
    scene.add(mesh)
    const body = new CANNON.Body({ mass: 1, material: mat, position: new CANNON.Vec3(x, 4 + Math.random() * 2, z), shape: isBox ? new CANNON.Box(new CANNON.Vec3(s, s, s)) : new CANNON.Sphere(s) })
    body.quaternion.setFromEuler(Math.random() * 3, Math.random() * 3, 0)
    world.addBody(body)
    objects.push({ mesh, body })
    if (objects.length > 70) { const o = objects.shift(); scene.remove(o.mesh); world.removeBody(o.body) }
    ctx.info(`${objects.length} objects, gravity 9.82`)
  }
  function clear() { objects.splice(0).forEach(o => { scene.remove(o.mesh); world.removeBody(o.body) }); ctx.info('0 objects, gravity 9.82') }
  for (let i = 0; i < 6; i++) setTimeout(() => drop(), i * 160)

  const ray = new THREE.Raycaster(), ndc = new THREE.Vector2()
  return {
    scene, camera, shadows: true,
    hint: 'Click to drop a box or a ball.',
    action: ['clear', clear],
    click(e, r) {
      ndc.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1)
      ray.setFromCamera(ndc, camera)
      const hit = ray.intersectObject(floor)[0]
      hit ? drop(Math.max(-5, Math.min(5, hit.point.x)), Math.max(-5, Math.min(5, hit.point.z))) : drop()
    },
    update(dt) {
      world.step(1 / 60, Math.min(dt, 0.05), 3)
      for (const o of objects) { o.mesh.position.copy(o.body.position); o.mesh.quaternion.copy(o.body.quaternion) }
    },
    dispose() { disposeTree(scene); sphereGeo.dispose(); boxGeo.dispose() },
  }
}

/* aim trainer */
function aim(ctx) {
  const scene = new THREE.Scene()
  const camera = new THREE.PerspectiveCamera(60, ctx.aspect(), 0.1, 100)
  camera.position.z = 8
  const target = new THREE.Group(); scene.add(target)
  const disc = new THREE.Mesh(new THREE.CircleGeometry(1, 48), new THREE.MeshBasicMaterial({ color: AMBER }))
  const ring = new THREE.Mesh(new THREE.RingGeometry(0.55, 0.7, 48), new THREE.MeshBasicMaterial({ color: 0x120d00 }))
  const dot = new THREE.Mesh(new THREE.CircleGeometry(0.18, 32), new THREE.MeshBasicMaterial({ color: 0x120d00 }))
  ring.position.z = dot.position.z = 0.01
  target.add(disc, ring, dot)

  const KEY = 'pg.aim.best'
  let best = null
  try { best = Number(localStorage.getItem(KEY)) || null } catch {}
  let hits = 0, t0 = 0, done = false, hover = false, pop = 0
  const ray = new THREE.Raycaster(), ndc = new THREE.Vector2(9, 9)

  function place() {
    const h = 2 * Math.tan(THREE.MathUtils.degToRad(camera.fov / 2)) * camera.position.z
    const w = h * camera.aspect
    const s = 0.45 + Math.random() * 0.45
    target.scale.setScalar(s)
    target.position.set((Math.random() - 0.5) * (w - 2.4 * s), (Math.random() - 0.5) * (h - 2.4 * s), 0)
    pop = 1
  }
  function status() {
    if (done) return
    ctx.info(hits === 0 ? `hit 10 targets${best ? `, best ${(best / 1000).toFixed(2)} s` : ''}` : `${hits} / 10`)
  }
  function restart() { hits = 0; done = false; target.visible = true; place(); status() }
  restart()

  return {
    scene, camera,
    hint: 'Click the targets as fast as you can.',
    action: ['restart', restart],
    cursor: 'crosshair',
    move(e, r) { ndc.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1) },
    click(e, r) {
      this.move(e, r)
      ray.setFromCamera(ndc, camera)
      if (done || !ray.intersectObject(disc).length) return
      if (hits === 0) t0 = performance.now()
      hits++
      if (hits === 10) {
        const ms = performance.now() - t0
        done = true; target.visible = false
        const record = !best || ms < best
        if (record) { best = ms; try { localStorage.setItem(KEY, String(Math.round(ms))) } catch {} }
        ctx.info(`10 targets in ${(ms / 1000).toFixed(2)} s${record ? ', new best' : `, best ${(best / 1000).toFixed(2)} s`}`)
        ctx.emit('aim', { ms: Math.round(ms) })
      } else { place(); status() }
    },
    update() {
      ray.setFromCamera(ndc, camera)
      hover = target.visible && ray.intersectObject(disc).length > 0
      disc.material.color.setHex(hover ? 0xffd27a : AMBER)
      if (pop > 0) { pop = Math.max(0, pop - 0.12); const k = 1 + pop * 0.25; target.children.forEach(c => c.scale.setScalar(k)) }
    },
    dispose() { disposeTree(scene) },
  }
}

const SCENES = { galaxy, physics, aim, particles }

export function initPlayground(root, { slow = false, emit = () => {} } = {}) {
  const stage = root.querySelector('[data-galaxy-stage]')
  const info = root.querySelector('[data-galaxy-info]')
  const btn = root.querySelector('[data-galaxy-new]')
  const hintEl = root.querySelector('[data-play-hint]')
  const tabs = [...root.querySelectorAll('[data-scene]')]
  if (!stage) return null

  const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'low-power' })
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.75))
  renderer.setClearColor(0x050505, 1)
  renderer.shadowMap.type = THREE.PCFSoftShadowMap
  stage.appendChild(renderer.domElement)

  const ctx = {
    aspect: () => (stage.clientWidth || 16) / (stage.clientHeight || 10),
    info: t => { if (info) info.textContent = t },
    speed: v => (slow ? v * 0.3 : v),
    emit,
  }

  let current = null, loading = 0
  async function show(name) {
    const token = ++loading
    tabs.forEach(t => t.setAttribute('aria-selected', String(t.dataset.scene === name)))
    ctx.info('loading')
    const next = await SCENES[name](ctx)
    if (token !== loading) { next.dispose(); return }
    current?.dispose()
    current = next
    renderer.shadowMap.enabled = !!next.shadows
    stage.style.cursor = next.cursor || (next.down ? 'grab' : 'pointer')
    if (hintEl) hintEl.textContent = next.hint
    if (btn) btn.textContent = next.action[0]
    resize()
    emit('scene', { name })
  }

  function resize() {
    const w = stage.clientWidth, h = stage.clientHeight
    if (!w || !h) return
    renderer.setSize(w, h, false)
    if (current) { current.camera.aspect = w / h; current.camera.updateProjectionMatrix() }
  }
  new ResizeObserver(resize).observe(stage)

  const rect = () => stage.getBoundingClientRect()
  let downAt = null
  stage.addEventListener('pointerdown', e => { downAt = { x: e.clientX, y: e.clientY }; stage.setPointerCapture(e.pointerId); current?.down?.(e, rect()) })
  stage.addEventListener('pointermove', e => current?.move?.(e, rect()))
  const up = e => {
    current?.up?.(e, rect())
    if (downAt && Math.hypot(e.clientX - downAt.x, e.clientY - downAt.y) < 6) current?.click?.(e, rect())
    downAt = null
  }
  stage.addEventListener('pointerup', up)
  stage.addEventListener('pointercancel', () => { downAt = null; current?.up?.() })

  btn?.addEventListener('click', () => current?.action[1]())
  tabs.forEach(t => t.addEventListener('click', () => show(t.dataset.scene)))

  let visible = true, last = performance.now()
  new IntersectionObserver(es => { visible = es[0].isIntersecting }).observe(stage)
  ;(function frame(now) {
    requestAnimationFrame(frame)
    const dt = Math.min((now - last) / 1000, 0.1); last = now
    if (!visible || !current) return
    current.update(dt)
    renderer.render(current.scene, current.camera)
  })(last)

  show('galaxy')
  return { show }
}
