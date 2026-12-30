---
date: 2026-12-30
description: Skill Checker 0.1.0 brings offline, deterministic validation of Agent Skills to local development and CI. Here is how it works, what it catches, and where its checks stop.
---

# Skill Checker: bringing static analysis to Agent Skills

In PHP projects, I would not want to rely on code review alone to catch every mistake. PHPStan, tests, and other checks in CI give me repeatable feedback before a change reaches the main branch. As I started working with more AI agent skills, I wanted to apply the same principle to the instructions those agents read.

On December 26, I released the first stable version of [Skill Checker](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0) as part of Agentic Vibes. It is an open-source command-line tool that checks Agent Skills without calling an AI model.

## Why agent skills deserve their own checks

A skill is a set of instructions that defines how an AI agent should approach a particular task. The `SKILL.md` file contains metadata and instructions, and it can refer to additional files or scripts.

Even a well-written skill can have a broken reference or inconsistent metadata. A human reviewer may concentrate on whether the instructions make sense and miss a small structural problem. The more skills a project contains, the less practical it becomes to check every detail manually after each change.

Skill Checker validates metadata, follows local references, and flags potential problems in scripts and instructions. It runs offline and does not execute the scripts it inspects. That makes it useful as an additional check in a development workflow, including projects that use PHP and Laravel.

I used a similar principle when I introduced [github-readme-generator](/blog/github-readme-generator-evidence-based-readmes): an agent's work is easier to trust when important claims can be checked against the repository.

## A small mistake with a concrete example

Imagine a skill stored in the `skills/composition-patterns/` directory. Its metadata looks like this:

```yaml
---
name: web-composition-patterns
description: Review a component composition change.
---
```

The skill name does not match the directory name. It is easy to miss that discrepancy when reviewing the instructions below the metadata. The correction, if the directory name is intentional, is straightforward:

```yaml
---
name: composition-patterns
description: Review a component composition change.
---
```

This example comes from the project's [regression fixtures](https://github.com/agentic-vibes/skill-checker/tree/0.1.0/testdata/regressions/composition-patterns). There is a failing example and a corrected one. When a new defect is found, that is the kind of test I want in the project: something small enough to understand and specific enough to prevent the same problem from returning.

## How to run Skill Checker locally

The [0.1.0 release](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0) includes an installation script and prebuilt archives. From the release assets, save `install-skill-checker.sh` in your project root. Review the script before running it. The installer verifies the archive checksum and the executable version.

For a project with a `skills/` directory, the first check is simple:

```sh
sh install-skill-checker.sh
./.tools/skill-checker --version
./.tools/skill-checker check skills/
```

Once installed, the checker does not require network access to scan your skills. A separate configuration file is optional; the default profile fails on errors.

## Adding the check to CI

A local check is useful, but it does not help if someone forgets to run it. After installing the pinned version in CI, I would use the GitHub output format and set an explicit failure threshold:

```sh
./.tools/skill-checker check --fail-on warning --format github skills/
```

The command produces GitHub annotations and makes the exit status meaningful for the workflow:

- `0` means the scan passed.
- `1` means a finding reached the configured failure threshold.
- `2` means the scan failed or was incomplete.

The third case matters. A checker that could not finish reading the inputs has not established that they passed. CI should treat that result differently from a completed scan with no findings, even though both types of failure should stop a workflow that requires a successful check.

The [documentation for version 0.1.0](https://github.com/agentic-vibes/skill-checker/blob/0.1.0/README.md) explains the available settings and how to inspect a finding before changing a skill.

## What static analysis cannot prove

A structurally valid skill can still contain vague instructions. An AI agent can misunderstand those instructions, take an unsuitable approach, or produce incorrect code. Skill Checker cannot prove that the agent will behave correctly or that a suggested change is safe.

That is why I see static validation as one part of a larger quality process. Behavioural tests, security reviews, and human code review remain necessary. Static checks are valuable precisely because they can deal with a narrower set of problems consistently, without spending tokens or repeating the same manual review.

## Where I want to take this

My goal with Agentic Vibes is to bring software engineering practices into the way we build and maintain AI agents. I want to start with checks that are repeatable and easy to understand, and use other testing methods where the result depends on the agent's behaviour.

If you maintain your own Agent Skills, try Skill Checker on them. A missed defect or a report that looks incorrect would make a useful regression case.

The source code is available under the MIT license at [github.com/agentic-vibes/skill-checker](https://github.com/agentic-vibes/skill-checker).
