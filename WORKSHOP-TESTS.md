# Workshop 4 — manual test evidence checklist

Use the local app at http://127.0.0.1:8000. Capture your own actual screenshots for the submission report; this is a checklist, not completed test evidence.

| Test | Steps and expected result |
|---|---|
| Register successfully | Register Alice with a valid email and matching password; Courses opens. |
| Registration validation | Log out; try duplicate email, invalid email, blank fields, or mismatched passwords; registration fails. |
| Default role | Register a normal account; the navbar shows `(user)`. |
| Login successfully | Log out, then sign in with the new account; Courses opens. |
| Invalid login | Use an incorrect password; a generic error appears. |
| Protected routes | Log out and visit `/courses`, `/students`, `/courses/create`, or `/students/create`; redirects to Login. |
| Logout | Click Log Out; protected pages are no longer accessible. |
| Session regeneration | In browser DevTools Application/Storage, compare session cookies before and after a successful login; do not expose full cookie values in your report. |
| Password security | In Tinker run `App\Models\User::where('email','alice@example.com')->first()->password`; confirm it is a hash, not the original password. Redact the hash in the report. |
| Owner isolation | Create a course as Alice, save its URL, log in as Bob and try to view or edit Alice's course directly; the application returns 403. A delete/update request is also forbidden. |
| Admin access | Log in as admin@example.com using the local workshop seed password; see and edit courses from both users. |
| Correct owner ID | In Tinker compare `App\Models\Course::all(['id','name','user_id'])` with `App\Models\User::all(['id','email','role'])`. |
| Shared students | Create a student as Alice; Bob can view, edit and delete that student. |

The automated tests in `tests/Feature/Workshop4Test.php` are provided as additional checks. Run `php artisan test` on your machine (requires PDO SQLite and PHP XML/mbstring extensions).
