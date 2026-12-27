use Project;

CREATE TABLE Species (
    Species_id INT AUTO_INCREMENT PRIMARY KEY,
    Species_name VARCHAR(100) NOT NULL
);

CREATE TABLE Breed (
    Breed_id INT AUTO_INCREMENT PRIMARY KEY,
    Breed_Name VARCHAR(100) NOT NULL,
    Species_id INT NOT NULL,

    FOREIGN KEY (Species_id)
        REFERENCES Species(Species_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE Users (
    User_id INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE,
    Phone VARCHAR(20),
    Address VARCHAR(255),
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE Admin (
    Admin_id INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE Shelter (
    Shelter_id INT AUTO_INCREMENT PRIMARY KEY,
    Shelter_Name VARCHAR(150) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE,
    Phone VARCHAR(20),
    Address VARCHAR(255),
    Password VARCHAR(255) NOT NULL
);

CREATE TABLE Animal (
    Animal_id INT AUTO_INCREMENT PRIMARY KEY,
    Shelter_id INT NOT NULL,
    Breed_id INT NOT NULL,
    Image VARCHAR(255),
    Gender VARCHAR(20),
    DOB DATE,
    Adoption_Status VARCHAR(30) DEFAULT 'Available',

    FOREIGN KEY (Shelter_id)
        REFERENCES Shelter(Shelter_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (Breed_id)
        REFERENCES Breed(Breed_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE Vaccination (
    Vaccination_id INT AUTO_INCREMENT PRIMARY KEY,
    Animal_id INT NOT NULL,
    Vaccine_name VARCHAR(150) NOT NULL,
    Vaccination_date DATE,
    Next_due_date DATE,
    Status VARCHAR(50),

    FOREIGN KEY (Animal_id)
        REFERENCES Animal(Animal_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Health_Checkup (
    Health_id INT AUTO_INCREMENT PRIMARY KEY,
    Animal_id INT NOT NULL,
    Date DATE,
    Weight DECIMAL(6,2),
    Treatment TEXT,
    Veterinarian VARCHAR(150),
    Health_condition TEXT,

    FOREIGN KEY (Animal_id)
        REFERENCES Animal(Animal_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Rescue_Request (
    Rescue_id INT AUTO_INCREMENT PRIMARY KEY,
    User_id INT NOT NULL,
    Location VARCHAR(255) NOT NULL,
    Phone VARCHAR(20),
    Request_date DATE NOT NULL,
    Description TEXT,
    Status VARCHAR(50) DEFAULT 'Pending',

    FOREIGN KEY (User_id)
        REFERENCES Users(User_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Rescue_Image (
    RImage_id INT AUTO_INCREMENT PRIMARY KEY,
    Rescue_id INT NOT NULL,
    Image VARCHAR(255) NOT NULL,

    FOREIGN KEY (Rescue_id)
        REFERENCES Rescue_Request(Rescue_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Post (
    Post_id INT AUTO_INCREMENT PRIMARY KEY,
    Shelter_id INT NOT NULL,
    Animal_id INT NOT NULL,
    Description TEXT,
    Post_date DATE NOT NULL,
    Status VARCHAR(50) DEFAULT 'Active',

    FOREIGN KEY (Shelter_id)
        REFERENCES Shelter(Shelter_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (Animal_id)
        REFERENCES Animal(Animal_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Adoption_Request (
    Adoption_id INT AUTO_INCREMENT PRIMARY KEY,
    User_id INT NOT NULL,
    Post_id INT NOT NULL,
    Request_date DATE NOT NULL,
    Status VARCHAR(50) DEFAULT 'Pending',

    FOREIGN KEY (User_id)
        REFERENCES Users(User_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (Post_id)
        REFERENCES Post(Post_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Booking (
    Booking_id INT AUTO_INCREMENT PRIMARY KEY,
    User_id INT NOT NULL,
    Breed_id INT NOT NULL,
    Gender VARCHAR(20),
    Booking_date DATE NOT NULL,
    Description TEXT,
    Status VARCHAR(50) DEFAULT 'Pending',

    FOREIGN KEY (User_id)
        REFERENCES Users(User_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    FOREIGN KEY (Breed_id)
        REFERENCES Breed(Breed_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE Payment (
    Payment_id INT AUTO_INCREMENT PRIMARY KEY,
    Adoption_id INT NOT NULL,
    Amount DECIMAL(10,2) NOT NULL,
    Method VARCHAR(50),
    Screenshot VARCHAR(255),
    Status VARCHAR(50) DEFAULT 'Pending',
    Payment_date DATE,

    FOREIGN KEY (Adoption_id)
        REFERENCES Adoption_Request(Adoption_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Donation (
    Donation_id INT AUTO_INCREMENT PRIMARY KEY,
    User_id INT NOT NULL,
    Amount DECIMAL(10,2) NOT NULL,
    Method VARCHAR(50),
    Donation_date DATE,
    Message TEXT,
    Status VARCHAR(50) DEFAULT 'Pending',

    FOREIGN KEY (User_id)
        REFERENCES Users(User_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
);

CREATE TABLE Contact (
    Contact_id INT AUTO_INCREMENT PRIMARY KEY,
    User_id INT NULL,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL,
    Subject VARCHAR(200),
    Message TEXT NOT NULL,

    FOREIGN KEY (User_id)
        REFERENCES Users(User_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);
