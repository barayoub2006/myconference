CREATE DATABASE IF NOT EXISTS myconference
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE myconference;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS inscription_sessions;
DROP TABLE IF EXISTS inscriptions;
DROP TABLE IF EXISTS messages_contact;
DROP TABLE IF EXISTS programme;
DROP TABLE IF EXISTS intervenants;
DROP TABLE IF EXISTS organisateurs;
DROP TABLE IF EXISTS conference_info;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;


/* =====================================================
   USERS
===================================================== */

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'organizer') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

/* =====================================================
   CONFERENCE INFO
===================================================== */

CREATE TABLE conference_info (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    conference_name VARCHAR(200) NOT NULL,

    short_name VARCHAR(100),

    edition VARCHAR(50),

    description TEXT,

    start_date DATE,

    end_date DATE,

    venue_name VARCHAR(200),

    venue_address VARCHAR(255),

    city VARCHAR(100),

    country VARCHAR(100),

    email VARCHAR(190),

    phone VARCHAR(50),

    website VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);


/* =====================================================
   ORGANIZERS
===================================================== */

CREATE TABLE organisateurs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(150) NOT NULL,

    role VARCHAR(150),

    institution VARCHAR(200),

    bio TEXT,

    photo VARCHAR(255),

    email VARCHAR(190),

    linkedin VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


/* =====================================================
   SPEAKERS
===================================================== */

CREATE TABLE intervenants (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    job_title VARCHAR(150),
    institution VARCHAR(200),
    country VARCHAR(100),
    bio TEXT,
    photo VARCHAR(255),
    email VARCHAR(190),
    linkedin VARCHAR(255),
    website VARCHAR(255),
    featured BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);


/* =====================================================
   PROGRAM
===================================================== */

CREATE TABLE programme (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    session_date DATE NOT NULL,

    start_time TIME NOT NULL,

    end_time TIME NOT NULL,

    title VARCHAR(200) NOT NULL,

    description TEXT,

    session_type ENUM(
        'keynote',
        'talk',
        'workshop',
        'panel',
        'break',
        'other'
    ) NOT NULL DEFAULT 'talk',

    room VARCHAR(100),

    speaker_id INT UNSIGNED NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_program_speaker
        FOREIGN KEY (speaker_id)
        REFERENCES intervenants(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);


/* =====================================================
   REGISTRATIONS
===================================================== */

CREATE TABLE inscriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    first_name VARCHAR(100) NOT NULL,

    last_name VARCHAR(100) NOT NULL,

    email VARCHAR(190) NOT NULL,

    phone VARCHAR(50),

    institution VARCHAR(200),

    country VARCHAR(100),

    participant_type ENUM(
        'student',
        'researcher',
        'professional',
        'speaker',
        'other'
    ) NOT NULL DEFAULT 'student',

    status ENUM(
        'pending',
        'confirmed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);


/* =====================================================
   REGISTRATION ↔ PROGRAM SESSIONS
===================================================== */

CREATE TABLE inscription_sessions (
    inscription_id INT UNSIGNED NOT NULL,

    programme_id INT UNSIGNED NOT NULL,

    PRIMARY KEY (
        inscription_id,
        programme_id
    ),

    CONSTRAINT fk_inscription
        FOREIGN KEY (inscription_id)
        REFERENCES inscriptions(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_session
        FOREIGN KEY (programme_id)
        REFERENCES programme(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);


/* =====================================================
   CONTACT MESSAGES
===================================================== */

CREATE TABLE messages_contact (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(150) NOT NULL,

    email VARCHAR(190) NOT NULL,

    subject VARCHAR(200) NOT NULL,

    message TEXT NOT NULL,

    status ENUM(
        'new',
        'read',
        'replied'
    ) NOT NULL DEFAULT 'new',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
