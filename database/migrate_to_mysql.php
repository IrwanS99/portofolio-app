<?php

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\SocialLink;
use App\Models\Skill;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Testimonial;
use App\Models\Contact;

/*
|--------------------------------------------------------------------------
| SQLite to MySQL Data Migration Script
|--------------------------------------------------------------------------
|
| This script will export data from SQLite and prepare it for MySQL import
|
*/

class DatabaseMigrator
{
    private $sqliteData = [];

    public function exportFromSQLite()
    {
        echo "📤 Exporting data from SQLite...\n";

        // Set connection to SQLite temporarily
        config(['database.default' => 'sqlite']);

        try {
            // Export Users
            $this->sqliteData['users'] = User::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['users']) . " users\n";

            // Export Social Links
            $this->sqliteData['social_links'] = SocialLink::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['social_links']) . " social links\n";

            // Export Skills
            $this->sqliteData['skills'] = Skill::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['skills']) . " skills\n";

            // Export Projects
            $this->sqliteData['projects'] = Project::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['projects']) . " projects\n";

            // Export Project Images
            $this->sqliteData['project_images'] = ProjectImage::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['project_images']) . " project images\n";

            // Export Experiences
            $this->sqliteData['experiences'] = Experience::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['experiences']) . " experiences\n";

            // Export Education
            $this->sqliteData['educations'] = Education::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['educations']) . " educations\n";

            // Export Certifications
            $this->sqliteData['certifications'] = Certification::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['certifications']) . " certifications\n";

            // Export Testimonials
            $this->sqliteData['testimonials'] = Testimonial::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['testimonials']) . " testimonials\n";

            // Export Contacts
            $this->sqliteData['contacts'] = Contact::all()->toArray();
            echo "✅ Exported " . count($this->sqliteData['contacts']) . " contacts\n";

        } catch (Exception $e) {
            echo "❌ Error exporting from SQLite: " . $e->getMessage() . "\n";
            return false;
        }

        // Save to JSON file
        file_put_contents(
            database_path('sqlite_backup.json'),
            json_encode($this->sqliteData, JSON_PRETTY_PRINT)
        );

        echo "💾 Data exported to database/sqlite_backup.json\n";
        return true;
    }

    public function importToMySQL()
    {
        echo "📥 Importing data to MySQL...\n";

        // Set connection to MySQL
        config(['database.default' => 'mysql']);

        // Load data from JSON
        if (!file_exists(database_path('sqlite_backup.json'))) {
            echo "❌ Backup file not found. Run export first.\n";
            return false;
        }

        $data = json_decode(file_get_contents(database_path('sqlite_backup.json')), true);

        try {
            // Clear existing data
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Import in order (considering foreign keys)

            // 1. Users first
            if (!empty($data['users'])) {
                DB::table('users')->insert($data['users']);
                echo "✅ Imported " . count($data['users']) . " users\n";
            }

            // 2. Then dependent tables
            if (!empty($data['social_links'])) {
                DB::table('social_links')->insert($data['social_links']);
                echo "✅ Imported " . count($data['social_links']) . " social links\n";
            }

            if (!empty($data['skills'])) {
                DB::table('skills')->insert($data['skills']);
                echo "✅ Imported " . count($data['skills']) . " skills\n";
            }

            if (!empty($data['projects'])) {
                DB::table('projects')->insert($data['projects']);
                echo "✅ Imported " . count($data['projects']) . " projects\n";
            }

            if (!empty($data['project_images'])) {
                DB::table('project_images')->insert($data['project_images']);
                echo "✅ Imported " . count($data['project_images']) . " project images\n";
            }

            if (!empty($data['experiences'])) {
                DB::table('experiences')->insert($data['experiences']);
                echo "✅ Imported " . count($data['experiences']) . " experiences\n";
            }

            if (!empty($data['educations'])) {
                DB::table('educations')->insert($data['educations']);
                echo "✅ Imported " . count($data['educations']) . " educations\n";
            }

            if (!empty($data['certifications'])) {
                DB::table('certifications')->insert($data['certifications']);
                echo "✅ Imported " . count($data['certifications']) . " certifications\n";
            }

            if (!empty($data['testimonials'])) {
                DB::table('testimonials')->insert($data['testimonials']);
                echo "✅ Imported " . count($data['testimonials']) . " testimonials\n";
            }

            if (!empty($data['contacts'])) {
                DB::table('contacts')->insert($data['contacts']);
                echo "✅ Imported " . count($data['contacts']) . " contacts\n";
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        } catch (Exception $e) {
            echo "❌ Error importing to MySQL: " . $e->getMessage() . "\n";
            return false;
        }

        echo "🎉 Data migration completed successfully!\n";
        return true;
    }
}

// Run the migration
$migrator = new DatabaseMigrator();

if ($argc > 1 && $argv[1] === 'export') {
    $migrator->exportFromSQLite();
} elseif ($argc > 1 && $argv[1] === 'import') {
    $migrator->importToMySQL();
} else {
    echo "Usage: php database/migrate_to_mysql.php [export|import]\n";
    echo "  export - Export data from SQLite\n";
    echo "  import - Import data to MySQL\n";
}
