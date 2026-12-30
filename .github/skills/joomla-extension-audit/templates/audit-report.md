# Joomla Extension Audit

- **Extension:** [Name / type]
- **Audit date:** [YYYY-MM-DD]
- **Audited commit/state:** [Hash / branch / package version]
- **Target platform:** Joomla [5/6], PHP [version]
- **Audit scope:** [Paths/components]
- **Out of scope:** [Details]

## 1. Executive Summary

**Overall assessment:** [Short assessment]

| Severity | Count |
|---|---:|
| Critical | 0 |
| High | 0 |
| Medium | 0 |
| Low | 0 |
| Info | 0 |

**Main risks**
- [Finding ID – risk – possible impact]

## 2. System and component overview

[Extension type, entry points, Joomla/PHP assumptions, dependencies, database objects]

## Attack surface map

| Entry point | Reachable by | Login | ACL (action + object) | CSRF / API auth | Input | Sensitive sink | Finding |
|---|---|---|---|---|---|---|---|

## Failure handling

| Operation and location | Failure signal | Checked? | Indirect consequence | Finding |
|---|---|---|---|---|

## 3. Methodology and tools

| Check/command | Result | Note |
|---|---|---|
| [e.g. composer audit] | [Pass/Fail/Not run] | [...] |

## 4. Findings

### [JEA-001] [Title]

- **Severity:** [Critical/High/Medium/Low/Info]
- **Confidence:** [High/Medium/Low]
- **Status:** [Confirmed/Needs verification/Accepted risk/Fixed]
- **Category:** [Security/Reliability/Compatibility/Maintainability/Testing/Operations]
- **Location:** `path/to/file.php:L10-L25`
- **Preconditions/reachability:** [...]
- **Cause:** [...]
- **Impact:** [...]
- **Evidence/data flow:** [...]
- **Safe verification:** [...]
- **Recommended fix:** [...]
- **Regression test:** [...]
- **OpenSpec:** [Change ID / requirement / task]

## 5. Positive controls

- [Checked and effective safeguard including location]

## 6. Audit limitations and open questions

- [Areas not audited and reason]
- [Assumptions that need confirmation]

## 7. Action plan

### Immediate / quick wins
- [ ] [Finding ID] [...]

### Short-term
- [ ] [Finding ID] [...]

### Structural
- [ ] [Finding ID] [...]

## 8. OpenSpec mapping

| Finding | Change | Capability/requirement | Task |
|---|---|---|---|
| JEA-001 | [change-id] | [capability / requirement] | [task] |

## 9. Overall conclusion

[What was audited, what is confirmed, what remains open. No statement about areas not audited.]
