# AI-assisted development log

> Complete this log honestly as you develop and test. The entries below are a template describing the intended build tasks, not a claim that every suggestion was tested or accepted.

## Interaction 1 — Requirements decomposition
- **Task:** Convert factory loyalty requirements into customer, admin, verification and documentation modules.
- **AI suggestion:** Use two roles, a product-code ledger, a reward catalogue and an audit/security event table.
- **Decision:** Accepted as a simple relational design.
- **Validation / learning:** Check every requirement against the final pages and schema.

## Interaction 2 — Database design
- **Task:** Design tables and relationships for one-time product codes and points.
- **AI suggestion:** Store a hash of each code, enforce unique constraints and keep point changes in a transaction ledger.
- **Decision:** Accepted.
- **Validation / learning:** Inspect constraints and test duplicate redemption manually.

## Interaction 3 — Code generation
- **Task:** Allow the factory admin to generate printable unique product codes.
- **AI suggestion:** Generate random values using a cryptographically secure random source and store SHA-256 hashes.
- **Decision:** Accepted.
- **Validation / learning:** Confirm raw codes are not stored in the database.

## Interaction 4 — Purchase verification
- **Task:** Prevent two simultaneous requests from redeeming the same code.
- **AI suggestion:** Use InnoDB row locking, a transaction and a unique redemption constraint.
- **Decision:** Accepted.
- **Validation / learning:** Run a concurrency test against the actual local database before claiming the requirement is verified.

## Interaction 5 — Reward redemption
- **Task:** Prevent negative balances and overselling limited-stock rewards.
- **AI suggestion:** Lock the reward row, check stock and balance, then write redemption, ledger deduction and stock decrement in one transaction.
- **Decision:** Accepted.
- **Validation / learning:** Test sufficient/insufficient balance and stock exhaustion.

## Interaction 6 — Interface
- **Task:** Create a premium responsive dashboard without a heavy framework.
- **AI suggestion:** Use plain CSS, reusable cards, responsive grids and vanilla JavaScript.
- **Decision:** Accepted.
- **Validation / learning:** Inspect at desktop and mobile viewport sizes.

## Incorrect or incomplete AI outputs — fill with genuine evidence
The assignment requires at least two genuine examples. Do not invent them. During implementation/testing, record:
1. **Actual incorrect/incomplete AI output:** [Paste the exact output or describe it accurately.]
   - **How it was identified:** [Test, code review or error message.]
   - **Correction:** [What you changed.]
   - **Learning:** [What you learned.]
2. **Actual incorrect/incomplete AI output:** [Paste the exact output or describe it accurately.]
   - **How it was identified:** [Test, code review or error message.]
   - **Correction:** [What you changed.]
   - **Learning:** [What you learned.]

## Final reflection
[Write what you personally understood, what you tested, which AI suggestions you challenged and what remains incomplete.]
