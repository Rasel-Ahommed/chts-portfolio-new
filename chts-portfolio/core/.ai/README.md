# .ai — AI Agent Guidelines

This folder contains coding guidelines and rules for AI coding agents working on this Laramin/ViserAdmin Laravel boilerplate.

## File Map

| File                            | Agent                    | Auto-Read Location                    |
|---------------------------------|--------------------------|---------------------------------------|
| `CLAUDE.md` (project root)      | Claude Code              | Root of project                       |
| `.claude/instructions.md`       | Claude Code              | `.claude/` directory                  |
| `.cursorrules` (project root)   | Cursor                   | Root of project                       |
| `.windsurfrules` (project root) | Windsurf                 | Root of project                       |
| `.github/copilot-instructions.md` | GitHub Copilot         | `.github/` directory                  |
| `AGENTS.md` (project root)      | OpenAI Codex / ChatGPT  | Root of project                       |
| `.clinerules` (project root)    | Cline                    | Root of project                       |
| `.ai/GUIDELINES.md`             | Universal (any agent)    | Reference manually or paste as system prompt |

## How It Works

Each AI agent reads its designated file automatically when it opens the project. The file contains the **exact coding rules, style, conventions, and boundaries** for this codebase. The agent MUST follow these rules — no deviations permitted.

All files derive from the same source of truth (`.ai/GUIDELINES.md`) but are formatted for each agent's specific instruction format and context window limitations.

## Enforcement

These are NOT suggestions. They are hard rules. If an agent produces code that violates any rule in these files, the output is incorrect and must be regenerated.
