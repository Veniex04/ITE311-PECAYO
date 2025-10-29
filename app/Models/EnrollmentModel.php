<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentModel extends Model
{
    protected $table = 'enrollments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'course_id', 'enrolled_at'];
    public $useTimestamps = false;

    public function enrollUser($data)
    {
        return $this->insert($data);
    }

    public function isAlreadyEnrolled($user_id, $course_id)
    {
        return $this->where('user_id', $user_id)
                    ->where('course_id', $course_id)
                    ->countAllResults() > 0;
    }

    /**
     * Get all enrollments for a specific user
     * 
     * @param int $user_id The user ID
     * @return array Array of enrollment records
     */
    public function getUserEnrollments($user_id)
    {
        return $this->select('enrollments.*, courses.title as course_title, courses.description, courses.instructor_id')
                    ->join('courses', 'courses.id = enrollments.course_id', 'left')
                    ->where('enrollments.user_id', $user_id)
                    ->orderBy('enrollments.enrolled_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get enrollment count for a specific course
     * 
     * @param int $course_id The course ID
     * @return int Number of students enrolled in the course
     */
    public function getCourseEnrollmentCount($course_id)
    {
        return $this->where('course_id', $course_id)
                    ->countAllResults();
    }

    /**
     * Get all enrollments with user and course details
     * 
     * @return array Array of all enrollments with details
     */
    public function getAllEnrollmentsWithDetails()
    {
        return $this->select('enrollments.*, users.name as student_name, users.email, courses.title as course_title')
                    ->join('users', 'users.id = enrollments.user_id', 'left')
                    ->join('courses', 'courses.id = enrollments.course_id', 'left')
                    ->orderBy('enrollments.enrolled_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get course enrollments with student details
     * 
     * @param int $course_id The course ID
     * @return array Array of students enrolled in the course
     */
    public function getCourseEnrollmentsWithStudents($course_id)
    {
        return $this->select('enrollments.*, users.name as student_name, users.email, users.role')
                    ->join('users', 'users.id = enrollments.user_id', 'left')
                    ->where('enrollments.course_id', $course_id)
                    ->orderBy('enrollments.enrolled_at', 'DESC')
                    ->findAll();
    }

    /**
     * Unenroll a user from a course
     * 
     * @param int $user_id The user ID
     * @param int $course_id The course ID
     * @return bool True on success, false on failure
     */
    public function unenrollUser($user_id, $course_id)
    {
        return $this->where('user_id', $user_id)
                    ->where('course_id', $course_id)
                    ->delete();
    }
}