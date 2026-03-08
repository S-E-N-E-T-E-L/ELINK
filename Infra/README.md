# 🏗️ S.E.N.E.T.E.L — Infra

> Docker, CI/CD, deployment, and environment configuration for the S.E.N.E.T.E.L platform.

---

## Overview

This folder contains everything needed to build, run, and deploy S.E.N.E.T.E.L across local development, staging, and production environments. The stack uses Docker for containerisation, GitHub Actions for CI/CD, and Railway/Fly.io for cloud hosting.

---

## Folder Structure

```
infra/
├── docker/
│   ├── frontend.Dockerfile     # Production Next.js image
│   ├── backend.Dockerfile      # Production Node.js/Express image
│   └── ai-agent.Dockerfile     # AI microservice image
├── compose/
│   ├── docker-compose.dev.yml  # Local development (Postgres + Redis + services)
│   ├── docker-compose.test.yml # Integration test environment
│   └── docker-compose.prod.yml # Production compose (reference only)
├── nginx/
│   └── nginx.conf              # Reverse proxy config (prod)
├── scripts/
│   ├── deploy.sh               # Manual deployment trigger script
│   ├── db-migrate.sh           # Run Prisma migrations in CI
│   ├── seed.sh                 # Seed development/staging database
│   └── health-check.sh         # Post-deploy health check
├── monitoring/
│   ├── prometheus.yml          # Metrics scraping config
│   └── grafana/
│       └── dashboard.json      # S.E.N.E.T.E.L Grafana dashboard
└── .github/
    └── workflows/
        ├── ci.yml              # PR checks: lint, type-check, test
        ├── deploy-staging.yml  # Auto-deploy to staging on merge to main
        └── deploy-prod.yml     # Manual trigger deploy to production
```

---

## Local Development

The fastest way to get the full stack running locally:

### Prerequisites

- Docker Desktop (v4.20+)
- pnpm v9+
- Node.js v20+

### Start Everything

```bash
# From the monorepo root
cp .env.example .env          # Fill in your values
docker compose -f infra/compose/docker-compose.dev.yml up -d
pnpm install
pnpm db:migrate
pnpm dev                      # Starts all packages in parallel via Turborepo
```

This starts:
- **PostgreSQL** on `localhost:5432`
- **Redis** on `localhost:6379`
- **Backend API** on `localhost:4000`
- **Frontend** on `localhost:3000`
- **AI Agent** on `localhost:5000` (optional — set `AI_AGENT_ENABLED=false` to skip)

### Stop Everything

```bash
docker compose -f infra/compose/docker-compose.dev.yml down
```

### Reset Database

```bash
docker compose -f infra/compose/docker-compose.dev.yml down -v   # Drops volumes
docker compose -f infra/compose/docker-compose.dev.yml up -d
pnpm db:migrate
pnpm db:seed
```

---

## Environment Files

| File | Purpose |
|---|---|
| `.env.example` | Template — commit this, never `.env` |
| `.env` | Local dev secrets — gitignored |
| `.env.staging` | Staging values — managed via GitHub Secrets |
| `.env.production` | Production values — managed via GitHub Secrets |

**Required variables across all environments:**

```env
# Database
DATABASE_URL=

# Cache
REDIS_URL=

# Auth
JWT_SECRET=
JWT_EXPIRES_IN=7d

# Blockchain
RPC_URL=
CHAIN_ID=
ORACLE_RELAYER_PRIVATE_KEY=

# Contract Addresses
SOCIAL_PASSPORT_ADDRESS=
SOCIAL_GRAPH_ADDRESS=
REWARD_ENGINE_ADDRESS=
TRUST_ORACLE_ADDRESS=
SNTL_TOKEN_ADDRESS=

# Storage
PINATA_API_KEY=
PINATA_SECRET_KEY=

# AI Agent (optional)
AI_AGENT_ENABLED=true
AI_AGENT_URL=http://localhost:5000
OPENAI_API_KEY=

# WalletConnect
NEXT_PUBLIC_WALLETCONNECT_PROJECT_ID=
```

> ⚠️ `ORACLE_RELAYER_PRIVATE_KEY` must never be in `.env.example`. Use a secrets manager (Railway secrets, Fly.io secrets, or GitHub Secrets) for all production keys.

---

## CI/CD Pipelines

### `ci.yml` — Runs on every PR

```
1. Install dependencies (pnpm install --frozen-lockfile)
2. Type-check all packages (tsc --noEmit)
3. Lint all packages (eslint)
4. Run unit tests (vitest)
5. Run integration tests against docker-compose.test.yml
6. Build all packages (turbo build)
```

PRs cannot be merged unless all CI checks pass.

### `deploy-staging.yml` — Runs on merge to `main`

```
1. Run full CI suite
2. Build Docker images and push to GitHub Container Registry
3. Run Prisma migrations on staging database
4. Deploy to Railway (staging environment)
5. Run health-check.sh against staging URLs
6. Post deployment summary to Discord webhook
```

### `deploy-prod.yml` — Manual trigger only

```
1. Requires approval from at least one maintainer
2. Builds images from the tagged release commit
3. Runs migrations on production database
4. Deploys to Railway (production environment)
5. Runs health-check.sh against production URLs
6. Posts deployment summary to Discord webhook
```

---

## Deployment Targets

| Environment | Platform | URL |
|---|---|---|
| Local | Docker Compose | localhost |
| Staging | Railway | staging.SENETEL.xyz |
| Production | Railway / Fly.io | SENETEL.xyz |

---

## Health Checks

Each service exposes a health endpoint:

| Service | Endpoint |
|---|---|
| Backend API | `GET /health` |
| AI Agent | `GET /health` |
| Frontend | `GET /api/health` |

`scripts/health-check.sh` polls all three after every deployment and fails the pipeline if any returns non-200.

---

## Monitoring

Prometheus scrapes metrics from the backend API every 15 seconds. The Grafana dashboard (`monitoring/grafana/dashboard.json`) provides:

- API request rate and P95 latency
- Active WebSocket connections
- Trust engine job duration
- Database connection pool usage
- Redis hit/miss rate

To run monitoring locally:

```bash
docker compose -f infra/compose/docker-compose.dev.yml --profile monitoring up -d
# Grafana: http://localhost:3001 (admin/admin)
# Prometheus: http://localhost:9090
```

---

## Contributing

1. Pick an issue labelled `infra` or `devops`.
2. Test all Docker changes locally before opening a PR — `docker compose build` should complete without errors.
3. Never hardcode secrets in Dockerfiles or compose files — use environment variable references only.
4. All CI workflow changes must be reviewed by the **DevOps Lead**.
5. Breaking changes to `docker-compose.dev.yml` must be announced in Discord `#dev-infra` before merging.

---

## Resources

- [Docker Compose Docs](https://docs.docker.com/compose/)
- [GitHub Actions Docs](https://docs.github.com/en/actions)
- [Railway Docs](https://docs.railway.app)
- [Turborepo Docs](https://turbo.build/repo/docs)
- [S.E.N.E.T.E.L PRD](../docs/PRD.md)