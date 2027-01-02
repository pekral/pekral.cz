---
date: 2026-12-30
description: How I trace a Skill Checker finding back to SKILL.md, verify the fix and keep offline scans separate from local updates and the version pinned in CI.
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

I ran both versions of the [regression fixture](https://github.com/agentic-vibes/skill-checker/tree/0.1.0/testdata/regressions/composition-patterns) as `skills/composition-patterns/SKILL.md`. With the original name, the command exited with `1`. The `SPEC_NAME` rule pointed to line 2, column 7. After I corrected the name, the same check reported no errors and exited with `0`.

## How to run Skill Checker locally

The [0.1.0 release](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0) includes an installation script and prebuilt archives. From the release assets, save `install-skill-checker.sh` in your project root. Review the script before running it. The installer verifies the archive checksum and the executable version.

For a project with a `skills/` directory, the first check is simple:

```sh
sh install-skill-checker.sh
./.tools/skill-checker --version
./.tools/skill-checker check skills/
```

I look at `complete` first. If the scan finished and reported a problem, I take the finding’s fingerprint from the output. Mine started with `24be0cdb`. Use the value from your own run.

```sh
./.tools/skill-checker explain 24be0cdb skills/
./.tools/skill-checker graph --format mermaid skills/
```

`explain` repeats the scan, so I give it the same paths and options. In this example it showed the actual name and the directory it had to match. When I edit a shared file, I use `graph` to draw the dependencies and see which skills the edit affects.

The default `standard` profile fails on errors. Each input directory sets its own scan boundary. I load project rules explicitly with `--config skill-checker.yaml`. The directory containing that file then becomes the boundary.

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

## How I update the tool and keep CI predictable

Scanning works offline. The [development branch](https://github.com/agentic-vibes/skill-checker/commit/dac00df7c29fb206e51df5b19a666652de6afa29) adds two explicit commands that contact GitHub. The `0.1.0` release predates them. Look for `update` in the output of `--help` to see whether your binary supports them.

```sh
./.tools/skill-checker update --check
./.tools/skill-checker update
```

The first command checks for a stable release and leaves files untouched. If a newer version is available, the second downloads the package for your platform, verifies SHA-256 and replaces the local executable. The next invocation runs the new version.

For a team, I commit the reviewed installer to the repository. When a new release comes out, I review its installer, replace the project copy and run `sh install-skill-checker.sh --replace`. This also works for older binaries without `update`. A local update alone leaves the CI version unchanged.

## What static analysis cannot prove

A structurally valid skill can still contain vague instructions. An AI agent can misunderstand those instructions, take an unsuitable approach, or produce incorrect code. Skill Checker cannot prove that the agent will behave correctly or that a suggested change is safe.

That is why I see static validation as one part of a larger quality process. Behavioural tests, security reviews, and human code review remain necessary. Static checks are valuable precisely because they can deal with a narrower set of problems consistently, without spending tokens or repeating the same manual review.

## Where I want to take this

My goal with Agentic Vibes is to bring software engineering practices into the way we build and maintain AI agents. I want to start with checks that are repeatable and easy to understand, and use other testing methods where the result depends on the agent's behaviour.

If you maintain your own Agent Skills, try Skill Checker on them. A missed defect or a report that looks incorrect would make a useful regression case.

The source code is available under the MIT license at [github.com/agentic-vibes/skill-checker](https://github.com/agentic-vibes/skill-checker).

Try two short examples to see [how to find a missing file in a skill](/blog/skill-checker-missing-reference) and [why Codex can skip an entire AGENTS.md file](/blog/codex-shadowed-instructions).
