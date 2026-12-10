<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $triggers = [
        'trg_admin_activity_logs_after_insert',
        'trg_gallery_items_after_insert',
        'trg_gallery_items_after_update',
        'trg_gallery_items_after_delete',
        'trg_profiles_after_insert',
        'trg_profiles_after_update',
        'trg_profiles_after_delete',
        'trg_contact_persons_after_insert',
        'trg_contact_persons_after_update',
        'trg_contact_persons_after_delete',
        'trg_site_settings_after_insert',
        'trg_site_settings_after_update',
        'trg_site_settings_after_delete',
        'trg_users_after_insert',
        'trg_users_after_update',
        'trg_users_after_delete',
    ];

    public function up(): void
    {
        $this->dropTriggers();

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $this->createMysqlTriggers();
        } elseif ($driver === 'sqlite') {
            $this->createSqliteTriggers();
        }
    }

    public function down(): void
    {
        $this->dropTriggers();
    }

    private function dropTriggers(): void
    {
        foreach ($this->triggers as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger}");
        }
    }

    private function createMysqlTriggers(): void
    {
        // 1. Sync every Admin Activity & Login Log -> database_logs
        DB::unprepared("
            CREATE TRIGGER trg_admin_activity_logs_after_insert
            AFTER INSERT ON admin_activity_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'admin_activity_logs',
                    CONCAT('ADMIN_', UPPER(NEW.event)),
                    CASE WHEN UPPER(NEW.event) = 'DELETE' THEN 'WARNING' ELSE 'INFO' END,
                    NEW.id,
                    NULL,
                    JSON_OBJECT(
                        'user_id', NEW.user_id,
                        'user_name', NEW.user_name,
                        'user_email', NEW.user_email,
                        'user_role', NEW.user_role,
                        'event', NEW.event,
                        'feature', NEW.feature,
                        'subject_id', NEW.subject_id,
                        'subject_label', NEW.subject_label,
                        'ip_address', NEW.ip_address
                    ),
                    NEW.description,
                    COALESCE(NEW.occurred_at, NOW())
                );
            END
        ");

        // 2. Audit Triggers on gallery_items (Dokumentasi Video)
        DB::unprepared("
            CREATE TRIGGER trg_gallery_items_after_insert
            AFTER INSERT ON gallery_items
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'gallery_items',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    JSON_OBJECT('title', NEW.title, 'type', NEW.type, 'category', NEW.category, 'youtube_url', NEW.youtube_url, 'is_published', NEW.is_published),
                    CONCAT('Dokumentasi ditambahkan: ', COALESCE(NEW.title, CONCAT('#', NEW.id))),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_gallery_items_after_update
            AFTER UPDATE ON gallery_items
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'gallery_items',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    JSON_OBJECT('title', OLD.title, 'type', OLD.type, 'category', OLD.category, 'youtube_url', OLD.youtube_url, 'is_published', OLD.is_published),
                    JSON_OBJECT('title', NEW.title, 'type', NEW.type, 'category', NEW.category, 'youtube_url', NEW.youtube_url, 'is_published', NEW.is_published),
                    CONCAT('Dokumentasi diperbarui: ', COALESCE(NEW.title, CONCAT('#', NEW.id))),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_gallery_items_after_delete
            AFTER DELETE ON gallery_items
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'gallery_items',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    JSON_OBJECT('title', OLD.title, 'type', OLD.type, 'category', OLD.category, 'youtube_url', OLD.youtube_url, 'is_published', OLD.is_published),
                    NULL,
                    CONCAT('Dokumentasi dihapus: ', COALESCE(OLD.title, CONCAT('#', OLD.id))),
                    NOW()
                );
            END
        ");

        // 3. Audit Triggers on profiles
        DB::unprepared("
            CREATE TRIGGER trg_profiles_after_insert
            AFTER INSERT ON profiles
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'profiles',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    JSON_OBJECT('section', NEW.section, 'title', NEW.title, 'is_published', NEW.is_published),
                    CONCAT('Profil ditambahkan: ', NEW.title),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_profiles_after_update
            AFTER UPDATE ON profiles
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'profiles',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    JSON_OBJECT('section', OLD.section, 'title', OLD.title, 'is_published', OLD.is_published),
                    JSON_OBJECT('section', NEW.section, 'title', NEW.title, 'is_published', NEW.is_published),
                    CONCAT('Profil diperbarui: ', NEW.title),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_profiles_after_delete
            AFTER DELETE ON profiles
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'profiles',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    JSON_OBJECT('section', OLD.section, 'title', OLD.title, 'is_published', OLD.is_published),
                    NULL,
                    CONCAT('Profil dihapus: ', OLD.title),
                    NOW()
                );
            END
        ");

        // 4. Audit Triggers on contact_persons
        DB::unprepared("
            CREATE TRIGGER trg_contact_persons_after_insert
            AFTER INSERT ON contact_persons
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'contact_persons',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    JSON_OBJECT('name', NEW.name, 'position', NEW.position, 'whatsapp', NEW.whatsapp),
                    CONCAT('Narahubung ditambahkan: ', NEW.name),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_contact_persons_after_update
            AFTER UPDATE ON contact_persons
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'contact_persons',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    JSON_OBJECT('name', OLD.name, 'position', OLD.position, 'whatsapp', OLD.whatsapp),
                    JSON_OBJECT('name', NEW.name, 'position', NEW.position, 'whatsapp', NEW.whatsapp),
                    CONCAT('Narahubung diperbarui: ', NEW.name),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_contact_persons_after_delete
            AFTER DELETE ON contact_persons
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'contact_persons',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    JSON_OBJECT('name', OLD.name, 'position', OLD.position, 'whatsapp', OLD.whatsapp),
                    NULL,
                    CONCAT('Narahubung dihapus: ', OLD.name),
                    NOW()
                );
            END
        ");

        // 5. Audit Triggers on site_settings
        DB::unprepared("
            CREATE TRIGGER trg_site_settings_after_insert
            AFTER INSERT ON site_settings
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'site_settings',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    JSON_OBJECT('key', NEW.key, 'value', NEW.value),
                    CONCAT('Pengaturan situs ditambahkan: ', NEW.key),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_site_settings_after_update
            AFTER UPDATE ON site_settings
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'site_settings',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    JSON_OBJECT('key', OLD.key, 'value', OLD.value),
                    JSON_OBJECT('key', NEW.key, 'value', NEW.value),
                    CONCAT('Pengaturan situs diperbarui: ', NEW.key),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_site_settings_after_delete
            AFTER DELETE ON site_settings
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'site_settings',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    JSON_OBJECT('key', OLD.key, 'value', OLD.value),
                    NULL,
                    CONCAT('Pengaturan situs dihapus: ', OLD.key),
                    NOW()
                );
            END
        ");

        // 6. Audit Triggers on users (ignore remember_token-only updates)
        DB::unprepared("
            CREATE TRIGGER trg_users_after_insert
            AFTER INSERT ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'users',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    JSON_OBJECT('name', NEW.name, 'email', NEW.email, 'role', NEW.role),
                    CONCAT('Pengguna baru terdaftar: ', NEW.email, ' (', NEW.role, ')'),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_update
            AFTER UPDATE ON users
            FOR EACH ROW
            BEGIN
                IF NOT (OLD.name <=> NEW.name AND OLD.email <=> NEW.email AND OLD.role <=> NEW.role) THEN
                    INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                    VALUES (
                        'users',
                        'UPDATE',
                        'INFO',
                        NEW.id,
                        JSON_OBJECT('name', OLD.name, 'email', OLD.email, 'role', OLD.role),
                        JSON_OBJECT('name', NEW.name, 'email', NEW.email, 'role', NEW.role),
                        CONCAT('Data/role pengguna diperbarui: ', NEW.email, ' (', NEW.role, ')'),
                        NOW()
                    );
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_delete
            AFTER DELETE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'users',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    JSON_OBJECT('name', OLD.name, 'email', OLD.email, 'role', OLD.role),
                    NULL,
                    CONCAT('Pengguna dihapus: ', OLD.email),
                    NOW()
                );
            END
        ");
    }

    private function createSqliteTriggers(): void
    {
        // 1. Sync every Admin Activity & Login Log -> database_logs
        DB::unprepared("
            CREATE TRIGGER trg_admin_activity_logs_after_insert
            AFTER INSERT ON admin_activity_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'admin_activity_logs',
                    'ADMIN_' || UPPER(NEW.event),
                    CASE WHEN UPPER(NEW.event) = 'DELETE' THEN 'WARNING' ELSE 'INFO' END,
                    NEW.id,
                    NULL,
                    json_object(
                        'user_id', NEW.user_id,
                        'user_name', NEW.user_name,
                        'user_email', NEW.user_email,
                        'user_role', NEW.user_role,
                        'event', NEW.event,
                        'feature', NEW.feature,
                        'subject_id', NEW.subject_id,
                        'subject_label', NEW.subject_label,
                        'ip_address', NEW.ip_address
                    ),
                    NEW.description,
                    COALESCE(NEW.occurred_at, CURRENT_TIMESTAMP)
                );
            END;
        ");

        // 2. Audit Triggers on gallery_items
        DB::unprepared("
            CREATE TRIGGER trg_gallery_items_after_insert
            AFTER INSERT ON gallery_items
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'gallery_items',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    json_object('title', NEW.title, 'type', NEW.type, 'category', NEW.category, 'youtube_url', NEW.youtube_url, 'is_published', NEW.is_published),
                    'Dokumentasi ditambahkan: ' || COALESCE(NEW.title, '#' || NEW.id),
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_gallery_items_after_update
            AFTER UPDATE ON gallery_items
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'gallery_items',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    json_object('title', OLD.title, 'type', OLD.type, 'category', OLD.category, 'youtube_url', OLD.youtube_url, 'is_published', OLD.is_published),
                    json_object('title', NEW.title, 'type', NEW.type, 'category', NEW.category, 'youtube_url', NEW.youtube_url, 'is_published', NEW.is_published),
                    'Dokumentasi diperbarui: ' || COALESCE(NEW.title, '#' || NEW.id),
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_gallery_items_after_delete
            AFTER DELETE ON gallery_items
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'gallery_items',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    json_object('title', OLD.title, 'type', OLD.type, 'category', OLD.category, 'youtube_url', OLD.youtube_url, 'is_published', OLD.is_published),
                    NULL,
                    'Dokumentasi dihapus: ' || COALESCE(OLD.title, '#' || OLD.id),
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        // 3. Audit Triggers on profiles
        DB::unprepared("
            CREATE TRIGGER trg_profiles_after_insert
            AFTER INSERT ON profiles
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'profiles',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    json_object('section', NEW.section, 'title', NEW.title, 'is_published', NEW.is_published),
                    'Profil ditambahkan: ' || NEW.title,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_profiles_after_update
            AFTER UPDATE ON profiles
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'profiles',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    json_object('section', OLD.section, 'title', OLD.title, 'is_published', OLD.is_published),
                    json_object('section', NEW.section, 'title', NEW.title, 'is_published', NEW.is_published),
                    'Profil diperbarui: ' || NEW.title,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_profiles_after_delete
            AFTER DELETE ON profiles
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'profiles',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    json_object('section', OLD.section, 'title', OLD.title, 'is_published', OLD.is_published),
                    NULL,
                    'Profil dihapus: ' || OLD.title,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        // 4. Audit Triggers on contact_persons
        DB::unprepared("
            CREATE TRIGGER trg_contact_persons_after_insert
            AFTER INSERT ON contact_persons
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'contact_persons',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    json_object('name', NEW.name, 'position', NEW.position, 'whatsapp', NEW.whatsapp),
                    'Narahubung ditambahkan: ' || NEW.name,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_contact_persons_after_update
            AFTER UPDATE ON contact_persons
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'contact_persons',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    json_object('name', OLD.name, 'position', OLD.position, 'whatsapp', OLD.whatsapp),
                    json_object('name', NEW.name, 'position', NEW.position, 'whatsapp', NEW.whatsapp),
                    'Narahubung diperbarui: ' || NEW.name,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_contact_persons_after_delete
            AFTER DELETE ON contact_persons
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'contact_persons',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    json_object('name', OLD.name, 'position', OLD.position, 'whatsapp', OLD.whatsapp),
                    NULL,
                    'Narahubung dihapus: ' || OLD.name,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        // 5. Audit Triggers on site_settings
        DB::unprepared("
            CREATE TRIGGER trg_site_settings_after_insert
            AFTER INSERT ON site_settings
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'site_settings',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    json_object('key', NEW.key, 'value', NEW.value),
                    'Pengaturan situs ditambahkan: ' || NEW.key,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_site_settings_after_update
            AFTER UPDATE ON site_settings
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'site_settings',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    json_object('key', OLD.key, 'value', OLD.value),
                    json_object('key', NEW.key, 'value', NEW.value),
                    'Pengaturan situs diperbarui: ' || NEW.key,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_site_settings_after_delete
            AFTER DELETE ON site_settings
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'site_settings',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    json_object('key', OLD.key, 'value', OLD.value),
                    NULL,
                    'Pengaturan situs dihapus: ' || OLD.key,
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        // 6. Audit Triggers on users (ignore remember_token-only updates)
        DB::unprepared("
            CREATE TRIGGER trg_users_after_insert
            AFTER INSERT ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'users',
                    'INSERT',
                    'INFO',
                    NEW.id,
                    NULL,
                    json_object('name', NEW.name, 'email', NEW.email, 'role', NEW.role),
                    'Pengguna baru terdaftar: ' || NEW.email || ' (' || NEW.role || ')',
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_update
            AFTER UPDATE ON users
            FOR EACH ROW
            WHEN OLD.name IS NOT NEW.name OR OLD.email IS NOT NEW.email OR OLD.role IS NOT NEW.role
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'users',
                    'UPDATE',
                    'INFO',
                    NEW.id,
                    json_object('name', OLD.name, 'email', OLD.email, 'role', OLD.role),
                    json_object('name', NEW.name, 'email', NEW.email, 'role', NEW.role),
                    'Data/role pengguna diperbarui: ' || NEW.email || ' (' || NEW.role || ')',
                    CURRENT_TIMESTAMP
                );
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_delete
            AFTER DELETE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO database_logs (table_name, action, level, record_id, old_data, new_data, message, logged_at)
                VALUES (
                    'users',
                    'DELETE',
                    'WARNING',
                    OLD.id,
                    json_object('name', OLD.name, 'email', OLD.email, 'role', OLD.role),
                    NULL,
                    'Pengguna dihapus: ' || OLD.email,
                    CURRENT_TIMESTAMP
                );
            END;
        ");
    }
};
