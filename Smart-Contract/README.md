# 🔗 S.E.N.E.T.E.L — Smart Contracts

> Solidity contracts for the S.E.N.E.T.E.L protocol — Social Passport, Social Graph, SNTL Token, Reward Engine, Trust Oracle, and Group Registry.

---

## Tech Stack

| Tool | Purpose |
|---|---|
| Solidity ^0.8.24 | Contract language |
| Foundry | Build, test, fuzz, deploy |
| OpenZeppelin v5 | ERC standards, access control, upgradeability |
| UUPS Proxy Pattern | Upgradeable contracts post-deployment |
| Polygon (Mumbai → Mainnet) | Primary deployment chain |

---

## Contract Overview

| Contract | Standard | Description |
|---|---|---|
| `SocialPassport.sol` | ERC-721 Soulbound | One non-transferable identity NFT per wallet |
| `SocialGraph.sol` | Custom | On-chain relationship and referral ledger |
| `SNTLToken.sol` | ERC-20 | Native utility token (1B capped supply) |
| `RewardEngine.sol` | Custom | Three-gate eligibility and reward distribution |
| `TrustOracle.sol` | Custom | On-chain anchor for off-chain trust scores and fraud flags |
| `GroupRegistry.sol` | Custom | Group creation, membership, token-gating, governance |

All contracts are upgradeable via the UUPS proxy pattern. Post-genesis, upgrade authority transfers to the community DAO multi-sig (3-of-5).

---

## Folder Structure

```
packages/contracts/
├── src/
│   ├── SocialPassport.sol
│   ├── SocialGraph.sol
│   ├── SNTLToken.sol
│   ├── RewardEngine.sol
│   ├── TrustOracle.sol
│   └── GroupRegistry.sol
├── test/
│   ├── SocialPassport.t.sol
│   ├── SocialGraph.t.sol
│   ├── SNTLToken.t.sol
│   ├── RewardEngine.t.sol
│   ├── TrustOracle.t.sol
│   ├── GroupRegistry.t.sol
│   └── invariants/             # Invariant/fuzz test suites
│       ├── RewardEngine.inv.t.sol
│       └── TrustOracle.inv.t.sol
├── script/
│   ├── Deploy.s.sol            # Full deployment script
│   ├── DeployTestnet.s.sol     # Testnet deployment with mock data
│   └── Upgrade.s.sol           # UUPS upgrade script
├── lib/
│   └── openzeppelin-contracts/ # OZ as a Foundry submodule
├── deployments/
│   ├── sepolia.json            # Testnet deployment addresses
│   └── polygon.json            # Mainnet deployment addresses
├── foundry.toml
└── remappings.txt
```

---

## Getting Started

### Prerequisites

- [Foundry](https://book.getfoundry.sh/getting-started/installation) installed
- Node.js v20+ and pnpm (for scripts)

```bash
# Install Foundry
curl -L https://foundry.paradigm.xyz | bash
foundryup
```

### Installation

```bash
cd packages/contracts
forge install                  # Install submodule dependencies
```

### Environment Variables

Copy `.env.example` to `.env`:

```env
# Deployment
PRIVATE_KEY=                   # Deployer wallet private key (testnet only — never mainnet key in .env)
RPC_URL_SEPOLIA=               # Sepolia testnet RPC
RPC_URL_POLYGON=               # Polygon mainnet RPC
POLYGONSCAN_API_KEY=           # For contract verification

# Contract config
DAO_MULTISIG_ADDRESS=          # Multi-sig that takes ownership post-deploy
INITIAL_REWARD_POLICY=         # JSON path to initial reward config
```

---

## Building and Testing

```bash
forge build                    # Compile all contracts
forge test                     # Run all tests
forge test -vvv                # Verbose output (shows traces on failure)
forge test --match-contract RewardEngine    # Run a single contract's tests
forge coverage                 # Generate coverage report
```

### Fuzz Testing

Foundry runs fuzz tests automatically. Configure fuzz runs in `foundry.toml`:

```toml
[fuzz]
runs = 1000        # Increase to 10000 before any mainnet deployment
```

Run invariant tests:

```bash
forge test --match-path test/invariants/*
```

### Static Analysis

Run before every PR:

```bash
# Slither (install separately: pip install slither-analyzer)
slither src/

# Forge snapshot — catch unexpected gas regressions
forge snapshot
forge snapshot --check         # Fails if gas usage increased
```

---

## Deployment

### Testnet (Sepolia)

```bash
forge script script/DeployTestnet.s.sol \
  --rpc-url $RPC_URL_SEPOLIA \
  --broadcast \
  --verify \
  -vvv
```

Deployed addresses are written to `deployments/sepolia.json` automatically.

### Mainnet (Polygon)

```bash
# Dry run first — always
forge script script/Deploy.s.sol \
  --rpc-url $RPC_URL_POLYGON \
  --simulate

# Actual deployment — requires hardware wallet for mainnet
forge script script/Deploy.s.sol \
  --rpc-url $RPC_URL_POLYGON \
  --broadcast \
  --verify \
  --ledger \
  -vvv
```

> ⚠️ Never use a `.env` private key for mainnet deployment. Use `--ledger` or `--trezor` flag.

---

## Contract Details

### SocialPassport.sol
- Mints exactly one Soulbound NFT per wallet (non-transferable).
- Overrides `_beforeTokenTransfer` to revert on any transfer attempt.
- Stores IPFS CID pointer to profile metadata — updatable by owner only.

### SocialGraph.sol
- Stores relationships as on-chain events: `ConnectionMade`, `ConnectionRemoved`, `FollowAdded`, `ReferralRecorded`.
- Referral tree queryable via The Graph subgraph.
- No on-chain storage of adjacency lists — graph lives in events and is indexed off-chain.

### SNTLToken.sol
- Capped at 1,000,000,000 SNTL.
- Only `RewardEngine.sol` has the `MINTER_ROLE`.
- Supports staking via `stake()` and `unstake()` with a 7-day lock period.

### RewardEngine.sol
- Enforces three eligibility gates before any claim: Trust Score threshold, verified invite count, no fraud flag.
- Reward policy (amounts, caps, thresholds) stored on-chain and updatable by DAO multi-sig only.
- Emits `RewardClaimed(address wallet, uint256 amount, string action)` on every successful claim.

### TrustOracle.sol
- Receives trust scores from a privileged off-chain relayer (the backend Anti-Sybil engine).
- Stores: `trustScore`, `fraudFlagged`, `lastUpdated` per wallet.
- Emits `TrustScoreUpdated` and `FraudFlagSet` events.
- DAO multi-sig can override any fraud flag via `overrideFlag()`.

### GroupRegistry.sol
- Groups are on-chain entities with owner, type, token-gate condition, and treasury address.
- Governance: members submit proposals via `propose()`, vote via `vote()`, execute via `execute()` after quorum.
- Default quorum: 51% of member count. Configurable per group.

---

## Security

- All contracts undergo internal review before testnet deployment.
- Fuzz tests and invariant tests must pass at 1,000+ runs.
- Slither static analysis must return zero high-severity findings.
- A third-party audit is required before any mainnet deployment — do not skip this step.
- Report vulnerabilities privately via the security policy in `SECURITY.md`.

---

## Contributing

1. Pick an issue labelled `smart-contracts` or `solidity`.
2. Write tests first — all new functions must have corresponding Foundry tests.
3. Run `forge snapshot --check` to catch gas regressions.
4. Run `slither src/` and resolve all high and medium findings before opening a PR.
5. PRs require approval from the **Smart Contract Lead** before merging.
6. Any change to contract interfaces (function signatures, events) must be communicated to the Frontend and Backend teams — it breaks ABI compatibility.

---

## Resources

- [Foundry Book](https://book.getfoundry.sh)
- [OpenZeppelin Contracts v5](https://docs.openzeppelin.com/contracts/5.x/)
- [UUPS Proxy Pattern](https://docs.openzeppelin.com/contracts/5.x/api/proxy#UUPSUpgradeable)
- [Polygon Developer Docs](https://docs.polygon.technology)
- [S.E.N.E.T.E.L PRD](../docs/PRD.md)