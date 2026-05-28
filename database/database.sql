DROP TABLE IF EXISTS Promotion;
DROP TABLE IF EXISTS Notification;
DROP TABLE IF EXISTS Dispute;
DROP TABLE IF EXISTS Review;
DROP TABLE IF EXISTS Equipment_Reservation;
DROP TABLE IF EXISTS Equipment;
DROP TABLE IF EXISTS Equipment_Category;
DROP TABLE IF EXISTS Enrollment;
DROP TABLE IF EXISTS Scheduled_Class;
DROP TABLE IF EXISTS Gym_Class;
DROP TABLE IF EXISTS Gym;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Plan;

PRAGMA foreign_keys = ON;

-- Plano de Subscrição
CREATE TABLE Plan (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    global_access INTEGER NOT NULL DEFAULT 0,
    pool_access INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE User (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    first_name TEXT NOT NULL,
    last_name TEXT,
    profile_image_url TEXT,
    phone TEXT NOT NULL,
    role TEXT NOT NULL CHECK(role IN ('Admin', 'Member', 'Trainer')),
    plan_id INTEGER REFERENCES Plan(id) ON DELETE SET NULL,
    bio TEXT,
    specializations TEXT,
    is_active INTEGER NOT NULL DEFAULT 1
);

-- Ginásios (Instalações físicas)
CREATE TABLE Gym (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    location TEXT NOT NULL
);
    
-- Catálogo de Aulas
CREATE TABLE Gym_Class (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    image_url TEXT,
    category TEXT
);

-- Calendário de Aulas
CREATE TABLE Scheduled_Class (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    gym_class_id INTEGER NOT NULL REFERENCES Gym_Class(id) ON DELETE CASCADE,
    trainer_id INTEGER NOT NULL REFERENCES User(id) ON DELETE CASCADE,
    gym_id INTEGER NOT NULL REFERENCES Gym(id) ON DELETE CASCADE,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    capacity INTEGER NOT NULL,
    status TEXT NOT NULL CHECK(status IN ('Scheduled', 'Cancelled')) DEFAULT 'Scheduled'
);

-- Inscrições e Waitlist
CREATE TABLE Enrollment (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES User(id) ON DELETE CASCADE,
    class_schedule_id INTEGER NOT NULL REFERENCES Scheduled_Class(id) ON DELETE CASCADE,
    status TEXT NOT NULL CHECK(status IN ('Enrolled', 'Waitlisted', 'Cancelled')) DEFAULT 'Enrolled',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, class_schedule_id)
);

-- Categorias de Equipamento
CREATE TABLE Equipment_Category (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
);

-- Equipamentos Físicos
CREATE TABLE Equipment (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL REFERENCES Equipment_Category(id) ON DELETE CASCADE,
    gym_id INTEGER NOT NULL REFERENCES Gym(id) ON DELETE CASCADE,
    identifier TEXT NOT NULL,
    status TEXT NOT NULL CHECK(status IN ('Available', 'Maintenance')) DEFAULT 'Available',
    image_url TEXT NOT NULL
);

-- Reservas de Equipamentos
CREATE TABLE Equipment_Reservation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES User(id) ON DELETE CASCADE,
    equipment_id INTEGER NOT NULL REFERENCES Equipment(id) ON DELETE CASCADE,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL
);

-- Reviews
CREATE TABLE Review (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES User(id) ON DELETE CASCADE,
    gym_class_id INTEGER NOT NULL REFERENCES Gym_Class(id) ON DELETE CASCADE,
    rating INTEGER NOT NULL CHECK(rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id, gym_class_id)
);

-- Reporte de problemas por parte dos Members
CREATE TABLE Dispute (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES User(id) ON DELETE CASCADE,
    type TEXT NOT NULL CHECK(type IN ('Equipment', 'Class', 'Other')),
    description TEXT NOT NULL,
    status TEXT NOT NULL CHECK(status IN ('Open', 'In Analysis', 'Resolved')) DEFAULT 'Open',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Notificações In-Website
CREATE TABLE Notification (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL REFERENCES User(id) ON DELETE CASCADE,
    message TEXT NOT NULL,
    is_read INTEGER NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Promoções
CREATE TABLE Promotion (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    image_url TEXT,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO Gym (name, location) VALUES ('GYM #1', 'Porto');

INSERT INTO Plan (name, global_access, pool_access) VALUES ('Gold', 1, 1);
INSERT INTO Plan (name, global_access, pool_access) VALUES ('Silver', 0, 0);

-- Passwords 1234
INSERT INTO User (username, email, password, first_name, role, phone) 
VALUES ('admin', 'admin@gym.com', '$2y$12$2.9qAL.vvC2N1YXXnMpVsOruYDp/Gx4krSSrHSgfucQuJPWJYYYlW', 'Admin', 'Admin', '900000000');

INSERT INTO User (username, email, password, first_name, last_name, role, plan_id, phone) 
VALUES ('member', 'member@gym.com', '$2y$12$2.9qAL.vvC2N1YXXnMpVsOruYDp/Gx4krSSrHSgfucQuJPWJYYYlW', 'Ricardo', 'Santos', 'Member', 1, '900000000');

INSERT INTO User (username, email, password, first_name, last_name, role, bio, specializations, phone, is_active) 
VALUES ('trainer1', 'ricardo.silva@gym.com', '$2y$12$2.9qAL.vvC2N1YXXnMpVsOruYDp/Gx4krSSrHSgfucQuJPWJYYYlW', 'Ricardo', 'Silva', 'Trainer', 'Licenciado em Desporto, 34 anos.', 'Cross Gym, Yoga', '900000000', 1);

INSERT INTO User (username, email, password, first_name, last_name, role, bio, specializations, phone, is_active) 
VALUES ('trainer2', 'marta.costa@gym.com', '$2y$12$2.9qAL.vvC2N1YXXnMpVsOruYDp/Gx4krSSrHSgfucQuJPWJYYYlW', 'Marta', 'Costa', 'Trainer', 'Licenciada em Desporto, 24 anos.', 'Cycling, Body Pump', '900000000', 1);

INSERT INTO User (username, email, password, first_name, last_name, role, bio, specializations, phone, is_active) 
VALUES ('trainer3', 'ana.pereira@gym.com', '$2y$12$2.9qAL.vvC2N1YXXnMpVsOruYDp/Gx4krSSrHSgfucQuJPWJYYYlW', 'Ana', 'Pereira', 'Trainer', 'Licenciada em Desporto, 36 anos.', 'Body Pump, CrossFit', '900000000', 1);

INSERT INTO Gym_Class (name, description, image_url, category) VALUES 
('Yoga', 'Relaxe o seu corpo e mente', 'img/classes/yoga.jpeg', 'Mind & Body'),
('Cycling', 'Queime calorias e atinja os seus objetivos', 'img/classes/cycling.jpg', 'Cardio'),
('Body Pump', 'Treino de força com barras e discos voltado para a resistência muscular.', 'img/classes/bodyPump.jpeg', 'Strength'),
('CrossFit', 'Treino funcional de alta intensidade focado em força e condicionamento extremo.', 'img/classes/crossfit.jpg', 'Intensity');

-- Aulas marcadas

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(1, 3, 1, '2026-05-25 08:30:00', '2026-05-25 09:30:00', 20, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(3, 4, 1, '2026-05-25 18:15:00', '2026-05-25 19:10:00', 25, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(2, 4, 1, '2026-05-26 12:45:00', '2026-05-26 13:30:00', 15, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(4, 5, 1, '2026-05-26 19:30:00', '2026-05-26 20:30:00', 12, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(1, 3, 1, '2026-05-27 09:00:00', '2026-05-27 10:00:00', 20, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(3, 5, 1, '2026-05-27 18:30:00', '2026-05-27 19:25:00', 25, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(2, 4, 1, '2026-05-28 13:00:00', '2026-05-28 13:45:00', 15, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(4, 3, 1, '2026-05-28 20:00:00', '2026-05-28 21:00:00', 15, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(3, 4, 1, '2026-05-29 17:00:00', '2026-05-29 17:55:00', 25, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(4, 5, 1, '2026-05-30 10:30:00', '2026-05-30 11:30:00', 18, 'Scheduled');

INSERT INTO Scheduled_Class (gym_class_id, trainer_id, gym_id, start_time, end_time, capacity, status) VALUES 
(1, 3, 1, '2026-05-31 11:00:00', '2026-05-31 12:00:00', 30, 'Scheduled');

INSERT INTO Equipment_Category (name) VALUES ('Cardio');
INSERT INTO Equipment_Category (name) VALUES ('Chest');
INSERT INTO Equipment_Category (name) VALUES ('Legs');
INSERT INTO Equipment_Category (name) VALUES ('Shoulders');
INSERT INTO Equipment_Category (name) VALUES ('Back');
INSERT INTO Equipment_Category (name) VALUES ('Arms');

/* Categorias 1-Cardio, 2-Chest, 3-Legs, 4-Shoulders, 5-Back */

INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (1, 1, 'Treadmill', 'Available', 'img/equipment/treadmill.png');
INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (1, 1, 'Elliptical', 'Available', 'img/equipment/elliptical.png');
INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (1, 1, 'Stationary Bike', 'Available', 'img/equipment/stationarybike.png');

INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (2, 1, 'Chest Press', 'Available', 'img/equipment/chestpress.png');
INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (2, 1, 'Pec Deck Fly', 'Available', 'img/equipment/pecdeckfly.png');

INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (3, 1, 'Leg Press', 'Available', 'img/equipment/legpress.png');
INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (3, 1, 'Seated Leg Extension', 'Available', 'img/equipment/seatedlegextension.png');

INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (4, 1, 'Shoulder Press', 'Available', 'img/equipment/shoulderpress.png');

INSERT INTO Equipment (category_id, gym_id, identifier, status, image_url) VALUES (5, 1, 'Lat Pulldown', 'Available', 'img/equipment/latpulldown.png');

/* Reserva de Equipamento */
INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (2, 1, '2026-05-28 18:00:00', '2026-05-28 18:45:00');

INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (3, 2, '2026-05-28 18:15:00', '2026-05-28 19:00:00');

INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (4, 3, '2026-05-28 18:30:00', '2026-05-28 19:15:00');

INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (5, 4, '2026-05-28 17:50:00', '2026-05-28 18:35:00');

INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (2, 5, '2026-05-28 18:20:00', '2026-05-28 19:05:00');

INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (3, 6, '2026-05-28 18:10:00', '2026-05-28 18:55:00');

INSERT INTO Equipment_Reservation (user_id, equipment_id, start_time, end_time) 
VALUES (4, 7, '2026-05-28 18:00:00', '2026-05-28 18:45:00');
