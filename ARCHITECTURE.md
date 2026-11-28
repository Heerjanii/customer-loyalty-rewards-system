# LOYALBOX architecture

## Stack
Core PHP was selected because it is easy to demonstrate and runs in common Apache stacks such as WAMP without a framework. The source avoids PHP 7.1+ syntax so it can run on PHP 7.0 installations. MySQL/InnoDB provides persistent relational storage and row-level locking. PDO prepared statements separate SQL from user input. Vanilla CSS/JS keeps the interface lightweight.

## High-level architecture

```mermaid
flowchart TD
  C[Customer browser] --> P[PHP pages and session]
  A[Admin browser] --> P
  P --> Auth[Authentication and role checks]
  P --> Logic[Purchase and reward workflows]
  Auth --> DB[(MySQL database)]
  Logic --> DB
  DB --> Ledger[Point transaction ledger]
  Logic --> Events[Security event log]
  Events --> DB
```

## Customer workflow
1. Customer registers with name, email and password.
2. PHP validates input and stores a password hash.
3. On login, PHP verifies the hash and regenerates the session ID.
4. Dashboard calculates points from the ledger and shows customer-scoped purchase/redemption history.
5. Product code is normalized to uppercase, hashed with SHA-256 and looked up.
6. The product-code row is locked. If active, redemption record, code status and positive point ledger entry are written in one transaction.

## Administrator workflow
1. Admin authenticates using the same login system.
2. `require_admin()` blocks non-admin accounts from admin pages.
3. Admin creates rewards and generates product-code batches.
4. Raw generated codes are shown once; only their hashes are persisted.
5. Admin reviews customer balances, redemptions and security events.
6. Pending redemption can be fulfilled or cancelled. Cancellation writes a positive refund ledger entry.

## Database entities
- `users`: customer and admin identities.
- `product_codes`: hash, product name, point value, status and optional expiry.
- `code_redemptions`: successful one-time code use, linked to customer and product code.
- `point_transactions`: append-only point ledger.
- `rewards`: reward catalogue, required points, stock and active status.
- `reward_redemptions`: customer request and fulfilment state.
- `security_events`: suspicious and failed activity records.

## Points and redemption integrity
The points balance is `SUM(point_transactions.points_delta)` for a user. A code redemption is protected by a transaction, a row lock, a unique hash and a unique `product_code_id` in the redemption table. Reward redemption locks the reward row, checks availability and balance, creates a redemption, deducts points and decrements stock in one transaction.

## Security controls
- `password_hash()` / `password_verify()`
- Session ID regeneration after login
- Role checks on admin routes
- PDO prepared statements
- CSRF tokens on POST forms
- SHA-256 hash storage for product codes
- InnoDB transactions and row locks
- Unique database constraints for code and email
- Security event logging for failed or suspicious code/login attempts

## Known gaps
This educational version still needs rate limiting, email verification, password reset, production HTTPS/security headers, admin audit trail, hardened cookie settings, automated integration tests and secure admin password-change UI before public production deployment.
