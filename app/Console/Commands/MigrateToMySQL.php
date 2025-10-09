<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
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

class MigrateToMySQL extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:migrate-to-mysql {action=both : Action to perform (export|import|both)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data from SQLite to MySQL';

    private $sqliteData = [];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        $this->info('🔄 Starting database migration process...');

        switch ($action) {
            case 'export':
                $this->exportFromSQLite();
                break;
            case 'import':
                $this->importToMySQL();
                break;
            case 'both':
                if ($this->exportFromSQLite()) {
                    $this->importToMySQL();
                }
                break;
            default:
                $this->error('Invalid action. Use: export, import, or both');
                return 1;
        }

        return 0;
    }

    private function exportFromSQLite()
    {
        $this->info('📤 Exporting data from SQLite...');

        // Temporarily switch to SQLite with explicit database path
        $sqliteConfig = config('database.connections.sqlite');
        $sqliteConfig['database'] = database_path('database.sqlite');

        Config::set('database.connections.sqlite_export', $sqliteConfig);
        Config::set('database.default', 'sqlite_export');

        DB::purge('sqlite_export');
        DB::reconnect('sqlite_export');

        try {
            // Export Users
            $this->sqliteData['users'] = User::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['users']) . " users");

            // Export Social Links
            $this->sqliteData['social_links'] = SocialLink::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['social_links']) . " social links");

            // Export Skills
            $this->sqliteData['skills'] = Skill::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['skills']) . " skills");

            // Export Projects
            $this->sqliteData['projects'] = Project::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['projects']) . " projects");

            // Export Project Images
            $this->sqliteData['project_images'] = ProjectImage::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['project_images']) . " project images");

            // Export Experiences
            $this->sqliteData['experiences'] = Experience::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['experiences']) . " experiences");

            // Export Education
            $this->sqliteData['educations'] = Education::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['educations']) . " educations");

            // Export Certifications
            $this->sqliteData['certifications'] = Certification::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['certifications']) . " certifications");

            // Export Testimonials
            $this->sqliteData['testimonials'] = Testimonial::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['testimonials']) . " testimonials");

            // Export Contacts
            $this->sqliteData['contacts'] = Contact::all()->toArray();
            $this->line("✅ Exported " . count($this->sqliteData['contacts']) . " contacts");

        } catch (\Exception $e) {
            $this->error("❌ Error exporting from SQLite: " . $e->getMessage());
            return false;
        }

        // Save to JSON file
        file_put_contents(
            database_path('sqlite_backup.json'),
            json_encode($this->sqliteData, JSON_PRETTY_PRINT)
        );

        $this->info("💾 Data exported to database/sqlite_backup.json");
        return true;
    }

    private function importToMySQL()
    {
        $this->info('📥 Importing data to MySQL...');

        // Switch to MySQL
        Config::set('database.default', 'mysql');
        DB::purge('mysql');
        DB::reconnect('mysql');

        // Load data from JSON
        if (!file_exists(database_path('sqlite_backup.json'))) {
            $this->error("❌ Backup file not found. Run export first.");
            return false;
        }

        $data = json_decode(file_get_contents(database_path('sqlite_backup.json')), true);

        try {
            // Test MySQL connection
            DB::connection('mysql')->getPdo();
            $this->line("✅ MySQL connection successful");

            // Clear existing data
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Import in order (considering foreign keys)

            // 1. Users first
            if (!empty($data['users'])) {
                DB::table('users')->truncate();
                foreach ($data['users'] as $user) {
                    // Convert datetime format for MySQL
                    if (isset($user['created_at'])) {
                        $user['created_at'] = \Carbon\Carbon::parse($user['created_at'])->format('Y-m-d H:i:s');
                    }
                    if (isset($user['updated_at'])) {
                        $user['updated_at'] = \Carbon\Carbon::parse($user['updated_at'])->format('Y-m-d H:i:s');
                    }
                    if (isset($user['email_verified_at']) && $user['email_verified_at']) {
                        $user['email_verified_at'] = \Carbon\Carbon::parse($user['email_verified_at'])->format('Y-m-d H:i:s');
                    }
                    // Add password if missing (MySQL requires it)
                    if (!isset($user['password']) || empty($user['password'])) {
                        $user['password'] = Hash::make('password123'); // Default password for migration
                    }
                    DB::table('users')->insert($user);
                }
                $this->line("✅ Imported " . count($data['users']) . " users");
            }

            // Helper function to convert timestamps and dates
            $convertTimestamps = function($item) {
                if (isset($item['created_at'])) {
                    $item['created_at'] = \Carbon\Carbon::parse($item['created_at'])->format('Y-m-d H:i:s');
                }
                if (isset($item['updated_at'])) {
                    $item['updated_at'] = \Carbon\Carbon::parse($item['updated_at'])->format('Y-m-d H:i:s');
                }
                // Handle date fields (start_date, end_date, graduation_date, issue_date, expiry_date)
                if (isset($item['start_date']) && $item['start_date']) {
                    $item['start_date'] = \Carbon\Carbon::parse($item['start_date'])->format('Y-m-d');
                }
                if (isset($item['end_date']) && $item['end_date']) {
                    $item['end_date'] = \Carbon\Carbon::parse($item['end_date'])->format('Y-m-d');
                }
                if (isset($item['graduation_date']) && $item['graduation_date']) {
                    $item['graduation_date'] = \Carbon\Carbon::parse($item['graduation_date'])->format('Y-m-d');
                }
                if (isset($item['issue_date']) && $item['issue_date']) {
                    $item['issue_date'] = \Carbon\Carbon::parse($item['issue_date'])->format('Y-m-d');
                }
                if (isset($item['expiry_date']) && $item['expiry_date']) {
                    $item['expiry_date'] = \Carbon\Carbon::parse($item['expiry_date'])->format('Y-m-d');
                }
                return $item;
            };

            // 2. Then dependent tables
            if (!empty($data['social_links'])) {
                DB::table('social_links')->truncate();
                foreach ($data['social_links'] as $item) {
                    DB::table('social_links')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['social_links']) . " social links");
            }

            if (!empty($data['skills'])) {
                DB::table('skills')->truncate();
                foreach ($data['skills'] as $item) {
                    DB::table('skills')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['skills']) . " skills");
            }

            if (!empty($data['projects'])) {
                DB::table('projects')->truncate();
                foreach ($data['projects'] as $item) {
                    DB::table('projects')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['projects']) . " projects");
            }

            if (!empty($data['project_images'])) {
                DB::table('project_images')->truncate();
                foreach ($data['project_images'] as $item) {
                    DB::table('project_images')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['project_images']) . " project images");
            }

            if (!empty($data['experiences'])) {
                DB::table('experiences')->truncate();
                foreach ($data['experiences'] as $item) {
                    DB::table('experiences')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['experiences']) . " experiences");
            }

            if (!empty($data['educations'])) {
                DB::table('educations')->truncate();
                foreach ($data['educations'] as $item) {
                    DB::table('educations')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['educations']) . " educations");
            }

            if (!empty($data['certifications'])) {
                DB::table('certifications')->truncate();
                foreach ($data['certifications'] as $item) {
                    DB::table('certifications')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['certifications']) . " certifications");
            }

            if (!empty($data['testimonials'])) {
                DB::table('testimonials')->truncate();
                foreach ($data['testimonials'] as $item) {
                    DB::table('testimonials')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['testimonials']) . " testimonials");
            }

            if (!empty($data['contacts'])) {
                DB::table('contacts')->truncate();
                foreach ($data['contacts'] as $item) {
                    DB::table('contacts')->insert($convertTimestamps($item));
                }
                $this->line("✅ Imported " . count($data['contacts']) . " contacts");
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        } catch (\Exception $e) {
            $this->error("❌ Error importing to MySQL: " . $e->getMessage());
            return false;
        }

        $this->info("🎉 Data migration completed successfully!");
        return true;
    }
}
