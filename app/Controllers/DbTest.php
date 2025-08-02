<?php

namespace App\Controllers;

use App\Models\User;

class DbTest extends BaseController
{
    public function index()
    {
        try {
            $userModel = new User();
            
            // Test database connection
            $db = \Config\Database::connect();
            echo "<h2>Database Connection Test</h2>";
            echo "<p>Database: " . $db->getDatabase() . "</p>";
            
            // Test if all required tables exist
            $requiredTables = ['users', 'umkm', 'program_binaan', 'pelatihan', 'kehadiran', 'progres', 'umkm_program'];
            echo "<h3>Table Status:</h3>";
            foreach ($requiredTables as $table) {
                if ($db->tableExists($table)) {
                    echo "<p>✅ {$table} table exists</p>";
                } else {
                    echo "<p>❌ {$table} table missing</p>";
                }
            }
            
            if ($db->tableExists('users')) {
                echo "<h3>Users Table Details:</h3>";
                
                // Count users
                $userCount = $userModel->countAllResults();
                echo "<p>Total users in database: " . $userCount . "</p>";
                
                // List all users
                $users = $userModel->findAll();
                echo "<h3>Users in database:</h3>";
                echo "<table border='1'>";
                echo "<tr><th>ID</th><th>Username</th><th>Name</th><th>Role</th><th>Password (first 20 chars)</th></tr>";
                foreach ($users as $user) {
                    echo "<tr>";
                    echo "<td>" . $user['user_id'] . "</td>";
                    echo "<td>" . $user['username'] . "</td>";
                    echo "<td>" . $user['nama'] . "</td>";
                    echo "<td>" . $user['role'] . "</td>";
                    echo "<td>" . substr($user['password'], 0, 20) . "...</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
            } else {
                echo "<p>❌ Users table does not exist</p>";
            }
            
        } catch (\Exception $e) {
            echo "<h2>Database Error</h2>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
    }
}