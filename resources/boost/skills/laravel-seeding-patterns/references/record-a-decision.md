# Submit a seeding convention

The source is `resources/boost/skills/laravel-seeding-patterns/` in [robuust/boost](https://github.com/robuust/boost). The consuming project's `.agents/skills` and `.claude/skills` copies are generated on sync.

1. Check the current default branch and open PRs for the agreed rule. Use a rule that already covers the case. Link an equivalent open PR, or update your own existing PR when the developer refines it.
2. For a new rule, work on a separate feature branch in Boost. Record the condition, chosen behaviour and any exception that changes the decision. Revise the existing rule when the developer corrects it. Add a small, anonymous example only when it clarifies the choice. Keep private customer data, credentials and chat transcripts out of the contribution.
3. Validate frontmatter, local links and the full diff. For guidance-only changes with no outstanding behavioural check, static validation is sufficient. Mark behavioural tests N/A if the template asks. Follow the usual test authorization rules when a concrete check is needed or executable code changes.
4. The agreed team decision triggers a skill PR in the same task. Follow the repository template and the `robuust:github-submit-review` workflow when installed. Keep auto-merge off and leave the PR open for review. Respect an explicit local-only or review-only request. Publishing application changes requires its own authorization.
5. Read back the PR's repository, branch and proposed rule, then give the developer the verified URL. After an interrupted submission, check the remote before retrying. If publication is blocked, retain the prepared change and report the blocker.
