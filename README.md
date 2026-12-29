# PropertyConnect
### A WordPress-Powered Real Estate Listing and Membership Platform

PropertyConnect is a custom WordPress real estate platform designed to connect property owners, agents, and prospective buyers or tenants through a structured property-listing experience.

The project demonstrates how WordPress can be extended beyond a conventional content-management website through a purpose-built theme and custom plugin functionality. It includes member registration and approval, role-aware dashboards, property submissions and management, image galleries, and public property discovery.

**Live Demo:** https://propertyconnect.gt.tc/  
**Source Repository:** [Add the PropertyConnect repository URL]  
**Developer:** Abubakar Suleiman — Full-Stack Software Developer, Abuja, Nigeria

---

## Project Overview

PropertyConnect was developed as a practical, end-to-end WordPress showcase project. The objective was to build a usable real estate listing experience with custom functionality while keeping the implementation organised within WordPress conventions.

The platform separates presentation from core application logic:

- A custom WordPress theme controls the public-facing layout and page presentation.
- A custom plugin provides the member and property functionality.
- WordPress manages the underlying content and administrative environment.

This separation makes the project easier to maintain and demonstrates a modular approach to WordPress development.

## Key Features

### Member Management
- Member registration.
- Administrator review and approval of member accounts.
- Member sign-in and account access.
- Role-aware member dashboard experience.

### Property Management
- Member property submissions.
- Property editing from the member area.
- Property withdrawal or removal from active listings.
- Property information displayed through dedicated archive and single-property views.

### Property Presentation
- Public property listing archive.
- Individual property detail pages.
- Property image galleries.
- Structured presentation of property information.

### WordPress Administration
- Custom post type-based property management.
- Integration with the WordPress administration environment.
- Theme and plugin separation for clearer responsibility boundaries.

---

## Technology Stack

| Area | Technologies |
|---|---|
| CMS | WordPress |
| Backend | PHP |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Platform | Apache / XAMPP for local development |
| Version control | Git and GitHub |

The project uses WordPress and its PHP extension points to implement the custom application features.

## Project Architecture

The main custom functionality is organised into a plugin and a theme.

### Custom Plugin

`wp-content/plugins/propertyconnect-core/`

```text
propertyconnect-core/
├── propertyconnect-core.php
└── includes/
    ├── member-system.php
    └── property-system.php
```

**Responsibilities**

- `propertyconnect-core.php` — plugin entry point and loading of the core modules.
- `includes/member-system.php` — member registration, approval and member-related functionality.
- `includes/property-system.php` — property functionality, including the custom property content structure and related operations.

### Custom Theme

`wp-content/themes/propertyconnect/`

The theme contains the templates and presentation assets used by the public website and member-facing pages. Important template responsibilities include:

- `front-page.php` — homepage layout.
- `archive-pc_property.php` — property listing archive.
- `single-pc_property.php` — individual property details.
- `functions.php` — theme setup and supporting theme functionality.
- `style.css` — theme metadata and styling.

Other theme files and assets support the shared site layout and page presentation.

---

## Local Installation

The following steps assume a local WordPress installation running with XAMPP.

### Requirements

- PHP version supported by your installed WordPress release.
- MySQL or MariaDB.
- Apache.
- WordPress.
- XAMPP or an equivalent local development environment.

### Setup

1. Install and run Apache and MySQL through XAMPP.
2. Create a database for the local WordPress installation.
3. Install WordPress and connect it to the database through `wp-config.php`.
4. Copy the `propertyconnect-core` folder into:

   `wp-content/plugins/`

5. Copy the `propertyconnect` theme folder into:

   `wp-content/themes/`

6. Sign in to the WordPress administration dashboard.
7. Activate **PropertyConnect Core** under **Plugins**.
8. Activate the **PropertyConnect** theme under **Appearance → Themes**.
9. Open **Settings → Permalinks** and save the permalink settings.
10. Test registration, account approval, member access, property submission, editing, withdrawal, listing pages and individual property pages.

> Use your own local database name, database username and password in `wp-config.php`. Do not publish that file or any database credentials in the public repository.

---

## Testing and Verification

The following workflows were exercised during development:

- Member registration and administrator approval.
- Member sign-in and dashboard access.
- Property submission.
- Editing an existing property.
- Withdrawing a property from active listings.
- Property image gallery presentation.
- Public property archive.
- Individual property detail pages.

For a fresh installation or deployment, repeat these checks in the target environment. In particular, verify permalink and rewrite behaviour after changing the hosting directory or domain.

## Deployment Notes

PropertyConnect has a live demonstration at:

https://propertyconnect.gt.tc/

When deploying to another host:

1. Upload the WordPress installation using the hosting provider's recommended process.
2. Create a database and update the deployment's `wp-config.php` with the host-provided credentials.
3. Upload and activate the custom theme and plugin.
4. Confirm that the site's home URL and WordPress URL are correct.
5. Save **Settings → Permalinks** to refresh rewrite rules.
6. Check the homepage, property archive, property details and member workflows.
7. Confirm that uploaded media and image galleries load correctly.

If property links return 404 errors after deployment, first check the permalink configuration and the server's rewrite support. On Apache hosting, confirm that the WordPress `.htaccess` rules are present and that rewrite support is enabled by the host.

## Security and Repository Hygiene

This repository should contain the custom source code and project documentation required to review the work. It should not contain:

- WordPress core files.
- `wp-config.php` or other files containing credentials.
- Database exports containing real member or property records.
- Hosting passwords, API keys or private configuration.
- Backup archives or unrelated temporary files.

Use sample or anonymised content in screenshots and demonstrations. Keep production credentials and private user information outside version control.

## Project Scope

PropertyConnect is a demonstration of a custom WordPress real estate platform. It showcases member and property workflows, but it should not be presented as a fully audited commercial property marketplace or as a platform with features that have not been implemented and tested.

The project does not claim to include payment processing, escrow, identity verification, maps integration, or third-party real estate API integrations unless these are added and documented separately.

## What This Project Demonstrates

- Extending WordPress with custom PHP functionality.
- Building and organising a custom plugin.
- Developing a purpose-built WordPress theme.
- Working with custom content types and template hierarchy.
- Implementing member-facing workflows and administrator approval.
- Connecting frontend interfaces to WordPress application logic.
- Testing and deploying a multi-page WordPress application.

## Screenshots

Add clear screenshots of the working project to a `screenshots/` directory and update the image paths below.

| Screen | Screenshot |
|---|---|
| Homepage | `screenshots/homepage.png` |
| Property listings | `screenshots/property-listings.png` |
| Property details | `screenshots/property-details.png` |
| Member dashboard | `screenshots/member-dashboard.png` |
| Property submission or editing | `screenshots/property-management.png` |
| WordPress administration | `screenshots/admin.png` |

Remove any screenshot row for a workflow that is not available in the version being demonstrated. Ensure screenshots do not expose private user information.

## Author

**Abubakar Suleiman**  
Full-Stack Software Developer  
Abuja, Nigeria

- GitHub: [AbubakarSuleimanDev](https://github.com/AbubakarSuleimanDev)
- Project repository: [Property Connect Repo](https://github.com/AbubakarSuleimanDev/propertyConnect)
- Project is live at: [Property Connect Website](https://propertyconnect.gt.tc/)

---

*PropertyConnect — a custom WordPress real estate platform built to demonstrate practical PHP, WordPress, database-backed application development and frontend integration.*
