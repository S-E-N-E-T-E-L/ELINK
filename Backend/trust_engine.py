"""
Trust scoring engine for S.E.N.T.I.N.E.L protocol
Calculates trust scores based on social graph analysis
"""

import math
from datetime import datetime, timedelta
from typing import Dict

from sqlalchemy import func
from sqlalchemy.orm import Session

from models import User, SocialEdge, TrustRecord

class TrustEngine:
    """
    Trust scoring engine for S.E.N.T.I.N.E.L protocol
    Calculates trust scores based on social graph analysis
    """
    
    def __init__(self):
        self.base_score = 50.0
        self.max_score = 100.0
        self.min_score = 0.0
    async def update_trust_scores(self, db: Session):
        """Update trust scores for all users"""
        print("🎯 Updating trust scores...")

        users = db.query(User).all()

        for user in users:
            trust_score = await self.calculate_trust_score(db, user.wallet_address)

            # Update or create trust record
            trust_record = db.query(TrustRecord).filter(
                TrustRecord.wallet == user.wallet_address
            ).first()

            if trust_record:
                trust_record.score = trust_score["score"]
                trust_record.velocity_penalty = trust_score["velocity_penalty"]
                trust_record.cluster_risk = trust_score["cluster_risk"]
                trust_record.fraud_flagged = trust_score["fraud_flagged"]
                trust_record.last_updated = datetime.now()
            else:
                trust_record = TrustRecord(
                    wallet=user.wallet_address,
                    score=trust_score["score"],
                    velocity_penalty=trust_score["velocity_penalty"],
                    cluster_risk=trust_score["cluster_risk"],
                    fraud_flagged=trust_score["fraud_flagged"]
                )
                db.add(trust_record)

        db.commit()
        print("✅ Trust scores updated successfully")
    
    async def calculate_trust_score(
        self, db: Session, wallet_address: str
    ) -> Dict:
        """
        Calculate trust score for a specific wallet address
        Based on multiple factors:
        1. Social connectivity
        2. Network diversity
        3. Reciprocal relationships
        4. Velocity penalty (anti-sybil)
        5. Cluster analysis
        """

        # Get user's social connections
        outgoing = db.query(SocialEdge).filter(
            SocialEdge.from_address == wallet_address
        ).all()
        incoming = db.query(SocialEdge).filter(
            SocialEdge.to_address == wallet_address
        ).all()
        # Base metrics
        total_connections = len(outgoing) + len(incoming)
        unique_connections = len(set(
            [edge.to_address for edge in outgoing]
            + [edge.from_address for edge in incoming]
        ))

        # 1. Social connectivity score (0-25 points)
        connectivity_score = min(25, math.log10(max(1, unique_connections)) * 8)

        # 2. Reciprocal relationships bonus (0-15 points)
        reciprocal_bonus = self._calculate_reciprocal_bonus(db, wallet_address)

        # 3. Network diversity (0-10 points)
        diversity_score = self._calculate_network_diversity(db, wallet_address)

        # 4. Velocity penalty (anti-sybil protection)
        velocity_penalty = self._calculate_velocity_penalty(db, wallet_address)

        # 5. Cluster risk analysis
        cluster_risk = self._calculate_cluster_risk(db, wallet_address)

        # 6. Fraud detection
        fraud_flagged = self._detect_fraud_patterns(
            db, wallet_address, total_connections
        )

        # Calculate final score
        final_score = (
            self.base_score
            + connectivity_score
            + reciprocal_bonus
            + diversity_score
            - velocity_penalty
            - (cluster_risk * 10)
        )

        # Apply fraud penalty
        if fraud_flagged:
            final_score *= 0.5

        # Clamp to valid range
        final_score = max(self.min_score, min(self.max_score, final_score))

        return {
            "score": round(final_score, 2),
            "velocity_penalty": round(velocity_penalty, 2),
            "cluster_risk": round(cluster_risk, 2),
            "fraud_flagged": fraud_flagged
        }
    
    def _calculate_reciprocal_bonus(self, db: Session, wallet_address: str) -> float:
        """Calculate bonus for reciprocal relationships"""
        outgoing = db.query(SocialEdge).filter(
            SocialEdge.from_address == wallet_address
        ).all()
        reciprocal_count = 0

        for edge in outgoing:
            reciprocal = db.query(SocialEdge).filter(
                SocialEdge.from_address == edge.to_address,
                SocialEdge.to_address == wallet_address
            ).first()
            if reciprocal:
                reciprocal_count += 1

        return min(15, reciprocal_count * 3)
    
    def _calculate_network_diversity(self, db: Session, wallet_address: str) -> float:
        """Calculate how diverse the user's network is"""
        connections = db.query(SocialEdge).filter(
            (SocialEdge.from_address == wallet_address)
            | (SocialEdge.to_address == wallet_address)
        ).all()

        # Get second-degree connections
        second_degree = set()
        for conn in connections:
            other_wallet = (
                conn.to_address if conn.from_address == wallet_address else conn.from_address
            )
            secondary = db.query(SocialEdge).filter(
                (SocialEdge.from_address == other_wallet)
                | (SocialEdge.to_address == other_wallet)
            ).all()

            for sec in secondary:
                other = (
                    sec.to_address if sec.from_address == other_wallet else sec.from_address
                )
                if other != wallet_address:
                    second_degree.add(other)

        # Diversity ratio: second-degree / first-degree
        first_degree = len(
            set(
                [
                    conn.to_address if conn.from_address == wallet_address else conn.from_address
                    for conn in connections
                ]
            )
        )

        if first_degree == 0:
            return 0

        diversity_ratio = len(second_degree) / first_degree
        return min(10, diversity_ratio * 2)
    
    def _calculate_velocity_penalty(self, db: Session, wallet_address: str) -> float:
        """Calculate penalty for rapid connection creation (anti-sybil)"""
        seven_days_ago = datetime.now() - timedelta(days=7)
        recent_connections = db.query(SocialEdge).filter(
            SocialEdge.from_address == wallet_address,
            SocialEdge.created_at >= seven_days_ago
        ).count()

        # Penalty increases exponentially with rapid connections
        if recent_connections <= 3:
            return 0
        elif recent_connections <= 10:
            return recent_connections * 0.5
        else:
            return min(20, recent_connections * 1.5)
    
    def _calculate_cluster_risk(self, db: Session, wallet_address: str) -> float:
        """Analyze if user is part of suspicious clusters"""
        # Get user's connections
        connections = db.query(SocialEdge).filter(
            (SocialEdge.from_address == wallet_address)
            | (SocialEdge.to_address == wallet_address)
        ).all()

        connected_wallets = set(
            [
                conn.to_address if conn.from_address == wallet_address else conn.from_address
                for conn in connections
            ]
        )

        if len(connected_wallets) < 3:
            return 0

        # Check for mutual connections among user's connections
        mutual_connections = 0
        total_pairs = 0

        wallet_list = list(connected_wallets)
        for i in range(len(wallet_list)):
            for j in range(i + 1, len(wallet_list)):
                total_pairs += 1
                connection = db.query(SocialEdge).filter(
                    ((SocialEdge.from_address == wallet_list[i]) & (SocialEdge.to_address == wallet_list[j]))
                    | ((SocialEdge.from_address == wallet_list[j]) & (SocialEdge.to_address == wallet_list[i]))
                ).first()

                if connection:
                    mutual_connections += 1

        # High mutual connection ratio indicates clustering
        if total_pairs == 0:
            return 0

        cluster_ratio = mutual_connections / total_pairs

        # Risk increases with clustering density
        if cluster_ratio > 0.8:
            return 0.9
        elif cluster_ratio > 0.6:
            return 0.6
        elif cluster_ratio > 0.4:
            return 0.3
        else:
            return 0
    
    def _detect_fraud_patterns(self, db: Session, wallet_address: str, total_connections: int) -> bool:
        """Detect potential fraud patterns"""
        # Pattern 1: Too many connections in short time
        one_day_ago = datetime.now() - timedelta(days=1)
        recent_connections = db.query(SocialEdge).filter(
            SocialEdge.from_address == wallet_address,
            SocialEdge.created_at >= one_day_ago
        ).count()

        if recent_connections > 20:
            return True

        # Pattern 2: All connections are one-way (no reciprocals)
        if total_connections > 10:
            reciprocal_count = self._calculate_reciprocal_bonus(db, wallet_address)
            if reciprocal_count == 0:
                return True

        # Pattern 3: Suspicious connection patterns
        outgoing = db.query(SocialEdge).filter(
            SocialEdge.from_address == wallet_address
        ).all()

        # Check if all connections were made at the same time
        if len(outgoing) > 5:
            timestamps = [conn.created_at for conn in outgoing]
            time_diff = max(timestamps) - min(timestamps)
            if time_diff.total_seconds() < 300:  # Less than 5 minutes
                return True

        return False

    def get_trust_level(self, score: float) -> str:
        """Get trust level based on score"""
        if score >= 80:
            return "TRUSTED"
        elif score >= 60:
            return "VERIFIED"
        elif score >= 40:
            return "NEUTRAL"
        elif score >= 20:
            return "SUSPICIOUS"
        else:
            return "HIGH_RISK"
