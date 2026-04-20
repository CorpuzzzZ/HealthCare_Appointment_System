<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ====================== TRIGGERS ======================

        // Trigger 1: Auto complete past appointments
        DB::unprepared("
            CREATE TRIGGER IF NOT EXISTS trg_auto_complete_appointment
            BEFORE UPDATE ON appointments
            FOR EACH ROW
            BEGIN
                IF NEW.appointment_date < CURDATE() 
                   OR (NEW.appointment_date = CURDATE() AND NEW.appointment_time < CURTIME()) THEN
                    SET NEW.status = 'completed';
                END IF;
            END;
        ");

        // Trigger 2: Prevent double booking on INSERT
        DB::unprepared("
            CREATE TRIGGER IF NOT EXISTS trg_prevent_double_booking_insert
            BEFORE INSERT ON appointments
            FOR EACH ROW
            BEGIN
                IF EXISTS (
                    SELECT 1 FROM appointments 
                    WHERE doctor_id = NEW.doctor_id 
                      AND appointment_date = NEW.appointment_date 
                      AND appointment_time = NEW.appointment_time 
                      AND status NOT IN ('cancelled')
                ) THEN
                    SIGNAL SQLSTATE '45000' 
                    SET MESSAGE_TEXT = 'Time slot is already booked by another patient.';
                END IF;
            END;
        ");

        // Trigger 3a: Create notification AFTER INSERT (New Appointment)
        DB::unprepared("
            CREATE TRIGGER IF NOT EXISTS trg_notify_on_appointment_insert
            AFTER INSERT ON appointments
            FOR EACH ROW
            BEGIN
                DECLARE msg TEXT;

                SET msg = CONCAT('New appointment booked on ', NEW.appointment_date, ' at ', NEW.appointment_time);
                
                INSERT INTO notifications (user_id, message, type, status, created_at, updated_at)
                VALUES (NEW.patient_id, msg, 'appointment', 'pending', NOW(), NOW());
            END;
        ");

        // Trigger 3b: Create notification AFTER UPDATE (Status Change)
        DB::unprepared("
            CREATE TRIGGER IF NOT EXISTS trg_notify_on_appointment_update
            AFTER UPDATE ON appointments
            FOR EACH ROW
            BEGIN
                DECLARE msg TEXT;

                IF NEW.status = 'rescheduled' AND NEW.status != OLD.status THEN
                    SET msg = CONCAT('Your appointment has been rescheduled to ', NEW.appointment_date, ' at ', NEW.appointment_time);
                    INSERT INTO notifications (user_id, message, type, status, created_at, updated_at)
                    VALUES (NEW.patient_id, msg, 'appointment', 'pending', NOW(), NOW());

                ELSEIF NEW.status = 'cancelled' AND NEW.status != OLD.status THEN
                    SET msg = 'Your appointment has been cancelled.';
                    INSERT INTO notifications (user_id, message, type, status, created_at, updated_at)
                    VALUES (NEW.patient_id, msg, 'appointment', 'pending', NOW(), NOW());

                ELSEIF NEW.status = 'completed' AND NEW.status != OLD.status THEN
                    SET msg = 'Your appointment has been marked as completed.';
                    INSERT INTO notifications (user_id, message, type, status, created_at, updated_at)
                    VALUES (NEW.patient_id, msg, 'appointment', 'pending', NOW(), NOW());
                END IF;
            END;
        ");

        // ====================== VIEWS ======================

        DB::unprepared("
            CREATE OR REPLACE VIEW patient_appointment_history AS
            SELECT 
                a.id AS appointment_id,
                a.appointment_date,
                a.appointment_time,
                a.status,
                p.user_id AS patient_user_id,
                CONCAT(pu.first_name, ' ', COALESCE(pu.middle_name, ''), ' ', pu.last_name) AS patient_name,
                d.id AS doctor_id,
                CONCAT(du.first_name, ' ', du.last_name) AS doctor_name,
                d.specialty,
                a.created_at
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC;
        ");

        DB::unprepared("
            CREATE OR REPLACE VIEW doctor_todays_appointments AS
            SELECT 
                a.id,
                a.appointment_date,
                a.appointment_time,
                a.status,
                CONCAT(pu.first_name, ' ', COALESCE(pu.middle_name, ''), ' ', pu.last_name) AS patient_name,
                pu.email AS patient_email,
                d.specialty,
                d.id AS doctor_id
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.appointment_date >= CURDATE()
              AND a.status != 'cancelled'
            ORDER BY a.appointment_date, a.appointment_time;
        ");

        DB::unprepared("
            CREATE OR REPLACE VIEW monthly_appointment_stats AS
            SELECT 
                DATE_FORMAT(appointment_date, '%Y-%m') AS month_year,
                COUNT(*) AS total_appointments,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled,
                SUM(CASE WHEN status IN ('booked', 'rescheduled') THEN 1 ELSE 0 END) AS pending
            FROM appointments
            GROUP BY month_year
            ORDER BY month_year DESC;
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_auto_complete_appointment");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_prevent_double_booking_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_notify_on_appointment_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_notify_on_appointment_update");

        DB::unprepared("DROP VIEW IF EXISTS patient_appointment_history");
        DB::unprepared("DROP VIEW IF EXISTS doctor_todays_appointments");
        DB::unprepared("DROP VIEW IF EXISTS monthly_appointment_stats");
    }
};