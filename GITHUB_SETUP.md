# GitHub Setup

Repository owner: `LynnHajjHassan`

Recommended repository name:

```text
TinyRoom-Store-PHP
```

## Important security check

Before the first commit, confirm that `config/config.php` is not shown in the
list of files to commit. The project `.gitignore` blocks that file because it
may contain the real MySQL password.

Commit `config/config.example.php` instead. It shows the required settings
without revealing a real password.

Do not place administrator or grader passwords in the repository.

## Recommended method: GitHub Desktop

1. Install GitHub Desktop and sign in to the `LynnHajjHassan` account.
2. Unzip the GitHub-ready project folder.
3. Open Terminal and move into the project folder.
4. Run `git init`.
5. Open GitHub Desktop.
6. Choose **File → Add Local Repository** and select the project folder.
7. Check the Changes list. `config/config.php` must not appear.
8. Enter the summary `Initial TinyRoom Store PHP and MySQL project`.
9. Select **Commit to main**.
10. Select **Publish repository**.
11. Use the repository name `TinyRoom-Store-PHP`.
12. Make it Public unless the professor requested a private repository.
13. Select **Publish Repository**.
14. Open the repository in the browser and confirm that the README, PHP files,
    images, documentation, SQL installation file, and `config.example.php` appear.
15. Confirm again that `config/config.php` does not appear.

Expected URL:

```text
https://github.com/LynnHajjHassan/TinyRoom-Store-PHP
```
