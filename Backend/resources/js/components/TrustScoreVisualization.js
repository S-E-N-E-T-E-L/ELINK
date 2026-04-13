/**
 * TrustScoreVisualization
 * 
 * Circular gauge and radial chart showing trust score breakdown
 * Displays contributing factors with animated transitions
 */

import Chart from 'chart.js/auto';

class TrustScoreVisualization {
    constructor(containerId, userScore = 87) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.userScore = userScore;
        this.chart = null;

        this.init();
    }

    init() {
        // Clear container
        this.container.innerHTML = '';

        // Create canvas for chart
        const canvas = document.createElement('canvas');
        this.container.appendChild(canvas);

        // Chart configuration - Doughnut chart for trust score
        const ctx = canvas.getContext('2d');
        const scorePercentage = this.userScore / 100;

        // Create color based on score
        let scoreColor;
        let backgroundColor;
        if (this.userScore >= 80) {
            scoreColor = '#00d9ff';
            backgroundColor = 'rgba(0, 217, 255, 0.1)';
        } else if (this.userScore >= 60) {
            scoreColor = '#7b93ff';
            backgroundColor = 'rgba(123, 147, 255, 0.1)';
        } else if (this.userScore >= 40) {
            scoreColor = '#f5c842';
            backgroundColor = 'rgba(245, 200, 66, 0.1)';
        } else {
            scoreColor = '#ff6b6b';
            backgroundColor = 'rgba(255, 107, 107, 0.1)';
        }

        this.chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                datasets: [
                    {
                        data: [scorePercentage * 100, (1 - scorePercentage) * 100],
                        backgroundColor: [scoreColor, 'rgba(255, 255, 255, 0.1)'],
                        borderColor: ['#0a0e27', '#0a0e27'],
                        borderWidth: 2,
                        circumference: 360,
                        rotation: -90
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: false
                    }
                },
                cutout: '75%'
            },
            plugins: [
                {
                    id: 'textCenter',
                    beforeDatasetsDraw(chart) {
                        const { width, height, ctx } = chart;
                        const centerX = width / 2;
                        const centerY = height / 2;

                        ctx.restore();

                        // Draw score text
                        ctx.font = `bold 36px 'DM Sans'`;
                        ctx.fillStyle = scoreColor;
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(`${Math.round(this.userScore)}`, centerX, centerY - 10);

                        // Draw label
                        ctx.font = `14px 'DM Sans'`;
                        ctx.fillStyle = '#7880a8';
                        ctx.fillText('Trust Score', centerX, centerY + 20);

                        ctx.save();
                    }
                }
            ]
        });

        // Add factors below
        this.createFactorsDisplay();
    }

    createFactorsDisplay() {
        // Create factors list
        const factorsContainer = document.createElement('div');
        factorsContainer.className = 'trust-factors';
        
        const factors = [
            { name: 'Referral Quality', value: 85, icon: '✔' },
            { name: 'Network Strength', value: 90, icon: '✔' },
            { name: 'Fraud Signals', value: 95, icon: '✔' },
            { name: 'Engagement Level', value: 78, icon: '✔' }
        ];

        factorsContainer.innerHTML = `
            <div class="factors-grid">
                ${factors.map((factor, index) => `
                    <div class="factor-item" data-scroll-animate="fade-up" data-scroll-duration="0.6" style="animation-delay: ${index * 0.1}s">
                        <div class="factor-header">
                            <span class="factor-icon">${factor.icon}</span>
                            <span class="factor-name">${factor.name}</span>
                        </div>
                        <div class="factor-bar">
                            <div class="factor-fill" style="width: ${factor.value}%"></div>
                        </div>
                        <span class="factor-value">${factor.value}%</span>
                    </div>
                `).join('')}
            </div>
        `;

        this.container.appendChild(factorsContainer);
    }

    updateScore(newScore) {
        this.userScore = newScore;
        if (this.chart) {
            this.chart.destroy();
        }
        this.init();
    }

    dispose() {
        if (this.chart) {
            this.chart.destroy();
        }
        this.container.innerHTML = '';
    }
}

export default TrustScoreVisualization;
