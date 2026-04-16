/**
 * RankBoost Immersive UI Engine
 * Features: Three.js Interactive Background & GSAP Scroll Animations
 */

document.addEventListener('DOMContentLoaded', () => {
    // 0. Initialize Lenis Smooth Scroll
    const lenis = new Lenis();
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    // 1. GSAP Scroll Animations
    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Universal Scroll-Triggered Batch Reveals
        ScrollTrigger.batch('.stat-card, .card, .table-responsive > table', {
            onEnter: (elements) => {
                gsap.from(elements, {
                    duration: 0.8,
                    y: 40,
                    opacity: 0,
                    stagger: 0.1,
                    ease: "expo.out",
                    clearProps: "all"
                });
            },
            once: true
        });

        // 3D Background Scroll Parallax
        const bgScene = document.getElementById('three-bg');
        if (bgScene) {
            gsap.to('#three-bg', {
                yPercent: 30,
                ease: "none",
                scrollTrigger: {
                    trigger: "body",
                    start: "top top",
                    end: "bottom bottom",
                    scrub: true
                }
            });
        }
    }

    // 2. Three.js Digital Cloud / Background
    initThreeBackground();

    // 3. Three.js Dashboard Model Loading
    initDashboardModel();
});

function initDashboardModel() {
    const container = document.getElementById('dashboard-3d-scene');
    if (!container) return;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, container.offsetWidth / container.offsetHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    
    renderer.setSize(container.offsetWidth, container.offsetHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    // LIGHTING
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.8);
    scene.add(ambientLight);

    const directionalLight = new THREE.DirectionalLight(0xffffff, 1.2);
    directionalLight.position.set(5, 5, 5);
    scene.add(directionalLight);

    const pointLight = new THREE.PointLight(0x6366f1, 2, 10);
    pointLight.position.set(2, 2, 2);
    scene.add(pointLight);

    // MODEL LOADING
    if (typeof THREE.GLTFLoader !== 'undefined') {
        const loader = new THREE.GLTFLoader();
        // Path relative to index.php
        loader.load('../3d/models/lab/model.glb', (gltf) => {
            const model = gltf.scene;
            
            // Center & Scale
            model.scale.set(0.8, 0.8, 0.8);
            model.position.set(0, -1, 0);
            scene.add(model);

            // GSAP Entrance
            gsap.from(model.scale, {
                x: 0, y: 0, z: 0,
                duration: 1.5,
                ease: "elastic.out(1, 0.75)",
                delay: 0.5
            });

            // Float Animation
            gsap.to(model.position, {
                y: "-=0.2",
                duration: 2,
                repeat: -1,
                yoyo: true,
                ease: "power1.inOut"
            });

            // Animation Loop with interaction
            let angle = 0;
            function animateModel() {
                requestAnimationFrame(animateModel);
                angle += 0.005;
                model.rotation.y = angle + (mouseX * 0.05);
                renderer.render(scene, camera);
            }
            animateModel();

        }, undefined, (error) => {
            console.error('Error loading 3D model:', error);
        });
    }

    camera.position.z = 5;

    // Local Mouse Interaction for Model
    let mouseX = 0;
    container.parentElement.addEventListener('mousemove', (e) => {
        const rect = container.getBoundingClientRect();
        mouseX = ((e.clientX - rect.left) / container.offsetWidth) * 2 - 1;
    });

    // Resize Handler
    window.addEventListener('resize', () => {
        if (!container.offsetWidth) return;
        camera.aspect = container.offsetWidth / container.offsetHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.offsetWidth, container.offsetHeight);
    });
}

function initThreeBackground() {
    const canvasContainer = document.getElementById('three-bg');
    if (!canvasContainer) return;

    // SCENE SETUP
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    canvasContainer.appendChild(renderer.domElement);

    // PARTICLES / WEB
    const geometry = new THREE.BufferGeometry();
    const vertices = [];
    const particleCount = 1500;

    for (let i = 0; i < particleCount; i++) {
        vertices.push(
            Math.random() * 2000 - 1000,
            Math.random() * 2000 - 1000,
            Math.random() * 2000 - 1000
        );
    }

    geometry.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
    
    const material = new THREE.PointsMaterial({
        color: 0x6366f1, // indigo-500
        size: 2,
        transparent: true,
        opacity: 0.4,
        blending: THREE.AdditiveBlending
    });

    const points = new THREE.Points(geometry, material);
    scene.add(points);

    camera.position.z = 500;

    // MOUSE INTERACTION
    let mouseX = 0, mouseY = 0;
    document.addEventListener('mousemove', (event) => {
        mouseX = (event.clientX - window.innerWidth / 2) * 0.05;
        mouseY = (event.clientY - window.innerHeight / 2) * 0.05;
    });

    // ANIMATION LOOP
    function animate() {
        requestAnimationFrame(animate);
        
        points.rotation.x += 0.0005;
        points.rotation.y += 0.0008;

        camera.position.x += (mouseX - camera.position.x) * 0.05;
        camera.position.y += (-mouseY - camera.position.y) * 0.05;
        camera.lookAt(scene.position);

        renderer.render(scene, camera);
    }

    animate();

    // RESIZE HANDLER
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
}
