from sqlalchemy import Column, Integer, String, Float, Boolean, DateTime, Text, ForeignKey
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import relationship
from sqlalchemy.sql import func
from pydantic import BaseModel, Field
from typing import Optional, List
from datetime import datetime

Base = declarative_base()

# Database Models
class User(Base):
    __tablename__ = "users"
    
    id = Column(Integer, primary_key=True, index=True)
    wallet_address = Column(String(42), unique=True, index=True, nullable=False)
    username = Column(String(50), nullable=False)
    bio = Column(Text)
    avatar_cid = Column(String(100))  # IPFS CID for avatar
    reputation_score = Column(Float, default=0.0)
    created_at = Column(DateTime(timezone=True), server_default=func.now())
    updated_at = Column(DateTime(timezone=True), onupdate=func.now())
    
    # Relationships
    sent_edges = relationship("SocialEdge", foreign_keys="SocialEdge.from_address", back_populates="from_user")
    received_edges = relationship("SocialEdge", foreign_keys="SocialEdge.to_address", back_populates="to_user")
    trust_record = relationship("TrustRecord", back_populates="user", uselist=False)
    quest_progress = relationship("QuestProgress", back_populates="user")
    reward_claims = relationship("RewardClaim", back_populates="user")
    group_memberships = relationship("GroupMember", back_populates="user")

class SocialEdge(Base):
    __tablename__ = "social_edges"
    
    id = Column(Integer, primary_key=True, index=True)
    from_address = Column(String(42), ForeignKey("users.wallet_address"), nullable=False)
    to_address = Column(String(42), ForeignKey("users.wallet_address"), nullable=False)
    edge_type = Column(String(20), nullable=False)  # FRIEND, FOLLOW, REFERRED
    strength = Column(Float, default=1.0)
    created_at = Column(DateTime(timezone=True), server_default=func.now())
    
    # Relationships
    from_user = relationship("User", foreign_keys=[from_address], back_populates="sent_edges")
    to_user = relationship("User", foreign_keys=[to_address], back_populates="received_edges")

class TrustRecord(Base):
    __tablename__ = "trust_records"
    
    id = Column(Integer, primary_key=True, index=True)
    wallet = Column(String(42), ForeignKey("users.wallet_address"), unique=True, nullable=False)
    score = Column(Float, nullable=False, default=50.0)
    velocity_penalty = Column(Float, default=0.0)
    cluster_risk = Column(Float, default=0.0)
    fraud_flagged = Column(Boolean, default=False)
    last_updated = Column(DateTime(timezone=True), server_default=func.now(), onupdate=func.now())
    
    # Relationships
    user = relationship("User", back_populates="trust_record")

class Group(Base):
    __tablename__ = "groups"
    
    id = Column(Integer, primary_key=True, index=True)
    name = Column(String(100), nullable=False)
    description = Column(Text)
    owner = Column(String(42), ForeignKey("users.wallet_address"), nullable=False)
    group_type = Column(String(20), default="OPEN")  # OPEN, CLOSED, TOKEN_GATED
    member_count = Column(Integer, default=1)
    created_at = Column(DateTime(timezone=True), server_default=func.now())
    
    # Relationships
    members = relationship("GroupMember", back_populates="group")

class GroupMember(Base):
    __tablename__ = "group_members"
    
    id = Column(Integer, primary_key=True, index=True)
    group_id = Column(Integer, ForeignKey("groups.id"), nullable=False)
    wallet = Column(String(42), ForeignKey("users.wallet_address"), nullable=False)
    role = Column(String(20), default="MEMBER")  # OWNER, ADMIN, MEMBER
    joined_at = Column(DateTime(timezone=True), server_default=func.now())
    
    # Relationships
    group = relationship("Group", back_populates="members")
    user = relationship("User", back_populates="group_memberships")

class Quest(Base):
    __tablename__ = "quests"
    
    id = Column(Integer, primary_key=True, index=True)
    title = Column(String(200), nullable=False)
    description = Column(Text)
    quest_type = Column(String(50), nullable=False)  # SOCIAL, TRUST_BUILDING, COMMUNITY
    reward_sntl = Column(Float, default=5.0)
    eligibility_threshold = Column(Float, default=0.0)
    is_active = Column(Boolean, default=True)
    created_at = Column(DateTime(timezone=True), server_default=func.now())

class QuestProgress(Base):
    __tablename__ = "quest_progress"
    
    id = Column(Integer, primary_key=True, index=True)
    wallet = Column(String(42), ForeignKey("users.wallet_address"), nullable=False)
    quest_id = Column(Integer, ForeignKey("quests.id"), nullable=False)
    status = Column(String(20), default="PENDING")  # PENDING, IN_PROGRESS, COMPLETED
    progress_data = Column(Text)  # JSON string for progress details
    completed_at = Column(DateTime(timezone=True))
    
    # Relationships
    user = relationship("User", back_populates="quest_progress")

class RewardClaim(Base):
    __tablename__ = "reward_claims"
    
    id = Column(Integer, primary_key=True, index=True)
    wallet = Column(String(42), ForeignKey("users.wallet_address"), nullable=False)
    action = Column(String(50), nullable=False)  # QUEST_COMPLETION, REFERRAL, TRUST_BONUS
    amount_sntl = Column(Float, nullable=False)
    tx_hash = Column(String(100))
    claimed_at = Column(DateTime(timezone=True), server_default=func.now())
    
    # Relationships
    user = relationship("User", back_populates="reward_claims")

# Pydantic Models for API
class UserBase(BaseModel):
    wallet_address: str = Field(..., min_length=42, max_length=42)
    username: str = Field(..., min_length=3, max_length=50)
    bio: Optional[str] = None
    avatar_cid: Optional[str] = None

class UserCreate(UserBase):
    pass

class UserResponse(UserBase):
    id: int
    reputation_score: float
    created_at: datetime
    
    class Config:
        from_attributes = True

class SocialConnection(BaseModel):
    id: int
    from_address: str
    to_address: str
    edge_type: str
    strength: float
    created_at: datetime
    
    class Config:
        from_attributes = True

class TrustScore(BaseModel):
    id: int
    wallet: str
    score: float
    velocity_penalty: float
    cluster_risk: float
    fraud_flagged: bool
    last_updated: datetime
    
    class Config:
        from_attributes = True

class GroupBase(BaseModel):
    name: str = Field(..., min_length=3, max_length=100)
    description: Optional[str] = None
    group_type: str = Field(default="OPEN", pattern="^(OPEN|CLOSED|TOKEN_GATED)$")

class GroupCreate(GroupBase):
    pass

class GroupResponse(GroupBase):
    id: int
    owner: str
    member_count: int
    created_at: datetime
    
    class Config:
        from_attributes = True

class QuestResponse(BaseModel):
    id: int
    title: str
    description: str
    quest_type: str
    reward_sntl: float
    eligibility_threshold: float
    is_active: bool
    created_at: datetime
    
    class Config:
        from_attributes = True

class LeaderboardEntry(BaseModel):
    rank: int
    wallet_address: str
    username: str
    trust_score: float
    total_rewards: float
