# TechSpark Workshop Registration

A PHP + HTML/CSS + jQuery workshop registration site (Assignment 2).

## Features
- Themed multi-section form (personal, academic, workshop details)
- Dependent dropdown: available slots change with the selected workshop
- Live client-side validation (jQuery) with inline red/green feedback
- Server-side validation and whitelisting in PHP, errors shown back on the form
- Entered values are kept when validation fails
- Confirmation page styled as an entry pass with a generated registration ID
- Printable pass, dark mode toggle, responsive layout

## Run locally
```
php -S localhost:8000
```
Then open http://localhost:8000

## Deploy on Render (Docker)
1. Create a GitHub repo and push all files (index.php, process.php, script.js, style.css, Dockerfile).
2. Sign in at https://render.com with GitHub.
3. New > Web Service > select the repo.
4. Language/Runtime: Docker. Instance type: Free.
5. Click Create Web Service. After the build, Render gives you a public URL.

## Files
| File | Purpose |
|---|---|
| index.php | Registration form |
| process.php | Validation and confirmation pass |
| script.js | jQuery validation and dynamic behaviour |
| style.css | Styling, dark mode, responsive layout |
| Dockerfile | Container config for cloud deployment |
