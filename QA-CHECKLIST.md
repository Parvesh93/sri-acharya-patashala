# Release acceptance checklist

Status: pending runtime verification. Do not enable live payments until institutional approval and successful payment testing.

## Server checks
- Run php artisan optimize:clear, php artisan route:list, php artisan view:cache, php artisan migrate:status.
- Confirm APP_DEBUG=false, HTTPS, private storage and restricted access to .env, vendor, storage and application source.
- Back up database before any migration. Never run migrate:fresh on production.

## Public website
- Visit all navigation and footer links, gallery albums, programme details, faculty, team and heritage pages.
- Check English, Kannada and Hindi, at 375, 768 and 1440 px widths.
- Submit a test contact and admission enquiry; confirm admission acknowledgement is not an approval.
- Check invalid forms, unknown routes and empty database states.

## Role and data isolation
- Logged-out visitors cannot access either dashboard.
- Students cannot access admin routes, other students' fees or certificates, or unassigned course files.
- Inactive accounts cannot access protected pages.
- Verify admin create student, edit student, create course, upload material and admission review.
- Check project publication and gallery uploads.
- Verify CSRF rejection and validation failures.

## Payments
- Use Razorpay test mode only; test success, cancellation, failed verification, duplicate callback and reconciliation.
- Check receipts, certificate verification and distinction between test and actual collections.

## Client approval
- Confirm faculty/team names and roles, heritage content, programme details, legal policies, current fees and eligibility.
- Compare all reference PDF screens against the deployed site and record approved deviations.
