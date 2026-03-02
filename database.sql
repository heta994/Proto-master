-- TinkerProto Database Schema (SQLite)
-- Database: tinkerproto_db.sqlite

-- Table 1: projects
CREATE TABLE IF NOT EXISTS projects (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  level TEXT DEFAULT 'Beginner' CHECK(level IN ('Beginner','Intermediate','Advanced')),
  description TEXT,
  components TEXT,
  steps TEXT,
  image TEXT,
  pdf_link TEXT,
  youtube_link TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample data for projects
INSERT INTO projects (title, level, description, components, steps, image, pdf_link, youtube_link) VALUES
('Ultrasonic Distance Measurement using HC-SR04', 'Beginner',
 'Measure distance using an ultrasonic sensor and Arduino Uno. This project is perfect for beginners to understand how sensors work and how to interface them with Arduino.',
 'Arduino Uno, HC-SR04, Breadboard, Jumper Wires, Buzzer',
 '1️⃣ Connect VCC of HC-SR04 to 5V on Arduino.<br>2️⃣ Connect Trig to pin 9 and Echo to pin 10.<br>3️⃣ Connect GND to Arduino GND.<br>4️⃣ Upload the distance measurement sketch.<br>5️⃣ View distance readings on Serial Monitor.',
 'ultrasonic_project.jpg', 'ultrasonic_project.pdf', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'),

('LED Blink with Arduino', 'Beginner',
 'Learn the basics of Arduino programming by making an LED blink. This is the "Hello World" of electronics!',
 'Arduino Uno, LED (Red/Yellow/Green), 220Ω Resistor, Breadboard, Jumper Wires',
 '1️⃣ Connect LED anode (long leg) to pin 13 via 220Ω resistor.<br>2️⃣ Connect LED cathode (short leg) to GND.<br>3️⃣ Upload the Blink sketch.<br>4️⃣ Watch your LED blink every second!',
 'led_blink.jpg', 'led_blink.pdf', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'),

('Temperature Monitor with LM35', 'Intermediate',
 'Build a temperature monitoring system using LM35 sensor and display readings on LCD screen.',
 'Arduino Uno, LM35 Temperature Sensor, 1602 LCD with I2C, Breadboard, Jumper Wires',
 '1️⃣ Connect LM35 to analog pin A0.<br>2️⃣ Wire I2C LCD to SDA and SCL pins.<br>3️⃣ Upload temperature monitoring code.<br>4️⃣ View real-time temperature on LCD display.<br>5️⃣ Add buzzer alert for high temperature (optional).',
 'temperature_monitor.jpg', 'temperature_monitor.pdf', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'),

('Servo Motor Control', 'Intermediate',
 'Learn to control servo motors with Arduino for robotics and automation projects.',
 'Arduino Uno, Tower Pro 9G Servo Motor, Potentiometer 10K, Breadboard, Jumper Wires',
 '1️⃣ Connect servo signal wire to pin 9.<br>2️⃣ Connect VCC to 5V and GND to ground.<br>3️⃣ Wire potentiometer to analog pin A0.<br>4️⃣ Upload servo control sketch.<br>5️⃣ Rotate potentiometer to control servo angle.',
 'servo_motor.jpg', 'servo_motor.pdf', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'),

('Smart Light System with LDR', 'Advanced',
 'Create an automatic lighting system that turns on LEDs based on ambient light levels.',
 'Arduino Uno, LDR Sensor, LED, 10K Resistor, NPN Transistor 8050, Relay Module, Breadboard, Jumper Wires',
 '1️⃣ Create voltage divider circuit with LDR and 10K resistor.<br>2️⃣ Connect LDR output to analog pin A0.<br>3️⃣ Wire relay module to control LED/bulb.<br>4️⃣ Connect transistor for relay switching.<br>5️⃣ Upload auto-light control code.<br>6️⃣ Test by covering/uncovering LDR.',
 'smart_light.jpg', 'smart_light.pdf', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'),

('Line Following Robot', 'Advanced',
 'Build an autonomous robot that follows a black line using infrared sensors.',
 'Arduino Uno, 2x Infrared Sensors, 2x DC Motors, Motor Driver L298N, Robot Chassis, Battery 9V, Wheels, Jumper Wires',
 '1️⃣ Mount IR sensors at front of chassis.<br>2️⃣ Connect IR sensors to digital pins 2 and 3.<br>3️⃣ Wire motor driver to Arduino pins 5,6,9,10.<br>4️⃣ Connect DC motors to motor driver outputs.<br>5️⃣ Upload line-following algorithm.<br>6️⃣ Test on black line track.',
 'line_robot.jpg', 'line_robot.pdf', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ');

-- Table 2: tinkerproto_kit
CREATE TABLE IF NOT EXISTS tinkerproto_kit (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  item_name TEXT NOT NULL,
  qty TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample data for TinkerProto Kit
INSERT INTO tinkerproto_kit (item_name, qty) VALUES
('Arduino Uno R3 SMD Compatible Board + Cable for Arduino Uno', '1'),
('Breadboard 400 Pin', '1'),
('Ultrasonic Module HC-SR04 Distance Measuring Sensor', '1'),
('220 Ω Resistor', '1'),
('1 K Ω Resistor', '1'),
('10 K Ω Resistor', '1'),
('5 V Active Electromagnetic Buzzer', '1'),
('Safety Capacitor 275 V 104 0.1 µF 100 nF', '1'),
('10 µF 50 V Electrolytic Capacitor', '1'),
('1602 LCD Display with I2C', '1'),
('Infrared Sensor', '1'),
('Tilt Switch', '1'),
('12 V 7 A Sugar Cube Relay', '1'),
('5 mm 4-Pin RGB LED Common Cathode', '1'),
('Combo of 3 type Jumper Cables (10 F-F | 10 F-M | 10 M-M)', '1'),
('Tower Pro 9G Micro Servo Motor', '1'),
('Red 0.56 inch 1-Digit 7-Segment LED Display (Common Anode)', '1'),
('Photosensitive 5 mm LDR Sensor', '1'),
('Button Tactile Switch SPST', '1'),
('6 Pin DPDT Mini Slide Switch', '1'),
('LM35 Temperature Sensor', '1'),
('NPN Transistor 8050', '1'),
('PNP Transistor 8550', '1'),
('Large Push Button', '5'),
('LED Red', '1'),
('LED Yellow', '1'),
('LED Green', '1'),
('LED Blue', '1'),
('10 K Potentiometer Tone Control', '1'),
('NTC 10 K Ω Thermistor MF52-103/3950', '1'),
('DC Motor + Fan', '1'),
('40 Pin Male Header Connector Strip Breakable', '1'),
('1N4148 Switching Diode', '1'),
('IN4001 Diode', '1'),
('IKEA Box', '1');

-- Table 3: community_projects
CREATE TABLE IF NOT EXISTS community_projects (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL,
  project_title TEXT NOT NULL,
  description TEXT,
  image TEXT,
  approved INTEGER DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample community projects
INSERT INTO community_projects (name, email, project_title, description, image, approved) VALUES
('Rahul Sharma', 'rahul@example.com', 'Bluetooth Controlled Car', 
 'I built a Bluetooth-controlled car using Arduino and HC-05 module. It can be controlled via smartphone app!', 
 'community_bt_car.jpg', 1),

('Priya Patel', 'priya@example.com', 'Plant Watering System', 
 'Automatic plant watering system using soil moisture sensor. Perfect for busy people who love plants!', 
 'community_plant_water.jpg', 1),

('Amit Kumar', 'amit@example.com', 'Smart Dustbin', 
 'Motion-activated dustbin lid using ultrasonic sensor and servo motor. No-touch solution!', 
 'community_dustbin.jpg', 1);

-- Admin credentials table (optional, for secure admin login)
CREATE TABLE IF NOT EXISTS admins (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user: admin / proto123 (password is hashed)
-- Password hash for 'proto123' using password_hash()
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Note: The password 'proto123' is hashed. To create new passwords, use PHP's password_hash() function
