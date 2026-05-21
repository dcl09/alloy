PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS Promotion;
DROP TABLE IF EXISTS Notification;
DROP TABLE IF EXISTS Dispute;
DROP TABLE IF EXISTS Review;
DROP TABLE IF EXISTS Equipment_Reservation;
DROP TABLE IF EXISTS Equipment;
DROP TABLE IF EXISTS Equipment_Category;
DROP TABLE IF EXISTS Enrollment;
DROP TABLE IF EXISTS Class_Schedule;
DROP TABLE IF EXISTS Class_Catalog;
DROP TABLE IF EXISTS Gym;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Plan;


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
    name TEXT NOT NULL,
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
CREATE TABLE Class_Catalog (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    image_url TEXT
);

-- Calendário de Aulas
CREATE TABLE Class_Schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    class_catalog_id INTEGER NOT NULL REFERENCES Class_Catalog(id) ON DELETE CASCADE,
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
    class_schedule_id INTEGER NOT NULL REFERENCES Class_Schedule(id) ON DELETE CASCADE,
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
    status TEXT NOT NULL CHECK(status IN ('Available', 'Maintenance')) DEFAULT 'Available'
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
    class_catalog_id INTEGER NOT NULL REFERENCES Class_Catalog(id) ON DELETE CASCADE,
    rating INTEGER NOT NULL CHECK(rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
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

INSERT INTO User (username, email, password, name, role, phone) 
VALUES ('admin', 'admin@gym.com', '1234', 'admin', 'Admin', '900000000');

INSERT INTO User (username, email, password, name, role, plan_id, phone) 
VALUES ('member', 'member@gym.com', '1234', 'Ricardo Santos', 'Member', 1, '900000000');

INSERT INTO User (username, email, password, name, role, bio, specializations, phone) 
VALUES ('trainer', 'trainer@gym.com', '1234', 'Ricardo Silva', 'Trainer', '34 anos, Licenciado em Desporto', 'Cross Gym, Yoga', '900000000');

INSERT INTO Class_Catalog (name, description, image_url) VALUES 
('Yoga', 'Relaxe o seu corpo e mente', 'img/classes/yoga.jpeg'),
('Cycling', 'Queime calorias e atinja os seus objetivos', 'img/classes/cycling.jpg');