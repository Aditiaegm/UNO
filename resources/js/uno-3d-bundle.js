import * as THREE from 'three';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

function initUno3DExperiences() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    function supportsWebGL() {
        try {
            const c = document.createElement('canvas');
            return !!(window.WebGLRenderingContext && (c.getContext('webgl') || c.getContext('experimental-webgl')));
        } catch {
            return false;
        }
    }

    if (!supportsWebGL()) return;

    let tabVisible = !document.hidden;
    document.addEventListener('visibilitychange', () => {
        tabVisible = !document.hidden;
    });

    const materials = {
        midnight: new THREE.MeshStandardMaterial({ color: 0x292326, roughness: 0.36, metalness: 0.58 }),
        slate: new THREE.MeshStandardMaterial({ color: 0x762f3e, roughness: 0.42, metalness: 0.42 }),
        ivory: new THREE.MeshStandardMaterial({ color: 0xf2eadf, roughness: 0.26, metalness: 0.14 }),
        blue: new THREE.MeshStandardMaterial({
            color: 0xc58c83,
            roughness: 0.24,
            metalness: 0.35,
            emissive: 0x451c27,
            emissiveIntensity: 0.38,
        }),
        lens: new THREE.MeshStandardMaterial({ color: 0x1a0c10, roughness: 0.1, metalness: 0.88 }),
    };

    function createParticleTexture() {
        const size = 64;
        const canvas = document.createElement('canvas');
        canvas.width = size;
        canvas.height = size;
        const ctx = canvas.getContext('2d');
        const grad = ctx.createRadialGradient(size / 2, size / 2, 2, size / 2, size / 2, size / 2);
        grad.addColorStop(0, 'rgba(255,255,255,1)');
        grad.addColorStop(0.45, 'rgba(255,255,255,0.55)');
        grad.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, size, size);
        return new THREE.CanvasTexture(canvas);
    }

    const particleSprite = createParticleTexture();

    function createParticleField(count, spreadX, spreadY, spreadZ, pointSize = 0.085, colorA = 0xc58c83, colorB = 0xf2eadf) {
        const geometry = new THREE.BufferGeometry();
        const positions = new Float32Array(count * 3);
        const colors = new Float32Array(count * 3);
        const c1 = new THREE.Color(colorA);
        const c2 = new THREE.Color(colorB);

        for (let i = 0; i < count; i++) {
            const i3 = i * 3;
            positions[i3] = (Math.random() - 0.5) * spreadX;
            positions[i3 + 1] = (Math.random() - 0.5) * spreadY;
            positions[i3 + 2] = (Math.random() - 0.5) * spreadZ;

            const chosen = i % 3 === 0 ? c1 : c2;
            colors[i3] = chosen.r;
            colors[i3 + 1] = chosen.g;
            colors[i3 + 2] = chosen.b;
        }

        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));

        const material = new THREE.PointsMaterial({
            size: pointSize,
            map: particleSprite,
            vertexColors: true,
            transparent: true,
            opacity: 0.72,
            depthWrite: false,
            blending: THREE.AdditiveBlending,
        });

        return new THREE.Points(geometry, material);
    }

    function addStudioLights(scene) {
        scene.add(new THREE.AmbientLight(0xd9dde8, 0.75));

        const keyLight = new THREE.DirectionalLight(0xf4f3ef, 2.2);
        keyLight.position.set(5, 8, 6);
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xc58c83, 1.45);
        rimLight.position.set(-6, 3, -5);
        scene.add(rimLight);

        const fillLight = new THREE.PointLight(0xffffff, 1.1, 24);
        fillLight.position.set(0, -4, 5);
        scene.add(fillLight);
    }

    function buildCameraGroup() {
        const g = new THREE.Group();
        g.userData.label = 'Professional Camera';
        g.userData.category = 'photography';

        const body = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.92, 0.56), materials.slate);
        const topPlate = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.18, 0.54), materials.ivory);
        topPlate.position.y = 0.52;
        const evf = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.28, 0.42), materials.midnight);
        evf.position.set(0, 0.68, -0.02);

        const barrel = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.44, 0.68, 32), materials.midnight);
        barrel.rotation.x = Math.PI / 2;
        barrel.position.set(0.06, -0.02, 0.52);

        const ring = new THREE.Mesh(new THREE.TorusGeometry(0.42, 0.032, 16, 40), materials.blue);
        ring.position.set(0.06, -0.02, 0.72);

        const glass = new THREE.Mesh(new THREE.CylinderGeometry(0.34, 0.34, 0.05, 32), materials.lens);
        glass.rotation.x = Math.PI / 2;
        glass.position.set(0.06, -0.02, 0.85);

        const shutter = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 0.08, 20), materials.blue);
        shutter.position.set(-0.46, 0.64, 0.12);

        g.add(body, topPlate, evf, barrel, ring, glass, shutter);
        return g;
    }

    function buildHeadphonesGroup() {
        const g = new THREE.Group();
        g.userData.label = 'Studio Headphones';
        g.userData.category = 'music';

        const band = new THREE.Mesh(new THREE.TorusGeometry(0.68, 0.065, 16, 40, Math.PI), materials.ivory);
        band.position.y = 0.1;

        const cupGeo = new THREE.CylinderGeometry(0.28, 0.28, 0.18, 28);
        const padGeo = new THREE.TorusGeometry(0.24, 0.075, 14, 28);
        const accentGeo = new THREE.TorusGeometry(0.22, 0.018, 12, 28);

        [-1, 1].forEach((side) => {
            const cup = new THREE.Mesh(cupGeo, materials.slate);
            cup.rotation.z = Math.PI / 2;
            cup.position.set(side * 0.68, -0.18, 0);

            const pad = new THREE.Mesh(padGeo, materials.midnight);
            pad.rotation.y = Math.PI / 2;
            pad.position.set(side * 0.58, -0.18, 0);

            const ring = new THREE.Mesh(accentGeo, materials.blue);
            ring.rotation.y = Math.PI / 2;
            ring.position.set(side * 0.78, -0.18, 0);

            g.add(cup, pad, ring);
        });

        g.add(band);
        return g;
    }

    function buildBicycleGroup() {
        const g = new THREE.Group();
        g.userData.label = 'Trail Bicycle';
        g.userData.category = 'sports';

        const wheelGeo = new THREE.TorusGeometry(0.46, 0.055, 14, 36);
        const hubGeo = new THREE.CylinderGeometry(0.08, 0.08, 0.12, 16);

        [-0.78, 0.78].forEach((x) => {
            const wheel = new THREE.Mesh(wheelGeo, materials.midnight);
            wheel.position.set(x, -0.32, 0);
            const rimAccent = new THREE.Mesh(new THREE.TorusGeometry(0.39, 0.015, 10, 32), materials.blue);
            rimAccent.position.set(x, -0.32, 0);
            const hub = new THREE.Mesh(hubGeo, materials.ivory);
            hub.rotation.x = Math.PI / 2;
            hub.position.set(x, -0.32, 0);
            g.add(wheel, rimAccent, hub);
        });

        const topTube = new THREE.Mesh(new THREE.CylinderGeometry(0.038, 0.038, 0.92, 12), materials.ivory);
        topTube.rotation.z = Math.PI / 2 - 0.14;
        topTube.position.set(0.02, 0.18, 0);

        const downTube = new THREE.Mesh(new THREE.CylinderGeometry(0.044, 0.044, 0.98, 12), materials.ivory);
        downTube.rotation.z = -0.82;
        downTube.position.set(0.18, -0.05, 0);

        const seatTube = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.036, 0.82, 12), materials.slate);
        seatTube.rotation.z = 0.25;
        seatTube.position.set(-0.22, -0.02, 0);

        const saddle = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.08, 0.14), materials.blue);
        saddle.position.set(-0.34, 0.42, 0);

        const fork = new THREE.Mesh(new THREE.CylinderGeometry(0.034, 0.034, 0.92, 12), materials.slate);
        fork.rotation.z = 0.34;
        fork.position.set(0.62, 0.02, 0);

        const bar = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.06, 0.62), materials.ivory);
        bar.position.set(0.48, 0.45, 0);

        g.add(topTube, downTube, seatTube, saddle, fork, bar);
        return g;
    }

    function buildSneakerGroup() {
        const g = new THREE.Group();
        g.userData.label = 'Lifestyle Sneakers';
        g.userData.category = 'fashion';

        const sole = new THREE.Mesh(new THREE.BoxGeometry(1.36, 0.22, 0.56), materials.ivory);
        sole.position.y = -0.22;

        const mid = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.34, 0.50), materials.slate);
        mid.position.set(-0.04, 0.04, 0);

        const collar = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.26, 0.36, 16), materials.midnight);
        collar.position.set(-0.36, 0.28, 0);

        const heelTab = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.30, 0.32), materials.blue);
        heelTab.position.set(-0.58, 0.08, 0);

        g.add(sole, mid, collar, heelTab);
        return g;
    }

    function buildCampingGroup() {
        const g = new THREE.Group();
        g.userData.label = 'Camping Tent';
        g.userData.category = 'outdoor-equipment';

        const shell = new THREE.Mesh(new THREE.ConeGeometry(0.84, 1.05, 4), materials.ivory);
        shell.rotation.y = Math.PI / 4;
        shell.position.y = 0.05;

        const base = new THREE.Mesh(new THREE.BoxGeometry(1.24, 0.1, 1.24), materials.midnight);
        base.position.y = -0.48;

        const door = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.56, 0.08), materials.blue);
        door.position.set(0, -0.18, 0.52);

        g.add(shell, base, door);
        return g;
    }

    function buildConsoleGroup() {
        const g = new THREE.Group();
        g.userData.label = 'Gaming Console';
        g.userData.category = 'electronics';

        const core = new THREE.Mesh(new THREE.BoxGeometry(0.32, 1.26, 0.86), materials.midnight);
        const leftShell = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.32, 0.90), materials.ivory);
        leftShell.position.x = -0.18;
        const rightShell = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.32, 0.90), materials.ivory);
        rightShell.position.x = 0.18;

        const ledStrip = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.78, 0.04), materials.blue);
        ledStrip.position.set(0, 0.16, 0.44);

        const pad = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.18, 0.42), materials.slate);
        pad.position.set(0.46, -0.48, 0.38);

        g.add(core, leftShell, rightShell, ledStrip, pad);
        return g;
    }

    // 1. HERO INTERACTIVE 3D STUDIO + PARTICLES + HOVER/CLICK REACTIONS
    const heroCanvas = document.getElementById('unoHeroCanvas');
    const heroStage = document.getElementById('unoHeroStage');
    const heroLabel = document.getElementById('unoHeroObjectLabel');
    const heroObjectLink = document.getElementById('unoHeroObjectAction');

    if (heroCanvas && heroStage) {
        const scene = new THREE.Scene();
        const isMobile = window.innerWidth < 768;
        const camera = new THREE.PerspectiveCamera(42, heroStage.clientWidth / Math.max(heroStage.clientHeight, 1), 0.1, 100);
        camera.position.set(0, 0.25, isMobile ? 7.2 : 6.4);

        const renderer = new THREE.WebGLRenderer({ canvas: heroCanvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(heroStage.clientWidth, heroStage.clientHeight, false);

        addStudioLights(scene);

        const heroParticles = createParticleField(isMobile ? 85 : 220, 11, 7.5, 6, isMobile ? 0.095 : 0.085);
        scene.add(heroParticles);

        const heroConfigs = isMobile
            ? [
                { fn: buildCameraGroup, pos: [-0.95, 0.45, 0.6], scale: 0.95, speed: 0.7, phase: 0 },
                { fn: buildBicycleGroup, pos: [1.05, -0.45, -0.2], scale: 0.85, speed: 0.6, phase: 1.8 },
            ]
            : [
                { fn: buildCameraGroup, pos: [-0.25, 0.52, 0.95], scale: 1.05, speed: 0.65, phase: 0 },
                { fn: buildHeadphonesGroup, pos: [1.85, 1.05, -0.35], scale: 0.82, speed: 0.8, phase: 1.1 },
                { fn: buildBicycleGroup, pos: [-1.95, -0.85, -0.5], scale: 0.88, speed: 0.55, phase: 2.2 },
                { fn: buildSneakerGroup, pos: [1.75, -0.95, 0.15], scale: 0.82, speed: 0.75, phase: 3.1 },
                { fn: buildCampingGroup, pos: [-1.8, 1.15, -0.8], scale: 0.76, speed: 0.6, phase: 4.0 },
                { fn: buildConsoleGroup, pos: [0.35, -1.2, -0.3], scale: 0.78, speed: 0.7, phase: 5.0 },
            ];

        const heroRoot = new THREE.Group();
        scene.add(heroRoot);

        const heroObjects = heroConfigs.map((cfg) => {
            const obj = cfg.fn();
            obj.position.set(...cfg.pos);
            obj.scale.setScalar(cfg.scale);
            obj.userData.basePos = new THREE.Vector3(...cfg.pos);
            obj.userData.baseScale = cfg.scale;
            obj.userData.speed = cfg.speed;
            obj.userData.phase = cfg.phase;
            obj.userData.spinImpulse = 0;
            obj.userData.hovered = false;
            heroRoot.add(obj);
            return obj;
        });

        heroStage.classList.add('webgl-ready');

        const pointer = { x: 0, y: 0, targetX: 0, targetY: 0 };
        const raycaster = new THREE.Raycaster();
        const ndc = new THREE.Vector2();
        let activeHitNode = null;

        function resolvePickedGroup(hits) {
            if (!hits.length) return null;
            let node = hits[0].object;
            while (node && !node.userData.label) node = node.parent;
            return node && node.userData.label ? node : null;
        }

        heroStage.addEventListener('pointermove', (e) => {
            const rect = heroStage.getBoundingClientRect();
            const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            const ny = -(((e.clientY - rect.top) / rect.height) * 2 - 1);
            pointer.targetX = nx;
            pointer.targetY = ny;
            ndc.set(nx, ny);

            raycaster.setFromCamera(ndc, camera);
            activeHitNode = resolvePickedGroup(raycaster.intersectObjects(heroObjects, true));

            heroObjects.forEach((obj) => {
                obj.userData.hovered = obj === activeHitNode;
            });

            heroStage.style.cursor = activeHitNode ? 'pointer' : 'default';
            if (heroLabel) {
                heroLabel.textContent = activeHitNode ? activeHitNode.userData.label : 'Interactive 3D Studio';
            }
        });

        heroStage.addEventListener('pointerdown', (e) => {
            if (e.target.closest('a, button')) return;
            const rect = heroStage.getBoundingClientRect();
            ndc.set(
                ((e.clientX - rect.left) / rect.width) * 2 - 1,
                -(((e.clientY - rect.top) / rect.height) * 2 - 1)
            );
            raycaster.setFromCamera(ndc, camera);
            const hitNode = resolvePickedGroup(raycaster.intersectObjects(heroObjects, true));

            if (hitNode) {
                hitNode.userData.spinImpulse += Math.PI * 1.4;
                if (heroLabel) {
                    heroLabel.textContent = hitNode.userData.label + ' (Selected)';
                }
                if (heroObjectLink && hitNode.userData.category) {
                    heroObjectLink.href = '/explore?category=' + encodeURIComponent(hitNode.userData.category);
                    heroObjectLink.textContent = 'Explore ' + hitNode.userData.label;
                }
            } else {
                gsap.fromTo(
                    heroParticles.scale,
                    { x: 1.08, y: 1.08, z: 1.08 },
                    { x: 1, y: 1, z: 1, duration: 0.6, ease: 'power2.out' }
                );
            }
        });

        heroStage.addEventListener('pointerleave', () => {
            pointer.targetX = 0;
            pointer.targetY = 0;
            activeHitNode = null;
            heroObjects.forEach((obj) => {
                obj.userData.hovered = false;
            });
            heroStage.style.cursor = 'default';
            if (heroLabel) heroLabel.textContent = 'Interactive 3D Studio';
        });

        window.addEventListener('resize', () => {
            const w = heroStage.clientWidth;
            const h = Math.max(heroStage.clientHeight, 1);
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });

        const clock = new THREE.Clock();
        let rafHero = null;

        function renderHero() {
            if (!tabVisible) {
                rafHero = requestAnimationFrame(renderHero);
                return;
            }

            const t = clock.getElapsedTime();
            const scrollFactor = Math.min(window.scrollY / Math.max(window.innerHeight, 1), 1);

            pointer.x += (pointer.targetX - pointer.x) * 0.06;
            pointer.y += (pointer.targetY - pointer.y) * 0.06;

            heroRoot.rotation.y = pointer.x * 0.34 + scrollFactor * 0.45;
            heroRoot.rotation.x = -pointer.y * 0.18 + scrollFactor * 0.12;
            camera.position.z = (isMobile ? 7.2 : 6.4) + scrollFactor * 1.1;

            heroParticles.rotation.y = t * 0.028 + pointer.x * 0.12;
            heroParticles.rotation.x = -pointer.y * 0.08;

            heroObjects.forEach((obj) => {
                const { basePos, baseScale, speed, phase, hovered } = obj.userData;
                obj.position.y = basePos.y + Math.sin(t * speed + phase) * 0.14;
                obj.userData.spinImpulse *= 0.91;

                obj.rotation.y = Math.sin(t * speed * 0.7 + phase) * 0.32 + obj.userData.spinImpulse;
                obj.rotation.z = Math.cos(t * speed * 0.5 + phase) * 0.06;

                const targetScale = hovered ? baseScale * 1.14 : baseScale;
                obj.scale.x += (targetScale - obj.scale.x) * 0.12;
                obj.scale.y += (targetScale - obj.scale.y) * 0.12;
                obj.scale.z += (targetScale - obj.scale.z) * 0.12;
            });

            renderer.render(scene, camera);
            rafHero = requestAnimationFrame(renderHero);
        }

        const ioHero = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    if (!rafHero) renderHero();
                } else if (rafHero) {
                    cancelAnimationFrame(rafHero);
                    rafHero = null;
                }
            });
        }, { threshold: 0.05 });

        ioHero.observe(heroStage);
    }

    // 2. INTERACTIVE 3D SCROLL STORYTELLING SECTION ("ACCESS IS THE NEW OWNERSHIP.")
    const storyCanvas = document.getElementById('unoStoryCanvas');
    const storySection = document.getElementById('storytelling-3d');
    const storySteps = document.querySelectorAll('.de-story-step');

    if (storyCanvas && storySection) {
        const storyBox = storyCanvas.parentElement;
        const isMobile = window.innerWidth < 768;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(40, storyBox.clientWidth / Math.max(storyBox.clientHeight, 1), 0.1, 100);
        camera.position.set(0, 0.8, 6.6);

        const renderer = new THREE.WebGLRenderer({ canvas: storyCanvas, alpha: true, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(storyBox.clientWidth, storyBox.clientHeight, false);

        addStudioLights(scene);
        const storyParticles = createParticleField(isMobile ? 60 : 140, 10, 6, 5, 0.08);
        scene.add(storyParticles);

        const storyGroup = new THREE.Group();
        scene.add(storyGroup);

        const storyItems = [
            buildCameraGroup(),
            buildHeadphonesGroup(),
            buildBicycleGroup(),
            buildCampingGroup(),
        ];

        storyItems.forEach((item, idx) => {
            item.scale.setScalar(idx === 2 ? 0.82 : 0.9);
            storyGroup.add(item);
        });

        storyBox.classList.add('webgl-ready');

        function updateStoryScene(p) {
            storyItems.forEach((item, idx) => {
                const angle = (idx / storyItems.length) * Math.PI * 2 + p * Math.PI * 1.4;
                const radius = THREE.MathUtils.lerp(0.75, 2.05, Math.sin(p * Math.PI));
                const alignedX = (idx - 1.5) * 1.45;
                const posX = THREE.MathUtils.lerp(Math.cos(angle) * radius, alignedX, Math.max(0, (p - 0.55) / 0.45));
                const posZ = THREE.MathUtils.lerp(Math.sin(angle) * radius * 0.7, (idx % 2 === 0 ? 0.35 : -0.35), Math.max(0, (p - 0.55) / 0.45));
                const posY = Math.sin(angle * 1.5 + idx) * 0.28 * (1 - Math.max(0, (p - 0.7) / 0.3));

                item.position.set(posX, posY, posZ);
                item.rotation.y = p * Math.PI * 1.2 + idx * 0.6;
                item.rotation.x = THREE.MathUtils.lerp(0.22, 0.02, p);
            });

            storyParticles.rotation.y = p * Math.PI * 0.65;
            camera.position.x = Math.sin(p * Math.PI) * 0.85;
            camera.position.z = 6.6 - Math.sin(p * Math.PI) * 0.85;
            camera.lookAt(0, 0, 0);

            const activeIdx = p < 0.34 ? 0 : (p < 0.68 ? 1 : 2);
            storySteps.forEach((el, idx) => {
                el.classList.toggle('is-active', idx === activeIdx);
            });
        }

        ScrollTrigger.create({
            trigger: storySection,
            start: 'top 70%',
            end: 'bottom 40%',
            scrub: true,
            onUpdate: (self) => updateStoryScene(self.progress),
        });

        window.addEventListener('resize', () => {
            const w = storyBox.clientWidth;
            const h = Math.max(storyBox.clientHeight, 1);
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });

        updateStoryScene(0);
        let rafStory = null;

        function renderStory() {
            if (tabVisible) {
                storyGroup.rotation.y += 0.0022;
                renderer.render(scene, camera);
            }
            rafStory = requestAnimationFrame(renderStory);
        }

        const ioStory = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    if (!rafStory) renderStory();
                } else if (rafStory) {
                    cancelAnimationFrame(rafStory);
                    rafStory = null;
                }
            });
        }, { threshold: 0.05 });

        ioStory.observe(storySection);
    }

    // 3. SUBTLE FINAL CTA FLOATING OBJECTS + PARTICLES
    const ctaCanvas = document.getElementById('unoCtaCanvas');
    if (ctaCanvas) {
        const ctaSection = ctaCanvas.parentElement;
        const isMobile = window.innerWidth < 768;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(40, ctaSection.clientWidth / Math.max(ctaSection.clientHeight, 1), 0.1, 100);
        camera.position.set(0, 0, 6.2);

        const renderer = new THREE.WebGLRenderer({ canvas: ctaCanvas, alpha: true, antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(ctaSection.clientWidth, ctaSection.clientHeight, false);

        addStudioLights(scene);
        const ctaParticles = createParticleField(isMobile ? 45 : 110, 12, 5, 4, 0.075);
        scene.add(ctaParticles);

        const leftObj = buildCameraGroup();
        leftObj.position.set(-2.9, 0.2, -0.8);
        leftObj.scale.setScalar(0.85);

        const rightObj = buildHeadphonesGroup();
        rightObj.position.set(2.9, -0.1, -0.9);
        rightObj.scale.setScalar(0.95);

        scene.add(leftObj, rightObj);

        const clock = new THREE.Clock();
        let rafCta = null;

        function renderCta() {
            if (tabVisible) {
                const t = clock.getElapsedTime();
                leftObj.position.y = 0.2 + Math.sin(t * 0.55) * 0.16;
                leftObj.rotation.y += 0.003;
                rightObj.position.y = -0.1 + Math.cos(t * 0.6) * 0.16;
                rightObj.rotation.y -= 0.003;
                ctaParticles.rotation.y = t * 0.02;
                renderer.render(scene, camera);
            }
            rafCta = requestAnimationFrame(renderCta);
        }

        const ioCta = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    if (!rafCta) renderCta();
                } else if (rafCta) {
                    cancelAnimationFrame(rafCta);
                    rafCta = null;
                }
            });
        }, { threshold: 0.05 });

        ioCta.observe(ctaSection);
    }

    // 4. SITE-WIDE SUBTLE AMBIENT PARTICLES (Explore, About, Auth)
    const ambientCanvas = document.getElementById('unoAmbientBgCanvas');
    if (ambientCanvas) {
        const isMobile = window.innerWidth < 768;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, window.innerWidth / Math.max(window.innerHeight, 1), 0.1, 100);
        camera.position.z = 7;

        const renderer = new THREE.WebGLRenderer({ canvas: ambientCanvas, alpha: true, antialias: false });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
        renderer.setSize(window.innerWidth, window.innerHeight, false);

        const field = createParticleField(isMobile ? 45 : 100, 14, 10, 6, 0.095, 0x762f3e, 0xc58c83);
        scene.add(field);

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / Math.max(window.innerHeight, 1);
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight, false);
        });

        const clock = new THREE.Clock();
        function renderAmbient() {
            if (tabVisible) {
                const t = clock.getElapsedTime();
                field.rotation.y = t * 0.018;
                field.rotation.x = Math.sin(t * 0.15) * 0.06;
                renderer.render(scene, camera);
            }
            requestAnimationFrame(renderAmbient);
        }
        renderAmbient();
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initUno3DExperiences);
} else {
    initUno3DExperiences();
}
