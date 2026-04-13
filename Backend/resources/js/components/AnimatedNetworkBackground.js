/**
 * AnimatedNetworkBackground
 * 
 * Creates a dynamic neural network background with Three.js
 * Features:
 * - Animated nodes and connecting lines
 * - Glowing pulse effect
 * - Parallax movement
 * - Responsive to viewport
 */

import * as THREE from 'three';

class AnimatedNetworkBackground {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.scene = null;
        this.camera = null;
        this.renderer = null;
        this.particles = [];
        this.lines = [];
        this.animationId = null;

        this.init();
        this.createNetwork();
        this.animate();
        window.addEventListener('resize', () => this.onWindowResize());
    }

    init() {
        // Scene setup
        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0x0a0e27);
        this.scene.fog = new THREE.Fog(0x0a0e27, 1000, 3000);

        // Camera setup
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;
        this.camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 10000);
        this.camera.position.z = 500;

        // Renderer setup
        this.renderer = new THREE.WebGLRenderer({ 
            antialias: true, 
            alpha: true,
            powerPreference: 'high-performance'
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.container.appendChild(this.renderer.domElement);

        // Lighting
        const ambientLight = new THREE.AmbientLight(0x404040);
        this.scene.add(ambientLight);

        const pointLight = new THREE.PointLight(0x00d9ff, 1, 1000);
        pointLight.position.set(500, 500, 500);
        this.scene.add(pointLight);
    }

    createNetwork() {
        const particleCount = 80;
        const positions = [];
        const velocities = [];

        // Create particles
        for (let i = 0; i < particleCount; i++) {
            const position = {
                x: (Math.random() - 0.5) * 1000,
                y: (Math.random() - 0.5) * 1000,
                z: (Math.random() - 0.5) * 1000
            };

            const velocity = {
                x: (Math.random() - 0.5) * 0.5,
                y: (Math.random() - 0.5) * 0.5,
                z: (Math.random() - 0.5) * 0.5
            };

            positions.push(position);
            velocities.push(velocity);

            // Create node
            const geometry = new THREE.SphereGeometry(2, 32, 32);
            const material = new THREE.MeshBasicMaterial({
                color: new THREE.Color().setHSL(Math.random() * 0.3 + 0.5, 0.8, 0.5),
                emissive: new THREE.Color().setHSL(Math.random() * 0.3 + 0.5, 0.8, 0.5),
                wireframe: false
            });

            const mesh = new THREE.Mesh(geometry, material);
            mesh.position.copy(position);
            mesh.originalMaterial = material;
            mesh.glowIntensity = 0;
            this.scene.add(mesh);

            this.particles.push({
                mesh,
                position,
                velocity,
                baseColor: new THREE.Color(material.color)
            });
        }

        // Create lines connecting nearby particles
        this.createConnections();
    }

    createConnections() {
        const lineGeometry = new THREE.BufferGeometry();
        const positions = [];

        // Create lines between nearby particles
        for (let i = 0; i < this.particles.length; i++) {
            for (let j = i + 1; j < this.particles.length; j++) {
                const distance = this.particles[i].position.distance 
                    ? Math.sqrt(
                        Math.pow(this.particles[i].position.x - this.particles[j].position.x, 2) +
                        Math.pow(this.particles[i].position.y - this.particles[j].position.y, 2) +
                        Math.pow(this.particles[i].position.z - this.particles[j].position.z, 2)
                    )
                    : 0;

                if (distance < 200) {
                    positions.push(
                        this.particles[i].position.x, this.particles[i].position.y, this.particles[i].position.z,
                        this.particles[j].position.x, this.particles[j].position.y, this.particles[j].position.z
                    );

                    this.lines.push({
                        i,
                        j,
                        distance,
                        opacity: 0.3
                    });
                }
            }
        }

        if (positions.length > 0) {
            lineGeometry.setAttribute('position', new THREE.BufferAttribute(new Float32Array(positions), 3));
            const lineMaterial = new THREE.LineBasicMaterial({ 
                color: 0x00d9ff, 
                opacity: 0.3,
                transparent: true,
                wireframe: false
            });

            const lineSegments = new THREE.LineSegments(lineGeometry, lineMaterial);
            this.scene.add(lineSegments);
            this.lineSegments = lineSegments;
        }
    }

    animate() {
        this.animationId = requestAnimationFrame(() => this.animate());

        // Update particle positions
        this.particles.forEach((particle, index) => {
            // Boundary conditions - bounce particles
            if (Math.abs(particle.position.x) > 500) particle.velocity.x *= -1;
            if (Math.abs(particle.position.y) > 500) particle.velocity.y *= -1;
            if (Math.abs(particle.position.z) > 500) particle.velocity.z *= -1;

            // Update position
            particle.position.x += particle.velocity.x;
            particle.position.y += particle.velocity.y;
            particle.position.z += particle.velocity.z;

            // Update mesh
            particle.mesh.position.copy(particle.position);

            // Glow pulse effect
            particle.mesh.glowIntensity = Math.sin(Date.now() * 0.001 + index) * 0.5 + 0.5;
            particle.mesh.material.emissiveIntensity = particle.mesh.glowIntensity;

            // Subtle scale pulse
            particle.mesh.scale.set(
                1 + particle.mesh.glowIntensity * 0.3,
                1 + particle.mesh.glowIntensity * 0.3,
                1 + particle.mesh.glowIntensity * 0.3
            );
        });

        // Update line positions
        if (this.lineSegments && this.lineSegments.geometry) {
            const positions = this.lineSegments.geometry.attributes.position.array;
            let index = 0;

            this.lines.forEach((line) => {
                const i = line.i;
                const j = line.j;

                positions[index * 3] = this.particles[i].position.x;
                positions[index * 3 + 1] = this.particles[i].position.y;
                positions[index * 3 + 2] = this.particles[i].position.z;

                positions[(index + 1) * 3] = this.particles[j].position.x;
                positions[(index + 1) * 3 + 1] = this.particles[j].position.y;
                positions[(index + 1) * 3 + 2] = this.particles[j].position.z;

                index += 2;
            });

            this.lineSegments.geometry.attributes.position.needsUpdate = true;
        }

        // Rotate scene slightly for parallax effect
        this.scene.rotation.x += 0.0001;
        this.scene.rotation.y += 0.0002;

        this.renderer.render(this.scene, this.camera);
    }

    onWindowResize() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;

        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(width, height);
    }

    destroy() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }
        if (this.renderer && this.renderer.domElement.parentNode) {
            this.renderer.domElement.parentNode.removeChild(this.renderer.domElement);
        }
    }
}

export default AnimatedNetworkBackground;
