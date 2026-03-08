# 📚 S.E.N.E.T.E.L — Docs

> Project documentation — PRD, architecture, API spec, contribution guides, and community resources.

---

## Overview

This folder is the single source of truth for all S.E.N.E.T.E.L documentation. It is published as a Docusaurus site at [docs.senetel.xyz](https://docs.senetel.xyz). Every file here is a Markdown document — contributions are welcome from anyone in the community.

---

## Folder Structure

```
docs/
├── PRD.md                          # Product Requirements Document (canonical)
├── CONTRIBUTING.md                 # How to contribute to S.E.N.E.T.E.L
├── CODE_OF_CONDUCT.md              # Community standards
├── SECURITY.md                     # Vulnerability disclosure policy
│
├── architecture/
│   ├── overview.md                 # High-level system architecture
│   ├── tech-stack.md               # Full stack rationale and decisions
│   ├── smart-contracts.md          # Contract architecture and interactions
│   ├── anti-sybil-engine.md        # Trust Score formula and fraud detection
│   └── ai-agent.md                 # RAG architecture and LangChain pipeline
│
├── api/
│   ├── api-spec.md                 # Full REST API endpoint reference
│   ├── authentication.md           # SIWE + JWT auth flow explained
│   ├── websockets.md               # Socket.io events reference
│   └── sdk.md                      # Developer SDK (@SENETEL/sdk) usage guide
│
├── contracts/
│   ├── SocialPassport.md           # Contract interface and events
│   ├── SocialGraph.md
│   ├── SNTLToken.md
│   ├── RewardEngine.md
│   ├── TrustOracle.md
│   └── GroupRegistry.md
│
├── guides/
│   ├── local-setup.md              # Step-by-step local dev environment setup
│   ├── testnet-deployment.md       # How to deploy contracts to Sepolia
│   ├── writing-tests.md            # Foundry and Vitest testing conventions
│   ├── adding-a-quest.md           # How to add a new quest type
│   └── integrating-sdk.md          # Guide for dApp developers using the SDK
│
├── community/
│   ├── roadmap.md                  # Public project roadmap
│   ├── governance.md               # DAO governance rules and proposal process
│   ├── bounties.md                 # Active SNTL bounties for contributors
│   └── team.md                     # Core team roles (assignments TBD)
│
└── decisions/
    ├── ADR-001-tech-stack.md       # Why Next.js + Foundry + PostgreSQL
    ├── ADR-002-anti-sybil.md       # Why graphology over NetworkX
    ├── ADR-003-trust-oracle.md     # Why off-chain compute + on-chain anchor
    └── ADR-004-ai-agent.md         # Why RAG over fine-tuning
```

---

## Key Documents

| Document | Description |
|---|---|
| [PRD.md](./PRD.md) | Full Product Requirements Document — start here |
| [CONTRIBUTING.md](./CONTRIBUTING.md) | Everything you need to make your first contribution |
| [architecture/overview.md](./architecture/overview.md) | How all the pieces fit together |
| [api/api-spec.md](./api/api-spec.md) | Complete REST API reference |
| [api/sdk.md](./api/sdk.md) | How to integrate S.E.N.E.T.E.L into your dApp |
| [community/bounties.md](./community/bounties.md) | Earn SNTL by contributing |
| [community/roadmap.md](./community/roadmap.md) | What we're building and when |

---

## Architecture Decision Records (ADRs)

The `decisions/` folder contains Architecture Decision Records — short documents that capture *why* a technical decision was made, not just *what* was decided. Before proposing a major technical change, write an ADR draft and open it as a PR for community discussion.

**ADR Format:**

```markdown
# ADR-XXX: [Title]

## Status
Proposed | Accepted | Deprecated

## Context
What problem are we solving and what are the constraints?

## Decision
What did we decide?

## Consequences
What are the trade-offs? What becomes easier or harder?
```

---

## Docs Site (Docusaurus)

The docs folder is configured as a Docusaurus v3 site. To run it locally:

```bash
cd docs
pnpm install
pnpm start         # http://localhost:3002
pnpm build         # Production static build
```

The site auto-deploys to [docs.senetel.xyz](https://docs.senetel.xyz) on every merge to `main` via GitHub Actions.

---

## Writing Guidelines

Keep documentation useful for a global, online contributor community:

- **Be explicit** — do not assume readers know the internal codebase. Link to relevant source files.
- **No jargon without definition** — define Web3 terms on first use or link to the Glossary in the PRD.
- **Prefer examples** — code snippets, diagrams, and concrete examples over abstract descriptions.
- **Keep it current** — if you change a function signature, API endpoint, or config value, update the relevant doc in the same PR.
- **One topic per file** — do not merge unrelated content into a single document.

---

## Contributing to Docs

Documentation contributions are some of the most valuable and beginner-friendly ways to contribute. You do not need to understand the full codebase to improve the docs.

**Good first doc issues:**
- Fix a typo or broken link
- Improve the local setup guide based on your own setup experience
- Add a missing code example to the API spec
- Write a guide for a feature that lacks documentation

**Process:**
1. Pick a `docs` labelled issue or identify something missing.
2. Write or edit the relevant Markdown file.
3. If adding a new page, add it to the Docusaurus sidebar in `docusaurus.config.ts`.
4. Open a PR — docs PRs are reviewed by the **Community & Docs Lead** but any contributor can leave feedback.

---

## Resources

- [Docusaurus v3 Docs](https://docusaurus.io/docs)
- [Markdown Guide](https://www.markdownguide.org)
- [S.E.N.E.T.E.L GitHub](https://github.com/S-E-N-E-T-E-L)