# ⚙️ S.E.N.E.T.E.L — Backend

> Node.js + Express API server — authentication, social graph, rewards, anti-sybil engine, and real-time infrastructure.

---

## Tech Stack

| Tool | Purpose |
|---|---|
| Node.js v20 + Express.js | API server framework |
| TypeScript | End-to-end type safety |
| PostgreSQL + Prisma ORM | Primary database and type-safe queries |
| Redis | Caching, session store, leaderboard |
| Socket.io | Real-time notifications and live feed |
| SIWE + JWT | Sign-In with Ethereum authentication |
| graphology | Graph analytics for the Anti-Sybil engine |
| Pinata SDK | IPFS metadata upload for profiles and groups |
| Zod | Runtime request validation |

---

## Folder Structure

```
packages/backend/
├── src/
│   ├── api/
│   │   ├── auth/               # SIWE nonce generation, signature verify, JWT issue
│   │   ├── users/              # Profile CRUD, Social Passport metadata
│   │   ├── graph/              # Social connections, followers, referrals
│   │   ├── groups/             # Group creation, membership, governance
│   │   ├── rewards/            # Eligibility checks, claim processing
│   │   ├── quests/             # Quest listing, progress tracking, completion
│   │   ├── leaderboard/        # SNTL leaderboard endpoints
│   │   └── sdk/                # External dApp SDK endpoints
│   ├── trust/
│   │   ├── engine.ts           # Anti-Sybil core: graphology analysis pipeline
│   │   ├── signals.ts          # Invite velocity, loop detection, cluster analysis
│   │   ├── scorer.ts           # Trust Score formula computation
│   │   ├── fraud.ts            # Fraud flag evaluation and management
│   │   └── oracle-relay.ts     # Writes scores to TrustOracle.sol on-chain
│   ├── middleware/
│   │   ├── auth.ts             # JWT verification middleware
│   │   ├── rateLimit.ts        # Per-wallet rate limiting (100 req/min)
│   │   ├── validate.ts         # Zod schema validation middleware
│   │   └── errorHandler.ts     # Global error handler
│   ├── services/
│   │   ├── ipfs.ts             # Pinata upload and retrieval helpers
│   │   ├── cache.ts            # Redis get/set/invalidate wrappers
│   │   ├── blockchain.ts       # viem client, contract read helpers
│   │   └── notifications.ts    # Socket.io event emitters
│   ├── prisma/
│   │   └── schema.prisma       # Database schema
│   ├── lib/
│   │   ├── constants.ts        # Chain IDs, contract addresses, config
│   │   └── logger.ts           # Structured logging (pino)
│   ├── sockets/
│   │   └── index.ts            # Socket.io server setup and event handlers
│   └── index.ts                # App entry point
├── prisma/
│   └── migrations/             # Auto-generated Prisma migrations
├── .env.example
├── Dockerfile
├── tsconfig.json
└── package.json
```

---

## Database Schema (Overview)

```
User          — wallet address, username, IPFS avatar CID, bio, created_at
SocialEdge    — from_address, to_address, type (FRIEND/FOLLOW), created_at
TrustRecord   — wallet, score, velocity_penalty, cluster_risk, fraud_flagged, updated_at
Group         — id, name, owner, type (OPEN/CLOSED/TOKEN_GATED), treasury_address
GroupMember   — group_id, wallet, role (OWNER/ADMIN/MEMBER), joined_at
Quest         — id, title, type, reward_sntl, eligibility_threshold
QuestProgress — wallet, quest_id, status, completed_at
RewardClaim   — wallet, action, amount_sntl, tx_hash, claimed_at
```

Full schema lives in `prisma/schema.prisma`.

---

## Getting Started

### Prerequisites

- Node.js v20+
- pnpm v9+
- PostgreSQL 15+ running locally or via Docker
- Redis 7+ running locally or via Docker

### Quickstart with Docker

```bash
# From monorepo root — spins up Postgres + Redis
docker compose up -d postgres redis
```

### Installation

```bash
cd packages/backend
pnpm install
```

### Environment Variables

Copy `.env.example` to `.env`:

```env
DATABASE_URL=postgresql://postgres:password@localhost:5432/SENETEL
REDIS_URL=redis://localhost:6379
JWT_SECRET=your-secret-here
JWT_EXPIRES_IN=7d

RPC_URL=https://rpc-mumbai.maticvigil.com   # Or your preferred RPC
CHAIN_ID=80001

SOCIAL_PASSPORT_ADDRESS=
SOCIAL_GRAPH_ADDRESS=
REWARD_ENGINE_ADDRESS=
TRUST_ORACLE_ADDRESS=
ORACLE_RELAYER_PRIVATE_KEY=                 # Only for relayer service

PINATA_API_KEY=
PINATA_SECRET_KEY=

PORT=4000
```

> ⚠️ Never commit `.env`. The `ORACLE_RELAYER_PRIVATE_KEY` must be stored securely — use a secrets manager in production.

### Running Locally

```bash
pnpm db:migrate    # Run Prisma migrations
pnpm db:seed       # Seed development data
pnpm dev           # Start server with hot-reload at http://localhost:4000
pnpm build         # Compile TypeScript
pnpm start         # Run compiled build
pnpm lint          # ESLint
pnpm type-check    # TypeScript check
```

---

## API Overview

Base URL: `http://localhost:4000/api/v1`

All authenticated endpoints require the header:
```
Authorization: Bearer <jwt>
```

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| GET | `/auth/nonce` | No | Get SIWE nonce for a wallet |
| POST | `/auth/verify` | No | Verify SIWE signature, return JWT |
| GET | `/users/:address` | No | Get user profile |
| PUT | `/users/profile` | Yes | Update profile metadata |
| GET | `/graph/:address` | No | Get social connections |
| POST | `/graph/connect` | Yes | Send connection request |
| GET | `/groups` | No | List public groups |
| POST | `/groups` | Yes | Create a group |
| POST | `/groups/:id/join` | Yes | Join a group |
| GET | `/rewards/claimable/:address` | No | Get claimable SNTL |
| POST | `/rewards/claim` | Yes | Claim reward |
| GET | `/quests` | No | List active quests |
| GET | `/trust/:address` | No | Get trust score and fraud flag |
| GET | `/leaderboard` | No | Top wallets by SNTL earned |
| GET | `/sdk/check-eligibility` | API Key | SDK: check reward eligibility |
| GET | `/sdk/get-trust-score` | API Key | SDK: get trust score |
| POST | `/sdk/claim-reward` | API Key | SDK: trigger reward claim |

Full API spec: see `../docs/api-spec.md`.

---

## Anti-Sybil Engine

The trust engine lives in `src/trust/` and runs as a background job every 10 minutes.

**Pipeline:**
```
1. Fetch referral graph from The Graph subgraph
2. Load graph into graphology in-memory instance
3. Run signal detectors (velocity, loops, clusters)
4. Compute Trust Score per wallet
5. Evaluate fraud flag thresholds
6. Persist to TrustRecord table (Postgres)
7. Relay updated scores to TrustOracle.sol via oracle-relay.ts
```

To run the engine manually during development:
```bash
pnpm trust:run
```

---

## Contributing

1. Pick an issue labelled `backend` or `good-first-issue`.
2. Branch off `main`: `git checkout -b feat/your-feature-name`
3. Always add a Zod schema for new request bodies in `middleware/validate.ts`.
4. Never put business logic in route handlers — use service functions.
5. Run `pnpm lint` and `pnpm type-check` before opening a PR.
6. PRs require approval from the **Backend Lead** before merging.

---

## Resources

- [Prisma Docs](https://www.prisma.io/docs)
- [graphology Docs](https://graphology.github.io)
- [SIWE Spec](https://eips.ethereum.org/EIPS/eip-4361)
- [S.E.N.E.T.E.L PRD](../docs/PRD.md)