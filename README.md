a. Add your files: git add . (all files)
 git add index.html css/style.css (individual files)
b. Descriptive Commit Message: git commit -m "a brief explanation of the changes/
updates."
Note:
 - When making a PR on GitHub, please add a more in depth description of what was
changed/updated
c. Set Upstream / First Push: git push -u origin yourFirstName/feature/name-of-feature.
Note:
 - Required ONCE on the FIRST Push of each NEW branch.
 - It Links your local branch with a new branch on Github

d. Future Pushes: git push
Note:
 - After setting the upstream, you can just type the 'git push' command since it's already
linked to GitHub
f. Pulling Latest Changes (The Workflow)
there are faster ways, but we are doing everything manually step by step to practice Git
commands
git stash push -m "Saving work before update" (from your feature branch, protects your work
before pulling changes!)
git checkout staging (switch to your local copy of staging)
git fetch --prune (view changes to staging before merging & prune any deleted branches)
git merge origin/staging
git checkout your/feature/branch (go back to the feature you are actually building.)
git fetch (view changes, --prune is not needed here bcuz we did that previously)
git merge origin/staging (pour the fresh server code into your feature branch.)
git stash pop (brings your work back onto the new code from the stash.)
Scroll Down to see an alternative method (its optional, but shorter and safer and
replaces pop with apply)
