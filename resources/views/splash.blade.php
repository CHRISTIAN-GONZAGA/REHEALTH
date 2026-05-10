<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinPoint – Arriving in Butuan City</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Three.js & GSAP from CDN for cinematic intro -->
    <script src="https://unpkg.com/three@0.160.0/build/three.min.js"></script>
    <script src="https://unpkg.com/three@0.160.0/examples/jsm/controls/OrbitControls.js" type="module"></script>
    <script src="https://unpkg.com/gsap@3.12.5/dist/gsap.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top, #050B18, #000104 60%);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .splash-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .logo-lockup {
            text-align: center;
            color: #E9F0F5;
        }
        .logo-title {
            font-size: clamp(2.75rem, 6vw, 4.5rem);
            letter-spacing: 0.16em;
            text-transform: uppercase;
            font-weight: 700;
            text-shadow: 0 0 25px rgba(0, 168, 255, 0.8);
        }
        .logo-subtitle {
            font-size: 0.9rem;
            letter-spacing: 0.32em;
            text-transform: uppercase;
            margin-top: 0.5rem;
            color: rgba(233, 240, 245, 0.65);
        }
        .portal-ring {
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            border: 1px solid rgba(0, 168, 255, 0.5);
            box-shadow: 0 0 60px rgba(0, 168, 255, 0.6);
            filter: blur(0.3px);
            opacity: 0;
            transform: scale(0.4);
        }
        .pin-hint {
            margin-top: 3rem;
            font-size: 0.8rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(233, 240, 245, 0.5);
        }
        canvas#pp-splash-globe {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            display: block;
        }
    </style>
</head>
<body>
    <canvas id="pp-splash-globe"></canvas>
    <div class="splash-overlay">
        <div class="portal-ring" id="pp-portal-ring"></div>
        <div class="logo-lockup">
            <div class="logo-title" id="pp-logo-title">PINPOINT</div>
            <div class="logo-subtitle" id="pp-logo-subtitle">BUTUAN CITY · PHILIPPINES</div>
            <div class="pin-hint" id="pp-pin-hint">Locking on to jeepney routes R1–R7…</div>
        </div>
    </div>

    <script type="module">
        const canvas = document.getElementById('pp-splash-globe');
        const ring = document.getElementById('pp-portal-ring');
        const logoTitle = document.getElementById('pp-logo-title');
        const logoSubtitle = document.getElementById('pp-logo-subtitle');
        const pinHint = document.getElementById('pp-pin-hint');

        const scene = new THREE.Scene();
        scene.fog = new THREE.FogExp2(0x02030a, 0.04);

        const camera = new THREE.PerspectiveCamera(55, window.innerWidth / window.innerHeight, 0.1, 2000);
        camera.position.set(0, 12, 36);

        const renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setClearColor(0x02030a, 1);

        // Atmosphere glow
        const atmosphereGeo = new THREE.SphereGeometry(10.4, 64, 64);
        const atmosphereMat = new THREE.MeshBasicMaterial({
            color: 0x00a8ff,
            transparent: true,
            opacity: 0.18,
            side: THREE.BackSide
        });
        const atmosphere = new THREE.Mesh(atmosphereGeo, atmosphereMat);
        scene.add(atmosphere);

        // Globe
        const globeGeo = new THREE.SphereGeometry(10, 72, 72);
        const globeMat = new THREE.MeshStandardMaterial({
            color: 0x050b18,
            metalness: 0.3,
            roughness: 0.4,
            emissive: 0x0b1120,
            emissiveIntensity: 0.6
        });
        const globe = new THREE.Mesh(globeGeo, globeMat);
        scene.add(globe);

        // Simple glowing city lights band (stylised Mindanao/Butuan region)
        const lightsGeo = new THREE.SphereGeometry(10.05, 72, 72);
        const lightsMat = new THREE.MeshBasicMaterial({
            color: 0x0ff6e6,
            transparent: true,
            opacity: 0.7,
            wireframe: true
        });
        const lights = new THREE.Mesh(lightsGeo, lightsMat);
        lights.rotation.x = 0.8;
        scene.add(lights);

        // Pin for Butuan (stylised)
        const pinGroup = new THREE.Group();
        const pinStemGeo = new THREE.CylinderGeometry(0.08, 0.08, 2.2, 16);
        const pinStemMat = new THREE.MeshBasicMaterial({ color: 0x00a8ff });
        const pinStem = new THREE.Mesh(pinStemGeo, pinStemMat);
        pinStem.position.y = -1.1;

        const pinHeadGeo = new THREE.SphereGeometry(0.5, 24, 24);
        const pinHeadMat = new THREE.MeshBasicMaterial({ color: 0x0ff6e6 });
        const pinHead = new THREE.Mesh(pinHeadGeo, pinHeadMat);
        pinHead.position.y = 0.4;

        pinGroup.add(pinStem);
        pinGroup.add(pinHead);

        // Position roughly where Mindanao / Butuan would be on the globe
        const pinLatitude = 0.35;
        const pinLongitude = 2.6;
        const radius = 10.4;
        pinGroup.position.set(
            radius * Math.cos(pinLatitude) * Math.cos(pinLongitude),
            radius * Math.sin(pinLatitude),
            radius * Math.cos(pinLatitude) * Math.sin(pinLongitude)
        );
        scene.add(pinGroup);

        // Space dust particles
        const particlesCount = 650;
        const positions = new Float32Array(particlesCount * 3);
        for (let i = 0; i < particlesCount * 3; i++) {
            positions[i] = (Math.random() - 0.5) * 120;
        }
        const particlesGeo = new THREE.BufferGeometry();
        particlesGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const particlesMat = new THREE.PointsMaterial({
            color: 0x00a8ff,
            size: 0.32,
            transparent: true,
            opacity: 0.7
        });
        const particles = new THREE.Points(particlesGeo, particlesMat);
        scene.add(particles);

        // Lights
        const keyLight = new THREE.DirectionalLight(0x00a8ff, 1.4);
        keyLight.position.set(12, 18, 18);
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0x0ff6e6, 0.9);
        rimLight.position.set(-18, -8, -12);
        scene.add(rimLight);

        const ambient = new THREE.AmbientLight(0x0b1020, 0.9);
        scene.add(ambient);

        // Cinematic camera path
        gsap.fromTo(camera.position, { z: 70, y: 20 }, { z: 28, y: 10, duration: 3.4, ease: 'power2.out' });
        gsap.to(globe.rotation, { y: Math.PI * 1.5, duration: 5.2, ease: 'power2.inOut' });
        gsap.fromTo(pinGroup.position, { y: pinGroup.position.y + 4 }, { y: pinGroup.position.y, duration: 1.6, ease: 'bounce.out', delay: 1.8 });
        gsap.fromTo(pinGroup.scale, { x: 0, y: 0, z: 0 }, { x: 1, y: 1, z: 1, duration: 1.4, ease: 'back.out(1.8)', delay: 1.7 });

        gsap.to(ring, { opacity: 1, scale: 1, duration: 1.2, ease: 'power2.out', delay: 2.3 });

        gsap.fromTo(logoTitle, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 1.3, ease: 'power2.out', delay: 1.0 });
        gsap.fromTo(logoSubtitle, { opacity: 0, y: 18 }, { opacity: 0.9, y: 0, duration: 1.3, ease: 'power2.out', delay: 1.3 });
        gsap.fromTo(pinHint, { opacity: 0 }, { opacity: 0.8, duration: 1.6, ease: 'power2.out', delay: 2.0 });

        // Portal transition & redirect
        gsap.timeline({
            delay: 4.4,
            onComplete: () => {
                const nextUrl = @auth "{{ route('home') }}" @else "{{ route('login') }}" @endauth;
                window.location.href = nextUrl;
            }
        })
        .to(globe.scale, { x: 1.4, y: 1.4, z: 1.4, duration: 1.1, ease: 'power2.inOut' })
        .to(ring, { scale: 4.0, opacity: 0, duration: 0.9, ease: 'power2.in' }, '<')
        .to(logoTitle, { opacity: 0, duration: 0.6, ease: 'power1.in' }, '<')
        .to(logoSubtitle, { opacity: 0, duration: 0.6, ease: 'power1.in' }, '<')
        .to(pinHint, { opacity: 0, duration: 0.6, ease: 'power1.in' }, '<');

        const clock = new THREE.Clock();

        function animate() {
            requestAnimationFrame(animate);

            const t = clock.getElapsedTime();
            globe.rotation.y += 0.0022;
            lights.rotation.y -= 0.0025;

            atmosphere.material.opacity = 0.16 + Math.sin(t * 0.6) * 0.03;

            particles.rotation.y += 0.0007;

            renderer.render(scene, camera);
        }

        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    </script>
</body>
</html>

