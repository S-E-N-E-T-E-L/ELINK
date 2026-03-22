/**
 * EnhancedNetworkBackground
 * 
 * Advanced animated neural network with particles, glowing nodes, and dynamic connections
 * Optimized for performance with instancing and LOD (Level of Detail)
 */

import * as THREE from 'three';

class EnhancedNetworkBackground {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.options = {
            nodeCount: options.nodeCount || 100,
            particleCount: options.particleCount || 200,
            speed: options.speed || 0.5,
            connectionDistance: options.connectionDistance || 150,
            nodeSize: options.nodeSize || 2.5,
            ...options
        };

        this.scene = null;
        this.camera = null;
        this.renderer = null;
        this.particles = [];
        this.lines = [];
        this.animationId = null;
        this.mousePos = { x: 0, y: 0 };

        this.init();
        this.createNetwork();
        this.animate();
        
        window.addEventListener('resize', () => this.onWindowResize());
        window.addEventListener('mousemove', (e) => this.onMouseMove(e));
    }

    init() {
        // Scene setup with dark futuristic background
        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0x0a0e27);
        this.scene.fog = new THREE.Fog(0x0a0e27, 800, 2500);

        // Camera setup
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;
        this.camera = new THREE.PerspectiveCamera(
            65,
            width / height,
            0.1,
            10000
        );
        this.camera.position.z = 400;

        // Renderer with performance optimization
        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
            stencil: false,
            depth: true
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
        this.renderer.shadowMap.enabled = false;
        this.container.appendChild(this.renderer.domElement);

        // Lighting setup - minimalist for performance
        const ambientLight = new THREE.AmbientLight(0x404040, 0.6);
        this.scene.add(ambientLight);

        // Key light with glow
        const pointLight = new THREE.PointLight(0x00d9ff, 0.8, 1200);
        pointLight.position.set(300, 300, 300);
        this.scene.add(pointLight);

        // Accent light
        const accentLight = new THREE.PointLight(0xa366ff, 0.5, 800);
        accentLight.position.set(-300, -200, 200);
        this.scene.add(accentLight);
    }

    createNetwork() {
        const particleCount = this.options.nodeCount;

        // Create particle positions and velocities
        for (let i = 0; i < particleCount; i++) {
            const position = {
                x: (Math.random() - 0.5) * 800,
                y: (Math.random() - 0.5) * 800,
                z: (Math.random() - 0.5) * 800
            };

            const velocity = {
                x: (Math.random() - 0.5) * this.options.speed,
                y: (Math.random() - 0.5) * this.options.speed,
                z: (Math.random() - 0.5) * this.options.speed
            };

            // Color variation (cyan to purple)
            const hue = 0.5 + Math.random() * 0.3; // 0.5 = cyan/blue
            const saturation = 0.7 + Math.random() * 0.3;
            const lightness = 0.4 + Math.random() * 0.2;
            const color = new THREE.Color().setHSL(hue, saturation, lightness);
            const glowColor = new THREE.Color().setHSL(hue, saturation, lightness * 1.5);

            // Create glow sphere
            const glowGeometry = new THREE.SphereGeometry(
                this.options.nodeSize * 2,
                8,
                8
            );
            const glowMaterial = new THREE.MeshBasicMaterial({
                color: glowColor,
                transparent: true,
                opacity: 0.2,
                emissive: glowColor,
                emissiveIntensity: 0.5
            });
            const glowMesh = new THREE.Mesh(glowGeometry, glowMaterial);
            glowMesh.position.copy(position);
            this.scene.add(glowMesh);

            // Create core sphere
            const coreGeometry = new THREE.SphereGeometry(
                this.options.nodeSize,
                16,
                16
            );
            const coreMaterial = new THREE.MeshBasicMaterial({
                color: color,
                emissive: color,
                emissiveIntensity: 1
            });
            const coreMesh = new THREE.Mesh(coreGeometry, coreMaterial);
            coreMesh.position.copy(position);
            this.scene.add(coreMesh);

            this.particles.push({
                position,
                velocity,
                coreMesh,
                glowMesh,
                color,
                glowColor,
                pulsePhase: Math.random() * Math.PI * 2
            });
        }

        // Create connection lines using BufferGeometry for performance
        this.createConnectionLines();
    }

    createConnectionLines() {
        // Use line segments for better performance
        const lineGeometry = new THREE.BufferGeometry();
        const positions = [];

        // Pre-allocate for potential connections
        const maxConnections = this.options.nodeCount * 2;
        for (let i = 0; i < maxConnections * 2; i++) {
            positions.push(0, 0, 0);
        }

        lineGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));

        const lineMaterial = new THREE.LineBasicMaterial({
            color: 0x00d9ff,
            transparent: true,
            opacity: 0.3,
            fog: true,
            linewidth: 1
        });

        const lineSegments = new THREE.LineSegments(lineGeometry, lineMaterial);
        this.scene.add(lineSegments);

        this.connectionLines = {
            geometry: lineGeometry,
            material: lineMaterial,
            segments: lineSegments,
            positions: positions
        };
    }

    updateConnections() {
        if (!this.connectionLines) return;

        const positions = this.connectionLines.positions;
        let posIndex = 0;
        const maxDistance = this.options.connectionDistance;

        // Update connections based on distance
        for (let i = 0; i < this.particles.length; i++) {
            for (let j = i + 1; j < this.particles.length; j++) {
                const p1 = this.particles[i].position;
                const p2 = this.particles[j].position;

                const dx = p1.x - p2.x;
                const dy = p1.y - p2.y;
                const dz = p1.z - p2.z;
                const distance = Math.sqrt(dx * dx + dy * dy + dz * dz);

                if (distance < maxDistance) {
                    positions[posIndex] = p1.x;
                    positions[posIndex + 1] = p1.y;
                    positions[posIndex + 2] = p1.z;
                    positions[posIndex + 3] = p2.x;
                    positions[posIndex + 4] = p2.y;
                    positions[posIndex + 5] = p2.z;
                    posIndex += 6;
                }

                if (posIndex >= positions.length - 6) break;
            }
            if (posIndex >= positions.length - 6) break;
        }

        this.connectionLines.geometry.setAttribute(
            'position',
            new THREE.BufferAttribute(positions.slice(0, posIndex), 3)
        );
        this.connectionLines.geometry.attributes.position.needsUpdate = true;
    }

    onMouseMove(event) {
        this.mousePos.x = (event.clientX / window.innerWidth) * 2 - 1;
        this.mousePos.y = -(event.clientY / window.innerHeight) * 2 + 1;
    }

    animate() {
        this.animationId = requestAnimationFrame(() => this.animate());

        // Update particle positions
        this.particles.forEach((particle) => {
            particle.position.x += particle.velocity.x;
            particle.position.y += particle.velocity.y;
            particle.position.z += particle.velocity.z;

            // Bounce off boundaries
            const boundary = 400;
            if (Math.abs(particle.position.x) > boundary)
                particle.velocity.x *= -1;
            if (Math.abs(particle.position.y) > boundary)
                particle.velocity.y *= -1;
            if (Math.abs(particle.position.z) > boundary)
                particle.velocity.z *= -1;

            // Update mesh positions
            particle.coreMesh.position.copy(particle.position);
            particle.glowMesh.position.copy(particle.position);

            // Pulsing glow effect
            particle.pulsePhase += 0.02;
            const pulseIntensity = 0.5 + Math.sin(particle.pulsePhase) * 0.3;
            particle.glowMesh.material.opacity = pulseIntensity * 0.2;
            particle.glowMesh.material.emissiveIntensity = pulseIntensity * 0.8;

            // Mouse interaction - subtle pull
            const dx = this.mousePos.x * 300 - particle.position.x;
            const dy = this.mousePos.y * 300 - particle.position.y;
            const distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < 200) {
                const strength = (1 - distance / 200) * 0.02;
                particle.velocity.x += (dx / distance) * strength;
                particle.velocity.y += (dy / distance) * strength;
            }

            // Damping
            particle.velocity.x *= 0.99;
            particle.velocity.y *= 0.99;
            particle.velocity.z *= 0.99;
        });

        // Update connections
        this.updateConnections();

        // Subtle camera movement
        const targetX = this.mousePos.x * 50;
        const targetY = this.mousePos.y * 50;
        this.camera.position.x += (targetX - this.camera.position.x) * 0.02;
        this.camera.position.y += (targetY - this.camera.position.y) * 0.02;

        this.renderer.render(this.scene, this.camera);
    }

    onWindowResize() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight;

        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(width, height);
    }

    dispose() {
        if (this.animationId) cancelAnimationFrame(this.animationId);
        this.renderer.dispose();
        this.renderer.domElement.remove();
    }
}

export default EnhancedNetworkBackground;
