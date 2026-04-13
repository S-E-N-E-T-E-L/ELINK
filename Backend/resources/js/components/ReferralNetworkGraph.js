/**
 * ReferralNetworkGraph
 * 
 * Interactive D3.js visualization of referral network relationships
 * Shows users as nodes with trust score coloring and influence sizing
 */

import * as d3 from 'd3';

class ReferralNetworkGraph {
    constructor(containerId, data = null) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.data = data || this.generateMockData();
        this.selectedNode = null;
        this.infoPanel = null;

        this.init();
    }

    generateMockData() {
        // Generate mock network data for demonstration
        const users = [
            { id: 1, name: 'You', trustScore: 87, referrals: 12, influence: 15 },
            { id: 2, name: 'User B', trustScore: 72, referrals: 8, influence: 10 },
            { id: 3, name: 'User C', trustScore: 65, referrals: 5, influence: 7 },
            { id: 4, name: 'User D', trustScore: 91, referrals: 18, influence: 20 },
            { id: 5, name: 'User E', trustScore: 58, referrals: 3, influence: 4 },
            { id: 6, name: 'User F', trustScore: 78, referrals: 10, influence: 12 },
            { id: 7, name: 'User G', trustScore: 82, referrals: 14, influence: 16 },
            { id: 8, name: 'User H', trustScore: 45, referrals: 2, influence: 2 }
        ];

        const links = [
            { source: 0, target: 1 },
            { source: 0, target: 2 },
            { source: 0, target: 3 },
            { source: 0, target: 4 },
            { source: 1, target: 5 },
            { source: 1, target: 6 },
            { source: 2, target: 7 },
            { source: 3, target: 5 },
            { source: 4, target: 6 }
        ];

        return { nodes: users, links };
    }

    init() {
        const width = this.container.clientWidth;
        const height = this.container.clientHeight || 400;

        // Clear container
        this.container.innerHTML = '';

        // Create SVG
        const svg = d3.select(this.container)
            .append('svg')
            .attr('width', width)
            .attr('height', height)
            .attr('style', 'background: rgba(10, 14, 39, 0.5);');

        // Add defs for gradients and filters
        this.createDefs(svg);

        // Create force simulation
        const simulation = d3.forceSimulation(this.data.nodes)
            .force('link', d3.forceLink(this.data.links)
                .id(d => d.id)
                .distance(100)
                .strength(0.5))
            .force('charge', d3.forceManyBody().strength(-300))
            .force('center', d3.forceCenter(width / 2, height / 2))
            .force('collision', d3.forceCollide().radius(d => this.getNodeRadius(d) + 20));

        // Create links (lines connecting nodes)
        const link = svg.append('g')
            .selectAll('line')
            .data(this.data.links)
            .join('line')
            .attr('stroke', 'rgba(0, 217, 255, 0.3)')
            .attr('stroke-width', 2)
            .attr('filter', 'url(#glow)');

        // Create nodes
        const node = svg.append('g')
            .selectAll('g')
            .data(this.data.nodes)
            .join('g')
            .call(d3.drag()
                .on('start', (event, d) => this.dragStarted(event, d, simulation))
                .on('drag', (event, d) => this.dragged(event, d))
                .on('end', (event, d) => this.dragEnded(event, d, simulation)));

        // Node circles
        node.append('circle')
            .attr('r', d => this.getNodeRadius(d))
            .attr('fill', d => this.getTrustColor(d.trustScore))
            .attr('stroke', 'rgba(255, 255, 255, 0.5)')
            .attr('stroke-width', 2)
            .attr('filter', 'url(#nodeglow)')
            .style('cursor', 'pointer')
            .on('click', (event, d) => this.showNodeInfo(d));

        // Node labels
        node.append('text')
            .text(d => d.name)
            .attr('text-anchor', 'middle')
            .attr('dy', '0.3em')
            .attr('fill', '#e8ecff')
            .attr('font-size', '12px')
            .attr('font-weight', 'bold')
            .attr('pointer-events', 'none')
            .attr('stroke', 'rgba(10, 14, 39, 0.8)')
            .attr('stroke-width', 3);

        // Update positions on simulation tick
        simulation.on('tick', () => {
            link
                .attr('x1', d => d.source.x)
                .attr('y1', d => d.source.y)
                .attr('x2', d => d.target.x)
                .attr('y2', d => d.target.y);

            node.attr('transform', d => `translate(${d.x}, ${d.y})`);
        });

        this.svg = svg;
        this.simulation = simulation;
    }

    createDefs(svg) {
        const defs = svg.append('defs');

        // Node glow filter
        const filterNode = defs.append('filter')
            .attr('id', 'nodeglow')
            .attr('x', '-100%')
            .attr('y', '-100%')
            .attr('width', '300%')
            .attr('height', '300%');

        filterNode.append('feGaussianBlur')
            .attr('in', 'SourceGraphic')
            .attr('stdDeviation', 3)
            .attr('result', 'coloredBlur');

        filterNode.append('feMerge').selectAll('feMergeNode')
            .data(['coloredBlur', 'SourceGraphic'])
            .enter()
            .append('feMergeNode')
            .attr('in', d => d);

        // General glow filter
        const filterGlow = defs.append('filter')
            .attr('id', 'glow')
            .attr('x', '-100%')
            .attr('y', '-100%')
            .attr('width', '300%')
            .attr('height', '300%');

        filterGlow.append('feGaussianBlur')
            .attr('in', 'SourceGraphic')
            .attr('stdDeviation', 2)
            .attr('result', 'coloredBlur');

        filterGlow.append('feMerge').selectAll('feMergeNode')
            .data(['coloredBlur', 'SourceGraphic'])
            .enter()
            .append('feMergeNode')
            .attr('in', d => d);
    }

    getNodeRadius(node) {
        // Size based on influence/referral count
        return 8 + (node.referrals / 20) * 12;
    }

    getTrustColor(score) {
        // Color gradient based on trust score
        if (score >= 80) return '#00d9ff'; // Cyan - High trust
        if (score >= 60) return '#7b93ff'; // Purple - Medium trust
        if (score >= 40) return '#f5c842'; // Gold - Low trust
        return '#ff6b6b'; // Red - Very low trust
    }

    showNodeInfo(node) {
        // Remove existing panel
        if (this.infoPanel) {
            this.infoPanel.remove();
        }

        // Create info panel
        const panel = document.createElement('div');
        panel.className = 'referral-info-panel';
        panel.innerHTML = `
            <div class="info-header">
                <h3>${node.name}</h3>
                <button class="close-btn">&times;</button>
            </div>
            <div class="info-content">
                <div class="info-row">
                    <span class="label">Trust Score:</span>
                    <span class="value">${node.trustScore}/100</span>
                </div>
                <div class="info-row">
                    <span class="label">Referrals:</span>
                    <span class="value">${node.referrals}</span>
                </div>
                <div class="info-row">
                    <span class="label">Network Influence:</span>
                    <span class="value">${node.influence}</span>
                </div>
                <div class="info-row">
                    <span class="label">Status:</span>
                    <span class="value status-${node.trustScore >= 60 ? 'good' : 'warning'}">
                        ${node.trustScore >= 80 ? 'Trusted' : node.trustScore >= 60 ? 'Normal' : 'Suspicious'}
                    </span>
                </div>
            </div>
        `;

        document.body.appendChild(panel);
        this.infoPanel = panel;

        // Close button functionality
        panel.querySelector('.close-btn').addEventListener('click', () => {
            panel.remove();
            this.infoPanel = null;
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (e.target === panel || panel.contains(e.target) || e.target === this.infoPanel) return;
            panel.remove();
            this.infoPanel = null;
        });
    }

    dragStarted(event, d, simulation) {
        if (!event.active) simulation.alphaTarget(0.3).restart();
        d.fx = d.x;
        d.fy = d.y;
    }

    dragged(event, d) {
        d.fx = event.x;
        d.fy = event.y;
    }

    dragEnded(event, d, simulation) {
        if (!event.active) simulation.alphaTarget(0);
        d.fx = null;
        d.fy = null;
    }

    dispose() {
        if (this.simulation) {
            this.simulation.stop();
        }
        this.container.innerHTML = '';
    }
}

export default ReferralNetworkGraph;
