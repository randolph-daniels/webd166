# Chapter 13: Student Starter — Final Project

The website starts with completed add/edit/delete/view/login/database code. Finish the highlighted TODO tasks in these files:

- `includes/functions.php`: set `$name` to your full name.
- `index.php`: create the `webd166` one-hour cookie using your first name.
- `add_quote.php` and `edit_quote.php`: replace BADWORD (any case) with `*******` before saving.
- `templates/footer.html`: write an `if` / `else` to show Login when logged out and admin links when logged in; show your name and `date('Y')`.
- `view_favorites.php`: build the two-dimensional `$results` array and display it using `foreach` within `<tr>` and `<td>`.
- Add a short description comment to every file you modify.
- Complete `documentation.txt` describing each task and how you tested it.

## Local setup

Follow `README.txt`. Import the SQL sample into your own local MySQL database and update `includes/db_connect.php` with local values. Keep at least five quotations. Use the demonstration login only on localhost.

## Submission

Upload your finished project source code to your GitHub account and submit your GitHub repository URL in Canvas. **No ZIP submissions.** GitHub is not a PHP server; all runtime testing is done locally. Do not upload real database passwords.

## Chapter 12 review: prepared statements

The database changes are already written with `mysqli_prepare()`,
`mysqli_stmt_bind_param()`, and `mysqli_stmt_execute()`. Review these examples
in `add_quote.php`, `edit_quote.php`, and `delete_quote.php`. You do not need
to rewrite the database queries for this final project.
