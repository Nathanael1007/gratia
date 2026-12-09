<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('database_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 64)->index();
            $table->string('action', 30)->index();
            $table->string('level', 20)->default('INFO')->index();
            $table->unsignedBigInteger('record_id')->nullable()->index();
            $table->longText('old_data')->nullable();
            $table->longText('new_data')->nullable();
            $table->text('message')->nullable();
            $table->timestamp('logged_at')->useCurrent()->index();
        });

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $this->createMysqlTriggers();
        } elseif ($driver === 'sqlite') {
            $this->createSqliteTriggers();
        }
    }

    public function down(): void
    {
        $triggers = [
            'trg_achievements_before_insert_validate',
            'trg_achievements_before_update_validate',
            'trg_achievements_after_insert',
            'trg_achievements_after_update',
            'trg_achievements_after_delete',
            'trg_milestones_before_insert_validate',
            'trg_milestones_after_insert',
            'trg_milestones_after_update',
            'trg_milestones_after_delete',
            'trg_org_members_after_insert',
            'trg_org_members_after_update',
            'trg_org_members_after_delete',
            'trg_error_logs_after_insert',
        ];

        foreach ($triggers as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger}");
        }

        Schema::dropIfExists('database_logs');
    }

    private function createMysqlTriggers(): void
    {
        // 1. Database-level Error Guard Triggers (reject year < 1991 or > 2100)
        DB::unprepared("
            CREATE TRIGGER trg_achievements_before_insert_validate
            BEFORE INSERT ON achievements
            FOR EACH ROW
            BEGIN
                IF NEW.year < 1991 OR NEW.year > 2100 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'DB_TRIGGER_ERROR: Tahun prestasi tidak valid (harus 1991-2100).';
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_achievements_before_update_validate
            BEFORE UPDATE ON achievements
            FOR EACH ROW
            BEGIN
                IF NEW.year < 1991 OR NEW.year > 2100 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'DB_TRIGGER_ERROR: Tahun prestasi tidak valid (harus 1991-2100).';
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_milestones_before_insert_validate
            BEFORE INSERT ON milestones
            FOR EACH ROW
            BEGIN
                IF NEW.year < 1991 OR NEW.year > 2100 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'DB_TRIGGER_ERROR: Tahun milestone tidak valid (harus 1991-2100).';
                END IF;
            END
        ");

        // 2. Audit Triggers on achievements
        DB::unprepared("
            CREATE TRIGGER trg_achievements_after_insert
            AFTER INSERT ON achievements
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'achievements',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    JSON_OBJECT('title', NEW.title, 'year', NEW.year, 'level', NEW.level, 'is_published', NEW.is_published),
                    CONCAT('Data prestasi baru ditambahkan: ', NEW.title),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_achievements_after_update
            AFTER UPDATE ON achievements
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'achievements',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    JSON_OBJECT('title', OLD.title, 'year', OLD.year, 'level', OLD.level, 'is_published', OLD.is_published),
                    JSON_OBJECT('title', NEW.title, 'year', NEW.year, 'level', NEW.level, 'is_published', NEW.is_published),
                    CONCAT('Data prestasi diperbarui: ', NEW.title),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_achievements_after_delete
            AFTER DELETE ON achievements
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'achievements',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    JSON_OBJECT('title', OLD.title, 'year', OLD.year, 'level', OLD.level, 'is_published', OLD.is_published),
                    NULL,
                    CONCAT('Data prestasi dihapus: ', OLD.title),
                    NOW()
                );
            END
        ");

        // 3. Audit Triggers on milestones
        DB::unprepared("
            CREATE TRIGGER trg_milestones_after_insert
            AFTER INSERT ON milestones
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'milestones', 'INSERT', 'INFO', NEW.id, NULL,
                    JSON_OBJECT('year', NEW.year, 'title', NEW.title, 'order', NEW.`order`),
                    CONCAT('Milestone ditambahkan: ', NEW.title), NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_milestones_after_update
            AFTER UPDATE ON milestones
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'milestones', 'UPDATE', 'INFO', NEW.id,
                    JSON_OBJECT('year', OLD.year, 'title', OLD.title, 'order', OLD.`order`),
                    JSON_OBJECT('year', NEW.year, 'title', NEW.title, 'order', NEW.`order`),
                    CONCAT('Milestone diperbarui: ', NEW.title), NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_milestones_after_delete
            AFTER DELETE ON milestones
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'milestones', 'DELETE', 'WARNING', OLD.id,
                    JSON_OBJECT('year', OLD.year, 'title', OLD.title, 'order', OLD.`order`), NULL,
                    CONCAT('Milestone dihapus: ', OLD.title), NOW()
                );
            END
        ");

        // 4. Audit Triggers on org_members
        DB::unprepared("
            CREATE TRIGGER trg_org_members_after_insert
            AFTER INSERT ON org_members
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'org_members', 'INSERT', 'INFO', NEW.id, NULL,
                    JSON_OBJECT('name', NEW.name, 'position', NEW.position, 'parent_id', NEW.parent_id),
                    CONCAT('Pengurus ditambahkan: ', NEW.name), NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_org_members_after_update
            AFTER UPDATE ON org_members
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'org_members', 'UPDATE', 'INFO', NEW.id,
                    JSON_OBJECT('name', OLD.name, 'position', OLD.position, 'parent_id', OLD.parent_id),
                    JSON_OBJECT('name', NEW.name, 'position', NEW.position, 'parent_id', NEW.parent_id),
                    CONCAT('Pengurus diperbarui: ', NEW.name), NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_org_members_after_delete
            AFTER DELETE ON org_members
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'org_members', 'DELETE', 'WARNING', OLD.id,
                    JSON_OBJECT('name', OLD.name, 'position', OLD.position, 'parent_id', OLD.parent_id), NULL,
                    CONCAT('Pengurus dihapus: ', OLD.name), NOW()
                );
            END
        ");

        // 5. Database-level Error Mirror Trigger (error_logs -> database_logs)
        DB::unprepared("
            CREATE TRIGGER trg_error_logs_after_insert
            AFTER INSERT ON error_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'error_logs',
                    'ERROR_EVENT',
                    UPPER(NEW.level),
                    NEW.id,
                    NULL,
                    JSON_OBJECT('exception_class', NEW.exception_class, 'url', NEW.url, 'method', NEW.method),
                    NEW.message,
                    NOW()
                );
            END
        ");
    }

    private function createSqliteTriggers(): void
    {
        // 1. Database-level Error Guard Triggers
        DB::unprepared("
            CREATE TRIGGER trg_achievements_before_insert_validate
            BEFORE INSERT ON achievements
            FOR EACH ROW
            WHEN NEW.year < 1991 OR NEW.year > 2100
            BEGIN
                SELECT RAISE(ABORT, 'DB_TRIGGER_ERROR: Tahun prestasi tidak valid (harus 1991-2100).');
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_achievements_before_update_validate
            BEFORE UPDATE ON achievements
            FOR EACH ROW
            WHEN NEW.year < 1991 OR NEW.year > 2100
            BEGIN
                SELECT RAISE(ABORT, 'DB_TRIGGER_ERROR: Tahun prestasi tidak valid (harus 1991-2100).');
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_milestones_before_insert_validate
            BEFORE INSERT ON milestones
            FOR EACH ROW
            WHEN NEW.year < 1991 OR NEW.year > 2100
            BEGIN
                SELECT RAISE(ABORT, 'DB_TRIGGER_ERROR: Tahun milestone tidak valid (harus 1991-2100).');
            END;
        ");

        // 2. Audit Triggers on achievements
        DB::unprepared("
            CREATE TRIGGER trg_achievements_after_insert
            AFTER INSERT ON achievements
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'achievements',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    json_object('title', NEW.title, 'year', NEW.year, 'level', NEW.level, 'is_published', NEW.is_published),
                    'Data prestasi baru ditambahkan: ' || NEW.title,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_achievements_after_update
            AFTER UPDATE ON achievements
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'achievements',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    json_object('title', OLD.title, 'year', OLD.year, 'level', OLD.level, 'is_published', OLD.is_published),
                    json_object('title', NEW.title, 'year', NEW.year, 'level', NEW.level, 'is_published', NEW.is_published),
                    'Data prestasi diperbarui: ' || NEW.title,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_achievements_after_delete
            AFTER DELETE ON achievements
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'achievements',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    json_object('title', OLD.title, 'year', OLD.year, 'level', OLD.level, 'is_published', OLD.is_published),
                    NULL,
                    'Data prestasi dihapus: ' || OLD.title,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        // 3. Audit Triggers on milestones
        DB::unprepared("
            CREATE TRIGGER trg_milestones_after_insert
            AFTER INSERT ON milestones
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'milestones', 'INSERT', 'INFO', NEW.id, NULL,
                    json_object('year', NEW.year, 'title', NEW.title, 'order', NEW.\"order\"),
                    'Milestone ditambahkan: ' || NEW.title, CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_milestones_after_update
            AFTER UPDATE ON milestones
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'milestones', 'UPDATE', 'INFO', NEW.id,
                    json_object('year', OLD.year, 'title', OLD.title, 'order', OLD.\"order\"),
                    json_object('year', NEW.year, 'title', NEW.title, 'order', NEW.\"order\"),
                    'Milestone diperbarui: ' || NEW.title, CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_milestones_after_delete
            AFTER DELETE ON milestones
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'milestones', 'DELETE', 'WARNING', OLD.id,
                    json_object('year', OLD.year, 'title', OLD.title, 'order', OLD.\"order\"), NULL,
                    'Milestone dihapus: ' || OLD.title, CURRENT_TIMESTAMP
                );
            END;
        ");

        // 4. Audit Triggers on org_members
        DB::unprepared("
            CREATE TRIGGER trg_org_members_after_insert
            AFTER INSERT ON org_members
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'org_members', 'INSERT', 'INFO', NEW.id, NULL,
                    json_object('name', NEW.name, 'position', NEW.position, 'parent_id', NEW.parent_id),
                    'Pengurus ditambahkan: ' || NEW.name, CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_org_members_after_update
            AFTER UPDATE ON org_members
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'org_members', 'UPDATE', 'INFO', NEW.id,
                    json_object('name', OLD.name, 'position', OLD.position, 'parent_id', OLD.parent_id),
                    json_object('name', NEW.name, 'position', NEW.position, 'parent_id', NEW.parent_id),
                    'Pengurus diperbarui: ' || NEW.name, CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_org_members_after_delete
            AFTER DELETE ON org_members
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'org_members', 'DELETE', 'WARNING', OLD.id,
                    json_object('name', OLD.name, 'position', OLD.position, 'parent_id', OLD.parent_id), NULL,
                    'Pengurus dihapus: ' || OLD.name, CURRENT_TIMESTAMP
                );
            END;
        ");

        // 5. Database-level Error Mirror Trigger
        DB::unprepared("
            CREATE TRIGGER trg_error_logs_after_insert
            AFTER INSERT ON error_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'error_logs',
                    'ERROR_EVENT',
                    UPPER(NEW.level),
                    NEW.id,
                    NULL,
                    json_object('exception_class', NEW.exception_class, 'url', NEW.url, 'method', NEW.method),
                    NEW.message,
                    CURRENT_TIMESTAMP
                );
            END;
        ");
    }
};
