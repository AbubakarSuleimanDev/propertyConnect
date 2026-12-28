
<?php
/**
 * PropertyConnect Member System
 * Handles member registration, profiles and directory.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register the custom member role.
 */
function pc_register_member_role() {

    if (!get_role('pc_member')) {
        add_role('pc_member', 'PropertyConnect Member', array(
            'read' => true
        ));
    }
}
add_action('init', 'pc_register_member_role');


/**
 * Registration form shortcode.
 *
 * Usage: [pc_member_registration]
 */
function pc_member_registration_shortcode() {

    if (is_user_logged_in()) {
        return '<p>You are already logged in.</p>';
    }

    ob_start();

    if (isset($_GET['pc_status'])) {
        $status = sanitize_key(wp_unslash($_GET['pc_status']));

        if ($status === 'registered') {
            echo '<p class="pc-notice">Registration received successfully. Your application is awaiting administrator approval.</p>';
        } elseif ($status === 'error') {
            echo '<p class="pc-notice">Registration could not be completed. Please check your details and try again.</p>';
        }
    }
    ?>

    <form method="post"
          action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
          class="pc-member-form">

        <input type="hidden" name="action" value="pc_register_member">

        <?php wp_nonce_field('pc_register_member', 'pc_register_nonce'); ?>

        <p>
            <label>Username</label>
            <input type="text" name="username" required>
        </p>

        <p>
            <label>Email Address</label>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Password</label>
            <input type="password" name="password"
                   minlength="12" autocomplete="new-password" required>
        </p>

        <p>
            <label>First Name</label>
            <input type="text" name="first_name" required>
        </p>

        <p>
            <label>Last Name</label>
            <input type="text" name="last_name" required>
        </p>

        <p>
            <label>Company / Organisation</label>
            <input type="text" name="company">
        </p>

        <button type="submit" class="button">
            Create Account
        </button>

    </form>

    <?php

    return ob_get_clean();
}
add_shortcode('pc_member_registration', 'pc_member_registration_shortcode');


/**
 * Process member registration.
 */
function pc_handle_member_registration() {

    if (
        !isset($_POST['pc_register_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['pc_register_nonce'])),
            'pc_register_member'
        )
    ) {
        wp_die('Security verification failed.');
    }

    $redirect = wp_get_referer();

    if (!$redirect) {
        $redirect = home_url('/');
    }

    $username = isset($_POST['username'])
        ? sanitize_user(wp_unslash($_POST['username']))
        : '';

    $email = isset($_POST['email'])
        ? sanitize_email(wp_unslash($_POST['email']))
        : '';

    $password = isset($_POST['password'])
        ? (string) wp_unslash($_POST['password'])
        : '';

    $first_name = isset($_POST['first_name'])
        ? sanitize_text_field(wp_unslash($_POST['first_name']))
        : '';

    $last_name = isset($_POST['last_name'])
        ? sanitize_text_field(wp_unslash($_POST['last_name']))
        : '';

    $company = isset($_POST['company'])
        ? sanitize_text_field(wp_unslash($_POST['company']))
        : '';

    $valid = (
        $username !== '' &&
        validate_username($username) &&
        is_email($email) &&
        strlen($password) >= 12 &&
        $first_name !== '' &&
        $last_name !== '' &&
        !username_exists($username) &&
        !email_exists($email)
    );

    if (!$valid) {
        wp_safe_redirect(
            add_query_arg('pc_status', 'error', $redirect)
        );
        exit;
    }

    $user_id = wp_insert_user(array(
        'user_login' => $username,
        'user_email' => $email,
        'user_pass' => $password,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'display_name' => $first_name . ' ' . $last_name,
        'role' => 'pc_member'
    ));

    if (is_wp_error($user_id)) {
        wp_safe_redirect(
            add_query_arg('pc_status', 'error', $redirect)
        );
        exit;
    }

    update_user_meta($user_id, 'pc_company', $company);
    update_user_meta($user_id, 'pc_membership_status', 'pending');
    update_user_meta($user_id, 'pc_bio', '');

    wp_safe_redirect(
        add_query_arg('pc_status', 'registered', $redirect)
    );
    exit;
}

add_action(
    'admin_post_nopriv_pc_register_member',
    'pc_handle_member_registration'
);


/**
 * Member profile shortcode.
 *
 * Usage: [pc_member_profile]
 */
function pc_member_profile_shortcode() {

    if (!is_user_logged_in()) {
        return '<p>Please log in to access your member profile.</p>';
    }

    $user = wp_get_current_user();

    if (!in_array('pc_member', (array) $user->roles, true)
        && !current_user_can('manage_options')) {
        return '<p>This page is available to registered members only.</p>';
    }

    $company = get_user_meta($user->ID, 'pc_company', true);
    $bio = get_user_meta($user->ID, 'pc_bio', true);
    $website = get_user_meta($user->ID, 'pc_website', true);

    ob_start();

    if (isset($_GET['pc_profile']) &&
        sanitize_key(wp_unslash($_GET['pc_profile'])) === 'updated') {
        echo '<p class="pc-notice">Your profile has been updated.</p>';
    }
    ?>

    <form method="post"
          action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
          class="pc-member-form">

        <input type="hidden" name="action" value="pc_update_profile">

        <?php wp_nonce_field('pc_update_profile', 'pc_profile_nonce'); ?>

        <p>
            <label>First Name</label>
            <input type="text" name="first_name"
                   value="<?php echo esc_attr($user->first_name); ?>"
                   required>
        </p>

        <p>
            <label>Last Name</label>
            <input type="text" name="last_name"
                   value="<?php echo esc_attr($user->last_name); ?>"
                   required>
        </p>

        <p>
            <label>Company / Organisation</label>
            <input type="text" name="company"
                   value="<?php echo esc_attr($company); ?>">
        </p>

        <p>
            <label>Professional Biography</label>
            <textarea name="bio" rows="5"><?php
                echo esc_textarea($bio);
            ?></textarea>
        </p>

        <p>
            <label>Professional Website</label>
            <input type="url" name="website"
                   value="<?php echo esc_attr($website); ?>">
        </p>

        <button type="submit" class="button">
            Save Profile
        </button>

    </form>

    <?php

    return ob_get_clean();
}
add_shortcode('pc_member_profile', 'pc_member_profile_shortcode');


/**
 * Process member profile updates.
 */
function pc_handle_profile_update() {

    if (!is_user_logged_in()) {
        wp_die('You must be logged in.');
    }

    if (
        !isset($_POST['pc_profile_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['pc_profile_nonce'])),
            'pc_update_profile'
        )
    ) {
        wp_die('Security verification failed.');
    }

    $user = wp_get_current_user();

    if (
        !in_array('pc_member', (array) $user->roles, true) &&
        !current_user_can('manage_options')
    ) {
        wp_die('You are not permitted to update this profile.');
    }

    $first_name = sanitize_text_field(
        wp_unslash($_POST['first_name'] ?? '')
    );

    $last_name = sanitize_text_field(
        wp_unslash($_POST['last_name'] ?? '')
    );

    $company = sanitize_text_field(
        wp_unslash($_POST['company'] ?? '')
    );

    $bio = sanitize_textarea_field(
        wp_unslash($_POST['bio'] ?? '')
    );

    $website = esc_url_raw(
        wp_unslash($_POST['website'] ?? '')
    );

    if ($first_name === '' || $last_name === '') {
        wp_die('First name and last name are required.');
    }

    wp_update_user(array(
        'ID' => $user->ID,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'display_name' => $first_name . ' ' . $last_name
    ));

    update_user_meta($user->ID, 'pc_company', $company);
    update_user_meta($user->ID, 'pc_bio', $bio);
    update_user_meta($user->ID, 'pc_website', $website);

    $redirect = wp_get_referer();

    if (!$redirect) {
        $redirect = home_url('/');
    }

    wp_safe_redirect(
        add_query_arg('pc_profile', 'updated', $redirect)
    );
    exit;
}

add_action('admin_post_pc_update_profile', 'pc_handle_profile_update');


/**
 * Public member directory shortcode.
 *
 * Usage: [pc_member_directory]
 */
function pc_member_directory_shortcode() {

    $members = get_users(array(
    'role' => 'pc_member',
    'number' => 100,
    'orderby' => 'display_name',
    'order' => 'ASC',
    'meta_key' => 'pc_membership_status',
    'meta_value' => 'approved'
));

    ob_start();

    echo '<div class="pc-member-directory">';

    if (empty($members)) {

        echo '<p>No members have registered yet.</p>';

    } else {

        foreach ($members as $member) {

            $company = get_user_meta(
                $member->ID,
                'pc_company',
                true
            );

            $bio = get_user_meta(
                $member->ID,
                'pc_bio',
                true
            );

            $website = get_user_meta(
                $member->ID,
                'pc_website',
                true
            );

            echo '<article class="pc-member-card">';

            echo '<h3>' . esc_html($member->display_name) . '</h3>';

            if ($company) {
                echo '<p>' . esc_html($company) . '</p>';
            }

            if ($bio) {
                echo '<p>' . esc_html($bio) . '</p>';
            }

            if ($website) {
                echo '<p><a href="' . esc_url($website) .
                    '" target="_blank" rel="noopener noreferrer">' .
                    'Professional Website</a></p>';
            }

            echo '</article>';
        }
    }

    echo '</div>';

    return ob_get_clean();
}

add_shortcode('pc_member_directory', 'pc_member_directory_shortcode');


/**
 * PROPERTYCONNECT MEMBERSHIP APPROVAL SYSTEM
 */

/**
 * Add membership status to WordPress Users table.
 */
function pc_add_membership_status_column($columns) {
    $columns['pc_membership_status'] = 'Membership Status';
    return $columns;
}
add_filter('manage_users_columns', 'pc_add_membership_status_column');


/**
 * Display membership status and approval actions.
 */
function pc_display_membership_status_column($output, $column_name, $user_id) {

    if ($column_name !== 'pc_membership_status') {
        return $output;
    }

    $user = get_userdata($user_id);

    if (!$user || !in_array('pc_member', (array) $user->roles, true)) {
        return '—';
    }

    $status = get_user_meta(
        $user_id,
        'pc_membership_status',
        true
    );

    if (!$status) {
        $status = 'pending';
    }

    $labels = array(
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected'
    );

    $label = $labels[$status] ?? 'Pending';

    $output = '<strong>' . esc_html($label) . '</strong>';

    if (current_user_can('manage_options')) {

        $actions = array();

        if ($status !== 'approved') {
            $url = wp_nonce_url(
                add_query_arg(
                    array(
                        'action' => 'pc_set_member_status',
                        'member_id' => $user_id,
                        'status' => 'approved'
                    ),
                    admin_url('users.php')
                ),
                'pc_member_status_' . $user_id
            );

            $actions[] = '<a href="' . esc_url($url) . '">Approve</a>';
        }

        if ($status !== 'rejected') {
            $url = wp_nonce_url(
                add_query_arg(
                    array(
                        'action' => 'pc_set_member_status',
                        'member_id' => $user_id,
                        'status' => 'rejected'
                    ),
                    admin_url('users.php')
                ),
                'pc_member_status_' . $user_id
            );

            $actions[] = '<a href="' . esc_url($url) . '">Reject</a>';
        }

        if (!empty($actions)) {
            $output .= '<br><small>' .
                implode(' | ', $actions) .
                '</small>';
        }
    }

    return $output;
}
add_filter(
    'manage_users_custom_column',
    'pc_display_membership_status_column',
    10,
    3
);


/**
 * Process administrator approval or rejection.
 */
function pc_handle_member_status_change() {

    if (!current_user_can('manage_options')) {
        wp_die('You are not authorized to perform this action.');
    }

    $user_id = absint($_GET['member_id'] ?? 0);

    $status = sanitize_key(
        wp_unslash($_GET['status'] ?? '')
    );

    if (!$user_id || !in_array($status, array('approved', 'rejected'), true)) {
        wp_die('Invalid membership request.');
    }

    check_admin_referer('pc_member_status_' . $user_id);

    $user = get_userdata($user_id);

    if (!$user || !in_array('pc_member', (array) $user->roles, true)) {
        wp_die('Member account not found.');
    }

    update_user_meta(
        $user_id,
        'pc_membership_status',
        $status
    );

    wp_safe_redirect(
        add_query_arg(
            'pc_membership_updated',
            $status,
            admin_url('users.php')
        )
    );

    exit;
}
add_action(
    'admin_action_pc_set_member_status',
    'pc_handle_member_status_change'
);


/**
 * Show administrator feedback after approval.
 */
function pc_membership_admin_notice() {

    if (!isset($_GET['pc_membership_updated'])) {
        return;
    }

    if (!current_user_can('manage_options')) {
        return;
    }

    $status = sanitize_key(
        wp_unslash($_GET['pc_membership_updated'])
    );

    if (!in_array($status, array('approved', 'rejected'), true)) {
        return;
    }

    $message = $status === 'approved'
        ? 'Member approved successfully.'
        : 'Member rejected successfully.';

    echo '<div class="notice notice-success is-dismissible"><p>' .
        esc_html($message) .
        '</p></div>';
}
add_action('admin_notices', 'pc_membership_admin_notice');


/**
 * Prevent pending and rejected members from logging in.
 */
function pc_check_member_approval($user, $username, $password) {

    if (is_wp_error($user) || !$user instanceof WP_User) {
        return $user;
    }

    if (!in_array('pc_member', (array) $user->roles, true)) {
        return $user;
    }

    $status = get_user_meta(
        $user->ID,
        'pc_membership_status',
        true
    );

    if ($status !== 'approved') {
        return new WP_Error(
            'pc_membership_not_approved',
            'Your membership application is awaiting administrator approval or has not been approved. Please contact the administrator.'
        );
    }

    return $user;
}
add_filter(
    'authenticate',
    'pc_check_member_approval',
    30,
    3
);


/**
 * Display approved members only in the public directory.
 */
function pc_filter_approved_members($args) {

    if (!isset($args['role']) || $args['role'] !== 'pc_member') {
        return $args;
    }

    $args['meta_query'] = array(
        array(
            'key' => 'pc_membership_status',
            'value' => 'approved',
            'compare' => '='
        )
    );

    return $args;
}





/**
 * PROPERTYCONNECT MEMBER DASHBOARD
 */

/**
 * Get a PropertyConnect page URL by its slug.
 */
function pc_get_page_url($slug) {

    $page = get_page_by_path($slug);

    if ($page && $page->post_status === 'publish') {
        return get_permalink($page->ID);
    }

    return home_url('/');
}


/**
 * Member dashboard shortcode.
 *
 * Usage: [pc_member_dashboard]
 */
function pc_member_dashboard_shortcode() {

    if (!is_user_logged_in()) {
        return '<div class="pc-dashboard-message">
            Please log in to access your member dashboard.
            <a href="' . esc_url(wp_login_url(get_permalink())) . '">
            Log in</a>
        </div>';
    }

    $user = wp_get_current_user();

    if (!in_array('pc_member', (array) $user->roles, true)) {
        return '<p>This dashboard is reserved for registered members.</p>';
    }

    $status = get_user_meta(
        $user->ID,
        'pc_membership_status',
        true
    );

    if ($status !== 'approved') {
        return '<div class="pc-dashboard-message">
            Your membership has not been approved.
            Please contact the administrator.
        </div>';
    }

    // Member information.
    $company = get_user_meta($user->ID, 'pc_company', true);
    $bio = get_user_meta($user->ID, 'pc_bio', true);
    $website = get_user_meta($user->ID, 'pc_website', true);

    // Calculate profile completion.
    $profile_fields = array(
        $user->first_name,
        $user->last_name,
        $company,
        $bio,
        $website
    );

    $completed = 0;

    foreach ($profile_fields as $field) {
        if (!empty(trim((string) $field))) {
            $completed++;
        }
    }

    $completion = round(
        ($completed / count($profile_fields)) * 100
    );

    // Dashboard navigation.
    $profile_url = pc_get_page_url('my-profile');
    $directory_url = pc_get_page_url('our-members');

    $logout_url = wp_logout_url(home_url('/'));

    ob_start();
    ?>

    <div class="pc-dashboard">

        <div class="pc-dashboard-welcome">
            <div>
                <span class="pc-dashboard-label">
                    MEMBER DASHBOARD
                </span>

                <h2>
                    Welcome, <?php
                    echo esc_html(
                        $user->first_name ?: $user->display_name
                    );
                    ?>!
                </h2>

                <p>
                    Welcome to your PropertyConnect member area.
                </p>
            </div>

            <span class="pc-status-approved">
                Approved Member
            </span>
        </div>


        <div class="pc-dashboard-grid">

            <div class="pc-dashboard-card">
                <span>Membership Status</span>
                <h3>Approved</h3>
                <p>Your membership is active.</p>
            </div>

            <div class="pc-dashboard-card">
                <span>Profile Completion</span>
                <h3><?php echo esc_html($completion); ?>%</h3>

                <div class="pc-progress">
                    <div style="width: <?php
                        echo esc_attr($completion);
                    ?>%"></div>
                </div>

                <p>Complete your professional profile.</p>
            </div>

            <div class="pc-dashboard-card">
                <span>Account Type</span>
                <h3>Member</h3>
                <p>PropertyConnect Membership</p>
            </div>

        </div>


        <div class="pc-dashboard-section">

            <h3>Your Account</h3>

            <div class="pc-dashboard-links">

                <a href="<?php echo esc_url($profile_url); ?>"
                   class="pc-dashboard-link">

                    <strong>My Profile</strong>

                    <span>
                        Manage your personal and professional details.
                    </span>

                </a>


                <a href="<?php echo esc_url($directory_url); ?>"
                   class="pc-dashboard-link">

                    <strong>Member Directory</strong>

                    <span>
                        Explore other PropertyConnect members.
                    </span>

                </a>


                <a href="<?php echo esc_url($logout_url); ?>"
                   class="pc-dashboard-link">

                    <strong>Log Out</strong>

                    <span>
                        Securely end your current session.
                    </span>

                </a>

            </div>

        </div>


        <div class="pc-dashboard-account">

            <h3>Account Information</h3>

            <p>
                <strong>Name:</strong>
                <?php echo esc_html($user->display_name); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo esc_html($user->user_email); ?>
            </p>

            <p>
                <strong>Organisation:</strong>
                <?php echo esc_html($company ?: 'Not provided'); ?>
            </p>

            <p>
                <strong>Member Since:</strong>
                <?php
                echo esc_html(
                    wp_date(
                        get_option('date_format'),
                        strtotime($user->user_registered)
                    )
                );
                ?>
            </p>

        </div>

    </div>

    <?php

    return ob_get_clean();
}

add_shortcode(
    'pc_member_dashboard',
    'pc_member_dashboard_shortcode'
);
