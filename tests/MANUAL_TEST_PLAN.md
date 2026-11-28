# LOYALBOX manual test plan

**Important:** This is a test plan. Fill in actual result, date and evidence only after running each test. Do not mark tests passed without performing them.

| ID | Test | Steps | Expected result | Actual result |
|---|---|---|---|---|
| T01 | Customer registration | Register with new valid email | Account created and logged in | Not run |
| T02 | Duplicate email | Register same email again | Friendly duplicate-email error | Not run |
| T03 | Login | Sign in with correct password | Customer dashboard opens | Not run |
| T04 | Invalid login | Use incorrect password | Login rejected; event recorded | Not run |
| T05 | Logout | Click logout | Session ends | Not run |
| T06 | Valid code | Generate code as admin; submit as customer | Points awarded once | Not run |
| T07 | Invalid code | Submit random code | Rejected; security event recorded | Not run |
| T08 | Duplicate code | Submit same valid code twice | Second submission rejected | Not run |
| T09 | Points balance | Compare dashboard to ledger sum | Balance matches ledger | Not run |
| T10 | Sufficient points | Redeem an affordable reward | Points deducted and request pending | Not run |
| T11 | Insufficient points | Attempt reward above balance | Request rejected; no deduction | Not run |
| T12 | Stock limit | Redeem last available item, then try again | Second request rejected | Not run |
| T13 | Cancel redemption | Admin cancels pending redemption | Points refunded once | Not run |
| T14 | Fulfil redemption | Admin fulfils pending redemption | Status becomes fulfilled | Not run |
| T15 | Admin authorization | Customer opens `/admin/` directly | HTTP 403 / access denied | Not run |
| T16 | Customer data scope | Inspect another customer's URL/data | No cross-customer data is exposed | Not run |
| T17 | Simultaneous code use | Submit same code from two sessions at once | Exactly one success | Not run |
| T18 | Transaction rollback | Simulate DB failure during redemption | No partial ledger/stock update | Not run |
| T19 | Suspicious activity | Submit invalid code repeatedly | Events are visible to admin | Not run |
| T20 | Responsive UI | Open pages on mobile viewport | Layout remains usable | Not run |

## Execution record
- Tester:
- Environment (OS, PHP, MySQL):
- Date:
- Screenshots / evidence:
- Defects found and fixes:
