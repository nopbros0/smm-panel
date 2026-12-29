# First admin account

For safety, registration always creates customer accounts. Do not expose an admin signup page.

After registering your own account, run this SQL in a trusted database admin tool, replacing the email:

```sql
UPDATE users SET role='admin' WHERE email='your-admin-email@example.com';
```

Then log out and back in. Protect the admin account with a unique long password and enable hosting-level backups.
