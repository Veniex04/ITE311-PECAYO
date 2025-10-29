<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToCoursesTable extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive', 'archived'],
                'default'    => 'active',
                'after'      => 'instructor_id',
            ],
        ];
        
        $this->forge->addColumn('courses', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('courses', 'status');
    }
}
