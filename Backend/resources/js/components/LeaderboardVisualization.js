/**
 * LeaderboardVisualization
 * 
 * Display top users with strongest networks
 * Shows rank, trust score, referrals, and influence metrics
 */

class LeaderboardVisualization {
    constructor(containerId, data = null) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.data = data || this.generateMockData();
        this.init();
    }

    generateMockData() {
        return [
            {
                rank: 1,
                name: 'Alex Chen',
                trustScore: 98,
                referrals: 156,
                influence: 89,
                badge: '⭐'
            },
            {
                rank: 2,
                name: 'Jordan Smith',
                trustScore: 95,
                referrals: 142,
                influence: 85,
                badge: '🏆'
            },
            {
                rank: 3,
                name: 'Taylor Rodriguez',
                trustScore: 92,
                referrals: 128,
                influence: 78,
                badge: '🥉'
            },
            {
                rank: 4,
                name: 'Morgan Lee',
                trustScore: 89,
                referrals: 115,
                influence: 72,
                badge: '👑'
            },
            {
                rank: 5,
                name: 'Casey Johnson',
                trustScore: 86,
                referrals: 102,
                influence: 68,
                badge: ''
            }
        ];
    }

    init() {
        // Clear container
        this.container.innerHTML = '';

        // Create leaderboard header
        const headerDiv = document.createElement('div');
        headerDiv.className = 'leaderboard-header';
        headerDiv.innerHTML = `
            <h2 data-scroll-animate="fade-up">Network Leaderboard</h2>
            <p data-scroll-animate="fade-up">Top performers with the strongest networks</p>
        `;
        this.container.appendChild(headerDiv);

        // Create leaderboard table
        const tableContainer = document.createElement('div');
        tableContainer.className = 'leaderboard-container';
        tableContainer.setAttribute('data-scroll-animate', 'fade-up');

        const table = document.createElement('div');
        table.className = 'leaderboard-table';

        // Table header
        const headerRow = document.createElement('div');
        headerRow.className = 'leaderboard-row header-row';
        headerRow.innerHTML = `
            <div class="col rank">Rank</div>
            <div class="col user">User</div>
            <div class="col score">Trust Score</div>
            <div class="col referrals">Referrals</div>
            <div class="col influence">Influence</div>
        `;
        table.appendChild(headerRow);

        // Table rows
        this.data.forEach((user, index) => {
            const row = document.createElement('div');
            row.className = `leaderboard-row ${index === 0 ? 'top-user' : ''}`;
            row.setAttribute('data-scroll-animate', 'fade-up');
            row.setAttribute('data-scroll-duration', '0.6');
            row.style.animationDelay = `${index * 0.1}s`;

            row.innerHTML = `
                <div class="col rank">
                    <span class="rank-number">
                        ${user.badge ? `${user.badge} ` : ''}#${user.rank}
                    </span>
                </div>
                <div class="col user">
                    <span class="user-name">${user.name}</span>
                </div>
                <div class="col score">
                    <span class="score-value" style="color: ${this.getTrustColor(user.trustScore)}">
                        ${user.trustScore}
                    </span>
                    <span class="score-bar">
                        <span class="score-fill" style="width: ${user.trustScore}%; background: ${this.getTrustColor(user.trustScore)}"></span>
                    </span>
                </div>
                <div class="col referrals">
                    <span class="referrals-value">${user.referrals}</span>
                </div>
                <div class="col influence">
                    <span class="influence-meter">
                        ${this.createInfluenceMeter(user.influence)}
                    </span>
                </div>
            `;

            table.appendChild(row);
        });

        tableContainer.appendChild(table);
        this.container.appendChild(tableContainer);

        // Add stats summary
        this.createStatsSummary();
    }

    getTrustColor(score) {
        if (score >= 90) return '#00d9ff';
        if (score >= 80) return '#7b93ff';
        if (score >= 70) return '#f5c842';
        return '#ff6b6b';
    }

    createInfluenceMeter(influence) {
        const barLength = 5;
        const filledBars = Math.ceil((influence / 100) * barLength);
        let bars = '';
        for (let i = 0; i < barLength; i++) {
            bars += `<span class="influence-bar ${i < filledBars ? 'filled' : ''}"></span>`;
        }
        return bars;
    }

    createStatsSummary() {
        const summaryDiv = document.createElement('div');
        summaryDiv.className = 'leaderboard-summary';
        summaryDiv.setAttribute('data-scroll-animate', 'fade-up');

        const totalUsers = this.data.length;
        const avgScore = Math.round(
            this.data.reduce((sum, user) => sum + user.trustScore, 0) / totalUsers
        );
        const totalReferrals = this.data.reduce((sum, user) => sum + user.referrals, 0);

        summaryDiv.innerHTML = `
            <div class="summary-stat">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <div class="stat-label">Top Users</div>
                    <div class="stat-value">${totalUsers}</div>
                </div>
            </div>
            <div class="summary-stat">
                <div class="stat-icon">⭐</div>
                <div class="stat-content">
                    <div class="stat-label">Avg Trust Score</div>
                    <div class="stat-value">${avgScore}</div>
                </div>
            </div>
            <div class="summary-stat">
                <div class="stat-icon">🔗</div>
                <div class="stat-content">
                    <div class="stat-label">Total Referrals</div>
                    <div class="stat-value">${totalReferrals}</div>
                </div>
            </div>
        `;

        this.container.appendChild(summaryDiv);
    }

    updateLeaderboard(newData) {
        this.data = newData;
        this.init();
    }
}

export default LeaderboardVisualization;
