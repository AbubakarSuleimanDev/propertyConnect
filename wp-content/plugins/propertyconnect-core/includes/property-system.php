
<?php
/**
 * PropertyConnect Property Management System
 */

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Property submission form.
 *
 * Shortcode: [pc_property_submission]
 */
function pc_property_submission_shortcode() {

    if (!is_user_logged_in()) {
        return '<p>Please log in to submit a property.</p>';
    }

    $user = wp_get_current_user();

    if (!in_array('pc_member', (array) $user->roles, true)) {
        return '<p>Only registered members can submit properties.</p>';
    }

    $membership_status = get_user_meta(
        $user->ID,
        'pc_membership_status',
        true
    );

    if ($membership_status !== 'approved') {
        return '<p>Your membership must be approved before submitting properties.</p>';
    }

    ob_start();

    if (isset($_GET['pc_property_status'])) {

        $status = sanitize_key(
            wp_unslash($_GET['pc_property_status'])
        );

        if ($status === 'submitted') {
            echo '<p class="pc-property-notice">
                Property submitted successfully.
                It is awaiting administrator review.
            </p>';
        }
    }
    ?>

    <form
        class="pc-property-form"
        method="post"
        enctype="multipart/form-data"
        action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
    >

        <input type="hidden"
               name="action"
               value="pc_submit_property">

        <?php wp_nonce_field(
            'pc_submit_property',
            'pc_property_nonce'
        ); ?>

        <p>
            <label>Property Title *</label>
            <input
                type="text"
                name="property_title"
                maxlength="150"
                required
            >
        </p>

        <p>
            <label>Property Description *</label>
            <textarea
                name="property_description"
                rows="6"
                required
            ></textarea>
        </p>

        <p>
            <label>Property Type *</label>

            <select name="property_type" required>
                <option value="">Select property type</option>
                <option value="Residential">Residential</option>
                <option value="Commercial">Commercial</option>
                <option value="Land">Land</option>
                <option value="Industrial">Industrial</option>
                <option value="Mixed Use">Mixed Use</option>
                <option value="Other">Other</option>
            </select>
        </p>

        <p>
            <label>Property Location *</label>
            <input
                type="text"
                name="property_location"
                maxlength="200"
                placeholder="City, State, Country"
                required
            >
        </p>

        <p>
            <label>Asking Price / Investment Value</label>
            <input
                type="text"
                name="property_price"
                maxlength="100"
                placeholder="e.g. ₦50,000,000"
            >
        </p>

        <p>
            <label>Featured Property Photograph</label>
            <input
                type="file"
                name="property_image"
                accept="image/jpeg,image/png,image/webp"
            >
            <small>
                JPEG, PNG or WebP. Maximum file size: 5MB.
            </small>
        </p>

        <p>
            <label>Additional Property Photographs (Optional)</label>

            <input
                type="file"
                name="property_gallery[]"
                accept="image/jpeg,image/png,image/webp"
                multiple
            >

            <small>
                Upload up to 10 additional photographs.
                JPEG, PNG or WebP. Maximum 5MB per photograph.
            </small>
        </p>

        <button type="submit">
            Submit Property
        </button>

    </form>

    <?php

    return ob_get_clean();
}

add_shortcode(
    'pc_property_submission',
    'pc_property_submission_shortcode'
);


/**
 * Process property submission.
 */
function pc_handle_property_submission() {

    if (!is_user_logged_in()) {
        wp_die('Please log in to continue.');
    }

    $user = wp_get_current_user();

    if (!in_array('pc_member', (array) $user->roles, true)) {
        wp_die('Only members can submit properties.');
    }

    $membership_status = get_user_meta(
        $user->ID,
        'pc_membership_status',
        true
    );

    if ($membership_status !== 'approved') {
        wp_die('Your membership is not approved.');
    }

    if (
        !isset($_POST['pc_property_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['pc_property_nonce'])
            ),
            'pc_submit_property'
        )
    ) {
        wp_die('Security verification failed.');
    }

    $title = sanitize_text_field(
        wp_unslash($_POST['property_title'] ?? '')
    );

    $description = sanitize_textarea_field(
        wp_unslash($_POST['property_description'] ?? '')
    );

    $type = sanitize_text_field(
        wp_unslash($_POST['property_type'] ?? '')
    );

    $location = sanitize_text_field(
        wp_unslash($_POST['property_location'] ?? '')
    );

    $price = sanitize_text_field(
        wp_unslash($_POST['property_price'] ?? '')
    );

    $allowed_types = array(
        'Residential',
        'Commercial',
        'Land',
        'Industrial',
        'Mixed Use',
        'Other'
    );

    if (
        $title === '' ||
        $description === '' ||
        $location === '' ||
        !in_array($type, $allowed_types, true)
    ) {
        wp_die('Please provide all required property information.');
    }

    // Validate optional image before creating the property.
    if (
        isset($_FILES['property_image']) &&
        $_FILES['property_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        $file = $_FILES['property_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            wp_die('The image upload failed.');
        }

        if ($file['size'] > 5 * MB_IN_BYTES) {
            wp_die('The image must not exceed 5MB.');
        }

        $checked = wp_check_filetype_and_ext(
            $file['tmp_name'],
            $file['name']
        );

        $allowed_mimes = array(
            'image/jpeg',
            'image/png',
            'image/webp'
        );

        if (!in_array($checked['type'], $allowed_mimes, true)) {
            wp_die('Only JPEG, PNG and WebP images are permitted.');
        }
    }


    // Validate additional gallery photographs.
    $gallery_uploads = pc_prepare_property_gallery_uploads(
        $_FILES['property_gallery'] ?? array()
    );

    if (is_wp_error($gallery_uploads)) {
        wp_die(esc_html($gallery_uploads->get_error_message()));
    }
    // Create property as pending for administrator review.
    $property_id = wp_insert_post(array(
        'post_type' => 'pc_property',
        'post_title' => $title,
        'post_content' => $description,
        'post_status' => 'pending',
        'post_author' => $user->ID
    ), true);

    if (is_wp_error($property_id)) {
        wp_die('Unable to create property submission.');
    }

    update_post_meta(
        $property_id,
        'pc_property_type',
        $type
    );

    update_post_meta(
        $property_id,
        'pc_property_location',
        $location
    );

    update_post_meta(
        $property_id,
        'pc_property_price',
        $price
    );

    // Process the optional featured image.
    if (
        isset($_FILES['property_image']) &&
        $_FILES['property_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $attachment_id = media_handle_upload(
            'property_image',
            $property_id
        );

        if (is_wp_error($attachment_id)) {
            wp_delete_post($property_id, true);
            wp_die('Image upload failed. Please try again.');
        }

        set_post_thumbnail(
            $property_id,
            $attachment_id
        );
    }

    // Save additional property gallery photographs.
    pc_save_property_gallery(
        $property_id,
        $gallery_uploads
    );

    $redirect = wp_get_referer();

    if (!$redirect) {
        $redirect = home_url('/');
    }

    wp_safe_redirect(
        add_query_arg(
            'pc_property_status',
            'submitted',
            $redirect
        )
    );

    exit;
}

add_action(
    'admin_post_pc_submit_property',
    'pc_handle_property_submission'
);



/**
 * Display property information in WordPress admin.
 */

/**
 * Add property information panel.
 */
function pc_add_property_details_box() {

    add_meta_box(
        'pc_property_details',
        'PropertyConnect Property Information',
        'pc_render_property_details_box',
        'pc_property',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'pc_add_property_details_box');


/**
 * Render property information and featured photograph.
 */
function pc_render_property_details_box($post) {

    $type = get_post_meta(
        $post->ID,
        'pc_property_type',
        true
    );

    $location = get_post_meta(
        $post->ID,
        'pc_property_location',
        true
    );

    $price = get_post_meta(
        $post->ID,
        'pc_property_price',
        true
    );

    $image_id = get_post_thumbnail_id($post->ID);

    echo '<table class="widefat striped">';

    echo '<tr><th>Property Type</th><td>' .
        esc_html($type ?: 'Not specified') .
        '</td></tr>';

    echo '<tr><th>Location</th><td>' .
        esc_html($location ?: 'Not specified') .
        '</td></tr>';

    echo '<tr><th>Asking Price</th><td>' .
        esc_html($price ?: 'Not specified') .
        '</td></tr>';

    echo '</table>';

    echo '<h3>Property Photograph</h3>';

    if ($image_id) {

        echo wp_get_attachment_image(
            $image_id,
            'large',
            false,
            array(
                'style' => 'max-width:100%;height:auto;border-radius:8px;'
            )
        );

    } else {

        echo '<p>No featured photograph attached.</p>';

    }
}



/**
 * PropertyConnect Member Property Dashboard.
 *
 * Shortcode: [pc_member_properties]
 */
function pc_member_properties_dashboard_shortcode() {

    // Require login.
    if (!is_user_logged_in()) {
        return '<p>Please log in to manage your properties.</p>';
    }

    $user = wp_get_current_user();

    // Confirm membership role.
    if (!in_array('pc_member', (array) $user->roles, true)) {
        return '<p>Only registered members can access property management.</p>';
    }

    // Confirm membership approval.
    $membership_status = get_user_meta(
        $user->ID,
        'pc_membership_status',
        true
    );

    if ($membership_status !== 'approved') {
        return '<p>Your membership must be approved to manage properties.</p>';
    }

    // Retrieve only properties belonging to the logged-in member.
    $properties = new WP_Query(array(
        'post_type'      => 'pc_property',
        'post_status'    => array(
            'pending',
            'publish',
            'draft',
            'private'
        ),
        'author'         => $user->ID,
        'posts_per_page' => -1,
        'orderby'        => 'date',
        'order'          => 'DESC'
    ));

    ob_start();

    echo '<div class="pc-member-properties">';
    if (isset($_GET['pc_property_status'])) {

    $notice = sanitize_key(
        wp_unslash($_GET['pc_property_status'])
    );

    if ($notice === 'withdrawn') {
        echo '<p class="pc-property-notice">
            Property withdrawn successfully.
        </p>';
    }
}

    echo '<h2>My Properties</h2>';

    echo '<p>Manage and track the properties you have submitted to PropertyConnect.</p>';

    if ($properties->have_posts()) {

        echo '<div class="pc-property-list">';

        while ($properties->have_posts()) {

            $properties->the_post();

            $property_id = get_the_ID();

            $type = get_post_meta(
                $property_id,
                'pc_property_type',
                true
            );

            $location = get_post_meta(
                $property_id,
                'pc_property_location',
                true
            );

            $price = get_post_meta(
                $property_id,
                'pc_property_price',
                true
            );

            $status = get_post_status($property_id);

            $status_labels = array(
                'pending' => 'Awaiting Review',
                'publish' => 'Published',
                'draft'   => 'Draft',
                'private' => 'Private'
            );

            $status_label = isset($status_labels[$status])
                ? $status_labels[$status]
                : ucfirst($status);

            echo '<div class="pc-property-card">';

            // Featured photograph.
            if (has_post_thumbnail($property_id)) {

                echo '<div class="pc-property-image">';

                echo get_the_post_thumbnail(
                    $property_id,
                    'medium'
                );

                echo '</div>';
            }

            echo '<div class="pc-property-information">';

            echo '<h3>' . esc_html(get_the_title()) . '</h3>';

            echo '<p><strong>Property Type:</strong> ' .
                esc_html($type ?: 'Not specified') .
                '</p>';

            echo '<p><strong>Location:</strong> ' .
                esc_html($location ?: 'Not specified') .
                '</p>';

            echo '<p><strong>Asking Price:</strong> ' .
                esc_html($price ?: 'Not specified') .
                '</p>';

            echo '<p><strong>Status:</strong> ' .
                esc_html($status_label) .
                '</p>';

            // Show public link only for published properties.
            if ($status === 'publish') {

                echo '<a href="' .
                    esc_url(get_permalink($property_id)) .
                    '" target="_blank" rel="noopener noreferrer">';
                echo 'View Published Property';
                echo '</a>';
            }

            echo '<p><a href="' .
                esc_url(add_query_arg(
                    'property_id',
                    $property_id,
                    home_url('/edit-property/')
                )) .
                '">Edit Property</a></p>';


                // Property withdrawal form.
                echo '<form method="post"
                    action="' . esc_url(admin_url('admin-post.php')) . '"
                    onsubmit="return confirm(\'Are you sure you want to withdraw this property?\');">';

                echo '<input type="hidden" name="action" value="pc_withdraw_property">';

                echo '<input type="hidden" name="property_id" value="' .
                    esc_attr($property_id) . '">';

                wp_nonce_field(
                    'pc_withdraw_property_' . $property_id,
                    'pc_withdraw_property_nonce'
                );

                echo '<button type="submit" class="pc-withdraw-property-button">';
                echo 'Withdraw Property';
                echo '</button>';

                echo '</form>';


            echo '</div>';

            echo '</div>';
        }

        echo '</div>';

    } else {

        echo '<p>You have not submitted any properties yet.</p>';

    }

    echo '</div>';

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode(
    'pc_member_properties',
    'pc_member_properties_dashboard_shortcode'
);



/**
 * PropertyConnect Member Property Editing.
 *
 * Shortcode: [pc_edit_property]
 */

/**
 * Display the property editing form.
 */
function pc_member_edit_property_shortcode() {

    if (!is_user_logged_in()) {
        return '<p>Please log in to edit your properties.</p>';
    }

    $user = wp_get_current_user();

    if (!in_array('pc_member', (array) $user->roles, true)) {
        return '<p>Only registered members can edit properties.</p>';
    }

    if (
        get_user_meta($user->ID, 'pc_membership_status', true)
        !== 'approved'
    ) {
        return '<p>Your membership must be approved.</p>';
    }

    $property_id = absint($_GET['property_id'] ?? 0);

    $property = get_post($property_id);

    // Verify that this property belongs to the logged-in member.
    if (
        !$property ||
        $property->post_type !== 'pc_property' ||
        (int) $property->post_author !== (int) $user->ID ||
        !in_array(
            $property->post_status,
            array('pending', 'publish', 'draft', 'private'),
            true
        )
    ) {
        return '<p>Property not found or you are not authorised to edit it.</p>';
    }

    $type = get_post_meta($property_id, 'pc_property_type', true);
    $location = get_post_meta($property_id, 'pc_property_location', true);
    $price = get_post_meta($property_id, 'pc_property_price', true);

    $allowed_types = array(
        'Residential',
        'Commercial',
        'Land',
        'Industrial',
        'Mixed Use',
        'Other'
    );

    ob_start();

    if (
        isset($_GET['pc_edit_status']) &&
        sanitize_key(wp_unslash($_GET['pc_edit_status'])) === 'updated'
    ) {
        echo '<p class="pc-property-notice">Property updated successfully.</p>';
    }
    ?>

    <div class="pc-edit-property">

        <h2>Edit Property</h2>

        <form
            class="pc-property-form"
            method="post"
            enctype="multipart/form-data"
            action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
        >

            <input type="hidden" name="action" value="pc_update_property">

            <input
                type="hidden"
                name="property_id"
                value="<?php echo esc_attr($property_id); ?>"
            >

            <?php wp_nonce_field(
                'pc_update_property_' . $property_id,
                'pc_update_property_nonce'
            ); ?>

            <p>
                <label>Property Title *</label>
                <input
                    type="text"
                    name="property_title"
                    maxlength="150"
                    value="<?php echo esc_attr($property->post_title); ?>"
                    required
                >
            </p>

            <p>
                <label>Property Description *</label>
                <textarea
                    name="property_description"
                    rows="6"
                    required
                ><?php echo esc_textarea($property->post_content); ?></textarea>
            </p>

            <p>
                <label>Property Type *</label>

                <select name="property_type" required>
                    <option value="">Select property type</option>

                    <?php foreach ($allowed_types as $option) : ?>
                        <option
                            value="<?php echo esc_attr($option); ?>"
                            <?php selected($type, $option); ?>
                        >
                            <?php echo esc_html($option); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </p>

            <p>
                <label>Property Location *</label>
                <input
                    type="text"
                    name="property_location"
                    maxlength="200"
                    value="<?php echo esc_attr($location); ?>"
                    required
                >
            </p>

            <p>
                <label>Asking Price / Investment Value</label>
                <input
                    type="text"
                    name="property_price"
                    maxlength="100"
                    value="<?php echo esc_attr($price); ?>"
                >
            </p>

            <p>
                <label>Current Featured Photograph</label>
            </p>

            <?php
            if (has_post_thumbnail($property_id)) {
                echo get_the_post_thumbnail(
                    $property_id,
                    'medium',
                    array(
                        'style' => 'max-width:250px;height:auto;display:block;'
                    )
                );
            } else {
                echo '<p>No photograph currently attached.</p>';
            }

            
            ?>

                        <?php
            // Retrieve additional property gallery photographs.
            $gallery_ids = get_post_meta(
                $property_id,
                'pc_property_gallery',
                true
            );

            if (!empty($gallery_ids) && is_array($gallery_ids)) :
            ?>

                <div class="pc-property-gallery-editor">

                    <h3>Additional Property Photographs</h3>

                    <div style="display:flex;flex-wrap:wrap;gap:15px;">

                        <?php foreach ($gallery_ids as $attachment_id) : ?>

                            <?php
                            $gallery_image = wp_get_attachment_image(
                                $attachment_id,
                                'medium',
                                false,
                                array(
                                    'style' => 'width:180px;height:140px;object-fit:cover;'
                                )
                            );
                            ?>

                            <?php if ($gallery_image) : ?>

    <div style="text-align:center;">

        <?php echo $gallery_image; ?>

        <?php
        $remove_url = add_query_arg(
            array(
                'action' => 'pc_remove_property_gallery_image',
                'property_id' => $property_id,
                'attachment_id' => $attachment_id
            ),
            admin_url('admin-post.php')
        );

        $remove_url = wp_nonce_url(
            $remove_url,
            'pc_remove_gallery_' . $property_id . '_' . $attachment_id
        );
        ?>

        <p>
            <a
                href="<?php echo esc_url($remove_url); ?>"
                style="color:#b91c1c;font-weight:bold;"
                onclick="return confirm('Remove this photograph from the property gallery?');"
            >
                Remove Photograph
            </a>
        </p>

    </div>

<?php endif; ?>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php else : ?>

                <p>No additional gallery photographs uploaded yet.</p>

            <?php endif; ?>

            <p>
                <label>Replace Featured Photograph (Optional)</label>
                <input
                    type="file"
                    name="property_image"
                    accept="image/jpeg,image/png,image/webp"
                >
                <small>
                    JPEG, PNG or WebP. Maximum file size: 5MB.
                    Leave empty to keep the current photograph.
                </small>
            </p>

            <p>
                <label>Add More Property Photographs</label>

                <input
                    type="file"
                    name="property_gallery[]"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                >

                <small>
                    Select up to 10 additional photographs.
                    JPEG, PNG or WebP. Maximum 5MB per photograph.
                    Existing gallery photographs will be preserved.
                </small>
            </p>

            <button type="submit">Save Property Changes</button>

        </form>

        <p>
            <a href="<?php echo esc_url(home_url('/my-properties/')); ?>">
                Back to My Properties
            </a>
        </p>

    </div>

    <?php

    return ob_get_clean();
}

add_shortcode(
    'pc_edit_property',
    'pc_member_edit_property_shortcode'
);


/**
 * Process member property updates securely.
 */
function pc_handle_member_property_update() {

    if (!is_user_logged_in()) {
        wp_die('Please log in to continue.');
    }

    $user = wp_get_current_user();

    if (
        !in_array('pc_member', (array) $user->roles, true) ||
        get_user_meta($user->ID, 'pc_membership_status', true) !== 'approved'
    ) {
        wp_die('You are not authorised to edit properties.');
    }

    $property_id = absint($_POST['property_id'] ?? 0);

    $property = get_post($property_id);

    // Verify ownership and property status again before saving.
    if (
        !$property ||
        $property->post_type !== 'pc_property' ||
        (int) $property->post_author !== (int) $user->ID ||
        !in_array(
            $property->post_status,
            array('pending', 'publish', 'draft', 'private'),
            true
        )
    ) {
        wp_die('Property not found or access denied.');
    }

    if (
        !isset($_POST['pc_update_property_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['pc_update_property_nonce'])
            ),
            'pc_update_property_' . $property_id
        )
    ) {
        wp_die('Security verification failed.');
    }

    $title = sanitize_text_field(
        wp_unslash($_POST['property_title'] ?? '')
    );

    $description = sanitize_textarea_field(
        wp_unslash($_POST['property_description'] ?? '')
    );

    $type = sanitize_text_field(
        wp_unslash($_POST['property_type'] ?? '')
    );

    $location = sanitize_text_field(
        wp_unslash($_POST['property_location'] ?? '')
    );

    $price = sanitize_text_field(
        wp_unslash($_POST['property_price'] ?? '')
    );

    $allowed_types = array(
        'Residential',
        'Commercial',
        'Land',
        'Industrial',
        'Mixed Use',
        'Other'
    );

    if (
        $title === '' ||
        $description === '' ||
        $location === '' ||
        !in_array($type, $allowed_types, true)
    ) {
        wp_die('Please complete all required property fields correctly.');
    }

    // Validate a replacement image, if one was supplied.
    if (
        isset($_FILES['property_image']) &&
        $_FILES['property_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        $file = $_FILES['property_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            wp_die('The photograph upload failed.');
        }

        if ($file['size'] > 5 * MB_IN_BYTES) {
            wp_die('The photograph must not exceed 5MB.');
        }

        $checked = wp_check_filetype_and_ext(
            $file['tmp_name'],
            $file['name']
        );

        $allowed_mimes = array(
            'image/jpeg',
            'image/png',
            'image/webp'
        );

        if (!in_array($checked['type'], $allowed_mimes, true)) {
            wp_die('Only JPEG, PNG and WebP photographs are permitted.');
        }
    }


    // Validate additional gallery photographs, if supplied.
    $gallery_uploads = array();

    if (
        isset($_FILES['property_gallery']) &&
        !empty($_FILES['property_gallery']['name'][0])
    ) {

        $gallery_uploads = pc_prepare_property_gallery_uploads(
            $_FILES['property_gallery']
        );

        if (is_wp_error($gallery_uploads)) {
            wp_die(
                esc_html($gallery_uploads->get_error_message())
            );
        }
    }
    // Update the existing property without changing its current status.
    $updated = wp_update_post(
        array(
            'ID' => $property_id,
            'post_title' => $title,
            'post_content' => $description
        ),
        true
    );

    if (is_wp_error($updated)) {
        wp_die('Unable to update the property.');
    }

    update_post_meta($property_id, 'pc_property_type', $type);
    update_post_meta($property_id, 'pc_property_location', $location);
    update_post_meta($property_id, 'pc_property_price', $price);

    // Upload and attach a replacement photograph if supplied.
    if (
        isset($_FILES['property_image']) &&
        $_FILES['property_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $attachment_id = media_handle_upload(
            'property_image',
            $property_id
        );

        if (is_wp_error($attachment_id)) {
            wp_die('Property details were saved, but the photograph upload failed.');
        }

        set_post_thumbnail($property_id, $attachment_id);
    }


    // Save additional gallery photographs.
    if (!empty($gallery_uploads)) {

        pc_save_property_gallery(
            $property_id,
            $gallery_uploads
        );
    }

    wp_safe_redirect(
        add_query_arg(
            'pc_edit_status',
            'updated',
            home_url('/my-properties/')
        )
    );

    exit;
}

add_action(
    'admin_post_pc_update_property',
    'pc_handle_member_property_update'
);



/**
 * PropertyConnect Member Property Withdrawal.
 *
 * Members can withdraw only their own properties.
 * Withdrawn properties are moved to WordPress Trash.
 */

function pc_handle_member_property_withdrawal() {

    if (!is_user_logged_in()) {
        wp_die('Please log in to continue.');
    }

    $user = wp_get_current_user();

    // Verify approved membership.
    if (
        !in_array('pc_member', (array) $user->roles, true) ||
        get_user_meta($user->ID, 'pc_membership_status', true) !== 'approved'
    ) {
        wp_die('You are not authorised to withdraw properties.');
    }

    $property_id = absint($_POST['property_id'] ?? 0);

    $property = get_post($property_id);

    // Verify property ownership and status.
    if (
        !$property ||
        $property->post_type !== 'pc_property' ||
        (int) $property->post_author !== (int) $user->ID ||
        !in_array(
            $property->post_status,
            array('pending', 'publish', 'draft', 'private'),
            true
        )
    ) {
        wp_die('Property not found or access denied.');
    }

    // Verify request security token.
    if (
        !isset($_POST['pc_withdraw_property_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['pc_withdraw_property_nonce'])
            ),
            'pc_withdraw_property_' . $property_id
        )
    ) {
        wp_die('Security verification failed.');
    }

    // Move property to WordPress Trash.
    $result = wp_trash_post($property_id);

    if (!$result) {
        wp_die('Unable to withdraw this property. Please try again.');
    }

    // Return to the member property dashboard.
    wp_safe_redirect(
        add_query_arg(
            'pc_property_status',
            'withdrawn',
            home_url('/my-properties/')
        )
    );

    exit;
}

add_action(
    'admin_post_pc_withdraw_property',
    'pc_handle_member_property_withdrawal'
);



/**
 * PropertyConnect Gallery Upload Helpers.
 */

/**
 * Convert multiple uploaded files into individual file arrays
 * and validate them before processing.
 */
function pc_prepare_property_gallery_uploads($files) {

    $uploads = array();

    if (
        !isset($files['name']) ||
        !is_array($files['name'])
    ) {
        return $uploads;
    }

    $count = count($files['name']);

    if ($count > 10) {
        return new WP_Error(
            'gallery_limit',
            'You can upload a maximum of 10 additional photographs.'
        );
    }

    for ($i = 0; $i < $count; $i++) {

        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            return new WP_Error(
                'gallery_upload_error',
                'One of the gallery photographs could not be uploaded.'
            );
        }

        $file = array(
            'name'     => $files['name'][$i],
            'type'     => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i]
        );

        if (
            !is_uploaded_file($file['tmp_name']) ||
            $file['size'] > 5 * MB_IN_BYTES
        ) {
            return new WP_Error(
                'gallery_file_invalid',
                'A gallery photograph is invalid or exceeds 5MB.'
            );
        }

        $checked = wp_check_filetype_and_ext(
            $file['tmp_name'],
            $file['name']
        );

        $allowed_mimes = array(
            'image/jpeg',
            'image/png',
            'image/webp'
        );

        if (!in_array($checked['type'], $allowed_mimes, true)) {
            return new WP_Error(
                'gallery_file_type',
                'Only JPEG, PNG and WebP gallery photographs are permitted.'
            );
        }

        $uploads[] = $file;
    }

    return $uploads;
}


/**
 * Attach validated gallery photographs to a property.
 */

function pc_save_property_gallery($property_id, $uploads) {

    if (empty($uploads)) {
        return array();
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    // Retrieve existing gallery photographs.
    $existing_gallery = get_post_meta(
        $property_id,
        'pc_property_gallery',
        true
    );

    if (!is_array($existing_gallery)) {
        $existing_gallery = array();
    }

    $gallery_ids = array_map('absint', $existing_gallery);

    // Upload the new photographs.
    foreach ($uploads as $file) {

        $_FILES['pc_gallery_single'] = $file;

        $attachment_id = media_handle_upload(
            'pc_gallery_single',
            $property_id
        );

        unset($_FILES['pc_gallery_single']);

        if (is_wp_error($attachment_id)) {
            continue;
        }

        $gallery_ids[] = (int) $attachment_id;
    }

    // Preserve existing photographs and add the new ones.
    $gallery_ids = array_values(
        array_unique($gallery_ids)
    );

    update_post_meta(
        $property_id,
        'pc_property_gallery',
        $gallery_ids
    );

    return $gallery_ids;
}


/**
 * Remove one photograph from a member's property gallery.
 */
function pc_handle_property_gallery_image_removal() {

    if (!is_user_logged_in()) {
        wp_die('Please log in to continue.');
    }

    $user = wp_get_current_user();

    if (
        !in_array('pc_member', (array) $user->roles, true) ||
        get_user_meta($user->ID, 'pc_membership_status', true) !== 'approved'
    ) {
        wp_die('You are not authorised to remove photographs.');
    }

    $property_id = absint($_GET['property_id'] ?? 0);
    $attachment_id = absint($_GET['attachment_id'] ?? 0);

    $property = get_post($property_id);

    // Verify property ownership and status.
    if (
        !$property ||
        $property->post_type !== 'pc_property' ||
        (int) $property->post_author !== (int) $user->ID ||
        !in_array(
            $property->post_status,
            array('pending', 'publish', 'draft', 'private'),
            true
        )
    ) {
        wp_die('Property not found or access denied.');
    }

    // Verify the security nonce.
    $nonce = sanitize_text_field(
        wp_unslash($_GET['_wpnonce'] ?? '')
    );

    if (
        !wp_verify_nonce(
            $nonce,
            'pc_remove_gallery_' . $property_id . '_' . $attachment_id
        )
    ) {
        wp_die('Security verification failed.');
    }

    // Retrieve the existing gallery.
    $gallery_ids = get_post_meta(
        $property_id,
        'pc_property_gallery',
        true
    );

    if (!is_array($gallery_ids) || empty($gallery_ids)) {
        wp_die('No gallery photographs were found.');
    }

    // Confirm that the requested photograph belongs to this gallery.
    if (!in_array($attachment_id, array_map('absint', $gallery_ids), true)) {
        wp_die('This photograph does not belong to the property gallery.');
    }

    // Remove only the selected photograph ID.
    $updated_gallery = array();

    foreach ($gallery_ids as $image_id) {

        if (absint($image_id) !== $attachment_id) {
            $updated_gallery[] = absint($image_id);
        }
    }

    update_post_meta(
        $property_id,
        'pc_property_gallery',
        array_values($updated_gallery)
    );

    // Return to the property's editing page.
    wp_safe_redirect(
        add_query_arg(
            array(
                'property_id' => $property_id,
                'pc_gallery_status' => 'removed'
            ),
            home_url('/edit-property/')
        )
    );

    exit;
}

add_action(
    'admin_post_pc_remove_property_gallery_image',
    'pc_handle_property_gallery_image_removal'
);
