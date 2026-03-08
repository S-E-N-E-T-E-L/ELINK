# 🖥️ S.E.N.E.T.E.L — Frontend

> Next.js 14 dApp interface for the S.E.N.E.T.E.L decentralized social protocol.

---

## Tech Stack

| Tool | Purpose |
|---|---|
| Next.js 14 (App Router) | Framework — SSR, routing, server components |
| TypeScript | Type safety across the entire frontend |
| Tailwind CSS + shadcn/ui | Styling and component library |
| RainbowKit + wagmi v2 | Wallet connection and management |
| viem | Type-safe Ethereum interactions |
| TanStack Query | Server-state management and caching |
| Zustand | Lightweight client-side state |
| Socket.io Client | Real-time notifications and feed updates |

---

## Folder Structure

```
packages/frontend/
├── app/                        # Next.js App Router
│   ├── (auth)/                 # Wallet auth flow pages
│   ├── profile/[address]/      # User profile pages
│   ├── groups/                 # Group listing and detail pages
│   ├── quests/                 # Quest system UI
│   ├── leaderboard/            # SNTL leaderboard
│   └── layout.tsx              # Root layout with providers
├── components/
│   ├── ui/                     # shadcn/ui base components
│   ├── wallet/                 # RainbowKit wrappers, connect button
│   ├── profile/                # Social Passport, trust score card
│   ├── graph/                  # Social graph visualisation
│   ├── groups/                 # Group cards, creation modal
│   ├── quests/                 # Quest cards, progress bar
│   └── ai-agent/               # AI Growth Agent chat widget
├── hooks/
│   ├── useWallet.ts            # Wallet state and address helpers
│   ├── useTrustScore.ts        # Fetch and subscribe to trust score
│   ├── useSocialGraph.ts       # Connection and follower queries
│   └── useRewards.ts           # Claimable SNTL and claim actions
├── lib/
│   ├── wagmi.ts                # wagmi config and chain setup
│   ├── contracts.ts            # Contract ABIs and addresses
│   ├── api.ts                  # Axios instance with JWT interceptor
│   └── utils.ts                # Shared utility functions
├── providers/
│   └── AppProviders.tsx        # Wraps wagmi, RainbowKit, TanStack Query
├── public/                     # Static assets
├── .env.example                # Environment variable template
├── next.config.ts
├── tailwind.config.ts
└── tsconfig.json
```

---

## Getting Started

### Prerequisites

- Node.js v20+
- pnpm v9+
- A browser wallet (MetaMask, Rabby, etc.)

### Installation

```bash
# From the monorepo root
pnpm install

# Or from this package directly
cd packages/frontend
pnpm install
```

### Environment Variables

Copy `.env.example` to `.env.local` and fill in the values:

```env
NEXT_PUBLIC_WALLETCONNECT_PROJECT_ID=   # Get from cloud.walletconnect.com
NEXT_PUBLIC_API_URL=http://localhost:4000
NEXT_PUBLIC_CHAIN_ID=80001              # Polygon Mumbai testnet
NEXT_PUBLIC_SOCIAL_PASSPORT_ADDRESS=   # Deployed contract address
NEXT_PUBLIC_SOCIAL_GRAPH_ADDRESS=
NEXT_PUBLIC_REWARD_ENGINE_ADDRESS=
NEXT_PUBLIC_SNTL_TOKEN_ADDRESS=
```

### Running Locally

```bash
pnpm dev         # Start dev server at http://localhost:3000
pnpm build       # Production build
pnpm lint        # ESLint
pnpm type-check  # TypeScript check
```

---

## Key Conventions

- **No `pages/` directory** — this project uses the Next.js App Router exclusively.
- **Server Components by default** — only add `"use client"` when you need browser APIs, wallet hooks, or interactivity.
- **Contract reads via wagmi** — use `useReadContract` for on-chain reads; never call RPC directly from components.
- **API calls via TanStack Query** — wrap all backend API calls in `useQuery` / `useMutation` hooks inside `hooks/`.
- **No inline styles** — use Tailwind utility classes only.
- **shadcn/ui for all base components** — do not create custom buttons, inputs, or modals from scratch.

---

## Wallet Authentication Flow

```
User clicks "Connect Wallet"
  → RainbowKit modal opens
  → User selects wallet and connects
  → Frontend requests nonce from backend (GET /api/v1/auth/nonce)
  → User signs SIWE message with wallet
  → Frontend sends signature to backend (POST /api/v1/auth/verify)
  → Backend returns JWT
  → JWT stored in memory (NOT localStorage)
  → TanStack Query refetches authenticated endpoints
```

---

## Contributing

1. Pick an issue labelled `frontend` or `good-first-issue` from the GitHub board.
2. Branch off `main`: `git checkout -b feat/your-feature-name`
3. Run `pnpm lint` and `pnpm type-check` before opening a PR.
4. PRs require approval from the **Frontend Lead** before merging.
5. Keep components small and composable — if a file exceeds 200 lines, split it.

---

## Resources

- [Next.js App Router Docs](https://nextjs.org/docs/app)
- [wagmi v2 Docs](https://wagmi.sh)
- [RainbowKit Docs](https://www.rainbowkit.com/docs)
- [shadcn/ui Docs](https://ui.shadcn.com)
- [S.E.N.E.T.E.L PRD](../docs/PRD.md)