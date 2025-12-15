-- Database: travel_company
-- Tables: trips, bookings

CREATE DATABASE IF NOT EXISTS travel_company;
USE travel_company;

CREATE TABLE trips (
    trip_id INT PRIMARY KEY AUTO_INCREMENT,
    trip_name VARCHAR(200) NOT NULL,
    destination VARCHAR(200) NOT NULL,
    duration_days INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    available_seats INT NOT NULL,
    description TEXT,
    itinerary TEXT,
    inclusions TEXT,
    exclusions TEXT,
    requirements TEXT,
    image_url VARCHAR(255)
);

CREATE TABLE bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20),
    num_travelers INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    card_number VARCHAR(20) NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    special_requests TEXT,
    FOREIGN KEY (trip_id) REFERENCES trips(trip_id)
);

-- Insert sample trips (at least 10)
INSERT INTO trips (trip_name, destination, duration_days, price, start_date, end_date, available_seats, description, itinerary, inclusions, exclusions, requirements, image_url) VALUES
('Holy Land Heritage Tour', 'Jerusalem, Bethlehem, Hebron', 7, 1200.00, '2025-05-01', '2025-05-07', 15, 'Explore the holy sites and heritage of Palestine.', 'Day 1: Arrival and Old City walk|Day 2: Al-Aqsa Mosque and Dome of the Rock|Day 3: Bethlehem — Church of the Nativity|Day 4: Hebron — Old City|Day 5: Nablus visit|Day 6: Free day|Day 7: Departure', '6 nights in 3-4 star hotels|Daily breakfast|Local guide and transport|Entrance fees to listed sites', 'International flights|Personal expenses|Tips', 'Valid passport|Visa if needed|Travel insurance', 'images/jerusalem.svg'),
('Palestinian Culinary Journey', 'Nablus, Ramallah, Jenin', 3, 450.00, '2025-06-10', '2025-06-12', 10, 'Taste the flavors of Palestinian cuisine.', 'Day 1: Nablus — sweets and markets|Day 2: Ramallah — cooking demo|Day 3: Jenin — markets and departure', '2 nights in guesthouses|Meals as listed', 'International flights', 'Valid passport', 'images/nablus.svg'),
('Historical Cities Explorer', 'Jericho, Nablus, Sebastia, Jenin', 5, 850.00, '2025-07-15', '2025-07-19', 12, 'Visit ancient cities and archaeological sites.', 'Day 1: Arrival|Day 2: Jericho|Day 3: Nablus|Day 4: Sebastia and Jenin|Day 5: Departure', '4 nights accommodation|Guide|Transport', 'International flights|Personal expenses', 'Valid passport|Travel insurance', 'images/jericho.svg'),
('Complete Palestine Experience', 'All major cities', 10, 1800.00, '2025-08-01', '2025-08-10', 20, 'Comprehensive tour of Palestine.', 'Day 1: Arrival|Day 2: Jerusalem|Day 3: Bethlehem|Day 4: Hebron|Day 5: Nablus|Day 6: Northern cities|Day 7: Dead Sea|Day 8: Community visit|Day 9: Free day|Day 10: Departure', '9 nights hotels|Meals|Guide|Transport', 'International flights|Tips', 'Valid passport|Visa|Insurance', 'images/ramallah.svg'),
('Weekend Getaway', 'Jerusalem, Bethlehem', 2, 300.00, '2025-09-20', '2025-09-21', 6, 'Short trip to key sites.', 'Day 1: Old City tour|Day 2: Bethlehem and return', '1 night hotel|Guide', 'International flights', 'Valid passport', 'images/bethlehem.svg'),
('Nature and Adventure Tour', 'Wadi Qelt, Dead Sea, Jordan Valley', 4, 650.00, '2025-10-05', '2025-10-08', 8, 'Hiking and nature exploration.', 'Day 1: Wadi Qelt|Day 2: Dead Sea|Day 3: Jordan Valley|Day 4: Return', '3 nights accommodation|Hiking guide', 'International flights|Personal expenses', 'Valid passport|Fitness level', 'images/deadsea.svg'),
('Cultural Immersion Program', 'Multiple cities with homestay', 6, 950.00, '2025-11-01', '2025-11-06', 10, 'Homestay and cultural activities.', 'Day 1: Arrival|Day 2: Workshops|Day 3: Events|Day 4: Visit|Day 5: Markets|Day 6: Departure', '5 nights homestay|Meals|Activities', 'International flights', 'Valid passport', 'images/cuisine.svg'),
('Jerusalem Focus Tour', 'Jerusalem', 3, 500.00, '2025-12-01', '2025-12-03', 14, 'Deep dive into Jerusalem.', 'Day 1: Old City|Day 2: Religious sites|Day 3: Markets', '2 nights hotel|Guide', 'International flights', 'Valid passport', 'images/dome.svg'),
('Bethlehem Christmas Tour', 'Bethlehem', 2, 400.00, '2025-12-24', '2025-12-25', 10, 'Christmas in Bethlehem.', 'Day 1: Arrival|Day 2: Nativity and celebrations', '1 night hotel|Guide', 'International flights', 'Valid passport', 'images/bethlehem.svg'),
('Northern Palestine Tour', 'Nablus, Jenin, Sebastia', 4, 600.00, '2025-04-10', '2025-04-13', 12, 'Explore northern cities.', 'Day 1: Nablus|Day 2: Jenin|Day 3: Sebastia|Day 4: Return', '3 nights accommodation|Guide', 'International flights', 'Valid passport', 'images/nablus.svg');