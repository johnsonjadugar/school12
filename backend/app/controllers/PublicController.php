<?php
/**
 * Public Controller
 *
 * Handles public website pages and content
 *
 * @version 1.0.0
 */

class PublicController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Homepage
     */
    public function homepage()
    {
        // Get homepage content from database
        $homepageContent = $this->getHomepageContent();

        // Get upcoming events
        $events = $this->getUpcomingEvents();

        // Get school settings
        $settings = $this->getSchoolSettings();

        $this->render('public/homepage', [
            'title' => $settings['school_name'] ?? APP_NAME,
            'school_name' => $settings['school_name'] ?? APP_NAME,
            'school_description' => $settings['school_description'] ?? '',
            'school_address' => $settings['school_address'] ?? '',
            'school_phone' => $settings['school_phone'] ?? '',
            'school_email' => $settings['school_email'] ?? '',
            'events' => $events,
            'homepage_content' => $homepageContent
        ]);
    }

    /**
     * About page
     */
    public function about()
    {
        $settings = $this->getSchoolSettings();

        $this->render('public/about', [
            'title' => 'About Us - ' . APP_NAME,
            'school_name' => $settings['school_name'] ?? APP_NAME,
            'school_description' => $settings['school_description'] ?? ''
        ]);
    }

    /**
     * Courses page
     */
    public function courses()
    {
        $classes = $this->getAllClasses();

        $this->render('public/courses', [
            'title' => 'Courses - ' . APP_NAME,
            'classes' => $classes
        ]);
    }

    /**
     * Events page
     */
    public function events()
    {
        $events = $this->getAllEvents();

        $this->render('public/events', [
            'title' => 'Events - ' . APP_NAME,
            'events' => $events
        ]);
    }

    /**
     * Gallery page
     */
    public function gallery()
    {
        $gallery = $this->getGalleryImages();

        $this->render('public/gallery', [
            'title' => 'Gallery - ' . APP_NAME,
            'gallery' => $gallery
        ]);
    }

    /**
     * Contact page
     */
    public function contact()
    {
        $settings = $this->getSchoolSettings();

        $this->render('public/contact', [
            'title' => 'Contact Us - ' . APP_NAME,
            'school_address' => $settings['school_address'] ?? '',
            'school_phone' => $settings['school_phone'] ?? '',
            'school_email' => $settings['school_email'] ?? ''
        ]);
    }

    // ===========================================
    // PRIVATE METHODS
    // ===========================================

    /**
     * Get homepage content
     */
    private function getHomepageContent()
    {
        $result = $this->db->query("SELECT * FROM homepage_content WHERE is_active = 1 ORDER BY display_order")->resultSet();

        $content = [];
        foreach ($result as $item) {
            $content[$item['section']][] = $item;
        }

        return $content;
    }

    /**
     * Get upcoming events
     */
    private function getUpcomingEvents()
    {
        return $this->db->query("
            SELECT * FROM events
            WHERE event_date >= CURDATE() AND is_active = 1
            ORDER BY event_date ASC, event_time ASC
            LIMIT 6
        ")->resultSet();
    }

    /**
     * Get all events
     */
    private function getAllEvents()
    {
        return $this->db->query("
            SELECT * FROM events
            WHERE is_active = 1
            ORDER BY event_date DESC, created_at DESC
        ")->resultSet();
    }

    /**
     * Get gallery images
     */
    private function getGalleryImages()
    {
        return $this->db->query("
            SELECT * FROM gallery
            WHERE is_active = 1
            ORDER BY upload_date DESC
        ")->resultSet();
    }

    /**
     * Get all classes
     */
    private function getAllClasses()
    {
        return $this->db->query("SELECT * FROM classes WHERE is_active = 1 ORDER BY class_number")->resultSet();
    }

    /**
     * Get school settings
     */
    private function getSchoolSettings()
    {
        $settings = $this->db->query("SELECT * FROM settings WHERE setting_key IN ('school_name', 'school_description', 'school_address', 'school_phone', 'school_email')")
                            ->resultSet();

        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting['setting_value'];
        }

        return $result;
    }

    /**
     * Render view
     */
    private function render($view, $data = [])
    {
        extract($data);
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/' . $view . '.php';
        include APP_PATH . '/views/layouts/footer.php';
    }
}