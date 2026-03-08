# S.E.N.I.T.E.L
## Social Engine for Networked Identity, Trust & Engagement Layer

> **Product Requirements Document — v2.0**
> Full Infrastructure Clone of UXLink | Open for Community Review

---

| Field | Value |
|---|---|
| **Project Name** | S.E.N.I.T.E.L |
| **Type** | Open Source Community Project |
| **Inspired By** | UXLink — Web3 Social Relationship Protocol |
| **Version** | 2.0 — Consolidated Community PRD |
| **Primary Stack** | Next.js · Node.js · Solidity/Foundry · PostgreSQL · The Graph |
| **Authors** | S.E.N.I.T.E.L Core Contributors |
| **Contributors** | Open Source Community — Roles TBD |
| **Date** | March 2026 |
| **Status** | Pre-Development — PRD v2 Open for Community Review |

*senetel.xyz — open source, community owned*

---

## Table of Contents

1. [Executive Summary](#1-executive-summary)
2. [Product Overview](#2-product-overview)
3. [Core Feature Specifications](#3-core-feature-specifications)
4. [Optimised Technology Stack](#4-optimised-technology-stack)
5. [Smart Contract Architecture](#5-smart-contract-architecture)
6. [Team Structure](#6-team-structure)
7. [Development Roadmap](#7-development-roadmap)
8. [Non-Functional Requirements](#8-non-functional-requirements)
9. [Risk Analysis](#9-risk-analysis)
10. [Success Metrics & KPIs](#10-success-metrics--kpis)
11. [Future Enhancements](#11-future-enhancements)
12. [Glossary](#12-glossary)

---

## 1. Executive Summary

S.E.N.I.T.E.L (Social Engine for Networked Identity, Trust & Engagement Layer) is an open-source, full-infrastructure community clone of UXLink — a Web3 social relationship protocol enabling users to build, monetize, and govern decentralized social graphs. This v2.0 PRD supersedes the initial draft and incorporates key architectural additions from the community design review: an enhanced Anti-Sybil Trust Engine, an AI Growth Agent (RAG-powered), hardened reward eligibility gating, detailed SDK endpoint specifications, an end-to-end user journey, and a community team structure with role definitions.

### 1.1 Mission Statement

To build an open, community-driven, decentralized social infrastructure that empowers developers and users to own their social graph, monetize genuine relationships, and participate in a trust-based digital identity ecosystem — free from centralized control.

### 1.2 Problem Statement

Web3 onboarding and social platforms suffer from four compounding problems:

- **Centralized ownership of social graphs** — users have no sovereignty over their connections, data, or digital identity.
- **No monetization for genuine social capital** — valuable relationships and community contributions go unrewarded.
- **Fake accounts and airdrop farming** — sybil attacks undermine reward fairness across the entire ecosystem.
- **Siloed ecosystems** — social identity and trust scores cannot be ported across dApps or Web3 protocols.

S.E.N.I.T.E.L addresses all four with a trust-aware, on-chain social graph backed by an intelligent anti-sybil engine and AI-powered growth recommendations.

### 1.3 What Changed in v2.0

| Area | v1.0 | v2.0 |
|---|---|---|
| Trust Score Formula | Weighted % model (basic) | Revised formula: Base + Longevity − Velocity − Cluster Risk |
| Anti-Sybil Detection | Velocity limits only | Full engine: invite velocity, loop detection, cluster analysis |
| AI Layer | Not present | F-06: AI Growth Agent (RAG, modular microservice) |
| Reward Gating | Cooldowns only | Hard fraud-flag blocker added as eligibility gate |
| SDK Spec | Mentioned, undetailed | Six concrete endpoints fully specified |
| User Journey | Not present | Full 7-step end-to-end flow added |
| Tech Stack | MERN + Hardhat | Next.js + Node.js + Foundry + PostgreSQL/Prisma |
| Team Structure | Not present | Role definitions + work distribution matrix (assignments TBD) |

---

## 2. Product Overview

### 2.1 Infrastructure Layers

| Layer | Component | Function |
|---|---|---|
| Identity Layer | Social Passport (SBT) | Wallet-based identity & on-chain profile |
| Graph Layer | On-Chain Social Graph | Immutable, portable relationship ledger |
| Trust Layer | Anti-Sybil Trust Engine | Fraud detection & trust score computation |
| Engagement Layer | Token Reward Engine | Incentivise authentic social actions |
| AI Layer | AI Growth Agent (RAG) | Personalised growth & reward strategies |
| Group Layer | Community Infrastructure | Token-gated groups, DAOs, governance |
| Bridge Layer | Developer SDK | Third-party dApp social data integration |

### 2.2 End-to-End User Journey

| Step | Action | System Behaviour |
|---|---|---|
| 1 | Connect Wallet | User connects via RainbowKit. SIWE nonce generated, signature verified, JWT issued. |
| 2 | Join via Referral Link | Referral code validated on-chain. SocialGraph.sol records the referral edge. Referrer earns reward. |
| 3 | Mint Social Passport | SocialPassport.sol mints a Soulbound NFT. IPFS metadata pinned. Profile goes live. |
| 4 | Trust Engine Evaluates | Anti-Sybil engine analyses wallet age, invite velocity, referral cluster structure. Trust Score computed. |
| 5 | AI Agent Advises | RAG agent retrieves user graph metrics + policy docs. LLM generates personalised growth strategy. |
| 6 | Check Reward Eligibility | RewardEngine.sol evaluates: trust score threshold, verified invite count, no fraud flags. |
| 7 | Claim Reward | Eligible user claims SNTL tokens. On-chain transaction recorded. Leaderboard updated. |

---

## 3. Core Feature Specifications

### 3.1 F-01: Decentralized Identity & Social Passport

#### Functional Requirements

- **FR-01.1** Connect wallet via MetaMask, WalletConnect, Coinbase Wallet, or any EIP-1193-compliant provider.
- **FR-01.2** Auto-mint a Social Passport NFT (ERC-721 Soulbound) on first connection.
- **FR-01.3** Passport stores: username, avatar (IPFS), bio, trust score, group memberships, relationship count.
- **FR-01.4** Profile metadata stored on IPFS via Pinata with on-chain CID pointer.
- **FR-01.5** ENS resolution support for human-readable usernames.
- **FR-01.6** Cross-chain identity bridging for Polygon, BNB Chain, and Arbitrum.
- **FR-01.7** Privacy controls — users selectively expose or hide relationship data.

#### Non-Functional Requirements

- **NFR-01.1** Wallet connection completes in under 3 seconds on mainnet.
- **NFR-01.2** IPFS metadata retrieval has a 5-second timeout with graceful fallback to cached data.
- **NFR-01.3** Social Passport minting gas cost must not exceed 0.005 ETH.

---

### 3.2 F-02: On-Chain Social Graph

#### Functional Requirements

- **FR-02.1** Users send and accept connection requests on-chain (bidirectional relationship).
- **FR-02.2** Users follow other users (unidirectional relationship).
- **FR-02.3** Relationships stored as events on `SocialGraph.sol`.
- **FR-02.4** Social graph queryable via The Graph Protocol subgraph for efficient traversal.
- **FR-02.5** Users can export their full social graph as JSON/GraphQL payload.
- **FR-02.6** Relationship categories: Friend, Colleague, Collaborator, Mentor.
- **FR-02.7** Referral tree stored as an adjacency list — supports depth queries for fraud analysis.

---

### 3.3 F-03: Anti-Sybil Trust Engine ✦ Enhanced in v2.0

#### Overview

The Anti-Sybil Trust Engine is the core integrity layer of S.E.N.I.T.E.L. It analyses the on-chain social graph for fraudulent behaviour patterns and computes a Trust Score per wallet. This engine runs server-side using graphology (JS graph library) against data indexed by The Graph Protocol.

#### Detection Signals

- **Invite Velocity** — flags wallets generating more than N invites per hour (configurable threshold).
- **Circular Referral Loops** — detects cycles in the referral graph (A invites B, B invites A directly or indirectly).
- **Dense Invite Clusters** — identifies star-topology clusters (one wallet inviting many wallets with no outbound activity).
- **Account Age** — wallets under 30 days old receive a longevity penalty.
- **Cross-referral Activity** — checks whether invited wallets are genuinely active on-chain beyond S.E.N.I.T.E.L.

#### Trust Score Formula

```
Trust Score  =  Base Score  +  Longevity Bonus  −  Velocity Penalty  −  Cluster Risk
```

| Component | Range | Description |
|---|---|---|
| Base Score | 0 – 50 | Default score assigned at wallet registration |
| Longevity Bonus | 0 – 20 | +1 per 30 days of on-chain wallet age, capped at 20 |
| Velocity Penalty | 0 – 40 | −5 per invite above hourly threshold, max penalty 40 |
| Cluster Risk | 0 – 30 | Graph density score: 0 = organic, 30 = highly suspicious |

#### Fraud Flag System

A hard fraud flag is set on a wallet if any of the following thresholds are breached:

- Trust Score drops below 15 (critical threshold).
- Circular referral loop detected involving the wallet.
- Invite velocity exceeds 3× the configured hourly limit.

Flagged wallets are immediately ineligible for all reward claims until manual review or automated cooldown expires.

---

### 3.4 F-04: Token Reward Engine

#### Reward Events & Allocation

| Action | Base Reward | Daily Cap | Requires |
|---|---|---|---|
| Daily login | 5 SNTL | 5 SNTL | TS ≥ 20 |
| New connection formed | 20 SNTL | 100 SNTL | TS ≥ 30 |
| Join or create a group | 15 SNTL | 30 SNTL | TS ≥ 25 |
| Referral registration | 50 SNTL | 200 SNTL | TS ≥ 40 |
| Complete social quest | 25–100 SNTL | Unlimited | TS ≥ 35 |
| 7-day login streak | 75 SNTL | 75 SNTL | TS ≥ 20 |

#### Reward Eligibility Gates ✦ Enhanced in v2.0

All reward claims must pass **all three gates** before `RewardEngine.sol` processes the transaction:

- **Gate 1 — Minimum Trust Score:** wallet trust score must meet the action-specific threshold.
- **Gate 2 — Verified Invite Count:** at least 1 verified, non-fraudulent referral connection for any referral-based reward.
- **Gate 3 — No Active Fraud Flags:** wallet must have zero active fraud flags at time of claim. Any flagged wallet is hard-blocked.

---

### 3.5 F-05: Group & Community Infrastructure

- **FR-05.1** Create public, private, or token-gated groups with a single transaction.
- **FR-05.2** Group types: Open (anyone), Closed (invite only), Token-Gated (requires holding SNTL or custom token).
- **FR-05.3** Each group has an on-chain treasury (multi-sig) for fund collection and distribution.
- **FR-05.4** On-chain governance via proposal and voting (1 member = 1 vote or token-weighted).
- **FR-05.5** Group roles: Owner, Admin, Moderator, Member with configurable permission matrix.
- **FR-05.6** Group analytics dashboard: member count, engagement rate, treasury balance, growth over time.
- **FR-05.7** Groups can issue membership NFT badges to members.

---

### 3.6 F-06: AI Growth Agent ✦ New in v2.0

#### Overview

The AI Growth Agent is a RAG-powered assistant that provides users with personalised, data-aware strategies to improve their Trust Score, increase reward earnings, and grow their social graph. It is implemented as a **standalone microservice** — optional and modular, not a hard dependency of the core platform.

#### Architecture

- **Knowledge Base:** platform policy documents, Trust Score rules, quest eligibility criteria, reward policies.
- **User Context:** real-time graph metrics retrieved from The Graph subgraph (connection count, cluster risk, invite velocity, trust score history).
- **LLM Layer:** a hosted LLM generates personalised recommendations using the retrieved context.
- **Vector Store:** policy documents embedded and stored in pgvector for efficient semantic retrieval.

#### Example Interactions

| User Query | AI Agent Output |
|---|---|
| How can I increase my rewards? | Personalised action plan based on current TS, invite count, and incomplete quests. |
| Why is my trust score low? | Specific signals flagged: velocity, cluster risk, wallet age — with remediation steps. |
| Which quests should I complete first? | Ranked quest list by SNTL yield relative to current eligibility gaps. |
| Am I at risk of being flagged? | Risk warning with current fraud signal readings and how to resolve them. |

#### Non-Functional Requirements

- **NFR-06.1** AI agent deployed as an independent microservice — platform functions fully without it.
- **NFR-06.2** Response latency target: P90 under 4 seconds.
- **NFR-06.3** No user PII or wallet private keys ever sent to the LLM.

---

### 3.7 F-07: Social Quest System

- **Onboarding Quests** — Complete profile, make first connection, join first group.
- **Social Quests** — Refer 5 users, build a group of 10+ members, maintain 7-day login streak.
- **Partner Quests** — Promoted by dApp partners (mint NFT on partner platform, swap on a DEX, etc.).
- **Seasonal Quests** — Time-limited community events with bonus reward pools.

---

### 3.8 F-08: Developer SDK ✦ Fully Detailed in v2.0

#### Overview

The Developer SDK allows external dApps to integrate S.E.N.I.T.E.L's social graph, trust verification, and reward mechanics. Published as an NPM package: `@senetel/sdk`.

#### Core SDK Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/check-eligibility` | Returns whether a wallet is eligible for a given reward action. |
| GET | `/get-trust-score` | Returns the current trust score and fraud flag status for a wallet. |
| POST | `/claim-reward` | Triggers a reward claim for an eligible wallet (calls RewardEngine.sol). |
| GET | `/get-social-graph` | Returns the connection graph for a given wallet address. |
| POST | `/register-referral` | Records a referral relationship between two wallets on-chain. |
| GET | `/get-group/:id` | Returns group details, member list, and treasury balance. |

---

## 4. Optimised Technology Stack

The stack selection prioritises contributor accessibility, production-grade tooling, and Web3-native best practices. This is the proposed stack open for community ratification.

| Layer | Technology | Rationale |
|---|---|---|
| Frontend | Next.js 14 (App Router) + TypeScript | SSR for profiles/SEO, familiar to React devs, strong ecosystem |
| State / Data | TanStack Query + Zustand | Server-state sync + minimal client-state management |
| Styling | Tailwind CSS + shadcn/ui | Fast UI, accessible components, contributor-friendly |
| Wallet UX | RainbowKit + wagmi v2 | Best-in-class multi-wallet connect, hooks-based |
| Contract Interact | viem + ethers.js | Type-safe, modern contract interaction layer |
| Backend API | Node.js + Express.js + TypeScript | Consistent language with frontend, widely known |
| Auth | SIWE + JWT | Sign-In with Ethereum — industry standard, no passwords |
| Database | PostgreSQL + Prisma ORM | Relational structure suits social graph data; type-safe queries |
| Cache / Realtime | Redis + Socket.io | Feed caching, leaderboard, live notifications |
| Smart Contracts | Solidity + Foundry | Foundry: faster tests, fuzz testing, industry standard |
| Graph Indexing | The Graph Protocol | Decentralised, efficient on-chain data queries |
| Decentralised Store | IPFS via Pinata | Profile metadata, group assets — content-addressed |
| Graph Analytics | graphology (JS) | In-process graph analysis for anti-sybil engine — no Python dependency |
| AI Microservice | Node.js + LangChain.js + pgvector | RAG agent; pgvector keeps vector store inside Postgres |
| DevOps | Docker + GitHub Actions + Railway/Fly.io | CI/CD, containerised, easy contributor onboarding |
| Monorepo | Turborepo + pnpm workspaces | Fast builds, shared types, clean package boundaries |

### 4.1 Why These Changes from v1.0

- **Next.js replaces plain React** — server components and SSR matter for profile SEO and initial load speed.
- **Foundry replaces Hardhat** — faster test suite, better fuzz testing, increasingly the industry default.
- **PostgreSQL + Prisma replaces MongoDB** — relational structure is a better fit for social graph off-chain data.
- **graphology replaces NetworkX** — eliminates the Python dependency entirely; equivalent graph analysis in JS.
- **pgvector replaces ChromaDB** — keeps the vector store inside Postgres, fewer infra dependencies for contributors.
- **Turborepo added** — essential for a monorepo with 5+ packages; dramatically improves contributor build times.

---

## 5. Smart Contract Architecture

All contracts are written in Solidity, tested with Foundry, and follow the UUPS upgradeable proxy pattern. Post-genesis, ownership transfers to the community DAO multi-sig (3-of-5).

| Contract | Standard | Core Functions |
|---|---|---|
| `SocialPassport.sol` | ERC-721 SBT | `mint()`, `updateMetadata()`, `getPassport()`, `revokePassport()` |
| `SocialGraph.sol` | Custom | `connect()`, `disconnect()`, `follow()`, `unfollow()`, `recordReferral()`, `getRelationships()` |
| `SNTLToken.sol` | ERC-20 | `mint()`, `burn()`, `transfer()`, `approve()`, `stake()` |
| `RewardEngine.sol` | Custom | `claimReward()`, `checkEligibility()`, `setRewardPolicy()`, `getFraudFlag()`, `setFraudFlag()` |
| `TrustOracle.sol` | Custom | `submitTrustScore()`, `getTrustScore()`, `setFraudFlag()`, `getFraudHistory()`, `overrideFlag()` |
| `GroupRegistry.sol` | Custom | `createGroup()`, `joinGroup()`, `leaveGroup()`, `vote()`, `executeProposal()`, `isTokenGated()` |

> **Note:** `TrustOracle.sol` is new in v2.0. The off-chain Anti-Sybil engine writes computed trust scores and fraud flags to this contract via a privileged relayer — keeping graph analytics off-chain (efficient) while anchoring trust state on-chain (verifiable).

---

## 6. Team Structure — Roles Open for Community Assignment

S.E.N.I.T.E.L uses a three-tier community model: a Core Team with full domain ownership, Module Contributors who pick up scoped issues, and Advisors who provide architectural guidance. The roles below are defined but **unassigned** — community members are invited to claim ownership of domains that match their skills. Role assignments will be finalised in the first community call.

### 6.1 Core Team Roles

| Role | Primary Responsibilities | Domain (Monorepo Path) |
|---|---|---|
| Project Lead | Vision, roadmap, cross-domain PR reviews, community management, milestone tracking | `/` (root) — final merge authority |
| Smart Contract Lead | Solidity architecture, Foundry test coverage, internal audit, TrustOracle design | `packages/contracts/` |
| Frontend Lead | Next.js app, component system, wallet UX, RainbowKit integration | `packages/frontend/` |
| Backend Lead | API design, PostgreSQL schema, auth (SIWE+JWT), Redis, Socket.io | `packages/backend/` |
| Anti-Sybil / Graph Lead | graphology engine, fraud detection algorithms, TrustOracle relayer service | `packages/backend/src/trust/` |
| The Graph / Indexing Lead | Subgraph development, schema, query optimisation, on-chain data pipelines | `packages/subgraph/` |
| AI Agent Lead | RAG microservice, LangChain.js pipeline, pgvector schema, LLM prompt engineering | `packages/ai-agent/` |
| DevOps / Infra Lead | CI/CD (GitHub Actions), Docker, Railway/Fly.io deployments, monitoring | `.github/` + `docker/` |
| Community & Docs Lead | README, contributor docs, Discord management, onboarding new devs, issue triage | `docs/` |

### 6.2 Work Distribution Matrix (Assignments Pending)

The matrix below maps each major feature to its intended primary owner and supporting roles. **P = Primary Owner, S = Supporting Contributor.** All assignments are pending community discussion — this matrix is a proposed starting point.

| Feature / Module | Contract | Frontend | Backend | Anti-Sybil | Subgraph | AI Agent | DevOps | Docs |
|---|:---:|:---:|:---:|:---:|:---:|:---:|:---:|:---:|
| F-01 Social Passport | P | S | S | — | S | — | — | S |
| F-02 Social Graph | P | S | S | S | P | — | — | — |
| F-03 Anti-Sybil Engine | S | — | S | P | S | — | — | S |
| F-04 Reward Engine | P | S | S | S | — | — | — | — |
| F-05 Groups & DAOs | P | S | S | — | S | — | — | — |
| F-06 AI Growth Agent | — | S | — | — | S | P | — | S |
| F-07 Quest System | S | S | P | — | — | — | — | — |
| F-08 Developer SDK | — | — | P | — | S | — | — | S |
| SIWE Auth & JWT | — | S | P | — | — | — | — | — |
| CI/CD & Docker | — | — | — | — | — | — | P | S |
| Docs Site | — | — | — | — | — | — | — | P |

### 6.3 Suggested Onboarding Order

The project does not need a full team before writing code. Here is the suggested role onboarding sequence, open for community discussion:

| Month | Add Role | Why Now |
|---|---|---|
| Month 1 | Project Lead + Smart Contract Lead + Frontend Lead | Minimum viable team. Ship wallet auth, Social Passport, and basic profile UI. |
| Month 2 | + Backend Lead + The Graph Lead | Social graph APIs and subgraph needed for Month 2 milestones. |
| Month 3 | + Anti-Sybil / Graph Lead | Trust engine work begins in Phase 2. Needs dedicated ownership. |
| Month 4 | + DevOps Lead | Staging environment, CI/CD, and testnet deployment become critical. |
| Month 5 | + AI Agent Lead | RAG microservice is Phase 3 work — bring in after core infra is stable. |
| Month 5 | + Community & Docs Lead | Prepare for open-source launch — contributor docs, Discord, issue templates. |

### 6.4 Module Contributors

Beyond the Core Team, S.E.N.I.T.E.L welcomes part-time contributors from the broader developer community. They pick up labelled GitHub issues without a full-time commitment.

- `good-first-issue` — scoped tasks under 4 hours; ideal for new contributors.
- `help-wanted` — medium complexity tasks requiring domain knowledge.
- `bounty` — issues tagged with an SNTL reward for completion and merge.
- Target: 10–20 module contributors active across the project lifecycle.
- All PRs in Core Team domains require approval from the respective domain lead before merging.

### 6.5 Advisors

- 1 advisor with deployed smart contract production experience (mainnet, audited contracts).
- 1 advisor with Web3 product/growth experience (token launch, community building).
- Advisors do not write code — they review architecture decisions and flag expensive mistakes before they are built.
- Compensated in SNTL tokens from the protocol advisory allocation.

---

## 7. Development Roadmap

### Phase 1 — Foundation (Months 1–2)

- Monorepo setup with Turborepo + pnpm workspaces.
- CI/CD pipeline via GitHub Actions. Docker compose for local dev.
- `SocialPassport.sol` + `SNTLToken.sol` — develop, unit test with Foundry, deploy to Sepolia testnet.
- Backend: SIWE authentication, JWT issuance, PostgreSQL schema (users, profiles, sessions).
- Frontend: wallet connection UI (RainbowKit), profile page, basic feed.
- IPFS integration via Pinata for metadata upload.

### Phase 2 — Social Graph & Trust (Months 3–4)

- `SocialGraph.sol` + `TrustOracle.sol` deployed to testnet.
- The Graph subgraph for relationship indexing.
- Anti-Sybil engine: graphology-based invite velocity, loop detection, cluster analysis.
- Trust Score computation pipeline + TrustOracle relayer service.
- Frontend: connection management UI, trust score dashboard, group listing and creation.
- Real-time notifications via Socket.io.

### Phase 3 — Rewards, Quests & AI Agent (Month 5)

- `RewardEngine.sol` deployed with three-gate eligibility system.
- Quest system: backend engine, frontend progress tracking, reward claiming.
- SNTL token dashboard: balance, history, staking.
- AI Growth Agent microservice: LangChain.js + pgvector RAG pipeline.
- AI agent frontend: chat UI embedded in profile dashboard.

### Phase 4 — Ecosystem, SDK & Launch (Month 6)

- Developer SDK (`@senetel/sdk` NPM package) with all 6 core endpoints.
- Partner quest campaign infrastructure.
- Security audit by third-party firm. Bug bounty program launch.
- Comprehensive integration and load testing (10,000 concurrent WebSocket target).
- Mainnet deployment on Polygon.
- Documentation site (docs.senetel.xyz) via Docusaurus.
- Community launch — GitHub, Discord, Twitter/X.

### Roadmap Summary

| | Phase 1 | Phase 2 | Phase 3 | Phase 4 |
|---|---|---|---|---|
| **Focus** | Foundation | Graph & Trust | Rewards & AI | Ecosystem & Launch |
| **Timeline** | Months 1–2 | Months 3–4 | Month 5 | Month 6 |

---

## 8. Non-Functional Requirements

### 8.1 Performance

- API response time: P95 under 300ms for all non-blockchain endpoints.
- Frontend Time to Interactive: under 3 seconds on 4G network.
- Smart contract gas optimisation: all transactions under 150,000 gas units.
- The Graph queries: under 500ms for social graph traversals up to depth 3.
- AI Growth Agent: P90 response time under 4 seconds.
- System must handle 10,000 concurrent WebSocket connections.

### 8.2 Security

- All smart contracts audited by a reputable Web3 security firm before mainnet.
- SIWE authentication with nonce-based replay attack prevention.
- Input validation and sanitisation on all API endpoints.
- Rate limiting: 100 requests/minute per wallet address.
- TrustOracle relayer uses a dedicated privileged key stored in a hardware-secured environment.
- Multi-sig (3/5) required for all contract owner actions post-launch.
- No private keys stored server-side — all signing done client-side.
- No user PII or wallet keys sent to the AI LLM provider.

### 8.3 Scalability

- Backend horizontally scalable via Docker + container orchestration.
- PostgreSQL with read replicas for high-read workloads.
- Redis cluster for distributed caching and session management.
- Polygon chosen as primary chain for low gas fees and high throughput.
- AI microservice independently scalable — spun up/down without affecting core platform.

---

## 9. Risk Analysis

| Risk | Severity | Mitigation |
|---|---|---|
| Smart contract vulnerabilities | 🔴 Critical | Third-party audit; Foundry fuzz testing; bug bounty program. |
| Sybil attacks on reward system | 🟠 High | Three-gate eligibility; fraud flag hard-block; graphology cluster analysis. |
| Trust Oracle relayer compromise | 🟠 High | Privileged key in HSM; multi-sig override; on-chain dispute mechanism. |
| AI agent data leakage | 🟠 High | No PII to LLM; only aggregated graph metrics in prompt context. |
| Regulatory uncertainty (tokens) | 🟠 High | SNTL as utility-only; legal opinion pre-launch; no ICO. |
| Low initial user adoption | 🟡 Medium | Partner integrations at launch; referral incentives; ecosystem grants. |
| Gas price volatility | 🟡 Medium | Primary on Polygon L2; meta-transaction support for gasless onboarding. |
| Key contributor burnout | 🟡 Medium | Modular architecture; SNTL bounties; clear contribution docs; mentorship. |

---

## 10. Success Metrics & KPIs

### 10.1 Launch Phase (Months 1–3 Post-Launch)

- 1,000+ registered wallet addresses.
- 500+ active Social Passport NFTs minted.
- 50+ community groups created.
- 10+ dApp partner integrations via SDK.
- GitHub: 200+ stars, 50+ forks, 20+ external contributors.

### 10.2 Growth Phase (Months 4–12 Post-Launch)

- 10,000+ unique wallet addresses.
- 100,000+ on-chain relationship events recorded.
- DAO governance active with first community proposal passed.
- SNTL distributed to 5,000+ unique wallets.
- Average Trust Score across active users ≥ 45 (healthy ecosystem signal).

### 10.3 Engagement Metrics

- Daily Active Wallets: target 15% of registered users.
- Average connections per user: target 12+ within 90 days.
- Quest completion rate: 40% of active users complete 3+ quests/month.
- AI Growth Agent: 30%+ of active users interact with agent at least once per week.
- Fraud flag rate: target under 3% of all registered wallets at any given time.

---

## 11. Future Enhancements (Post v1 Launch)

The following are explicitly out of scope for v1 but are prioritised for the community roadmap post-launch:

- **ML-based Sybil detection** — replace rule-based graphology engine with a trained GNN (Graph Neural Network) model.
- **Privacy-preserving identity verification** — ZK-proof based credential system so users prove attributes without revealing wallet history.
- **Cross-chain reputation identity** — unified trust score portable across Ethereum, Polygon, Arbitrum, BNB Chain.
- **Advanced analytics dashboards** — contributor and DAO-facing analytics on social graph health, reward distribution, and fraud trends.
- **Mobile app** — React Native wrapper with native wallet deep-linking support.
- **Real-time fraud alerting** — push notifications when a wallet's trust score drops below a user-defined threshold.

---

## 12. Glossary

| Term | Definition |
|---|---|
| DID | Decentralized Identifier — globally unique, self-sovereign identifier |
| SIWE | Sign-In With Ethereum — standard for wallet-based authentication |
| Soulbound NFT | Non-transferable NFT permanently tied to a wallet address |
| Social Graph | A map of social entities (users) and their relationships (edges) |
| The Graph | Decentralised indexing protocol for querying blockchain data |
| SocialFi | The intersection of social networking and decentralised finance |
| UUPS Proxy | Upgradeable smart contract pattern (Universal Upgradeable Proxy Standard) |
| Trust Score | Wallet trustworthiness metric: Base + Longevity − Velocity − Cluster Risk |
| Fraud Flag | Hard block placed on a wallet that has breached anti-sybil thresholds |
| RAG | Retrieval-Augmented Generation — AI technique combining vector search + LLM generation |
| graphology | Open-source JavaScript graph library used for the anti-sybil analysis engine |
| pgvector | PostgreSQL extension for vector similarity search — used in the AI agent knowledge base |
| Foundry | Rust-based Solidity development framework with fast fuzz-testing capabilities |
| Turborepo | High-performance build system for JavaScript/TypeScript monorepos |

---

*S.E.N.I.T.E.L — Building Open Social Infrastructure for Web3*
*Community Project | v2.0 — March 2026 | senetel.xyz*
