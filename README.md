# PropertyConnect

### A WordPress Membership & Property Listing Platform

**A custom WordPress solution for managing property professionals,
member-submitted listings, and public property discovery.**

PropertyConnect is a custom-built real-estate membership and property
listing platform developed with WordPress, PHP, MySQL, and a
purpose-built theme and plugin. It connects a moderated membership
workflow with a property submission and publishing workflow, while
keeping administration inside the familiar WordPress dashboard.

The project demonstrates practical full-stack WordPress development:
custom plugin architecture, custom post types, user roles and approval
states, front-end forms, authenticated member dashboards, media uploads,
content moderation, archive and single-item templates, and responsive
interface styling.

> **Project status:** Core workflows have been implemented and
> functionally tested in the development environment. Production
> deployment and hosting-specific verification are the next stage.

------------------------------------------------------------------------

## At a glance

  -----------------------------------------------------------------------
  Area                                Implementation
  ----------------------------------- -----------------------------------
  Product                             PropertyConnect

  Category                            Real-estate membership and property
                                      directory

  Platform                            WordPress

  Backend                             PHP

  Database                            MySQL / MariaDB through WordPress

  Front end                           HTML, CSS, PHP templates, WordPress
                                      theme APIs

  Core extension                      Custom `PropertyConnect Core`
                                      plugin

  Custom presentation                 `PropertyConnect` theme

  Content model                       Custom `pc_property` post type

  Member role                         `pc_member`

  Primary workflows                   Member registration and approval;
                                      property submission, review,
                                      publishing and management

  Development ownership               Code Brainiac
  -----------------------------------------------------------------------

## The problem it addresses

A real-estate directory needs more than a page where visitors can browse
property cards. It also needs a controlled way for contributors to join,
submit listings, maintain their own submissions, and have content
reviewed before it becomes public.

PropertyConnect brings those workflows together:

-   Prospective members can submit registration details.
-   Administrators can review membership applications and approve or
    reject them.
-   Approved members can manage their profiles and submit property
    listings.
-   Property submissions enter an administrative review workflow before
    publication.
-   Visitors can browse published properties and filter the directory by
    property type and location.

This approach gives the platform a clear separation between public
discovery, member activity, and administrative control.

## Key capabilities

### 1. Membership registration and approval

-   Front-end member registration form.
-   Dedicated `PropertyConnect Member` WordPress role (`pc_member`).
-   New registrations are assigned a pending membership state.
-   Administrators can review applications and update membership status.
-   Pending or rejected applicants are prevented from using
    approved-member functionality.
-   Approved members can sign in and access member-only features.

### 2. Member profiles and directory

-   Member profile view and profile update workflow.
-   Public member directory.
-   Directory visibility is limited to approved members.
-   Member dashboard for authenticated members.
-   Membership status is managed through WordPress administration.

### 3. Property submission and moderation

Approved members can submit properties through a front-end form. The
submission workflow captures:

-   Property title.
-   Property description.
-   Property type.
-   Location.
-   Asking price.
-   Featured photograph.
-   Additional gallery photographs.

New property submissions are saved for administrator review rather than
being published automatically. Administrators can review and publish
listings through the WordPress dashboard.

### 4. Member property management

Approved members have a dedicated property-management area where they
can:

-   View their own submitted properties.
-   See the current status of their submissions.
-   Open published listings.
-   Edit their own property details.
-   Add or manage gallery photographs.
-   Withdraw their own listings.

The ownership checks in the property workflow are intended to prevent
one member from editing or withdrawing another member's property.

### 5. Public property directory

-   Public archive of published properties.
-   Property cards with listing details and featured photographs.
-   Property-type filter.
-   Location search.
-   Pagination for directory results.
-   Dedicated property detail pages.
-   Featured image and additional gallery display.

The directory displays published listings; pending submissions are not
intended to appear as public listings.

### 6. WordPress-native administration

PropertyConnect uses the standard WordPress administration area for
administrative tasks. This keeps content and membership administration
within an interface that WordPress administrators already understand,
rather than introducing a separate custom administration application.

------------------------------------------------------------------------

## User journeys

### Membership journey

1.  A visitor opens the membership registration page.
2.  The visitor submits the registration form.
3.  The account is created with a pending membership status.
4.  An administrator reviews the application in WordPress.
5.  The administrator approves or rejects the application.
6.  An approved member signs in and gains access to member features.

### Property publishing journey

1.  An approved member signs in.
2.  The member opens the property submission page.
3.  The member enters the property information and uploads photographs.
4.  The submission is stored for administrative review.
5.  An administrator reviews the property in WordPress.
6.  Once approved and published, the listing appears in the public
    property directory.
7.  Visitors can open the property detail page and browse its
    photographs.

### Property maintenance journey

1.  An approved member opens **My Properties**.
2.  The member selects one of their own submissions.
3.  The member edits the listing or manages its gallery.
4.  The member can withdraw a listing when it should no longer be
    offered.
5.  The member returns to the property dashboard to review the listing
    status.

------------------------------------------------------------------------

## Technology and implementation

### Core technologies

-   **WordPress** --- application foundation, content administration,
    authentication, media library, routing and extensibility.
-   **PHP** --- custom business logic, form processing, membership
    workflows and property management.
-   **MySQL / MariaDB** --- WordPress data storage, including users,
    posts and custom metadata.
-   **HTML5** --- semantic page and form structure.
-   **CSS3** --- custom theme styling, layout and responsive
    presentation.

### WordPress engineering concepts used

-   Custom plugin development.
-   Custom post type registration (`pc_property`).
-   Custom taxonomy registration for property types.
-   Custom WordPress user role (`pc_member`).
-   User metadata for membership state.
-   Post metadata for property type, location, price and gallery
    attachment IDs.
-   WordPress shortcodes for reusable front-end features.
-   WordPress `admin-post.php` handlers for front-end form submissions.
-   WordPress media-handling APIs for image uploads.
-   Theme template hierarchy for property archive and single-property
    views.
-   WordPress queries for member-owned listings and public directory
    results.

### Security-conscious implementation practices

The custom forms and handlers use WordPress nonces for request
verification. User-submitted values are sanitized before being stored,
and output is escaped in relevant display contexts. Member-only
workflows check login state, membership role and approval status.
Property-management handlers also check that the requested property
belongs to the currently authenticated member.

These are important application-level safeguards, but they should not be
interpreted as a substitute for a complete production security audit.
Hosting configuration, WordPress core and plugin updates, HTTPS,
backups, administrator account security, and live-environment testing
remain part of deployment readiness.

------------------------------------------------------------------------

## Application structure

The project is separated into a custom plugin for application
functionality and a custom theme for presentation.

``` text
wp-content/
├── plugins/
│   └── propertyconnect-core/
│       ├── propertyconnect-core.php
│       └── includes/
│           ├── member-system.php
│           └── property-system.php
│
└── themes/
    └── propertyconnect/
        ├── style.css
        ├── functions.php
        ├── header.php
        ├── footer.php
        ├── front-page.php
        ├── archive-pc_property.php
        ├── single-pc_property.php
        └── index.php
```

**Plugin responsibilities**

-   Registers the property content model and taxonomy.
-   Loads the membership system.
-   Loads property submission, editing, withdrawal and gallery logic.
-   Handles the application workflows independently of the visual theme.

**Theme responsibilities**

-   Controls the public-facing layout and visual identity.
-   Provides the homepage and shared site layout.
-   Provides dedicated archive and single-property templates.
-   Styles membership and property interfaces.

Keeping application logic in a plugin and presentation in a theme makes
the project easier to maintain than placing all functionality in a
theme's template files.

------------------------------------------------------------------------

## Front-end shortcodes

The following shortcodes are provided by the custom plugin and can be
placed inside WordPress pages.

  Shortcode                    Purpose
  ---------------------------- ------------------------------------------
  `[pc_member_registration]`   Member registration form
  `[pc_member_profile]`        Member profile view and update interface
  `[pc_member_directory]`      Public approved-member directory
  `[pc_member_dashboard]`      Member dashboard
  `[pc_property_submission]`   Property submission form
  `[pc_member_properties]`     Member's property dashboard
  `[pc_edit_property]`         Property editing interface

The custom theme also supplies the public property archive and
single-property templates through the WordPress template hierarchy.

### Suggested page mapping

Use the existing pages in the installed project and confirm their
assigned shortcodes before creating replacements.

  -------------------------------------------------------------------------------
  Page purpose            Suggested path             Content
  ----------------------- -------------------------- ----------------------------
  Join PropertyConnect    `/join-propertyconnect/`   `[pc_member_registration]`

  My Profile              `/my-profile/`             `[pc_member_profile]`

  Our Members             `/our-members/`            `[pc_member_directory]`

  Member Dashboard        `/member-dashboard/`       `[pc_member_dashboard]`

  Submit Property         `/submit-property/`        `[pc_property_submission]`

  My Properties           `/my-properties/`          `[pc_member_properties]`

  Edit Property           `/edit-property/`          `[pc_edit_property]`

  Property directory      `/properties/`             WordPress property archive
  -------------------------------------------------------------------------------

The page mapping is a reference for administrators. Existing page
content and permalinks should be preserved during deployment.

------------------------------------------------------------------------

## Local installation

### Requirements

The custom theme declares WordPress 6.0 or later and PHP 8.0 or later. A
compatible, currently supported PHP release is recommended for a new
production installation. WordPress also requires a supported MySQL or
MariaDB database.

You will need:

-   A working WordPress installation.
-   PHP 8.0 or later, preferably a currently supported release
    compatible with the selected WordPress version.
-   MySQL or MariaDB.
-   Access to the WordPress dashboard or hosting file manager / SFTP.
-   The PropertyConnect Core plugin.
-   The PropertyConnect theme.

### Install the custom plugin

1.  Copy the `propertyconnect-core` folder into:

    `wp-content/plugins/`

2.  In WordPress administration, open **Plugins**.

3.  Activate **PropertyConnect Core**.

### Install the custom theme

1.  Copy the `propertyconnect` folder into:

    `wp-content/themes/`

2.  In WordPress administration, open **Appearance → Themes**.

3.  Activate **PropertyConnect**.

### Configure pages and navigation

1.  Review the existing PropertyConnect pages.
2.  Confirm each page contains the appropriate shortcode from the table
    above.
3.  Preserve existing page IDs and URLs where possible.
4.  Set the homepage and navigation menu under WordPress settings.
5.  Open **Settings → Permalinks** and save the current permalink
    settings to refresh rewrite rules.
6.  Test each page while logged out, as a pending member, and as an
    approved member.

> **Important:** Do not import a development database dump into a live
> website as a shortcut. A database dump can contain local URLs, test
> accounts and environment-specific settings. Production migration
> should be planned and the database updated carefully.

------------------------------------------------------------------------

## Functional verification

The following workflows have been exercised in the development
environment and reported as working:

-   Homepage display.
-   Public property directory.
-   Property type and location filtering.
-   Individual property detail page.
-   Featured property photographs and additional gallery images.
-   Public member directory and approved-member visibility.
-   Member registration.
-   Administrative membership approval.
-   Login after approval.
-   Restriction of pending members from approved-member features.
-   Property submission.
-   Member property management, editing and withdrawal.

This is a record of functional testing in the development environment,
not a claim of independent penetration testing, load testing,
accessibility certification or production monitoring.

------------------------------------------------------------------------

## Scope decisions

PropertyConnect is intentionally focused on membership and property
listings.

The current project scope does **not** include:

-   Membership subscriptions, paid plans or renewals.
-   Payment gateway integration.
-   Events or ticketing.
-   Awards and nominations.
-   News or editorial publishing modules.
-   A separate custom administration dashboard.

These exclusions keep the product focused on its primary workflows and
avoid presenting unimplemented capabilities as part of the delivered
system.

------------------------------------------------------------------------

## Production deployment checklist

Before opening a live site to the public:

-   [ ] Provision production hosting with compatible PHP, database and
    WordPress versions.
-   [ ] Configure the production domain and HTTPS certificate.
-   [ ] Create a new production database and restricted database user.
-   [ ] Install a clean WordPress instance or perform a controlled
    migration.
-   [ ] Deploy the custom plugin and theme.
-   [ ] Configure the site's title, timezone, permalink structure and
    navigation.
-   [ ] Confirm all required pages and shortcodes.
-   [ ] Review administrator accounts and remove unused test accounts.
-   [ ] Configure and test transactional email delivery.
-   [ ] Set up automated database and file backups.
-   [ ] Confirm upload limits and available disk space.
-   [ ] Update WordPress core, themes and plugins.
-   [ ] Test registration, approval, login, submission, editing and
    withdrawal on the live domain.
-   [ ] Test public pages and member pages on mobile and desktop.
-   [ ] Check that pending listings and unapproved members are not
    publicly exposed.
-   [ ] Verify error logging and recovery procedures.

------------------------------------------------------------------------

## Known boundaries and future extension points

The delivered scope is a focused membership and listing platform. Future
work could be considered separately if the product owner requires it,
for example:

-   Advanced property search and additional filters.
-   Map-based property discovery.
-   Saved listings and member enquiries.
-   Email notifications for membership and listing status changes.
-   Additional administrative reporting.
-   Integration with external property or CRM services.

These are possible extensions, not claims about features currently
included in the project.

------------------------------------------------------------------------

## Project ownership and portfolio presentation

**PropertyConnect** was developed as a custom WordPress solution under
**Code Brainiac**.

The project demonstrates the ability to extend WordPress beyond a
standard brochure website by developing a connected application with
custom data structures, member permissions, front-end workflows, media
handling, moderation and tailored public templates.

For a recruiter or technical reviewer, the most useful areas to inspect
are:

1.  The separation between plugin-based business logic and theme-based
    presentation.
2.  The registration and administrator approval workflow.
3.  The property submission and review lifecycle.
4.  Ownership-aware member property management.
5.  The custom property archive and single-property templates.
6.  The use of WordPress APIs for roles, metadata, queries, nonces and
    media uploads.

### Developer

**Abubakar Suleiman**\
Full-Stack Software Developer\
Abuja, Nigeria

-   GitHub: https://github.com/AbubakarSuleimanDev/
-   Portfolio: https://abubakarsuleimandev-portfolio.vercel.app

### View the live website here

**Property Connect:** https://propertyconnect.gt.tc/

------------------------------------------------------------------------

## License and usage

This repository documents a custom project. No open-source license is
granted unless a separate `LICENSE` file is added by the project owner.
WordPress core, third-party themes, plugins and libraries remain subject
to their respective licenses.

------------------------------------------------------------------------

*PropertyConnect --- a structured membership and property listing
experience built on WordPress.*
