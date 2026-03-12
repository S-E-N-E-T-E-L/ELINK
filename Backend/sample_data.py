import random
import asyncio
from datetime import datetime, timedelta
from sqlalchemy.orm import Session
from models import User, SocialEdge, TrustRecord, Group, GroupMember, Quest, QuestProgress, RewardClaim
from database import SessionLocal, Base
from trust_engine import TrustEngine

# Sample data pools
FIRST_NAMES = [
    "Alex", "Sarah", "Mike", "Emma", "John", "Lisa", "David", "Anna", "Chris", "Julia",
    "Ryan", "Sophie", "Kevin", "Maria", "James", "Olivia", "Robert", "Isabella", "Daniel", "Mia",
    "William", "Charlotte", "Joseph", "Amelia", "Thomas", "Harper", "Charles", "Evelyn", "Christopher", "Abigail",
    "Mark", "Emily", "Donald", "Elizabeth", "Steven", "Sofia", "Paul", "Madison", "Andrew", "Avery",
    "Joshua", "Ella", "Kenneth", "Scarlett", "George", "Grace", "Edward", "Chloe", "Ronald", "Victoria"
]

LAST_NAMES = [
    "Smith", "Johnson", "Williams", "Brown", "Jones", "Miller", "Davis", "Garcia", "Rodriguez", "Wilson",
    "Martinez", "Anderson", "Taylor", "Thomas", "Moore", "Jackson", "Martin", "Lee", "Thompson", "White",
    "Harris", "Clark", "Lewis", "Robinson", "Walker", "Young", "Allen", "King", "Wright", "Scott",
    "Green", "Baker", "Adams", "Nelson", "Carter", "Mitchell", "Perez", "Roberts", "Turner", "Phillips",
    "Campbell", "Parker", "Evans", "Edwards", "Collins", "Stewart", "Sanchez", "Morris", "Rogers", "Reed"
]

BIOS = [
    "Web3 enthusiast building the future of decentralized social networks",
    "DeFi developer passionate about trust protocols and reputation systems",
    "Community builder focused on creating meaningful connections",
    "Blockchain researcher exploring social graph applications",
    "Crypto advocate for transparent and verifiable relationships",
    "Smart contract developer specializing in identity solutions",
    "DAO contributor and governance enthusiast",
    "NFT collector and digital artist",
    "Yield farmer and liquidity provider",
    "Metaverse explorer and virtual world builder",
    "Privacy advocate and zero-knowledge proof researcher",
    "GameFi developer and play-to-earn enthusiast",
    "Social impact investor using blockchain for good",
    "Technical writer and blockchain educator",
    "Security auditor and smart contract expert"
]

QUEST_TEMPLATES = [
    {"title": "Complete Profile Setup", "type": "SOCIAL", "reward": 10.0},
    {"title": "Make 5 New Connections", "type": "SOCIAL", "reward": 15.0},
    {"title": "Join a Community Group", "type": "COMMUNITY", "reward": 8.0},
    {"title": "Refer 3 New Users", "type": "SOCIAL", "reward": 20.0},
    {"title": "Achieve Trust Score 75+", "type": "TRUST_BUILDING", "reward": 25.0},
    {"title": "Verify Social Identity", "type": "TRUST_BUILDING", "reward": 12.0},
    {"title": "Participate in Governance", "type": "COMMUNITY", "reward": 18.0},
    {"title": "Complete Daily Quest", "type": "SOCIAL", "reward": 5.0}
]

GROUP_NAMES = [
    "DeFi Developers", "NFT Artists", "DAO Builders", "Web3 Entrepreneurs",
    "Blockchain Researchers", "Crypto Traders", "Metaverse Explorers", "GameFi Community",
    "Privacy Advocates", "Smart Contract Auditors", "Token Engineers", "Yield Farmers",
    "Social Impact DAO", "Digital Artists Collective", "Protocol Developers", "Community Managers"
]

def generate_wallet_address():
    """Generate a realistic Ethereum wallet address"""
    return "0x" + ''.join(random.choices('0123456789abcdef', k=40))

def generate_ipfs_cid():
    """Generate a realistic IPFS CID"""
    return "Qm" + ''.join(random.choices('123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz', k=44))

async def generate_sample_data():
    """Generate comprehensive sample data for the S.E.N.T.I.N.E.L demo"""
    print("🚀 Generating sample data for S.E.N.T.I.N.E.L demo...")
    
    db = SessionLocal()
    
    try:
        # Create all tables first
        from models import Base
        Base.metadata.create_all(bind=db.get_bind())
        
        # Clear existing data
        try:
            db.query(RewardClaim).delete()
            db.query(QuestProgress).delete()
            db.query(Quest).delete()
            db.query(GroupMember).delete()
            db.query(Group).delete()
            db.query(SocialEdge).delete()
            db.query(TrustRecord).delete()
            db.query(User).delete()
            db.commit()
        except Exception as e:
            print(f"⚠️ Warning clearing data: {e}")
            db.rollback()
        
        # Generate Users (120 users)
        print("📝 Creating 120 users...")
        users = []
        for i in range(120):
            wallet = generate_wallet_address()
            username = f"{random.choice(FIRST_NAMES).lower()}{random.choice(LAST_NAMES).lower()}{random.randint(1, 999)}"
            user = User(
                wallet_address=wallet,
                username=username,
                bio=random.choice(BIOS),
                avatar_cid=generate_ipfs_cid() if random.random() > 0.3 else None,
                reputation_score=random.uniform(0, 100)
            )
            users.append(user)
            db.add(user)
        
        db.commit()
        
        # Generate Social Connections (300+ connections)
        print("🔗 Creating social connections...")
        connection_types = ["FRIEND", "FOLLOW", "REFERRED"]
        
        for i in range(350):
            from_user = random.choice(users)
            to_user = random.choice([u for u in users if u.wallet_address != from_user.wallet_address])
            
            # Check if connection already exists
            existing = db.query(SocialEdge).filter(
                SocialEdge.from_address == from_user.wallet_address,
                SocialEdge.to_address == to_user.wallet_address
            ).first()
            
            if not existing:
                connection = SocialEdge(
                    from_address=from_user.wallet_address,
                    to_address=to_user.wallet_address,
                    edge_type=random.choice(connection_types),
                    strength=random.uniform(0.5, 1.0),
                    created_at=datetime.now() - timedelta(days=random.randint(1, 365))
                )
                db.add(connection)
        
        db.commit()
        
        # Generate Groups (25 groups)
        print("👥 Creating community groups...")
        groups = []
        for i, group_name in enumerate(GROUP_NAMES[:25]):
            group = Group(
                name=group_name,
                description=f"A community for {group_name.lower()} to connect and collaborate",
                owner=random.choice(users).wallet_address,
                group_type=random.choice(["OPEN", "CLOSED", "TOKEN_GATED"]),
                member_count=1
            )
            groups.append(group)
            db.add(group)
        
        db.commit()
        
        # Add group members (2-15 members per group)
        print("🏠 Adding group members...")
        for group in groups:
            # Add owner as member
            owner_member = GroupMember(
                group_id=group.id,
                wallet=group.owner,
                role="OWNER"
            )
            db.add(owner_member)
            
            # Add random members
            member_count = random.randint(2, 15)
            for i in range(member_count):
                member_wallet = random.choice(users).wallet_address
                
                # Check if already a member
                existing_member = db.query(GroupMember).filter(
                    GroupMember.group_id == group.id,
                    GroupMember.wallet == member_wallet
                ).first()
                
                if not existing_member:
                    member = GroupMember(
                        group_id=group.id,
                        wallet=member_wallet,
                        role=random.choice(["MEMBER", "ADMIN", "MEMBER"])
                    )
                    db.add(member)
            
            # Update member count
            group.member_count = db.query(GroupMember).filter(GroupMember.group_id == group.id).count()
        
        db.commit()
        
        # Generate Quests
        print("📋 Creating quests...")
        for quest_template in QUEST_TEMPLATES:
            quest = Quest(
                title=quest_template["title"],
                description=f"Complete {quest_template['title'].lower()} to earn rewards",
                quest_type=quest_template["type"],
                reward_sntl=quest_template["reward"],
                eligibility_threshold=random.uniform(0, 50),
                is_active=True
            )
            db.add(quest)
        
        db.commit()
        
        # Generate Quest Progress (random completion for some users)
        print("✅ Setting quest progress...")
        quests = db.query(Quest).all()
        for user in users[:80]:  # 80 users have some quest progress
            completed_quests = random.sample(quests, random.randint(1, 4))
            for quest in completed_quests:
                progress = QuestProgress(
                    wallet=user.wallet_address,
                    quest_id=quest.id,
                    status="COMPLETED",
                    completed_at=datetime.now() - timedelta(days=random.randint(1, 30))
                )
                db.add(progress)
        
        db.commit()
        
        # Generate Trust Records
        print("🎯 Calculating trust scores...")
        trust_engine = TrustEngine()
        await trust_engine.update_trust_scores(db)
        
        # Generate Reward Claims
        print("🎁 Creating reward claims...")
        for user in users[:60]:  # 60 users have claimed rewards
            claim = RewardClaim(
                wallet=user.wallet_address,
                action=random.choice(["QUEST_COMPLETION", "REFERRAL", "TRUST_BONUS"]),
                amount_sntl=random.uniform(5, 50),
                tx_hash=generate_ipfs_cid()
            )
            db.add(claim)
        
        db.commit()
        
        print("✨ Sample data generation complete!")
        print(f"📊 Generated:")
        print(f"   - {len(users)} users")
        print(f"   - {db.query(SocialEdge).count()} social connections")
        print(f"   - {len(groups)} community groups")
        print(f"   - {len(quests)} active quests")
        print(f"   - {db.query(QuestProgress).count()} quest completions")
        print(f"   - {db.query(RewardClaim).count()} reward claims")
        
    except Exception as e:
        print(f"❌ Error generating sample data: {e}")
        db.rollback()
        raise
    finally:
        db.close()

if __name__ == "__main__":
    asyncio.run(generate_sample_data())
