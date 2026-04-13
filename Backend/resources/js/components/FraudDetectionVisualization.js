/**
 * FraudDetectionVisualization
 * 
 * Visual representation of fraud detection signals and risk indicators
 * Shows different types of detected fraud patterns with severity levels
 */

class FraudDetectionVisualization {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.init();
    }

    init() {
        // Clear container
        this.container.innerHTML = '';

        // Create main fraud detection grid
        const fraudContainer = document.createElement('div');
        fraudContainer.className = 'fraud-detection-grid';

        const fraudSignals = [
            {
                type: 'Invite Velocity',
                description: 'Rapid invitation patterns',
                severity: 'low',
                icon: '⚡',
                color: 'rgba(0, 217, 255, 0.1)'
            },
            {
                type: 'Circular Referral',
                description: 'Referral loop detection',
                severity: 'critical',
                icon: '🔄',
                color: 'rgba(255, 107, 107, 0.1)'
            },
            {
                type: 'IP Clustering',
                description: 'Multiple accounts same IP',
                severity: 'high',
                icon: '🌐',
                color: 'rgba(245, 200, 66, 0.1)'
            },
            {
                type: 'Device Fingerprint',
                description: 'Same device detection',
                severity: 'medium',
                icon: '📱',
                color: 'rgba(123, 147, 255, 0.1)'
            },
            {
                type: 'Account Age',
                description: 'Suspicious new accounts',
                severity: 'low',
                icon: '⏰',
                color: 'rgba(0, 217, 255, 0.1)'
            },
            {
                type: 'Network Cluster',
                description: 'Dense account clusters',
                severity: 'medium',
                icon: '🕸️',
                color: 'rgba(123, 147, 255, 0.1)'
            }
        ];

        fraudContainer.innerHTML = fraudSignals.map((signal, index) => `
            <div class="fraud-signal-card" 
                 style="background: ${signal.color}; animation-delay: ${index * 0.1}s"
                 data-scroll-animate="fade-up" 
                 data-scroll-duration="0.6">
                <div class="fraud-signal-header">
                    <div class="fraud-icon">${signal.icon}</div>
                    <div class="fraud-info">
                        <h4>${signal.type}</h4>
                        <p>${signal.description}</p>
                    </div>
                </div>
                <div class="fraud-severity">
                    <span class="severity-label">Severity:</span>
                    <span class="severity-badge severity-${signal.severity}">
                        ${signal.severity.charAt(0).toUpperCase() + signal.severity.slice(1)}
                    </span>
                </div>
            </div>
        `).join('');

        this.container.appendChild(fraudContainer);

        // Create detection methodology section
        this.createMethodologySection();
    }

    createMethodologySection() {
        const methodologyDiv = document.createElement('div');
        methodologyDiv.className = 'fraud-methodology';
        methodologyDiv.innerHTML = `
            <div class="methodology-header" data-scroll-animate="fade-up">
                <h3>How Fraud Detection Works</h3>
                <p>Our multi-signal system analyzes user behavior patterns in real-time</p>
            </div>
            
            <div class="methodology-steps">
                <div class="step" data-scroll-animate="slide-right" data-scroll-duration="0.7">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Collect Signals</h4>
                        <p>Analyze user activity, IP addresses, devices, and referral patterns</p>
                    </div>
                </div>
                
                <div class="step" data-scroll-animate="slide-right" data-scroll-duration="0.8">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Cross-Reference Data</h4>
                        <p>Compare against network patterns and historical data</p>
                    </div>
                </div>
                
                <div class="step" data-scroll-animate="slide-right" data-scroll-duration="0.9">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Calculate Trust Score</h4>
                        <p>Generate weighted score from 0-100 based on risk factors</p>
                    </div>
                </div>
                
                <div class="step" data-scroll-animate="slide-right" data-scroll-duration="1.0">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Take Action</h4>
                        <p>Auto-block high-risk users or flag for manual review</p>
                    </div>
                </div>
            </div>
        `;

        this.container.appendChild(methodologyDiv);
    }
}

export default FraudDetectionVisualization;
