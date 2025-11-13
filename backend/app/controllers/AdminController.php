<?php
/**
 * Admin Controller
 *
 * Handles admin panel functionality including dashboard, user management, and system settings
 *
 * @version 1.0.0
 */

class AdminController
{
    private $db;
    private $session;
    private $security;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->session = new Session();
        $this->security = new Security();

        // Check if user is admin
        if (!$this->session->hasRole(1)) {
            $this->redirect('/login');
        }
    }

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        // Get dashboard statistics
        $stats = $this->getDashboardStats();

        $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard - ' . APP_NAME,
            'stats' => $stats,
            'recent_activities' => $this->getRecentActivities()
        ]);
    }

    /**
     * Students management
     */
    public function students()
    {
        $page = $_GET['page'] ?? 1;
        $perPage = DEFAULT_PER_PAGE;
        $search = $_GET['search'] ?? '';
        $classId = $_GET['class_id'] ?? '';

        $students = $this->getStudents($page, $perPage, $search, $classId);
        $totalStudents = $this->getTotalStudents($search, $classId);
        $classes = $this->getClasses();

        $this->render('admin/students/index', [
            'title' => 'Students Management - ' . APP_NAME,
            'students' => $students,
            'classes' => $classes,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalStudents,
                'total_pages' => ceil($totalStudents / $perPage)
            ],
            'search' => $search,
            'class_id' => $classId
        ]);
    }

    /**
     * Show student details
     */
    public function showStudent($id)
    {
        $student = $this->getStudentById($id);

        if (!$student) {
            $this->session->setFlash('error', 'Student not found');
            $this->redirect('/admin/students');
        }

        $this->render('admin/students/show', [
            'title' => 'Student Details - ' . APP_NAME,
            'student' => $student
        ]);
    }

    /**
     * Show create student form
     */
    public function createStudent()
    {
        $classes = $this->getClasses();

        $this->render('admin/students/create', [
            'title' => 'Add New Student - ' . APP_NAME,
            'classes' => $classes
        ]);
    }

    /**
     * Store new student
     */
    public function storeStudent()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/students');
        }

        // Validate CSRF token
        if (!$this->security->validateCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->session->setFlash('error', 'Invalid security token');
            $this->redirect('/admin/students/create');
        }

        // Validate input
        $validator = new Validator($_POST, [
            'scholar_number' => 'required|max:20',
            'admission_number' => 'required|max:20',
            'admission_date' => 'required|date',
            'first_name' => 'required|max:50',
            'last_name' => 'required|max:50',
            'class_id' => 'required|integer',
            'section' => 'max:10',
            'date_of_birth' => 'date',
            'gender' => 'in:Male,Female,Other',
            'mobile' => 'max:15',
            'email' => 'email|max:100',
            'father_name' => 'max:100',
            'mother_name' => 'max:100',
            'guardian_name' => 'max:100',
            'guardian_contact' => 'max:15',
            'address' => 'max:500'
        ]);

        if (!$validator->validate()) {
            $this->session->setFlash('error', 'Please correct the following errors:');
            $this->session->setTemp('validation_errors', $validator->getErrors());
            $this->session->setTemp('old_input', $_POST);
            $this->redirect('/admin/students/create');
        }

        // Check if scholar number already exists
        $existing = $this->db->query("SELECT id FROM students WHERE scholar_number = ?")
                           ->bind(1, $_POST['scholar_number'])->single();
        if ($existing) {
            $this->session->setFlash('error', 'Scholar number already exists');
            $this->session->setTemp('old_input', $_POST);
            $this->redirect('/admin/students/create');
        }

        // Handle file upload
        $photoPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $photoPath = $this->handlePhotoUpload($_FILES['photo']);
        }

        try {
            $this->db->beginTransaction();

            // Insert student
            $this->db->query("INSERT INTO students (
                scholar_number, admission_number, admission_date, first_name, middle_name, last_name,
                class_id, section, date_of_birth, gender, caste_category, nationality, religion,
                blood_group, village, address, permanent_address, mobile, email, aadhar_number,
                samagra_number, apaar_id, pan_number, previous_school, father_name, mother_name,
                guardian_name, guardian_contact, medical_conditions, photo_path, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())")
            ->bind(1, $_POST['scholar_number'])
            ->bind(2, $_POST['admission_number'])
            ->bind(3, $_POST['admission_date'])
            ->bind(4, $_POST['first_name'])
            ->bind(5, $_POST['middle_name'] ?? null)
            ->bind(6, $_POST['last_name'])
            ->bind(7, $_POST['class_id'])
            ->bind(8, $_POST['section'] ?? null)
            ->bind(9, $_POST['date_of_birth'] ?? null)
            ->bind(10, $_POST['gender'] ?? null)
            ->bind(11, $_POST['caste_category'] ?? null)
            ->bind(12, $_POST['nationality'] ?? 'Indian')
            ->bind(13, $_POST['religion'] ?? null)
            ->bind(14, $_POST['blood_group'] ?? null)
            ->bind(15, $_POST['village'] ?? null)
            ->bind(16, $_POST['address'] ?? null)
            ->bind(17, $_POST['permanent_address'] ?? null)
            ->bind(18, $_POST['mobile'] ?? null)
            ->bind(19, $_POST['email'] ?? null)
            ->bind(20, $_POST['aadhar_number'] ?? null)
            ->bind(21, $_POST['samagra_number'] ?? null)
            ->bind(22, $_POST['apaar_id'] ?? null)
            ->bind(23, $_POST['pan_number'] ?? null)
            ->bind(24, $_POST['previous_school'] ?? null)
            ->bind(25, $_POST['father_name'] ?? null)
            ->bind(26, $_POST['mother_name'] ?? null)
            ->bind(27, $_POST['guardian_name'] ?? null)
            ->bind(28, $_POST['guardian_contact'] ?? null)
            ->bind(29, $_POST['medical_conditions'] ?? null)
            ->bind(30, $photoPath)
            ->execute();

            $studentId = $this->db->lastInsertId();

            // Log activity
            $this->logActivity('create', 'students', $studentId, null, [
                'scholar_number' => $_POST['scholar_number'],
                'name' => $_POST['first_name'] . ' ' . $_POST['last_name']
            ]);

            $this->db->commit();

            $this->session->setFlash('success', 'Student created successfully');
            $this->redirect('/admin/students/' . $studentId);

        } catch (Exception $e) {
            $this->db->rollback();
            error_log('Student creation error: ' . $e->getMessage());
            $this->session->setFlash('error', 'Failed to create student. Please try again.');
            $this->session->setTemp('old_input', $_POST);
            $this->redirect('/admin/students/create');
        }
    }

    /**
     * Show edit student form
     */
    public function editStudent($id)
    {
        $student = $this->getStudentById($id);
        $classes = $this->getClasses();

        if (!$student) {
            $this->session->setFlash('error', 'Student not found');
            $this->redirect('/admin/students');
        }

        $this->render('admin/students/edit', [
            'title' => 'Edit Student - ' . APP_NAME,
            'student' => $student,
            'classes' => $classes
        ]);
    }

    /**
     * Update student
     */
    public function updateStudent($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/students');
        }

        // Validate CSRF token
        if (!$this->security->validateCSRFToken($_POST['csrf_token'] ?? '')) {
            $this->session->setFlash('error', 'Invalid security token');
            $this->redirect('/admin/students/' . $id . '/edit');
        }

        $student = $this->getStudentById($id);
        if (!$student) {
            $this->session->setFlash('error', 'Student not found');
            $this->redirect('/admin/students');
        }

        // Validate input
        $validator = new Validator($_POST, [
            'scholar_number' => 'required|max:20',
            'admission_number' => 'required|max:20',
            'admission_date' => 'required|date',
            'first_name' => 'required|max:50',
            'last_name' => 'required|max:50',
            'class_id' => 'required|integer',
            'section' => 'max:10',
            'date_of_birth' => 'date',
            'gender' => 'in:Male,Female,Other',
            'mobile' => 'max:15',
            'email' => 'email|max:100',
            'father_name' => 'max:100',
            'mother_name' => 'max:100',
            'guardian_name' => 'max:100',
            'guardian_contact' => 'max:15',
            'address' => 'max:500'
        ]);

        if (!$validator->validate()) {
            $this->session->setFlash('error', 'Please correct the following errors:');
            $this->session->setTemp('validation_errors', $validator->getErrors());
            $this->session->setTemp('old_input', $_POST);
            $this->redirect('/admin/students/' . $id . '/edit');
        }

        // Check if scholar number already exists (excluding current student)
        $existing = $this->db->query("SELECT id FROM students WHERE scholar_number = ? AND id != ?")
                           ->bind(1, $_POST['scholar_number'])->bind(2, $id)->single();
        if ($existing) {
            $this->session->setFlash('error', 'Scholar number already exists');
            $this->session->setTemp('old_input', $_POST);
            $this->redirect('/admin/students/' . $id . '/edit');
        }

        // Handle file upload
        $photoPath = $student['photo_path'];
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $newPhotoPath = $this->handlePhotoUpload($_FILES['photo']);
            if ($newPhotoPath) {
                // Delete old photo if exists
                if ($photoPath && file_exists(PUBLIC_PATH . '/' . $photoPath)) {
                    unlink(PUBLIC_PATH . '/' . $photoPath);
                }
                $photoPath = $newPhotoPath;
            }
        }

        try {
            $this->db->beginTransaction();

            // Update student
            $this->db->query("UPDATE students SET
                scholar_number = ?, admission_number = ?, admission_date = ?, first_name = ?,
                middle_name = ?, last_name = ?, class_id = ?, section = ?, date_of_birth = ?,
                gender = ?, caste_category = ?, nationality = ?, religion = ?, blood_group = ?,
                village = ?, address = ?, permanent_address = ?, mobile = ?, email = ?,
                aadhar_number = ?, samagra_number = ?, apaar_id = ?, pan_number = ?,
                previous_school = ?, father_name = ?, mother_name = ?, guardian_name = ?,
                guardian_contact = ?, medical_conditions = ?, photo_path = ?, updated_at = NOW()
                WHERE id = ?")
            ->bind(1, $_POST['scholar_number'])
            ->bind(2, $_POST['admission_number'])
            ->bind(3, $_POST['admission_date'])
            ->bind(4, $_POST['first_name'])
            ->bind(5, $_POST['middle_name'] ?? null)
            ->bind(6, $_POST['last_name'])
            ->bind(7, $_POST['class_id'])
            ->bind(8, $_POST['section'] ?? null)
            ->bind(9, $_POST['date_of_birth'] ?? null)
            ->bind(10, $_POST['gender'] ?? null)
            ->bind(11, $_POST['caste_category'] ?? null)
            ->bind(12, $_POST['nationality'] ?? 'Indian')
            ->bind(13, $_POST['religion'] ?? null)
            ->bind(14, $_POST['blood_group'] ?? null)
            ->bind(15, $_POST['village'] ?? null)
            ->bind(16, $_POST['address'] ?? null)
            ->bind(17, $_POST['permanent_address'] ?? null)
            ->bind(18, $_POST['mobile'] ?? null)
            ->bind(19, $_POST['email'] ?? null)
            ->bind(20, $_POST['aadhar_number'] ?? null)
            ->bind(21, $_POST['samagra_number'] ?? null)
            ->bind(22, $_POST['apaar_id'] ?? null)
            ->bind(23, $_POST['pan_number'] ?? null)
            ->bind(24, $_POST['previous_school'] ?? null)
            ->bind(25, $_POST['father_name'] ?? null)
            ->bind(26, $_POST['mother_name'] ?? null)
            ->bind(27, $_POST['guardian_name'] ?? null)
            ->bind(28, $_POST['guardian_contact'] ?? null)
            ->bind(29, $_POST['medical_conditions'] ?? null)
            ->bind(30, $photoPath)
            ->bind(31, $id)
            ->execute();

            // Log activity
            $this->logActivity('update', 'students', $id, $student, [
                'scholar_number' => $_POST['scholar_number'],
                'name' => $_POST['first_name'] . ' ' . $_POST['last_name']
            ]);

            $this->db->commit();

            $this->session->setFlash('success', 'Student updated successfully');
            $this->redirect('/admin/students/' . $id);

        } catch (Exception $e) {
            $this->db->rollback();
            error_log('Student update error: ' . $e->getMessage());
            $this->session->setFlash('error', 'Failed to update student. Please try again.');
            $this->session->setTemp('old_input', $_POST);
            $this->redirect('/admin/students/' . $id . '/edit');
        }
    }

    /**
     * Delete student
     */
    public function destroyStudent($id)
    {
        $student = $this->getStudentById($id);
        if (!$student) {
            $this->session->setFlash('error', 'Student not found');
            $this->redirect('/admin/students');
        }

        try {
            $this->db->beginTransaction();

            // Soft delete by setting is_active = 0
            $this->db->query("UPDATE students SET is_active = 0, updated_at = NOW() WHERE id = ?")
                   ->bind(1, $id)->execute();

            // Log activity
            $this->logActivity('delete', 'students', $id, $student, [
                'scholar_number' => $student['scholar_number'],
                'name' => $student['first_name'] . ' ' . $student['last_name']
            ]);

            $this->db->commit();

            $this->session->setFlash('success', 'Student deleted successfully');

        } catch (Exception $e) {
            $this->db->rollback();
            error_log('Student deletion error: ' . $e->getMessage());
            $this->session->setFlash('error', 'Failed to delete student. Please try again.');
        }

        $this->redirect('/admin/students');
    }

    /**
     * Teachers management
     */
    public function teachers()
    {
        $page = $_GET['page'] ?? 1;
        $perPage = DEFAULT_PER_PAGE;
        $search = $_GET['search'] ?? '';

        $teachers = $this->getTeachers($page, $perPage, $search);
        $totalTeachers = $this->getTotalTeachers($search);

        $this->render('admin/teachers/index', [
            'title' => 'Teachers Management - ' . APP_NAME,
            'teachers' => $teachers,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalTeachers,
                'total_pages' => ceil($totalTeachers / $perPage)
            ],
            'search' => $search
        ]);
    }

    /**
     * Classes management
     */
    public function classes()
    {
        $classes = $this->getAllClasses();

        $this->render('admin/classes/index', [
            'title' => 'Classes & Subjects - ' . APP_NAME,
            'classes' => $classes
        ]);
    }

    /**
     * Attendance management
     */
    public function attendance()
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $classId = $_GET['class_id'] ?? '';

        $classes = $this->getClasses();
        $attendance = [];

        if ($classId) {
            $attendance = $this->getAttendanceByDateAndClass($date, $classId);
        }

        $this->render('admin/attendance/index', [
            'title' => 'Attendance Management - ' . APP_NAME,
            'classes' => $classes,
            'attendance' => $attendance,
            'date' => $date,
            'class_id' => $classId
        ]);
    }

    /**
     * Exams management
     */
    public function exams()
    {
        $exams = $this->getAllExams();

        $this->render('admin/exams/index', [
            'title' => 'Exams & Results - ' . APP_NAME,
            'exams' => $exams
        ]);
    }

    /**
     * Fees management
     */
    public function fees()
    {
        $fees = $this->getAllFees();

        $this->render('admin/fees/index', [
            'title' => 'Fees Management - ' . APP_NAME,
            'fees' => $fees
        ]);
    }

    /**
     * Events management
     */
    public function events()
    {
        $events = $this->getAllEvents();

        $this->render('admin/events/index', [
            'title' => 'Events & Announcements - ' . APP_NAME,
            'events' => $events
        ]);
    }

    /**
     * Gallery management
     */
    public function gallery()
    {
        $images = $this->getGalleryImages();

        $this->render('admin/gallery/index', [
            'title' => 'Gallery Management - ' . APP_NAME,
            'images' => $images
        ]);
    }

    /**
     * Reports
     */
    public function reports()
    {
        $this->render('admin/reports/index', [
            'title' => 'Reports - ' . APP_NAME
        ]);
    }

    /**
     * Settings
     */
    public function settings()
    {
        $settings = $this->getAllSettings();

        $this->render('admin/settings/index', [
            'title' => 'Settings - ' . APP_NAME,
            'settings' => $settings
        ]);
    }

    /**
     * Global search API
     */
    public function search()
    {
        header('Content-Type: application/json');

        $query = trim($_GET['q'] ?? '');
        $limit = (int)($_GET['limit'] ?? 10);

        if (empty($query) || strlen($query) < 2) {
            echo json_encode(['results' => [], 'total' => 0]);
            return;
        }

        $results = [];
        $searchTerm = "%$query%";

        try {
            // Search students
            $students = $this->db->query("
                SELECT 'student' as type, id, CONCAT(first_name, ' ', last_name) as name,
                       scholar_number as identifier, class_name, 'student' as icon
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                WHERE s.is_active = 1 AND (
                    s.first_name LIKE ? OR s.last_name LIKE ? OR
                    s.scholar_number LIKE ? OR s.admission_number LIKE ?
                )
                ORDER BY s.first_name, s.last_name
                LIMIT ?
            ")->bind(1, $searchTerm)->bind(2, $searchTerm)->bind(3, $searchTerm)->bind(4, $searchTerm)->bind(5, $limit)->resultSet();

            // Search teachers
            $teachers = $this->db->query("
                SELECT 'teacher' as type, id, CONCAT(first_name, ' ', last_name) as name,
                       employee_id as identifier, designation as class_name, 'teacher' as icon
                FROM teachers
                WHERE is_active = 1 AND (
                    first_name LIKE ? OR last_name LIKE ? OR employee_id LIKE ?
                )
                ORDER BY first_name, last_name
                LIMIT ?
            ")->bind(1, $searchTerm)->bind(2, $searchTerm)->bind(3, $searchTerm)->bind(4, $limit)->resultSet();

            // Search classes
            $classes = $this->db->query("
                SELECT 'class' as type, id, class_name as name,
                       CONCAT('Class ', class_number) as identifier, '' as class_name, 'school' as icon
                FROM classes
                WHERE is_active = 1 AND class_name LIKE ?
                ORDER BY class_number
                LIMIT ?
            ")->bind(1, $searchTerm)->bind(2, $limit)->resultSet();

            // Combine results
            $results = array_merge($students, $teachers, $classes);

            // Sort by relevance (students first, then teachers, then classes)
            usort($results, function($a, $b) {
                $order = ['student' => 1, 'teacher' => 2, 'class' => 3];
                return ($order[$a['type']] ?? 4) <=> ($order[$b['type']] ?? 4);
            });

            // Limit total results
            $results = array_slice($results, 0, $limit);

            echo json_encode([
                'results' => $results,
                'total' => count($results),
                'query' => $query
            ]);

        } catch (Exception $e) {
            error_log('Search error: ' . $e->getMessage());
            echo json_encode([
                'error' => 'Search failed',
                'results' => [],
                'total' => 0
            ]);
        }
    }

    // ===========================================
    // PRIVATE METHODS
    // ===========================================

    /**
     * Get dashboard statistics
     */
    private function getDashboardStats()
    {
        return [
            'total_students' => $this->db->query("SELECT COUNT(*) as count FROM students WHERE is_active = 1")->single()['count'],
            'total_teachers' => $this->db->query("SELECT COUNT(*) as count FROM teachers WHERE is_active = 1")->single()['count'],
            'total_classes' => $this->db->query("SELECT COUNT(*) as count FROM classes WHERE is_active = 1")->single()['count'],
            'today_attendance' => $this->db->query("SELECT COUNT(*) as count FROM attendance WHERE attendance_date = CURDATE() AND status = 'Present'")->single()['count'],
            'pending_fees' => $this->db->query("
                SELECT COUNT(DISTINCT s.id) as count
                FROM students s
                JOIN fees f ON s.class_id = f.class_id
                LEFT JOIN fee_payments fp ON s.id = fp.student_id AND f.id = fp.fee_id
                WHERE s.is_active = 1 AND f.is_active = 1
                AND (fp.amount_paid IS NULL OR fp.amount_paid < f.amount)
            ")->single()['count'] ?? 0,
            'upcoming_events' => $this->db->query("SELECT COUNT(*) as count FROM events WHERE event_date >= CURDATE() AND is_active = 1")->single()['count']
        ];
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities()
    {
        return $this->db->query("
            SELECT action, table_name, created_at,
                   CONCAT('User ID: ', user_id) as details
            FROM audit_logs
            ORDER BY created_at DESC
            LIMIT 10
        ")->resultSet();
    }

    /**
     * Get students with pagination and filters
     */
    private function getStudents($page, $perPage, $search, $classId)
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT s.*, c.class_name, s.section as section_name
                FROM students s
                LEFT JOIN classes c ON s.class_id = c.id
                WHERE s.is_active = 1";

        $params = [];

        if ($search) {
            $sql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.scholar_number LIKE ? OR s.admission_number LIKE ?)";
            $searchParam = "%$search%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
        }

        if ($classId) {
            $sql .= " AND s.class_id = ?";
            $params[] = $classId;
        }

        $sql .= " ORDER BY s.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        $stmt = $this->db->query($sql);
        foreach ($params as $index => $param) {
            $stmt->bind($index + 1, $param);
        }

        return $stmt->resultSet();
    }

    /**
     * Get total students count
     */
    private function getTotalStudents($search, $classId)
    {
        $sql = "SELECT COUNT(*) as count FROM students WHERE is_active = 1";
        $params = [];

        if ($search) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR scholar_number LIKE ? OR admission_number LIKE ?)";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam, $searchParam];
        }

        if ($classId) {
            $sql .= " AND class_id = ?";
            $params[] = $classId;
        }

        $stmt = $this->db->query($sql);
        foreach ($params as $index => $param) {
            $stmt->bind($index + 1, $param);
        }

        return $stmt->single()['count'];
    }

    /**
     * Get student by ID
     */
    private function getStudentById($id)
    {
        return $this->db->query("
            SELECT s.*, c.class_name,
                   u.username, u.email
            FROM students s
            LEFT JOIN classes c ON s.class_id = c.id
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.id = ?
        ")->bind(1, $id)->single();
    }

    /**
     * Get teachers
     */
    private function getTeachers($page, $perPage, $search)
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT t.*, u.username, u.email
                FROM teachers t
                LEFT JOIN users u ON t.user_id = u.id
                WHERE t.is_active = 1";

        $params = [];

        if ($search) {
            $sql .= " AND (t.first_name LIKE ? OR t.last_name LIKE ? OR t.employee_id LIKE ?)";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam];
        }

        $sql .= " ORDER BY t.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        $stmt = $this->db->query($sql);
        foreach ($params as $index => $param) {
            $stmt->bind($index + 1, $param);
        }

        return $stmt->resultSet();
    }

    /**
     * Get total teachers count
     */
    private function getTotalTeachers($search)
    {
        $sql = "SELECT COUNT(*) as count FROM teachers WHERE is_active = 1";
        $params = [];

        if ($search) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR employee_id LIKE ?)";
            $searchParam = "%$search%";
            $params = [$searchParam, $searchParam, $searchParam];
        }

        $stmt = $this->db->query($sql);
        foreach ($params as $index => $param) {
            $stmt->bind($index + 1, $param);
        }

        return $stmt->single()['count'];
    }

    /**
     * Get all classes
     */
    private function getClasses()
    {
        return $this->db->query("SELECT * FROM classes WHERE is_active = 1 ORDER BY class_number")->resultSet();
    }

    /**
     * Get all classes with subjects
     */
    private function getAllClasses()
    {
        $classes = $this->getClasses();

        foreach ($classes as &$class) {
            $class['subjects'] = $this->db->query("
                SELECT s.*, cs.teacher_id, t.first_name, t.last_name
                FROM subjects s
                JOIN class_subjects cs ON s.id = cs.subject_id
                LEFT JOIN teachers t ON cs.teacher_id = t.id
                WHERE cs.class_id = ?
            ")->bind(1, $class['id'])->resultSet();
        }

        return $classes;
    }

    /**
     * Get attendance by date and class
     */
    private function getAttendanceByDateAndClass($date, $classId)
    {
        return $this->db->query("
            SELECT a.*, s.first_name, s.last_name, s.scholar_number
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            WHERE a.attendance_date = ? AND s.class_id = ?
            ORDER BY s.first_name, s.last_name
        ")->bind(1, $date)->bind(2, $classId)->resultSet();
    }

    /**
     * Get all exams
     */
    private function getAllExams()
    {
        return $this->db->query("
            SELECT e.*, c.class_name,
                   COUNT(er.id) as total_results
            FROM exams e
            JOIN classes c ON e.class_id = c.id
            LEFT JOIN exam_results er ON e.id = er.exam_id
            WHERE e.is_active = 1
            GROUP BY e.id
            ORDER BY e.start_date DESC
        ")->resultSet();
    }

    /**
     * Get all fees
     */
    private function getAllFees()
    {
        return $this->db->query("
            SELECT f.*, c.class_name,
                   COUNT(DISTINCT fp.student_id) as paid_count
            FROM fees f
            JOIN classes c ON f.class_id = c.id
            LEFT JOIN fee_payments fp ON f.id = fp.fee_id
            WHERE f.is_active = 1
            GROUP BY f.id
            ORDER BY c.class_number, f.fee_type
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
     * Get all settings
     */
    private function getAllSettings()
    {
        $settings = $this->db->query("SELECT * FROM settings ORDER BY setting_key")->resultSet();

        // Convert to associative array
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting;
        }

        return $result;
    }

    /**
     * Render view
     */
    private function render($view, $data = [])
    {
        extract($data);
        include APP_PATH . '/views/layouts/admin_header.php';
        include APP_PATH . '/views/' . $view . '.php';
        include APP_PATH . '/views/layouts/admin_footer.php';
    }

    /**
     * Handle photo upload
     */
    private function handlePhotoUpload($file)
    {
        if (!$this->security->validateFileUpload($file)) {
            return null;
        }

        // Generate unique filename
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $this->security->generateSecureFileName($file['name']);
        $uploadPath = UPLOAD_STUDENT_PHOTOS . $filename;

        // Create directory if it doesn't exist
        $uploadDir = dirname($uploadPath);
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return 'uploads/students/' . $filename;
        }

        return null;
    }

    /**
     * Log activity
     */
    private function logActivity($action, $table, $recordId, $oldValues = null, $newValues = null)
    {
        $userId = $this->session->getUser()['id'] ?? null;

        $this->db->query("INSERT INTO audit_logs (
            user_id, action, table_name, record_id, old_values, new_values, ip_address, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())")
        ->bind(1, $userId)
        ->bind(2, $action)
        ->bind(3, $table)
        ->bind(4, $recordId)
        ->bind(5, $oldValues ? json_encode($oldValues) : null)
        ->bind(6, $newValues ? json_encode($newValues) : null)
        ->bind(7, $this->security->getClientIP())
        ->execute();
    }

    /**
     * Redirect
     */
    private function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}