<?php
/**
 * Plugin Name: Agency Candidate Portal & CV Submission
 * Plugin URI:  https://recruitingagency.com/
 * Description: Modern, multi-step CV Submission & Candidate Management Portal for recruitment agencies. Includes Custom Post Types, dynamic application forms, drag-and-drop file uploads, admin status management, and email notifications.
 * Version:     1.0.0
 * Author:      Recruitment Agency Development Team
 * Text Domain: agency-candidate-portal
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Agency_Candidate_Portal {

    const POST_TYPE = 'agency_candidate';
    const NONCE_ACTION = 'agency_cv_submit_nonce_action';

    public function __construct() {
        // Register Post Type & Taxonomy
        add_action('init', array($this, 'register_post_type'));
        add_action('init', array($this, 'register_shortcodes'));

        // Admin Meta Boxes
        add_action('add_meta_boxes', array($this, 'add_candidate_meta_boxes'));
        add_action('save_post_' . self::POST_TYPE, array($this, 'save_candidate_meta'));

        // Admin Columns
        add_filter('manage_' . self::POST_TYPE . '_posts_columns', array($this, 'set_candidate_columns'));
        add_action('manage_' . self::POST_TYPE . '_posts_custom_column', array($this, 'render_candidate_columns'), 10, 2);

        // AJAX Handlers
        add_action('wp_ajax_agency_submit_cv_application', array($this, 'handle_ajax_submission'));
        add_action('wp_ajax_nopriv_agency_submit_cv_application', array($this, 'handle_ajax_submission'));

        // Enqueue Scripts & Styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    /**
     * Register Custom Post Type for Candidates
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Candidates', 'Post type general name', 'agency-candidate-portal'),
            'singular_name'         => _x('Candidate', 'Post type singular name', 'agency-candidate-portal'),
            'menu_name'             => _x('Candidates', 'Admin Menu text', 'agency-candidate-portal'),
            'name_admin_bar'        => _x('Candidate', 'Add New on Toolbar', 'agency-candidate-portal'),
            'add_new'               => __('Add New Candidate', 'agency-candidate-portal'),
            'add_new_item'          => __('Add New Candidate Application', 'agency-candidate-portal'),
            'new_item'              => __('New Candidate', 'agency-candidate-portal'),
            'edit_item'             => __('Review Candidate Profile', 'agency-candidate-portal'),
            'view_item'             => __('View Candidate', 'agency-candidate-portal'),
            'all_items'             => __('All Applications', 'agency-candidate-portal'),
            'search_items'          => __('Search Candidates', 'agency-candidate-portal'),
            'not_found'             => __('No candidates found.', 'agency-candidate-portal'),
            'not_found_in_trash'    => __('No candidates found in Trash.', 'agency-candidate-portal')
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => 'candidate'),
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => 25,
            'menu_icon'          => 'dashicons-id-alt',
            'supports'           => array('title')
        );

        register_post_type(self::POST_TYPE, $args);
    }

    /**
     * Enqueue Assets
     */
    public function enqueue_frontend_assets() {
        wp_register_style('agency-candidate-css', plugins_url('/assets/css/candidate-portal.css', dirname(__FILE__)), array(), '1.0.0');
        wp_register_script('agency-candidate-js', plugins_url('/assets/js/candidate-portal.js', dirname(__FILE__)), array('jquery'), '1.0.0', true);

        wp_localize_script('agency-candidate-js', 'AgencyPortalVars', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce(self::NONCE_ACTION)
        ));
    }

    public function enqueue_admin_assets($hook) {
        if ('post.php' === $hook || 'post-new.php' === $hook || 'edit.php' === $hook) {
            wp_enqueue_style('agency-admin-candidate-css', plugins_url('/assets/css/candidate-portal.css', dirname(__FILE__)), array(), '1.0.0');
        }
    }

    /**
     * Shortcode: [agency_cv_submission]
     */
    public function register_shortcodes() {
        add_shortcode('agency_cv_submission', array($this, 'render_shortcode_form'));
    }

    public function render_shortcode_form($atts) {
        wp_enqueue_style('agency-candidate-css');
        wp_enqueue_script('agency-candidate-js');
        ob_start();
        include plugin_dir_path(dirname(__FILE__)) . '../submit-cv.html';
        return ob_get_clean();
    }

    /**
     * Meta Boxes
     */
    public function add_candidate_meta_boxes() {
        add_meta_box(
            'agency_candidate_details',
            __('Candidate Profile & Application Details', 'agency-candidate-portal'),
            array($this, 'render_candidate_meta_box'),
            self::POST_TYPE,
            'normal',
            'high'
        );
    }

    public function render_candidate_meta_box($post) {
        wp_nonce_field('agency_save_candidate_meta', 'agency_candidate_meta_nonce');

        $data = get_post_meta($post->ID, '_agency_candidate_data', true) ?: array();
        $status = get_post_meta($post->ID, '_agency_application_status', true) ?: 'New';
        $notes = get_post_meta($post->ID, '_agency_internal_notes', true) ?: array();
        ?>
        <div style="padding: 15px; background: #f8fafc; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div>
                    <label><strong>Application Status:</strong></label>
                    <select name="agency_application_status" style="font-weight: bold; margin-left: 10px;">
                        <?php
                        $statuses = array('New', 'Under Review', 'Shortlisted', 'Interview Scheduled', 'Selected', 'Placed', 'Rejected', 'On Hold');
                        foreach ($statuses as $s) {
                            printf('<option value="%s" %s>%s</option>', esc_attr($s), selected($status, $s, false), esc_html($s));
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <strong>Ref Number:</strong> <?php echo esc_html($post->post_title); ?>
                </div>
            </div>

            <table class="form-table">
                <tr>
                    <th>Email Address:</th>
                    <td><?php echo esc_html($data['email'] ?? '—'); ?></td>
                    <th>Mobile Phone:</th>
                    <td><?php echo esc_html($data['phone'] ?? '—'); ?></td>
                </tr>
                <tr>
                    <th>Current Job Title:</th>
                    <td><?php echo esc_html($data['jobTitle'] ?? '—'); ?></td>
                    <th>Work Experience:</th>
                    <td><?php echo esc_html($data['experience'] ?? '—'); ?></td>
                </tr>
                <tr>
                    <th>Location:</th>
                    <td><?php echo esc_html(($data['city'] ?? '') . ', ' . ($data['country'] ?? '')); ?></td>
                    <th>Expected Salary:</th>
                    <td><?php echo esc_html($data['expectedSalary'] ?? '—'); ?></td>
                </tr>
                <tr>
                    <th>Qualification:</th>
                    <td><?php echo esc_html(($data['qualification'] ?? '') . ' - ' . ($data['degree'] ?? '')); ?></td>
                    <th>Notice Period:</th>
                    <td><?php echo esc_html($data['noticePeriod'] ?? '—'); ?></td>
                </tr>
                <tr>
                    <th>Skills:</th>
                    <td colspan="3">
                        <?php
                        if (!empty($data['skills']) && is_array($data['skills'])) {
                            foreach ($data['skills'] as $sk) {
                                printf('<span style="display:inline-block; background:#e0e7ff; color:#3730a3; padding:3px 8px; border-radius:4px; margin:2px; font-size:12px;">%s</span>', esc_html($sk));
                            }
                        } else {
                            echo '—';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Uploaded CV:</th>
                    <td colspan="3">
                        <?php if (!empty($data['cv_url'])): ?>
                            <a href="<?php echo esc_url($data['cv_url']); ?>" target="_blank" class="button button-primary">
                                <i class="dashicons dashicons-download"></i> Download / View CV
                            </a>
                        <?php else: ?>
                            <span class="description">Document stored: <?php echo esc_html($data['cvFileName'] ?? 'Resume.pdf'); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <div style="margin-top: 25px; border-top: 1px solid #cbd5e1; padding-top: 15px;">
                <h4>Internal Recruiter Notes (Private)</h4>
                <textarea name="agency_new_internal_note" rows="3" style="width: 100%;" placeholder="Add a private note regarding this candidate..."></textarea>
            </div>
        </div>
        <?php
    }

    public function save_candidate_meta($post_id) {
        if (!isset($_POST['agency_candidate_meta_nonce']) || !wp_verify_nonce($_POST['agency_candidate_meta_nonce'], 'agency_save_candidate_meta')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        if (isset($_POST['agency_application_status'])) {
            update_post_meta($post_id, '_agency_application_status', sanitize_text_field($_POST['agency_application_status']));
        }

        if (!empty($_POST['agency_new_internal_note'])) {
            $notes = get_post_meta($post_id, '_agency_internal_notes', true) ?: array();
            $current_user = wp_get_current_user();
            $notes[] = array(
                'author' => $current_user->display_name ?: 'Recruiter',
                'date'   => current_time('mysql'),
                'text'   => sanitize_textarea_field($_POST['agency_new_internal_note'])
            );
            update_post_meta($post_id, '_agency_internal_notes', $notes);
        }
    }

    /**
     * Admin Columns
     */
    public function set_candidate_columns($columns) {
        return array(
            'cb'         => '<input type="checkbox" />',
            'title'      => __('Application Ref', 'agency-candidate-portal'),
            'name'       => __('Candidate Name', 'agency-candidate-portal'),
            'role'       => __('Current Role', 'agency-candidate-portal'),
            'experience' => __('Experience', 'agency-candidate-portal'),
            'status'     => __('Status', 'agency-candidate-portal'),
            'date'       => __('Submitted On', 'agency-candidate-portal')
        );
    }

    public function render_candidate_columns($column, $post_id) {
        $data = get_post_meta($post_id, '_agency_candidate_data', true) ?: array();
        $status = get_post_meta($post_id, '_agency_application_status', true) ?: 'New';

        switch ($column) {
            case 'name':
                echo '<strong>' . esc_html($data['name'] ?? '—') . '</strong><br><small>' . esc_html($data['email'] ?? '') . '</small>';
                break;
            case 'role':
                echo esc_html($data['jobTitle'] ?? '—');
                break;
            case 'experience':
                echo esc_html($data['experience'] ?? '—');
                break;
            case 'status':
                printf('<span class="status-badge" style="font-weight:bold; padding:3px 8px; border-radius:12px; background:#e0e7ff; color:#3730a3;">%s</span>', esc_html($status));
                break;
        }
    }

    /**
     * AJAX Submission & Email Dispatch Handler
     */
    public function handle_ajax_submission() {
        check_ajax_referer(self::NONCE_ACTION, 'nonce');

        $name = sanitize_text_field($_POST['fullName'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $phone = sanitize_text_field($_POST['phone'] ?? '');
        $jobTitle = sanitize_text_field($_POST['jobTitle'] ?? '');
        $experience = sanitize_text_field($_POST['experience'] ?? '');
        $city = sanitize_text_field($_POST['city'] ?? '');
        $country = sanitize_text_field($_POST['country'] ?? '');

        if (empty($name) || empty($email) || empty($phone)) {
            wp_send_json_error(array('message' => 'Please fill all mandatory fields.'));
        }

        $ref_number = 'MM-' . date('Y') . '-' . wp_rand(10000, 99999);

        // Create Candidate Post
        $post_id = wp_insert_post(array(
            'post_title'  => $ref_number . ' — ' . $name,
            'post_type'   => self::POST_TYPE,
            'post_status' => 'publish'
        ));

        if (is_wp_error($post_id)) {
            wp_send_json_error(array('message' => 'Failed to save application.'));
        }

        // Handle File Upload if provided
        $cv_url = '';
        if (!empty($_FILES['cvFile']['name'])) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            $upload_overrides = array('test_form' => false);
            $movefile = wp_handle_upload($_FILES['cvFile'], $upload_overrides);
            if ($movefile && !isset($movefile['error'])) {
                $cv_url = $movefile['url'];
            }
        }

        $candidate_data = array(
            'id'             => $ref_number,
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'jobTitle'       => $jobTitle,
            'experience'     => $experience,
            'city'           => $city,
            'country'        => $country,
            'cv_url'         => $cv_url,
            'appliedDate'    => current_time('mysql')
        );

        update_post_meta($post_id, '_agency_candidate_data', $candidate_data);
        update_post_meta($post_id, '_agency_application_status', 'New');

        // Send Confirmation Email to Candidate
        $candidate_subject = sprintf('Application Received — Ref: %s', $ref_number);
        $candidate_body = sprintf(
            "Hello %s,\n\nThank you for submitting your CV to Recruiting Agency.\n\nYour Application Reference ID: %s\nSubmission Date: %s\n\nOur recruitment team is reviewing your profile credentials and will reach out when a suitable vacancy aligns with your background.\n\nBest Regards,\nRecruiting Agency Team",
            $name,
            $ref_number,
            current_time('F j, Y, g:i a')
        );
        wp_mail($email, $candidate_subject, $candidate_body);

        // Send Alert to Admin
        $admin_email = get_option('admin_email');
        $admin_subject = sprintf('[New Candidate] %s — %s (%s)', $name, $jobTitle, $ref_number);
        $admin_body = sprintf(
            "New candidate application received:\n\nName: %s\nEmail: %s\nPhone: %s\nRole: %s\nExperience: %s\nLocation: %s\nRef ID: %s\nReview in Dashboard: %s",
            $name,
            $email,
            $phone,
            $jobTitle,
            $experience,
            $city . ', ' . $country,
            $ref_number,
            admin_url('post.php?post=' . $post_id . '&action=edit')
        );
        wp_mail($admin_email, $admin_subject, $admin_body);

        wp_send_json_success(array(
            'referenceNumber' => $ref_number,
            'message'         => 'Application submitted successfully.'
        ));
    }
}

new Agency_Candidate_Portal();
