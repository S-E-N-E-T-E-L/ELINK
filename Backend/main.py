from pydantic import BaseModel
from typing import Optional, List
from datetime import datetime
from fastapi import FastAPI, HTTPException, Depends, status
from fastapi.middleware.cors import CORSMiddleware
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
import uvicorn

from models import (
    User, SocialEdge, TrustRecord, Group, GroupMember,
    Quest, QuestProgress, RewardClaim, UserCreate, UserResponse,
    SocialConnection, TrustScore, GroupCreate, GroupResponse,
    QuestResponse, LeaderboardEntry
)
from database import get_db_session, engine, Base
from trust_engine import TrustEngine
from sample_data import generate_sample_data
from RAG import process_user_query, get_platform_faq, get_knowledge_categories


# RAG System Models (commented out - using GUI instead)
# class ChatQuery(BaseModel):
#     query: str
#     cohere_api_key: Optional[str] = None

# class ChatResponse(BaseModel):
#     response: str
#     sources: List[dict]
#     confidence: float
#     query_type: str

# class FAQResponse(BaseModel):
#     question: str
#     answer: str
#     category: str
#     keywords: List[str]

Base.metadata.create_all(bind=engine)

from contextlib import asynccontextmanager

@asynccontextmanager
async def lifespan(app: FastAPI):
    """Manage application lifespan"""
    # Startup
    await generate_sample_data()
    yield
    # Shutdown (if needed)

app = FastAPI(
    title="S.E.N.T.I.N.E.L - Web3 Social Trust Protocol",
    description="FastAPI demo for S.E.N.T.I.N.E.L social trust protocol with 100+ sample users",
    version="1.0.0",
    lifespan=lifespan
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

security = HTTPBearer()
trust_engine = TrustEngine()

async def get_current_user(credentials: HTTPAuthorizationCredentials = Depends(security)):
    """Simple authentication for demo purposes"""
    # Simplified auth - in production, verify JWT token
    token = credentials.credentials
    if token == "demo-token":
        return "0x1234567890123456789012345678901234567890"
    raise HTTPException(
        status_code=status.HTTP_401_UNAUTHORIZED,
        detail="Invalid authentication credentials"
    )

@app.get("/")
async def root():
    return {
        "message": "S.E.N.T.I.N.E.L - Web3 Social Trust Protocol",
        "version": "1.0.0",
        "endpoints": [
            "/users/",
            "/users/{address}",
            "/graph/",
            "/graph/{address}",
            "/trust/",
            "/trust/{address}",
            "/groups/",
            "/quests/",
            "/leaderboard/",
            "/rewards/",
            "/chat/",
            "/faq/"
        ]
    }

@app.get("/users/", response_model=List[UserResponse])
async def get_users(limit: int = 50, offset: int = 0):
    """Get all users with pagination"""
    db = get_db_session()
    users = db.query(User).offset(offset).limit(limit).all()
    return users

@app.get("/users/{address}", response_model=UserResponse)
async def get_user(address: str):
    """Get user profile by wallet address"""
    db = get_db_session()
    user = db.query(User).filter(User.wallet_address == address).first()
    if not user:
        raise HTTPException(status_code=404, detail="User not found")
    return user

@app.post("/users/", response_model=UserResponse)
async def create_user(user: UserCreate):
    """Create a new user profile"""
    db = get_db_session()
    # Check if user already exists
    existing_user = db.query(User).filter(User.wallet_address == user.wallet_address).first()
    if existing_user:
        raise HTTPException(status_code=400, detail="User already exists")
    
    db_user = User(**user.dict())
    db.add(db_user)
    db.commit()
    db.refresh(db_user)
    return db_user

@app.get("/graph/", response_model=List[SocialConnection])
async def get_social_connections(limit: int = 100):
    """Get all social connections"""
    db = get_db_session()
    connections = db.query(SocialEdge).limit(limit).all()
    return connections

@app.get("/graph/{address}", response_model=List[SocialConnection])
async def get_user_graph(address: str):
    """Get social connections for a specific user"""
    db = get_db_session()
    connections = db.query(SocialEdge).filter(
        (SocialEdge.from_address == address) | (SocialEdge.to_address == address)
    ).all()
    return connections

@app.post("/graph/connect")
async def create_connection(
    from_address: str,
    to_address: str,
    connection_type: str = "FRIEND",
    current_user: str = Depends(get_current_user)
):
    """Create a social connection"""
    db = get_db_session()
    # Verify current user matches from_address
    if current_user != from_address:
        raise HTTPException(status_code=403, detail="Unauthorized")
    
    connection = SocialEdge(
        from_address=from_address,
        to_address=to_address,
        edge_type=connection_type
    )
    db.add(connection)
    db.commit()
    # Update trust scores
    await trust_engine.update_trust_scores(db)
    
    return {"message": "Connection created successfully"}

@app.get("/trust/", response_model=List[TrustScore])
async def get_all_trust_scores(limit: int = 100):
    """Get all trust scores"""
    db = get_db_session()
    scores = db.query(TrustRecord).limit(limit).all()
    return scores

@app.get("/trust/{address}", response_model=TrustScore)
async def get_trust_score(address: str):
    """Get trust score for a specific user"""
    db = get_db_session()
    trust_record = db.query(TrustRecord).filter(TrustRecord.wallet == address).first()
    if not trust_record:
        # Create initial trust record
        trust_record = TrustRecord(wallet=address, score=50.0)
        db.add(trust_record)
        db.commit()
        db.refresh(trust_record)
    return trust_record

@app.post("/trust/calculate")
async def calculate_trust_scores():
    """Manually trigger trust score calculation"""
    db = get_db_session()
    await trust_engine.update_trust_scores(db)
    return {"message": "Trust scores calculated successfully"}

@app.get("/groups/", response_model=List[GroupResponse])
async def get_groups(limit: int = 50):
    """Get all public groups"""
    db = get_db_session()
    groups = db.query(Group).filter(Group.group_type == "OPEN").limit(limit).all()
    return groups

@app.post("/groups/", response_model=GroupResponse)
async def create_group(group: GroupCreate, current_user: str = Depends(get_current_user)):
    """Create a new group"""
    db = get_db_session()

    # Check if group already exists
    existing_group = db.query(Group).filter(Group.name == group.name).first()
    if existing_group:
        raise HTTPException(status_code=400, detail="Group already exists")
    
    db_group = Group(
        name=group.name,
        description=group.description,
        owner=current_user,
        group_type=group.group_type
    )
    db.add(db_group)
    db.commit()
    db.refresh(db_group)
    # Add creator as owner
    member = GroupMember(
        group_id=db_group.id,
        wallet=current_user,
        role="OWNER"
    )
    db.add(member)
    db.commit()
    
    return db_group

@app.get("/quests/", response_model=List[QuestResponse])
async def get_quests():
    """Get all active quests"""
    db = get_db_session()
    quests = db.query(Quest).filter(Quest.is_active.is_(True)).all()
    return quests

@app.get("/leaderboard/", response_model=List[LeaderboardEntry])
async def get_leaderboard(limit: int = 50):
    """Get top users by trust score"""
    db = get_db_session()
    top_users = db.query(User, TrustRecord).join(
        TrustRecord, User.wallet_address == TrustRecord.wallet
    ).order_by(TrustRecord.score.desc()).limit(limit).all()
    
    leaderboard = []
    for rank, (user, trust) in enumerate(top_users, 1):
        leaderboard.append(LeaderboardEntry(
            rank=rank,
            wallet_address=user.wallet_address,
            username=user.username,
            trust_score=trust.score,
            total_rewards=0.0  # Would calculate from RewardClaim table
        ))
    
    return leaderboard

@app.get("/rewards/claimable/{address}")
async def get_claimable_rewards(address: str):
    """Get claimable rewards for a user"""
    db = get_db_session()

    # Check quest completion rewards
    completed_quests = db.query(QuestProgress).filter(
        QuestProgress.wallet == address,
        QuestProgress.status == "COMPLETED"
    ).count()
    
    # Calculate trust bonus
    trust_record = db.query(TrustRecord).filter(TrustRecord.wallet == address).first()
    trust_bonus = (trust_record.score / 100) * 10 if trust_record else 0
    
    total_claimable = (completed_quests * 5) + trust_bonus
    
    return {
        "wallet_address": address,
        "claimable_amount": total_claimable,
        "completed_quests": completed_quests,
        "trust_bonus": trust_bonus
    }

@app.post("/rewards/claim")
async def claim_rewards(current_user: str = Depends(get_current_user)):
    """Claim available rewards"""
    db = get_db_session()

    # Calculate claimable amount
    claimable_data = await get_claimable_rewards(current_user)
    amount = claimable_data["claimable_amount"]
    
    if amount <= 0:
        raise HTTPException(status_code=400, detail="No rewards available to claim")
    
    # Create reward claim record
    claim = RewardClaim(
        wallet=current_user,
        action="QUEST_COMPLETION",
        amount_sntl=amount,
        tx_hash=f"0x{datetime.now().strftime('%Y%m%d%H%M%S')}"
    )
    db.add(claim)
    db.commit()
    
    return {"message": f"Successfully claimed {amount} SNTL tokens"}


# RAG System Endpoints
@app.post("/chat/", response_model=ChatResponse)
async def chat_with_assistant(chat_query: ChatQuery):
    """
    Chat with SENETEL AI assistant
    Get help with platform features, rewards, trust scores, and avoiding mistakes
    """
    try:
        result = await process_user_query(
            query=chat_query.query,
            cohere_api_key=chat_query.cohere_api_key
        )
        return ChatResponse(**result)
    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Error processing query: {str(e)}"
        )


@app.get("/faq/", response_model=List[FAQResponse])
async def get_faq(category: Optional[str] = None):
    """
    Get frequently asked questions about SENETEL
    Can filter by category: platform, trust, rewards, referral, tasks, mistakes, onboarding, advanced, security
    """
    try:
        faq_data = get_platform_faq(category)
        return [FAQResponse(**faq) for faq in faq_data]
    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Error fetching FAQ: {str(e)}"
        )


@app.get("/faq/categories/")
async def get_faq_categories():
    """Get all available FAQ categories"""
    try:
        categories = get_knowledge_categories()
        return {"categories": categories}
    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Error fetching categories: {str(e)}"
        )

if __name__ == "__main__":
    uvicorn.run("main:app", host="127.0.0.1", port=8000, reload=True)
