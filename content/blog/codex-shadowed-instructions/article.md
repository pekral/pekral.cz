---
date: 2027-01-02
description: AI Instruction Checker shows how a second file changes the Codex startup instructions from 24 included bytes to zero in a controlled example.
---

# Why Codex can skip an entire AGENTS.md file

A team edits its release instructions in `AGENTS.md`. A colleague adds a local override in the same directory. During review, both files look relevant. Which instructions will Codex start with?

An AI assistant prepared two short files for this experiment. Each is exactly 24 bytes including the newline. That makes the total size a poor diagnostic. To see which text survives, compare the paths and the number of bytes included from each file.

## Add one file and compare the startup lists

Run [AI Instruction Checker 0.2.0](https://github.com/agentic-vibes/ai-instruction-checker/releases/tag/0.2.0) from your PATH in an empty temporary directory. The checker models file selection locally without starting an AI session.

```bash
echo 'Read [notes](notes.md).' > AGENTS.md
ai-instruction-checker check . --profile all --format json
echo 'Read the release notes.' > AGENTS.override.md
ai-instruction-checker check . --profile all --format json
```

In the first JSON report both profiles marked `AGENTS.md` as `initial` and included all 24 bytes. The findings list was empty. After adding the override, the checker reported `CODEX_SHADOWED`. These are the fields from the second report in order.

```text
profile      path                status     included
codex        AGENTS.override.md  initial    24
codex        AGENTS.md           shadowed   0
claude-code  AGENTS.md           initial    24
```

## What to check before rewriting a prompt

The Codex profile picked up the override alone. The Claude Code profile still selected the original file. A reviewer can now compare the two sentences. The override drops the link to the team's notes. If that link is required, merge the instructions and repeat the check with a single file. If the exception is deliberate, document who needs it.

For a team investigating inconsistent agent behaviour, checking the selected files first can save a round of editing instructions the agent never sees. The tradeoff is that a static model cannot verify actual behaviour. This run used the Codex 0.180.0-alpha.5.1 and Claude Code 2.1.352 profiles. It tested neither runtime settings nor compliance. Even the link in the original file points to a missing document. [Checking local links is a separate step](/blog/skill-checker-missing-reference).

See the [README and MIT licence](https://github.com/agentic-vibes/ai-instruction-checker/tree/0.2.0) and the [release pull request](https://github.com/agentic-vibes/ai-instruction-checker/pull/9). [See how I troubleshoot](/skills) or [tell me what your agent skipped](#contact).
