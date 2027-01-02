---
date: 2027-01-02
description: A six-line skill refers to release notes that nobody shipped. Reproduce the error and see why a passing check still needs a reviewer.
---

# How Skill Checker caught a missing file before a release

A release checklist tells an AI agent to read the notes before publishing a package. The link looks fine in the diff. But what happens if the notes never make it into the package?

For this experiment an AI assistant drafted a six-line skill and left out its only dependency. I wanted a check that a team could repeat on every change without asking a model to judge its own work. Skill Checker resolves the link locally. It needs no model call or package publication.

## One link, two runs

Use [Skill Checker 0.1.0](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0) on your PATH in an empty temporary directory. The first check intentionally fails. Run the last two commands even if your shell stops on errors.

```bash
mkdir -p skills/demo
cat > skills/demo/SKILL.md <<'EOF'
---
name: demo
description: Check the release notes before publishing a package.
---
# Demo
Read [notes](notes.md).
EOF
skill-checker check skills/
echo 'Check version.' > skills/demo/notes.md
skill-checker check skills/
```

The first run reported `REF_MISSING` on line 6 of `skills/demo/SKILL.md`. Its message was `Missing local resource. demo/notes.md`. Adding the file changed the summary from one error to this result.

```json
{"complete":true,"summary":{"skills":1,"errors":0,"warnings":0,"info":0,"suppressed":0}}
```

## Would you approve the release?

Open the file that made the check pass. It says only “Check version.” A reviewer still has to compare the version with the release tag and decide whether the notes explain what changed. A placeholder satisfies the path check just as well as a useful document.

For a team shipping shared skills, I would check the files in the release package in CI and give a person responsibility for the content. This example covers one relative link in one synthetic skill. It tells us nothing about how often an agent follows the instructions.

See the [MIT project and README](https://github.com/agentic-vibes/skill-checker/tree/0.1.0), the [offline checker implementation](https://github.com/agentic-vibes/skill-checker/pull/2) and [how I investigate other findings](/blog/skill-checker-static-analysis-agent-skills). For help choosing a check for your team, [see my process](/skills) or [get in touch](#contact).
